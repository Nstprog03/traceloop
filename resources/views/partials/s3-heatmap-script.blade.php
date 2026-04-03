<script>
  <?php $id = request()->route('id'); ?>
const bucket = 1000;                    // 1-second columns
const laneCount = 21;
let trendChart=null, heatChart=null;

// const colour = (v) => {
//   const t = Math.min(v / 60, 1);
//   return `rgba(${255 * (1 - t) | 0}, ${160 * t | 0}, 0, ${t < 0.05 ? 0.3 : 0.9})`;
//   // Alpha now 0.3 (semi-transparent) for tiny values
// };
// const colour = v => {
//   if (v === 0) return 'rgba(230,230,230,0.25)';           // very light grey
//   const t   = Math.min(v / 40, 1);                         // normalised 0-1
//   const hue = 270 - 270 * t;                               // 270° → 0°
//   return `hsl(${hue}, 80%, 55%)`;
// };

const colour = v => {
  if (v === 0) return 'rgba(230,230,230,0.25)';     // zero
  if (v > 0 && v < 1) return 'hsl(200, 30%, 85%)';   // faint blue-gray (FIXED)

  if (v >= 1 && v < 10) return 'hsl(220, 80%, 60%)'; // blue for low values

  const clamped = Math.min(v, 40);
  const level = Math.floor((clamped - 10) / 3);      // 10–12.9 → 0, ..., 37–40 → 9
  const hue = 220 - (level * 20);                    // 220 → 40, 10 warm steps

  return `hsl(${hue}, 80%, 55%)`;
};
const palette = [
  // RED:    light to dark
  '#fde0dd', '#fcbba1', '#fc9272', '#fb6a4a', '#de2d26',
  // ORANGE
  '#fee6ce', '#fdd0a2', '#fdae6b', '#fd8d3c', '#e6550d',
  // YELLOW
  '#ffffcc', '#ffeda0', '#fed976', '#feb24c', '#fd8d3c',
  // GREEN
  '#edf8e9', '#bae4b3', '#74c476', '#31a354', '#006d2c',
  // BLUE
  '#eff3ff', '#bdd7e7', '#6baed6', '#3182bd', '#08519c',
  // PURPLE
  '#f2f0f7', '#cbc9e2', '#9e9ac8', '#756bb1', '#54278f'
];

const lanePalette = [
  '#e41a1c', '#ff7f00', '#ffbf00', '#ffff33', '#b2df8a', '#33a02c',
  '#1f78b4', '#6a3d9a', '#a6cee3', '#fb9a99', '#fdbf6f',
  '#cab2d6', '#8dd3c7', '#b3de69', '#fccde5', '#d9d9d9',
  '#bc80bd', '#bebada', '#80b1d3', '#f781bf', '#999999'
];              // 21 colours – L1..L21
function laneColour(lane, v) {
  /* 0-dose squares are shown very faint, >0 doses are opaque */
  const base = lanePalette[lane - 1] || '#888';
  const alpha = v > 0 ? (Math.min(v / 60, 1) * 0.8 + 0.2) : 0.07;  // 7 % for “zero”
  /* convert #rrggbb → rgba(r,g,b,a) */
  const r = parseInt(base.substr(1, 2), 16);
  const g = parseInt(base.substr(3, 2), 16);
  const b = parseInt(base.substr(5, 2), 16);
  return `rgba(${r},${g},${b},${alpha.toFixed(2)})`;
}

// const rainbowColour = (v, vMin, vMax) => {
//   if (v === 0) return 'rgba(150,135,135,0.15)';   // Gap
//   if (v > 0 && v < 1) return '#F2F0F7';           // Blip (faint purple)
//   if (v < 10) return '#9ECAE1';                   // Low value → soft blue

//   // Choose range for 10–40+
//   if (v < 14) return '#6BAED6';
//   if (v < 18) return '#3182BD';
//   if (v < 22) return '#A1D99B';
//   if (v < 26) return '#74C476';
//   if (v < 30) return '#238B45';
//   if (v < 34) return '#FEE391';
//   if (v < 37) return '#FEC44F';
//   if (v < 40) return '#FDD017';

//   // 40+
//   return '#FD8D3C';
// };

