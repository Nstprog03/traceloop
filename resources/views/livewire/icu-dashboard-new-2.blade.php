<div class="relative w-full bg-white rounded-xl shadow overflow-x-auto p-4">
    <div class="min-w-[1200px] h-96">
        <canvas id="icuChart" height="500px"></canvas>
    </div>
</div>

<div class="flex gap-2 mt-4">
    <button id="btn-normalized" class="px-4 py-1 bg-blue-500 text-white rounded">Normalized Dose (%)</button>
    <button id="btn-absolute" class="px-4 py-1 bg-gray-500 text-white rounded">Absolute Dose</button>
</div>
<button
  class="rounded-pill bg-blue-500 px-4 py-1"
  x-on:click="zoomYAxis('ABX')">
    ABX
</button>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@3"></script>

<script>
       window.therapyMax = @json($therapyMaxJson);
    const colors = {
        // ... (keep your existing colors)
        Insulin: 'rgba(54, 162, 235, 1)',
        Heparin: 'rgba(255, 99, 132, 1)',
        Norepi: 'rgba(255, 206, 86, 1)',
        KCl: 'rgba(75, 192, 192, 1)',
        Protamine: 'rgba(153, 102, 255, 1)',
        CRRT: 'rgba(255, 159, 64, 1)',
        Tocilizumab: 'rgba(100, 100, 100, 1)',
        ABX: 'rgba(0, 0, 0, 1)',
        HTS: 'rgba(200, 0, 200, 1)',
        
        // Color for the secondary metric (MAP)
        MAP: 'rgba(0, 0, 255, 0.7)', // Blue
    };
    // const hiDoseDrugs = ['Heparin'];
    const dedicatedAxis = {
        Heparin: 'y-heparin',
        CRRT: 'y-crrt',
        Norepi: 'y-lowdose',
        ABX: 'y-lowdose',
        KCl: 'y-lowdose',
    };
    document.addEventListener("DOMContentLoaded", () => {
        const pctSeries = @json($chartSeries);
        const triggerMetrics = @json($triggerMetricSeries ?? []); // MAP data
        const maxRates = @json($maxRates ?? []);
        const units = @json($units ?? []);
        

        // Define generic safety zones for the normalized Y-axis (Dose)
        const safetyBands = {
            'low_risk_pct': 30, // Dose up to 30% is generally low risk/routine
            'high_risk_pct': 60, // Dose above 60% is high risk/caution
        };
        
        // Define target and range for the plotted metric (MAP)
        const mapRange = {
            target: 65,
            high_limit: 75,
            low_limit: 60,
        };

        let showUnits = false; // toggle between normalized/absolute

        function toUnit(drug, pct) {
            const m = maxRates[drug] ?? 1;
            return +(pct / 100 * m).toFixed(3);
        }

        function buildDatasets() {
            // 1. Build Dose Datasets (Y1 Axis)
              let datasets = Object.entries(pctSeries).map(([drug, series]) => {
                 if (!series.length) return null;
 
                 const data = series.map(p => ({
                     x: p.x,
                     y: showUnits ? toUnit(drug, +p.y) : +p.y
                 }));

                return {
                    label: `${drug} Dose`,
                    data,
                    yAxisID: (showUnits && dedicatedAxis[drug]) ? dedicatedAxis[drug]: 'y-dose',
                    stepped: false,
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false,
                    borderColor: colors[drug] || 'rgba(0,0,0,0.3)',
                    segment: {
                        // Removed complex segment coloring to simplify for the single chart
                    },
                    pointRadius: 0
                };
            }).filter(Boolean);

            // 2. Add Trigger Metric Dataset (Y2 Axis - MAP)
            if (triggerMetrics.MAP && triggerMetrics.MAP.length > 0) {
                datasets.push({
                    label: 'MAP (Trigger Metric)',
                    data: triggerMetrics.MAP,
                    yAxisID: 'y-metric', // MAP on secondary axis
                    borderColor: colors.MAP,
                    backgroundColor: 'transparent',
                    borderWidth: 3,
                    pointRadius: 1,
                    fill: false,
                    tension: 0.1,
                });
            }
            
            return datasets;
        }
        
        function buildAnnotations() {
            const annotations = {};

            // Strategy 2: SAFETY BANDS for Primary Dose Axis (Normalized)
            if (!showUnits) {
                // High Risk Zone (Red) - Dose > 60%
                annotations.highRisk = {
                    type: 'box',
                    yMin: safetyBands.high_risk_pct,
                    yMax: 100, // Max of the normalized scale
                    backgroundColor: 'rgba(255, 99, 132, 0.15)', // Light Red
                    yScaleID: 'y-dose',
                    label: { content: 'High Risk Zone', enabled: true, position: 'end' }
                };
                // Low Risk Zone (Green) - Dose 0-30%
                annotations.lowRisk = {
                    type: 'box',
                    yMin: 0,
                    yMax: safetyBands.low_risk_pct,
                    backgroundColor: 'rgba(75, 192, 192, 0.15)', // Light Green
                    yScaleID: 'y-dose',
                };
            }
            
            // Strategy 3: TARGET LINES for Secondary Metric Axis (MAP)
            if (triggerMetrics.MAP && triggerMetrics.MAP.length > 0) {
                // MAP Target Line
                annotations.mapTarget = {
                    type: 'line',
                    yMin: mapRange.target,
                    yMax: mapRange.target,
                    borderColor: colors.MAP,
                    borderWidth: 2,
                    borderDash: [6, 6],
                    yScaleID: 'y-metric',
                    label: { content: `MAP Target ${mapRange.target}`, enabled: true, position: 'start' }
                };
            }
            
            return annotations;
        }

        function computeYmax(datasets, axisID) {
            const relevantData = datasets.flatMap(d => {
                // Filter data only for the requested axis
                  if (d.yAxisID === axisID) {
                     return d.data.map(p => Number.isFinite(p.y) ? p.y : 0);
                 }
                return [];
            });

            const maxVal = relevantData.length ? Math.max(...relevantData) : 0;
            return Math.ceil((maxVal || 1) * 1.05);
        }

        const ctx = document.getElementById('icuChart').getContext('2d');
        let chart;

        function drawChart() {
            const datasets = buildDatasets();
            const annotations = buildAnnotations();
            
            // Calculate maxes for both axes separately
            const yDoseMax = showUnits ? computeYmax(datasets, 'y-dose') : 100; // Normalized is max 100
             const yHeparinMax = showUnits ? computeYmax(datasets, 'y-heparin') : 1;
            const yCrrtMax    = showUnits ? computeYmax(datasets, 'y-crrt') : 1;         // hidden, no impact
            const yMetricMax = computeYmax(datasets, 'y-metric');
            const yLowdoseMax = 10; 

            if (chart) {
                chart.data.datasets = datasets;
                chart.options.scales['y-dose'].max = yDoseMax;
                chart.options.scales['y-dose'].title.text = showUnits ? "Dose (Absolute Units)" : "Dose (% of max)";
                chart.options.scales['y-metric'].max = yMetricMax;
                  chart.options.scales['y-dose'].title.text = showUnits ? "Dose (Absolute Units)" : "Dose (% of max)";
               chart.options.scales['y-heparin'].max = yHeparinMax;
                chart.options.scales['y-heparin'].display = showUnits;
                chart.options.scales['y-crrt'].max = yCrrtMax;
                chart.options.scales['y-crrt'].display = showUnits;
                
chart.options.scales['y-lowdose'].max = yLowdoseMax;
chart.options.scales['y-lowdose'].display = showUnits;
                chart.options.plugins.annotation.annotations = annotations;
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
                                time: { unit: 'minute', stepSize: 5, displayFormats: { minute: 'HH:mm' }, tooltipFormat: 'HH:mm' },
                                ticks: { autoSkip: true, maxTicksLimit: 20 }
                            },
                            'y-dose': { // Primary Y-Axis (Dose) - Y1
                                position: 'left',
                                beginAtZero: true,
                                max: yDoseMax,
                                title: { display: true, text: 'Dose (% of max)' }
                            },
                            'y-metric': { // Secondary Y-Axis (Metric) - Y2
                                position: 'right',
                                beginAtZero: false,
                                max: yMetricMax,
                                title: { display: true, text: 'MAP (mmHg)' },
                                grid: { drawOnChartArea: false } // Only grid lines for primary dose axis
                            },
                             'y-heparin': {
                                position: 'left',
                                beginAtZero: true,
                                display: showUnits,      // hidden in % mode
                                grid: { drawOnChartArea: false },
                                title: { display: true, text: 'Heparin (U/h)' },
                                ticks: { color: colors.Heparin }
                            },
                            'y-crrt': {
                                position: 'left',
                                beginAtZero: true,
                                display: showUnits,      // hidden in % mode
                                grid: { drawOnChartArea: false },
                                title: { display: true, text: 'CRRT (mL/kg/h)' },
                                ticks: { color: colors.CRRT }
                            },
                            'y-lowdose': {
                                position: 'left',
                                beginAtZero: true,
                                max: 10,                    // fixed 0–10 range
                                display: showUnits,
                                grid: { drawOnChartArea: false },
                                title: { display: true, text: 'Low-Dose (0–10)' },
                                ticks: { color: colors.Norepi }
                            },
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

          function zoomYAxis(therapy) {
            if (!chart) return;

            // Determine which axis this therapy uses
            const axisID = dedicatedAxis[therapy] || 'y-dose';
            const yAxis = chart.options.scales[axisID];
            if (!yAxis) return;

            // Determine default max for fallback
            const defaultMax = showUnits
                ? computeYmax(chart.data.datasets, axisID)
                : (axisID === 'y-dose' ? 100 : computeYmax(chart.data.datasets, axisID));

            // Use therapy-specific override if available
            const max = window.therapyMax?.[therapy] ?? defaultMax;

            // Adjust axis range
            yAxis.min = 0;
            yAxis.max = max * 1.05; // +5% headroom
            yAxis.ticks.stepSize = Math.max(1, Math.round(max / 5));

            chart.update('active');
        }

        // first draw
        drawChart();

        // toggle buttons
        document.getElementById('btn-normalized').addEventListener('click', () => {
            showUnits = false;
            document.getElementById('btn-normalized').classList.replace('bg-gray-500', 'bg-blue-500');
            document.getElementById('btn-absolute').classList.replace('bg-blue-500', 'bg-gray-500');
            drawChart();
        });

        document.getElementById('btn-absolute').addEventListener('click', () => {
            showUnits = true;
            document.getElementById('btn-absolute').classList.replace('bg-gray-500', 'bg-blue-500');
            document.getElementById('btn-normalized').classList.replace('bg-blue-500', 'bg-gray-500');
            drawChart();
        });
        
        // Initial button state
        document.getElementById('btn-normalized').click();

       // === Line click zoom handler ===
chart.canvas.addEventListener('click', (event) => {
    const points = chart.getElementsAtEventForMode(
        event,
        'nearest',
        { intersect: false },
        false
    );

    if (points.length) {
        const datasetIndex = points[0].datasetIndex;
        const dataset = chart.data.datasets[datasetIndex];
        if (!dataset || !dataset.label) return;

        // Extract therapy name (remove " Dose" suffix)
        const therapy = dataset.label.replace(' Dose', '');
        zoomYAxis(therapy);
    }
});

    });
</script>