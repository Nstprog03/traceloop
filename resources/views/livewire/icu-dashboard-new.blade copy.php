<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
<!-- add this for target/safe lines -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@3"></script>

<script>
  const colors = {
    Insulin: 'rgba(54, 162, 235, 1)',
    Heparin: 'rgba(255, 99, 132, 1)',
    Norepi: 'rgba(255, 206, 86, 1)',
    KCl: 'rgba(75, 192, 192, 1)',
    Protamine: 'rgba(153, 102, 255, 1)',
    CRRT: 'rgba(255, 159, 64, 1)',
    Tocilizumab: 'rgba(100, 100, 100, 1)',
    ABX: 'rgba(0, 0, 0, 1)',
    HTS: 'rgba(200, 0, 200, 1)',
  };

  document.addEventListener("DOMContentLoaded", () => {
    const seriesRaw = @json($chartSeries);     // your DB dose series (absolute values)
    const metrics   = @json($metricSeries ?? []);
    const ranges    = @json($ranges ?? []);    // from engine->getDisplayRanges()
    const maxRates  = @json($maxRates ?? []);  // from engine->getTherapyMax()
    const baseMap   = @json(app(\App\Services\TherapyEngine::class)->getTherapyBase());

    // map therapy -> driver metric (for highlighting)
    const paramMap = {
      Norepi:'MAP', KCl:'K', HTS:'Na',
      Heparin:'antiXa', Protamine:'antiXa',
      Insulin:'Glucose', CRRT:'pH',
      Tocilizumab:'IL6', ABX:'Pct'
    };

    // We’ll draw the NORMALIZED view (cleanest) — 0..100%.
    // If you want absolute instead, set drawNormalized=false.
    const drawNormalized = true;

    // build datasets once (no redraw loop)
    const datasets = Object.entries(seriesRaw).map(([drug, series]) => {
      if (!series?.length) return null;

      // normalize (percentage of max) for clean scale and “perfect ranges”
      const data = series.map(p => ({
        x: new Date(p.x),
        y: Number(drawNormalized
          ? ( (Number(p.y) / (maxRates[drug] ?? 1)) * 100 )
          : Number(p.y)
        )
      }));

      const param = paramMap[drug] || null;
      const rangeForDrug = ranges[drug] || { lo: null, hi: null };
      const metricSer = param ? (metrics[param] || []) : [];

      return {
        label: drug,
        data,
        borderColor: colors[drug] || 'rgba(0,0,0,0.3)',
        borderWidth: 2,
        // 🔹 remove “squares”: smooth lines, no stepping
        stepped: false,
        cubicInterpolationMode: 'monotone',
        tension: 0.3,
        fill: false,
        segment: {
          // keep red highlight when the linked metric is out of safe range
          borderColor: ctx => {
            const idx = ctx.p0DataIndex;
            const v = metricSer[idx]?.y ?? null;
            if (
              v !== null &&
              ((rangeForDrug.lo !== null && v < rangeForDrug.lo) ||
               (rangeForDrug.hi !== null && v > rangeForDrug.hi))
            ) return 'rgba(255,99,132,1)';
            return colors[drug] || Chart.defaults.color;
          },
          borderWidth: ctx => {
            const idx = ctx.p0DataIndex;
            const v = metricSer[idx]?.y ?? null;
            return (
              v !== null &&
              ((rangeForDrug.lo !== null && v < rangeForDrug.lo) ||
               (rangeForDrug.hi !== null && v > rangeForDrug.hi))
            ) ? 4 : 2;
          }
        },
        // small points to help readability without clutter
        pointRadius: 1,
        pointHitRadius: 6,
      };
    }).filter(Boolean);

    // y-axis range
    let yMin = 0, yMax;
    if (drawNormalized) {
      yMax = 100; // lock to 0..100% for a perfect normalized range
    } else {
      const flat = datasets.flatMap(d => d.data.map(p => p.y));
      const maxVal = flat.length ? Math.max(...flat) : 1;
      yMax = Math.ceil(maxVal * 1.1);
    }

    // annotations: dashed target lines for each therapy’s maintenance/base dose (normalized)
    // Only show in normalized view (makes sense across drugs)
    const annotations = {};
    if (drawNormalized) {
      Object.entries(baseMap).forEach(([drug, base]) => {
        const max = maxRates[drug] ?? 0;
        if (!max) return;
        const basePct = +( (base / max) * 100 ).toFixed(1);
        annotations[`base_${drug}`] = {
          type: 'line',
          yMin: basePct,
          yMax: basePct,
          borderColor: colors[drug] || 'rgba(0,0,0,0.4)',
          borderWidth: 1,
          borderDash: [4, 4],
          label: {
            enabled: true,
            backgroundColor: 'rgba(255,255,255,0.8)',
            color: colors[drug] || '#333',
            content: `${drug} base: ${basePct}%`,
            position: 'start',
            xAdjust: 8,
          }
        };
      });
    }

    const ctx = document.getElementById('icuChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: { datasets },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        parsing: false,
        spanGaps: true,
        scales: {
          x: {
            type: 'time',
            time: { unit: 'minute', stepSize: 2, displayFormats: { minute: 'HH:mm' }, tooltipFormat: 'HH:mm' },
            ticks: { autoSkip: true, maxTicksLimit: 30 }
          },
          y: {
            beginAtZero: true,
            min: yMin,
            max: yMax,
            title: { display: true, text: drawNormalized ? 'Dose (% of max)' : 'Dose (absolute)' }
          }
        },
        plugins: {
          legend: { position: 'bottom' },
          tooltip: { intersect: false, mode: 'nearest' },
          annotation: { annotations } // 🔹 target/safe markers
        },
        elements: {
          // global smoothness fallback
          line: { tension: 0.3 },
          point: { radius: 1 }
        }
      }
    });
  });
</script>