const rainbowColour = (v, breaks, palette) => {
  if (v === 0) return 'rgba(150,135,135,0.15)';
  for (let i = 0; i < breaks.length; i++) {
    if (v <= breaks[i]) return palette[i];
  }
  return palette.at(-1);
};
function getDeviationColor(actual, expected) {
  const deviation = actual - expected;
  const absDeviation = Math.abs(deviation);
  
  // cap deviation to a reasonable max for visual normalization
  const maxDeviation = 30;
  const norm = Math.min(absDeviation / maxDeviation, 1);

  if (deviation === 0) return '#f44336'; // red = normal

  if (deviation > 0) {
    // positive deviation → purple-pink
    return `rgba(255, ${100 + 100 * (1 - norm)}, 255, 1)`; 
  } else {
    // negative deviation → blue-purple
    return `rgba(${100 * (1 - norm)}, ${50 + 100 * norm}, 255, 1)`; 
  }
}


function drawHeat1(lanes, minX, maxX) {
  if (heatChart) heatChart.destroy();
  const ctx = document.getElementById('doseMap').getContext('2d');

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
        // backgroundColor: ctx => colourFor(ctx.dataset.data[ctx.dataIndex].v)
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
}
function drawHeat(lanes, minX, maxX) {
  if (heatChart) heatChart.destroy();
  const ctx = document.getElementById('doseMap').getContext('2d');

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

  const sortedCols = Array.from(colMap.keys()).sort((a, b) => parseInt(a) - parseInt(b));
  const uniqueCols = sortedCols.length;

  sortedCols.forEach(col => {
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

  const rainbowColour = (v, breaks, palette) => {
    if (v === 0) return 'rgba(150,135,135,0.15)';
    for (let i = 0; i < breaks.length; i++) {
      if (v <= breaks[i]) return palette[i];
    }
    return palette.at(-1);
  };
  const colourFor = v => rainbowColour(v, breaks, palette);

  // 4. Adaptive layout & tick config
  const dynamicPadding = uniqueCols > 80 ? 0 : 20;
  const xTickOptions = uniqueCols > 80
    ? { autoSkip: true, maxTicksLimit: 10, padding: 0, font: { size: 8 } }
    : { autoSkip: false, padding: 4, font: { size: 12 } };

  // 5. Chart render
  heatChart = new Chart(ctx, {
    type: 'matrix',
    data: {
      datasets: [{
        data,
        spacing: 0,
        borderWidth: 0,
        width: ctx => {
          const baseWidth = ctx.chart.width / uniqueCols;
          return Math.max(uniqueCols > 80 ? 2 : 8, baseWidth);
        },
        height: ctx => ctx.chart.height / laneCount,
        backgroundColor: ctx => {
          const value = ctx.dataset?.data?.[ctx.dataIndex]?.v;
          return value == null ? 'rgba(200,200,200,0.1)' : colourFor(value);
        }
      }]
    },
    options: {
      animation: false,
      layout: { padding: dynamicPadding },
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
          ticks: xTickOptions,
          categoryPercentage: 1.0,
          barPercentage: 1.0
        },
        y: {
          type: 'category',
          labels: yLabels,
          offset: false,
          grid: { drawTicks: false, drawOnChartArea: false },
          ticks: {
            autoSkip: false,
            font: { size: 11 },
            padding: 12
          },
          categoryPercentage: 1.0,
          barPercentage: 1.0
        }
      }
    }
  });
  drawLegend(breaks, palette);
}




function cvColour(c){
  const lo=c.p0.parsed.y, hi=c.p1.parsed.y;
  if(lo>=2.5&&hi<=3.0) return '#4caf50';
  if(lo>3.5||hi>3.5)   return '#e53935';
  return '#ff5722';
}

