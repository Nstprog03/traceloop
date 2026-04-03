{{-- resources/views/partials/heatmap-script.blade.php --}}
@php
    /* ---------------------------------------------------------------
     * Defaults (caller can override when they @include this partial)
     * ------------------------------------------------------------- */
    $stage     = $stage     ?? 's4';               // DB stage-slug
    $chartId   = $chartId   ?? 'stageChart';       // canvas id for line chart
    $mapId     = $mapId     ?? 'doseMap';          // canvas id for matrix
    $legendId  = $legendId  ?? 'laneLegend';       // UL where lane swatches go
    $endpoint  = $endpoint  ?? "/admin/{$stage}-chart-data";
    $bucket    = $bucket    ?? 1000;   // ms-wide heat-map column (1 s)
    $laneCount = $laneCount ?? 21;
@endphp

@once
  {{-- Chart.js & matrix adapter (loaded once, even if partial is reused) --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-chart-matrix@3.0.0/dist/chartjs-chart-matrix.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
@endonce
<?php $id = request()->route('id'); ?>
<script>
(() => {
  /* ----------- compile-time vars from Blade -------------------- */
  const chartId   = @json($chartId);
  const mapId     = @json($mapId);
  const legendId  = @json($legendId);
  const endpoint  = @json($endpoint);
  const laneCount = @json($laneCount);
  const bucket    = @json($bucket);

  /* ----------- colour helpers ---------------------------------- */
  const rainbow = (v, vMin, vMax) => {
    if (v === 0) return 'rgba(220,220,220,.15)';          // grey for “no dose”
    const t = (v - vMin) / (vMax - vMin || 1);            // 0-1
    return `hsl(${300 * t}, 90%, 52%)`;                   // violet → red
  };

  /* 21 fixed swatches for legend */
  const lanePalette = [
    '#e41a1c','#ff7f00','#ffbf00','#ffff33','#b2df8a','#33a02c',
    '#1f78b4','#6a3d9a','#a6cee3','#fb9a99','#fdbf6f','#cab2d6',
    '#8dd3c7','#b3de69','#fccde5','#d9d9d9','#bc80bd','#bebada',
    '#80b1d3','#f781bf','#999999'
  ];
  function drawLegend () {
    const ul = document.getElementById(legendId);
    if (!ul) return;
    ul.innerHTML = lanePalette.map((c,i)=>`
      <li class="flex items-center mr-2 mb-1">
        <span style="background:${c};width:12px;height:12px;border-radius:2px;margin-right:4px"></span>
        L${i+1}
      </li>`
    ).join('');
  }

  /* ----------- heat-map renderer ------------------------------- */
  let heatChart = null;
  function drawHeat1(lanes, minX, maxX) {
    if (heatChart) heatChart.destroy();
    const ctx = document.getElementById(mapId).getContext('2d');

    /* 1. build sparse matrix + capture value range */
    const colMap  = new Map();
    let vMin = Infinity, vMax = -Infinity;

    Object.entries(lanes).forEach(([laneStr, pts]) => {
      const lane = +laneStr;
      pts.forEach(p => {
        const col = Math.floor((p.x - minX) / bucket).toString();
        const v   = p.y ?? 0;
        if (!colMap.has(col)) colMap.set(col, []);
        colMap.get(col).push({ lane, v });
        if (v > 0) { vMin = Math.min(vMin, v); vMax = Math.max(vMax, v); }
      });
    });

    /* 2. flatten for Chart.js */
    const data    = [];
    const xLabels = [...colMap.keys()];
    colMap.forEach((rows, col) =>
      rows.forEach(({ lane, v }) =>
        data.push({ x: col, y: 'L'+lane, v })
      )
    );

    /* 3. paint */
    const colour = v => rainbow(v, vMin, vMax);
    heatChart = new Chart(ctx, {
      type: 'matrix',
      data: { datasets: [{
        data,
        borderWidth : 0,
        width  : ({chart}) => Math.max(10, Math.floor(chart.width  / xLabels.length) - 2),
        height : ({chart}) => Math.max(10, Math.floor(chart.height / laneCount)      - 2),
        backgroundColor: ctx => colour(ctx.dataset.data[ctx.dataIndex].v)
      }]},
      options: {
        animation:false,
        plugins : { legend:{display:false} },
        scales  : {
          x:{ type:'category', labels:xLabels, display:false },
          y:{ type:'category',
              labels: Array.from({length:laneCount},(_,i)=>'L'+(i+1)),
              grid:{drawOnChartArea:false, drawTicks:false}
          }
        }
      }
    });
  }
  function drawHeat(lanes, minX, maxX) {
  if (heatChart) heatChart.destroy();
  const ctx = document.getElementById(mapId).getContext('2d');

  const bucket = 1000;
  const laneCount = 21;
  const yLabels = Array.from({ length: laneCount }, (_, i) => 'L' + (i + 1));

  // 1. Build column → values map
  const colMap = new Map();
  Object.entries(lanes).forEach(([laneStr, pts]) => {
    const lane = parseInt(laneStr);
    pts.forEach(p => {
      const col = Math.floor((p.x - minX) / bucket).toString();
      const value = p.y ?? 0;
      if (!colMap.has(col)) colMap.set(col, []);
      colMap.get(col).push({ lane, value });
    });
  });

  // 2. Flatten data, track range and collect non-zero values
  const data = [];
  const xLabels = [];
  const nonZeroValues = [];

  // Get columns in sorted order
  const sortedCols = Array.from(colMap.keys()).sort((a, b) => parseInt(a) - parseInt(b));
  
  sortedCols.forEach(col => {
    // Convert bucket number to timestamp and format as time
    const timestamp = minX + parseInt(col) * bucket;
    const timeLabel = new Date(timestamp).toLocaleTimeString([], { 
      hour: '2-digit', 
      minute: '2-digit',
      second: '2-digit'
    });
    xLabels.push(timeLabel);
    
    colMap.get(col).forEach(({ lane, value }) => {
      data.push({ x: timeLabel, y: 'L' + lane, v: value });
      if (value > 0) nonZeroValues.push(value);
    });
  });

  // [Rest of the original function remains EXACTLY the same]
  // 3. Compute quantile thresholds and palette
  const values = nonZeroValues.sort((a, b) => a - b);
  const bands = 6, tints = 5;
  const totalBuckets = bands * tints;
 const uniqueCols = sortedCols.length;
  const breaks = [];
  for (let i = 1; i < totalBuckets; i++) {
    const q = i / totalBuckets;
    const idx = Math.floor(q * (values.length - 1));
    breaks.push(values[idx]);
  }

  const hues = [0, 30, 55, 110, 210, 275];
  const palette = [];
  hues.forEach(h => {
    for (let k = 0; k < tints; k++) {
      const lightness = 95 - k * 12;
      palette.push(`hsl(${h}deg 90% ${lightness}%)`);
    }
  });

  // 4. Colour function
  const rainbowColour = (v, breaks, palette) => {
    if (v === 0) return 'rgba(150,135,135,0.15)';  // Gap
    for (let i = 0; i < breaks.length; i++) {
      if (v <= breaks[i]) return palette[i];
    }
    return palette.at(-1);
  };
  const colourFor = v => rainbowColour(v, breaks, palette);

  // 5. Chart render
  heatChart = new Chart(ctx, {
    type: 'matrix',
    data: {
      datasets: [{
        data,
        spacing: 0,
        borderWidth: 0,
        // width: ctx => {
        //   const data = ctx.chart.data.datasets[0].data;
        //   const uniqueCols = new Set(data.map(d => d.x)).size;
        //   const size = Math.floor(ctx.chart.width / uniqueCols) - 1;
        //   return Math.max(8, size);
        // },
        // height: ctx => {
        //   const data = ctx.chart.data.datasets[0].data;
        //   const uniqueCols = new Set(data.map(d => d.x)).size;
        //   const size = Math.floor(ctx.chart.width / uniqueCols) - 1;
        //   return Math.max(8, size);
        // },
        width: ctx => {
          const baseWidth = ctx.chart.width / uniqueCols;
          return Math.max(uniqueCols > 80 ? 2 : 8, baseWidth);
        },
        height: ctx => ctx.chart.height / laneCount,
        //backgroundColor: ctx => colourFor(ctx.dataset.data[ctx.dataIndex].v)
        backgroundColor: ctx => {
          const dataPoint = ctx.dataset?.data?.[ctx.dataIndex];
          const value = dataPoint?.v;

          if (value == null) {
            return 'rgba(200,200,200,0.1)'; // fallback color for null/undefined
          }

          return colourFor(value);
        }
      }]
    },
    options: {
      animation: false,
      layout: {
        padding: { top: 10, bottom: 20, left: 20, right: 20 }
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: ctx => {
              const { x, y, v } = ctx.raw;
              return `${y}, ${x}: ${v.toFixed(2)} mL`;
            }
          }
        }
      },
      scales: {
        x: {
          type: 'category',
          labels: xLabels,
          offset: false,
          grid: { display: false, drawTicks: false },
          ticks: {
            autoSkip: true,
            maxTicksLimit: 12,
            padding: 4
          },
          barPercentage: 1.0,
          categoryPercentage: 1.0
        },
        y: {
          type: 'category',
          labels: yLabels,
          offset: true,
          grid: { drawTicks: false, drawOnChartArea: false },
          ticks: {
            autoSkip: false,
            font: { size: 11 },
            padding: 12
          },
          barPercentage: 1.0,
          categoryPercentage: 1.0
        }
      }
    }
  });
     console.log(breaks);

  drawLegend1(breaks, palette);
}
  function drawHeat12(lanes, minX, maxX) {
  if (heatChart) heatChart.destroy();
  const ctx = document.getElementById(mapId).getContext('2d');

  const bucket = 1000;
  const laneCount = 21;
  const yLabels = Array.from({ length: laneCount }, (_, i) => 'L' + (i + 1));

  // 1. Build column → values map
  const colMap = new Map();
  Object.entries(lanes).forEach(([laneStr, pts]) => {
    const lane = parseInt(laneStr);
    pts.forEach(p => {
      const col = Math.floor((p.x - minX) / bucket).toString();
      const value = p.y ?? 0;
      if (!colMap.has(col)) colMap.set(col, []);
      colMap.get(col).push({ lane, value });
    });
  });

  // 2. Flatten data, track range and collect non-zero values
  const data = [];
  const xLabels = [];
  const nonZeroValues = [];

  // Get columns in sorted order
  const sortedCols = Array.from(colMap.keys()).sort((a, b) => parseInt(a) - parseInt(b));
  
  sortedCols.forEach(col => {
    // Convert bucket number to timestamp and format as time
    const timestamp = minX + parseInt(col) * bucket;
    const timeLabel = new Date(timestamp).toLocaleTimeString([], { 
      hour: '2-digit', 
      minute: '2-digit',
      second: '2-digit'
    });
    xLabels.push(timeLabel);
    
    colMap.get(col).forEach(({ lane, value }) => {
      data.push({ x: timeLabel, y: 'L' + lane, v: value });
      if (value > 0) nonZeroValues.push(value);
    });
  });

  // [Rest of the original function remains EXACTLY the same]
  // 3. Compute quantile thresholds and palette
  const values = nonZeroValues.sort((a, b) => a - b);
  const bands = 6, tints = 5;
  const totalBuckets = bands * tints;

  const breaks = [];
  for (let i = 1; i < totalBuckets; i++) {
    const q = i / totalBuckets;
    const idx = Math.floor(q * (values.length - 1));
    breaks.push(values[idx]);
  }

  const hues = [0, 30, 55, 110, 210, 275];
  const palette = [];
  hues.forEach(h => {
    for (let k = 0; k < tints; k++) {
      const lightness = 95 - k * 12;
      palette.push(`hsl(${h}deg 90% ${lightness}%)`);
    }
  });

  // 4. Colour function
  const rainbowColour = (v, breaks, palette) => {
    if (v === 0) return 'rgba(150,135,135,0.15)';  // Gap
    for (let i = 0; i < breaks.length; i++) {
      if (v <= breaks[i]) return palette[i];
    }
    return palette.at(-1);
  };
  const colourFor = v => rainbowColour(v, breaks, palette);

  // 5. Chart render
  heatChart = new Chart(ctx, {
    type: 'matrix',
    data: {
      datasets: [{
        data,
        spacing: 0,
        borderWidth: 0,
        width: ctx => {
          const data = ctx.chart.data.datasets[0].data;
          const uniqueCols = new Set(data.map(d => d.x)).size;
          const size = Math.floor(ctx.chart.width / uniqueCols) - 1;
          return Math.max(8, size);
        },
        height: ctx => {
          const data = ctx.chart.data.datasets[0].data;
          const uniqueCols = new Set(data.map(d => d.x)).size;
          const size = Math.floor(ctx.chart.width / uniqueCols) - 1;
          return Math.max(8, size);
        },
        backgroundColor: ctx => colourFor(ctx.dataset.data[ctx.dataIndex].v)
      }]
    },
    options: {
      animation: false,
      layout: {
        padding: { top: 10, bottom: 20, left: 20, right: 20 }
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: ctx => {
              const { x, y, v } = ctx.raw;
              return `${y}, ${x}: ${v.toFixed(2)} mL`;
            }
          }
        }
      },
      scales: {
        x: {
          type: 'category',
          labels: xLabels,
          offset: false,
          grid: { display: false, drawTicks: false },
          ticks: {
            autoSkip: true,
            maxTicksLimit: 12,
            padding: 4
          },
          barPercentage: 1.0,
          categoryPercentage: 1.0
        },
        y: {
          type: 'category',
          labels: yLabels,
          offset: true,
          grid: { drawTicks: false, drawOnChartArea: false },
          ticks: {
            autoSkip: false,
            font: { size: 11 },
            padding: 12
          },
          barPercentage: 1.0,
          categoryPercentage: 1.0
        }
      }
    }
  });
}

  /* ----------- line-trend renderer ----------------------------- */
  let trendChart = null;
  function render(payload) {
    /* x-axis bounds */
    const ts   = payload.datasets.flatMap(d=>d.data).map(pt=>+new Date(pt.x));
    const minX = Math.min(...ts), maxX = Math.max(...ts);

    /* heat-map */
    drawHeat(payload.meta.lanes ?? {}, minX, maxX);

    /* trend lines/bars */
    if (trendChart) trendChart.destroy();
    const ctx = document.getElementById(chartId).getContext('2d');
    trendChart = new Chart(ctx, {
      type:'line',
      data:{ datasets:payload.datasets },
      options:{
        parsing:false, responsive:true, maintainAspectRatio:false,
        interaction:{ mode:'nearest', intersect:false },
        scales:{
          x:{ type:'time', min:minX, max:maxX, time:{ unit:'minute' } },
          yMain:{ position:'left',  title:{ display:true, text:'Sensors' } },
          yDose:{ position:'right', title:{ display:true, text:'Dose (mL)' },
                  min:0, suggestedMax:40, grid:{ drawOnChartArea:false } }
        },
        plugins:{ legend:{ position:'top', labels:{ boxWidth:12, usePointStyle:true } } }
      }
    });
    loaderShow(1)
  }

  /* ----------- fetch helper + global hook ---------------------- */
  function loadStageChart(tf = 10, nav = null) {
    loaderShow(2)
    const url = `${endpoint}?timeframe=${tf}&id=<?= $id ?>${nav ? `&nav=${nav}` : ''}`;
    fetch(url).then(r=>r.json()).then(render).catch(console.error);
  }

  function drawLegend1(breaks, palette) {
    const legendContainer = document.getElementById('heatmapLegend');
    legendContainer.innerHTML = '';

    const table = document.createElement('table');
    table.style.borderCollapse = 'collapse';
    table.style.fontSize = '11px';

    const row = document.createElement('tr');

    // helper to append one legend cell
    const addCell = (color, label) => {
      const cell = document.createElement('td');
      cell.style.padding = '2px 6px';
      cell.style.textAlign = 'center';
      cell.style.border = '1px solid #ccc';

      const colorBox = document.createElement('div');
      colorBox.style.width = '24px';
      colorBox.style.height = '12px';
      colorBox.style.marginBottom = '4px';
      colorBox.style.backgroundColor = color;
      colorBox.style.border = '1px solid #aaa';

      const labelDiv = document.createElement('div');
      labelDiv.textContent = label;

      cell.appendChild(colorBox);
      cell.appendChild(labelDiv);
      row.appendChild(cell);
    };

    // 0 bucket first
    addCell('rgba(150,135,135,0.15)', '0.0');

    // positive buckets start at 0.1
    const startValues = [0.1, ...(Array.isArray(breaks) ? breaks : [])];
    const endValues   = [...(Array.isArray(breaks) ? breaks : []), 'max'];

    const seen = new Set();
    for (let i = 0; i < palette.length; i++) {
      const start = startValues[i];
      const end   = endValues[i];

      // skip degenerate ranges like 40.0–40.0
      if (typeof end === 'number' && start.toFixed(1) === end.toFixed(1)) continue;

      const label = (typeof end === 'number')
        ? `${start.toFixed(1)}–${end.toFixed(1)}`
        : `${start.toFixed(1)}+`;

      if (seen.has(label)) continue;
      seen.add(label);

      addCell(palette[i], label);
    }

    table.appendChild(row);
    legendContainer.appendChild(table);
  }

  /* expose to window so buttons can call it */
  window.loadStageChart = loadStageChart;

  /* init on DOM ready */
  document.addEventListener('DOMContentLoaded', () => {
    drawLegend();
    loadStageChart();
  });
})();
</script>
