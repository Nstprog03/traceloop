<div class="relative h-96 w-full bg-white rounded-xl shadow overflow-x-auto">
  <div class="min-w-[3000px]">
    <canvas id="icuChart" height="543"></canvas>
  </div>
</div>

<!-- Buttons -->
<div class="flex gap-2 mt-2">
  <button id="btn-normalized" class="px-4 py-1 bg-blue-500 text-white rounded">Normalized</button>
  <button id="btn-absolute" class="px-4 py-1 bg-gray-500 text-white rounded">Absolute</button>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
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

    const drawNormalized = true;

    document.addEventListener("DOMContentLoaded", () => {
        const pctSeries = @json($chartSeries);
        const metrics   = @json($metricSeries ?? []);
        const ranges    = @json($ranges ?? []);
        const maxRates  = @json($maxRates ?? []);
        const baseMap   = @json(app(\App\Services\TherapyEngine::class)->getTherapyBase());

        const paramMap = {
            Norepi: 'MAP',
            KCl: 'K',
            HTS: 'Na',
            Heparin: 'antiXa',
            Protamine: 'antiXa',
            Insulin: 'Glucose',
            CRRT: 'pH',
            Tocilizumab: 'IL6',
            ABX: 'Pct'
        };

        function toUnit(drug, pct) {
            const m = maxRates[drug] ?? 1;
            return +(pct / 100 * m).toFixed(3);
        }

        let showUnits = false; // toggle between normalized/absolute

        function buildDatasets() {
            return Object.entries(pctSeries).map(([drug, series]) => {
                if (!series.length) return null;

                const data = series.map(p => ({
                    x: p.x,
                    y: showUnits ? toUnit(drug, +p.y) : +p.y  // ✅ normalized default, absolute on toggle
                }));

                const param = paramMap[drug] || null;
                const range = ranges[drug] || { lo: null, hi: null };
                const metricSer = param ? (metrics[param] || []) : [];

                return {
                    label: drug,
                    data,
                    stepped: false,
                     cubicInterpolationMode: 'monotone',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false,
                    borderColor: colors[drug] || 'rgba(0,0,0,0.3)',
                    segment: {
                        borderColor: ctx => {
                            const idx = ctx.p0DataIndex;
                            const v = (metricSer[idx] && metricSer[idx].y) ?? null;
                            if (
                                v !== null &&
                                ((range.lo !== null && v < range.lo) ||
                                 (range.hi !== null && v > range.hi))
                            ) {
                                return 'rgba(255,99,132,1)'; // 🔴 highlight if outside range
                            }
                            return colors[drug] || Chart.defaults.color;
                        },
                        borderWidth: ctx => {
                            const idx = ctx.p0DataIndex;
                            const v = (metricSer[idx] && metricSer[idx].y) ?? null;
                            return (
                                v !== null &&
                                ((range.lo !== null && v < range.lo) ||
                                 (range.hi !== null && v > range.hi))
                            ) ? 4 : 2;
                        }
                    }
                };
            }).filter(Boolean);
        }

        function computeYmax(datasets) {
            const flat = datasets.flatMap(d => d.data.map(p => Number.isFinite(p.y) ? p.y : 0));
            const maxVal = flat.length ? Math.max(...flat) : 0;
            return Math.ceil((maxVal || 1) * 1.05);
        }

        const ctx = document.getElementById('icuChart').getContext('2d');
        let chart;

        function drawChart() {
            const datasets = buildDatasets();
            const yMax = computeYmax(datasets);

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

            if (chart) {
                chart.data.datasets = datasets;
                chart.options.scales.y.max = yMax;
                chart.options.scales.y.title.text = showUnits ? "Dose (absolute)" : "Dose (% of max)";
                chart.update();
            } else {
                chart = new Chart(ctx, {
                    type: 'line',
                    data: { datasets },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: false,
                        parsing: { xAxisKey: 'x', yAxisKey: 'y' },
                        spanGaps: true,
                        scales: {
                            x: {
                                type: 'time',
                                time: {
                                    unit: 'minute',
                                    stepSize: 5,
                                    displayFormats: { minute: 'HH:mm' },
                                    tooltipFormat: 'HH:mm'
                                },
                                ticks: { autoSkip: true, maxTicksLimit: 20 }
                            },
                            y: {
                                beginAtZero: true,
                                max: yMax,
                                title: { display: true, text: 'Dose (% of max)' }
                            }
                        },
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: { intersect: false, mode: 'nearest' },
                            annotation: { annotations }
                        },
                        elements: {
                            line: { tension: 0 },
                            point: { radius: 0 }
                        }
                    }
                });
            }
        }

        // first draw
        drawChart();

        // toggle buttons
        document.getElementById('btn-normalized').addEventListener('click', () => {
            showUnits = false;
            drawChart();
        });

        document.getElementById('btn-absolute').addEventListener('click', () => {
            showUnits = true;
            drawChart();
        });
    });
</script>