function render(payload){
  payload.datasets=payload.datasets.filter(d=>d.stack!=='laneDose');
  const ts=payload.datasets.flatMap(d=>d.data).map(p=>+new Date(p.x));
  const minX=Math.min(...ts), maxX=Math.max(...ts);
  drawHeat(payload.meta.lanes,minX,maxX);
  const cv=payload.datasets.find(d=>d.label==='Mixing CV (fold)');
  if(cv){cv.segment={borderColor:cvColour};cv.borderWidth=2;}

  if(trendChart) trendChart.destroy();
  const ctx=document.getElementById('s3Chart').getContext('2d');
  const legendMargin = {
  id: 'legendMargin',
  beforeInit(chart) {
    const fit = chart.legend.fit;
    chart.legend.fit = function() {
      fit.call(this);
      this.height += 20;   // add 20 px extra margin
    };
  }
};
  trendChart=new Chart(ctx,
  {
      type:'line',
      data:{
        datasets:payload.datasets
      },
      options:{
        parsing:false,responsive:true,maintainAspectRatio:false,
        layout: {
          padding: {
            top: 30 // 👈 This adds space between the top legend and the chart
          }
        },
        scales:{
          x:{
            type:'time',
            min:minX,
            max:maxX,
            time:{unit:'minute'}
          },
          yMain:{
            position:'left',
            title:{display:true,text:'Sensors (mV/EU)'}
          },
          yDose:{
            position:'right',
            title:{display:true,text:'Dose per lane (mL)'},
            min:0,suggestedMax:60,grid:{drawOnChartArea:false}
          },
          yAggDose:
          {
            position:'right',
            offset:true,
            title:{display:true,text:'Aggregate dose (L)'},
            min:0,
            suggestedMax:3,
            grid:{drawOnChartArea:false}
          },
          yCV:{
            position:'right',
            offset:true,
            title:{display:true,text:'Mixing CV (fold)'},
            min:0,
            suggestedMax:4,
            grid:{drawOnChartArea:false}
          },
        yHold:{
          position:'right',
          offset:true,
          title:{display:true,text:'Hold-time (min)'},
          min:0,
          suggestedMax:40,
          grid:{drawOnChartArea:false}
        }
      },
      plugins:{
        legend:{
          position:'top',
          padding: 20,
          labels:{
            boxWidth:18,usePointStyle:true,padding: 20,
            font: {
              size: 16, // Adjust this value to increase text size (e.g., 18, 20, etc.)
              weight: 'bold', // Optional: Makes text bold
              // family: "'Arial', sans-serif" // Optional: Changes font family
            }}
        },
        // legendMargin,
        title:{
          display:true,
          text:'S3 Virus-Inactivation — Sensors + Heat-map Doses',
          font: {
            size: 18 // Adjust this value to make the text larger or smaller
          }
        },
        annotation:{
          annotations:{
            cvBand:{
              type:'box',
              xScaleID:'x',
              yScaleID:'yCV',
              yMin:2.5,
              yMax:3,
              backgroundColor:'rgba(255,165,0,0.15)'
            },
            cvHi:{
              type:'line',
              xScaleID:'x',
              yScaleID:'yCV',
              yMin:3.5,
              yMax:3.5,
              borderColor:'red',
              borderDash:[6,4]
            }
          }
        }
      },
    }
  });
  loaderShow(1)
}

/* fetch helper */
function loadChart(tf=10,nav=null){
  loaderShow(2)
  if(tf){
     $('.time-label').addClass('bg-gray-200').removeClass('bg-blue-600 text-white');
      $('.'+tf+'-time').addClass('bg-blue-600 text-white').removeClass('bg-gray-200');
  }
  const url=`/admin/s3-chart-data?timeframe=${tf}&id=<?= $id ?>${nav?`&nav=${nav}`:''}`;
  fetch(url).then(r=>r.json()).then(render).catch(console.error);
}
document.addEventListener('DOMContentLoaded',()=>loadChart());

function sync(ref, target){
  const x = ref.scales.x;
  target.scales.x.min = x.min;
  target.scales.x.max = x.max;
  target.update('none');
}

s3Chart.config.plugins.zoom = {
  zoom:{wheel:{enabled:true},mode:'x',onZoom:({chart})=>sync(chart,doseMap)},
  pan: {enabled:true,mode:'x',onPan: ({chart})=>sync(chart,doseMap)}
};

doseMap.config.plugins.zoom = {
   /* same, but swap the charts */ 
   zoom:{wheel:{enabled:true},mode:'x',onZoom:({chart})=>sync(chart,s3Chart)},
  pan: {enabled:true,mode:'x',onPan: ({chart})=>sync(chart,s3Chart)}
   };

   
function drawLegend(breaks, palette) {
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

    // const label = (typeof end === 'number')
    //   ? `${start.toFixed(1)}–${end.toFixed(1)}`
    //   : `${start.toFixed(1)}+`;

    const formatNumber = (val) =>
  (typeof val === "number" && !isNaN(val)) ? val.toFixed(1) : "";

const label =
  (typeof end === "number" && !isNaN(end))
    ? `${formatNumber(start)}–${formatNumber(end)}`
    : `${formatNumber(start)}+`;

    if (seen.has(label)) continue;
    seen.add(label);

    addCell(palette[i], label);
  }

  table.appendChild(row);
  legendContainer.appendChild(table);
}



</script>
