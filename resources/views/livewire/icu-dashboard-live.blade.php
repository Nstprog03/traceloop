<div wire:ignore class="relative w-full bg-white rounded-xl shadow overflow-x-auto p-4">
    <div class="min-w-[1200px] h-96">
        <canvas id="icuChart" height="500px"></canvas>
    </div>
</div>
<div class="flex justify-center items-center gap-4 mt-4">
    <button id="btn-up" class="px-3 py-1 bg-gray-200 rounded" style="width: 12%;">Up ↑</button>
</div>
<div class="flex justify-center items-center gap-4 mt-4" style="width: 19%;">
    <button id="btn-prev" class="px-3 py-1 bg-gray-200 rounded">← Prev</button>
    <button id="btn-next" class="px-3 py-1 bg-gray-200 rounded">Next →</button>
    <button id="btn-reset" class="px-3 py-1 bg-gray-100 rounded">Show All</button>
</div>
<div class="flex justify-center items-center gap-4 mt-4">
    <button id="btn-down" class="px-3 py-1 bg-gray-200 rounded" style="width: 12%;">Down ↓</button>
</div>

<div class="flex gap-2 mt-4">
    <button id="btn-normalized" class="px-4 py-1 bg-blue-500 text-white rounded">Normalized Dose (%)</button>
    <button id="btn-absolute" class="px-4 py-1 bg-gray-500 text-white rounded">Absolute Dose</button>
</div>

<div class="flex gap-2 mt-4">
  <button id="btn-sensor-abs"
          class="px-4 py-1 bg-gray-500 text-white rounded">Sensor Absolute</button>
  <button id="btn-sensor-pct"
          class="px-4 py-1 bg-blue-500 text-white rounded">Sensor % Ref</button>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@3"></script>

<script>
       window.therapyMax = JSON.parse(@json($therapyMaxJson));
       window.sensorRanges = @json($ranges ?? []);
       window.pairingMap = @json($combination);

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
        K:            'rgba(255, 165, 0, 0.9)',    // Orange — potassium
        Na:           'rgba(30, 144, 255, 0.9)',   // Dodger blue — sodium
        IL6:          'rgba(255, 0, 255, 0.9)',    // Magenta — cytokine marker
        Pct:          'rgba(255, 69, 0, 0.9)',     // Red-orange — sepsis marker
        Glucose:      'rgba(0, 128, 0, 0.9)',      // Green — metabolic
        pH:           'rgba(148, 0, 211, 0.9)',    // Violet — acid/base
        antiXa:       'rgba(139, 0, 0, 0.9)',      // Dark red — anticoagulation
        SerumLactate: 'rgba(255, 140, 0, 0.9)',    // Deep orange — perfusion
        Creatinine:   'rgba(139, 69, 19, 0.9)',    // Brown — renal
        Platelets:    'rgba(199, 21, 133, 0.9)',   // Pink — hematology
        INR:          'rgba(220, 20, 60, 0.9)',    // Crimson — coagulation
        PaO2_FiO2:    'rgba(0, 191, 255, 0.9)',    // Cyan — oxygenation
        Temp:         'rgba(255, 215, 0, 0.9)',    // Gold — temperature
    };
    // const hiDoseDrugs = ['Heparin'];
    const dedicatedAxis = {
        Heparin: 'y-heparin',
        CRRT: 'y-crrt',
        Norepi: 'y-lowdose',
        ABX: 'y-lowdose',
        KCl: 'y-lowdose',
    };

    const desiredLegendOrder = [
        'Glucose (Sensor)',
        'Insulin Dose',
        'antiXa (Sensor)' ,
        'INR  (Sensor)',
        'Platelets  (Sensor)',
        'Heparin Dose',
        'Protamine Dose',
        'IL6 (Sensor)',
        'Pct (Sensor)',
        'Tocilizumab Dose',
        'ABX Dose',
        'K (Sensor)',
        'KCl Dose',
        'Na (Sensor)',
        'HTS Dose',
        'MAP (Sensor)',
        'SerumLactate (Sensor)',
        'Norepi Dose',
        'Creatinine (Sensor)',
        'CRRT Dose',
        'PaO2_FiO2 (Sensor)',
        'PH (Sensor)',
        'Temp (Sensor)',
        // add the rest as you like
    ];
    document.addEventListener("DOMContentLoaded", () => {
        let pctSeries = @json($chartSeries);
        let triggerMetrics = @json($triggerMetricSeries ?? []); // MAP data
        let conflictMarks = @json($conflictMarks ?? []); // MAP data
        const maxRates = @json($maxRates ?? []);
        const units = @json($units ?? []);
        // let conflictMarks = @json($conflictsJson ?? []);
        let selectedWindowMinutes = 1;
        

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
        let sensorMode = 'pct'; 
        
        function toUnit(drug, pct) {
            const m = maxRates[drug] ?? 1;
            return +(pct / 100 * m).toFixed(3);
        }

        function toPct(name, value) {
            const r = (window.sensorRanges && window.sensorRanges[name]) ? window.sensorRanges[name] : null;
            if (!r || typeof r.lo !== 'number' || typeof r.hi !== 'number') return value;
            const span = Math.max(1e-6, r.hi - r.lo);
            return ((value - r.lo) / span) * 100;
        }

        function rankLegend(text) {
            // normalize " Insulin Dose " -> "Insulin Dose"
            const t = String(text).trim();
            const i = desiredLegendOrder.indexOf(t);
            return i === -1 ? Number.MAX_SAFE_INTEGER : i;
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
                    yAxisID: 'y-dose',
                    stepped: false,
                    isSensor: false, 
                    borderWidth: 2,
                    borderDash: [6, 6],
                    tension: 0.3,
                    fill: false,
                    borderColor: colors[drug] || 'rgba(0,0,0,0.3)',
                    segment: {
                        // Removed complex segment coloring to simplify for the single chart
                    },
                    pointRadius: 0
                };
            }).filter(Boolean);

            // 2) Sensor datasets (right axis)
            for (const [metricName, dataPoints] of Object.entries(triggerMetrics)) {
                if (!dataPoints.length) continue;

                const mapped = dataPoints.map(p => {
                    const native = Number(p.y);
                    // prefer DB percentage when available, else fallback to JS calc
                    const pctVal = (typeof p.pct === 'number') ? p.pct : toPct(metricName, native);
                    const y = (sensorMode === 'pct') ? pctVal : native;
                    return { x: p.x, y, nativeVal: native, pctVal }; // carry both for tooltips
                });

                datasets.push({
                    label: `${metricName} (Sensor)`,
                    data: mapped,
                    yAxisID: 'y-metric',
                    isSensor: true,
                    borderColor: colors[metricName] || 'rgba(0,0,0,0.3)',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    pointRadius: 1,
                    fill: false,
                    tension: 0.2,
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
                    label: {
                        content: sensorMode === 'pct'
                          ? `MAP Target ${mapRange.target} (${Math.round(toPct('MAP', mapRange.target))}%)`
                          : `MAP Target ${mapRange.target}`,
                        enabled: true, position: 'start'
                    }
                };
            }

            for (const c of (conflictMarks || [])) {
                const key = `conflict_${c.id}`;
                annotations[key] = {
                    type: 'line',
                    xMin: c.x,
                    xMax: c.x,
                    xScaleID: 'x',

                    // span the plotting area so "end" is the true top
                    yScaleID: 'y-dose',
                    yMin: ctx => ctx.chart.scales['y-dose'].min,
                    yMax: ctx => ctx.chart.scales['y-dose'].max,

                    borderColor: 'transparent',
                    borderWidth: 0,
                    drawTime: 'afterDatasetsDraw',
                    z: 100,

                    // ⬆ vertical label placed INSIDE the top edge (so it's hit-testable)
                    label: {
                    display: true,
                    content: c.kind || '⚠',
                    rotation: 0,
                    position: 'end',     // (x, yMax)
                    xAdjust: 0,        // nudge left of the line
                    yAdjust: 8,          // ← POSITIVE = move down into the chart area
                    backgroundColor: 'black',
                    color: '#fff',
                    font: { size: 10, weight: 'bold' },
                    padding: 6,          // bigger click target
                    clip: false
                    },

                    // hover & click
                    onEnter: ({chart}) => { chart.canvas.style.cursor = 'pointer'; },
                    onLeave: ({chart}) => { chart.canvas.style.cursor = 'default'; },
                    onClick: async ({event}) => {
                    // prevent your canvas click handler from also firing
                    event.native?.stopPropagation?.();
                    event.native?.stopImmediatePropagation?.();

                    try {
                        const res = await fetch(`/conflict/${c.id}`, { headers: { 'Accept': 'application/json' }});
                        const data = await res.json();
                        openConflictModal(data);
                    } catch (e) {
                        console.error(e);
                    }
                    }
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
            const conflictDs = buildConflictDataset(showUnits ? yDoseMax : 100);
            if (conflictDs) datasets.push(conflictDs);
            // Calculate maxes for both axes separately
            const yDoseMax = showUnits ? computeYmax(datasets, 'y-dose') : 100; // Normalized is max 100
             const yHeparinMax = showUnits ? computeYmax(datasets, 'y-heparin') : 1;
            const yCrrtMax    = showUnits ? computeYmax(datasets, 'y-crrt') : 1;         // hidden, no impact
            const yMetricMax = computeYmax(datasets, 'y-metric');
            const yLowdoseMax = 10; 

            if (chart) {
                // console.log(datasets);
                chart.data.datasets = datasets;
                chart.options.scales['y-dose'].max = yDoseMax;
                chart.options.scales['y-dose'].title.text = showUnits ? "Dose (Absolute Units)" : "Dose (% of max)";
                chart.options.scales['y-dose'].title.text = showUnits ? "Dose (Absolute Units)" : "Dose (% of max)";
                chart.options.scales['y-metric'].beginAtZero = (sensorMode === 'pct');
                chart.options.scales['y-metric'].max = yMetricMax;
                chart.options.scales['y-metric'].title.text =
                    sensorMode === 'pct' ? "Sensor (% of reference)" : "Sensor (native units)";
                chart.options.plugins.annotation.annotations = annotations;
                applyRunningWindow(chart, selectedWindowMinutes);
            } else {
                chart = new Chart(ctx, {
                    type: 'line',
                    data: { datasets },
                    options: {
                        responsive: true,
                        events: ['mousemove','mouseout','click','touchstart','touchmove'],
                        maintainAspectRatio: false,
                        animation: false,
                        parsing: { xAxisKey: 'x', yAxisKey: 'y' },
                        spanGaps: true,
                        scales: {
                            x: {
                            type: 'time',
                            bounds: 'data',         // ← IMPORTANT: clamp to data, not “nice” ticks
                            offset: false,          // ← no extra padding
                            ticks: { source: 'auto', autoSkip: true, maxTicksLimit: 20 },
                            time:  {
                                unit: 'second',                // ← seconds on the axis
                                stepSize: 5,                   // tick every 5 seconds
                                displayFormats: {
                                    second: 'HH:mm:ss'          // tick label format
                                },
                                tooltipFormat: 'HH:mm:ss'      // tooltip format
                                }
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
                        },
                        onHover: (evt, activeEls, chart) => {
                            const hoveringConflict = activeEls?.some(el =>
                                chart.data.datasets[el.datasetIndex]?.isConflict
                            );
                            evt.native?.target && (evt.native.target.style.cursor = hoveringConflict ? 'pointer' : 'default');
                        },
                        plugins: {
                            legend: { 
                                position: 'bottom',
                                labels: {
                                    sort: (a, b) => rankLegend(a.text) - rankLegend(b.text),

                                    // 2) Make markers squarish (see next section for two options)
                                    // Option A: classic colored squares
                                    boxWidth: 14,
                                    boxHeight: 14,
                                     generateLabels: function(chart) {
                                        const labels = Chart.defaults.plugins.legend.labels.generateLabels(chart);
                                        return labels.map(label => {
                                            const ds = chart.data.datasets[label.datasetIndex];
                                            if (ds.borderDash && ds.borderDash.length) {
                                                label.lineDash = ds.borderDash; // shows dotted legend line
                                            }
                                            return label;
                                        });
                                    }

                                    // Option B (alternative): use point styles (requires dataset.pointStyle)
                                    // usePointStyle: true,              // uncomment if using Option B
                                    // pointStyleWidth: 14,              // Chart.js v4 uses 'pointStyleWidth'
                                    // padding: 12,
                                }, 
                            },
                            tooltip: {
                                intersect: false,
                                mode: 'nearest',
                                callbacks: {
                                    title: (items) => {
                                    // show timestamp for conflicts (and normal datasets too)
                                        if (!items.length) return '';
                                        const it = items[0];
                                        const d = new Date(it.parsed.x);
                                        return d.toLocaleTimeString();
                                    },
                                    label: (ctx) => {
                                        const ds = ctx.dataset;
                                         if (ds.isConflict) {
                                            const raw = ctx.raw || {};
                                            return `Conflict: ${raw.kind}\n(click for details)`;
                                        }

                                        if (ds.isSensor) {
                                        const raw = ctx.raw?.nativeVal ?? ctx.parsed.y;
                                        const pct = ctx.raw?.pctVal;
                                        if (sensorMode === 'pct') {
                                            return (typeof pct === 'number')
                                            ? `${ds.label}: ${raw.toFixed(2)} (${pct.toFixed(1)}%)`
                                            : `${ds.label}: ${raw.toFixed(2)} (${ctx.parsed.y.toFixed(1)}%)`;
                                        }
                                        return `${ds.label}: ${raw.toFixed(2)}`;
                                        }
                                        // doses
                                        return showUnits
                                        ? `${ds.label}: ${ctx.parsed.y.toFixed(3)}`
                                        : `${ds.label}: ${ctx.parsed.y.toFixed(1)}%`;
                                    }
                                }
                            },
                            annotation: { annotations }
                        },
                        elements: {
                            line: { tension: 0 },
                            point: { radius: 0 }
                        }
                    }
                });
                applyRunningWindow(chart, selectedWindowMinutes);
            }
        }

        function buildConflictDataset(yTop) {
            if (!conflictMarks || !conflictMarks.length) return null;

            return {
                label: 'Conflicts',
                type: 'scatter',
                yAxisID: 'y-dose',
                data: conflictMarks.map(c => ({
                x: c.x,
                y: yTop,         // keep it at the top edge
                id: c.id,
                kind: c.kind || '⚠'
                })),
                // invisible but interactive
                pointRadius: 0,
                pointHoverRadius: 10,
                hitRadius: 10,
                showLine: false,
                backgroundColor: 'rgba(0,0,0,0)',
                borderColor: 'rgba(0,0,0,0)',
                isConflict: true
            };
        }


         const tfButtons = {
        1:  document.getElementById('btn-1'),
        30:  document.getElementById('btn-30'),
        60:  document.getElementById('btn-60'),
        360: document.getElementById('btn-360'),
        };

        function setActiveTfButton(active) {
        [1,30, 60, 360].forEach(mins => {
            tfButtons[mins]?.classList.toggle('bg-blue-500', mins === active);
            tfButtons[mins]?.classList.toggle('bg-gray-500', mins !== active);
        });
        }

        // function changeWindow(minutes) {
        //     selectedWindowMinutes = minutes;      // chart clamp
        //     setActiveTfButton(minutes);
        //     drawChart();                           // re-clamp immediately
        //     // Tell Livewire to fetch a larger/smaller server window
        //     Livewire.emit('setWindowMinutes', minutes);
        // }
        function changeWindow(minutes) {
            selectedWindowMinutes = minutes;
            setActiveTfButton(minutes);
            drawChart();
            // call the public method
            Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id'))
                    .call('setWindowMinutes', minutes);
        }

        tfButtons[1]?.addEventListener('click', () => changeWindow(1));
        tfButtons[30]?.addEventListener('click', () => changeWindow(30));
        tfButtons[60]?.addEventListener('click', () => changeWindow(60));
        tfButtons[360]?.addEventListener('click', () => changeWindow(360));

        // Initial state for timeframe buttons
        setActiveTfButton(selectedWindowMinutes);

         function zoomYAxis(therapyKey) {
            if (!chart) return;

            const axisID = 'y-dose';
            const yAxis  = chart.options.scales[axisID];
            if (!yAxis)  return;

            // ② compute max value in that series
            // const seriesMax = Math.max(...ds.data);
            const defaultMax = showUnits
                ? computeYmax(chart.data.datasets, axisID)
                : (axisID === 'y-dose' ? 100 : computeYmax(chart.data.datasets, axisID));

            const max = window.therapyMax?.[therapyKey] ?? defaultMax;
            // const max = seriesMax || 1;                // avoid 0-division

            // ③ adjust axis
            yAxis.min            = 0;
            yAxis.max            = max * 1.10;         // 10 % head-room
            yAxis.ticks.stepSize = niceStep(max);      // helper below

             chart.data.datasets.forEach(ds => {
                //  console.log('Highlight dataset', ds);
                if (normalise(ds.label) === therapyKey) {
                    ds.borderWidth = 10;                // highlight this line
                } else {
                    ds.borderWidth = 1;                 // reset others
                }
            });

            chart.update('active');
        }

        function applyRunningWindow(chart, windowMinutes = 1) {
            if (!chart || !chart.data?.datasets?.length) return;

            const windowMs = windowMinutes * 60 * 1000;
            const times = [];

            // collect ALL timestamps
            for (const ds of chart.data.datasets) {
                if (!ds || !Array.isArray(ds.data)) continue;
                for (const p of ds.data) {
                const t = typeof p?.x === 'number' ? p.x : Date.parse(p?.x);
                if (Number.isFinite(t)) times.push(t);
                }
            }
            if (!times.length) return;

            const lastX = Math.max(...times);
            const minX  = lastX - windowMs;

            // ✅ Trim both sides: keep only [minX, lastX]
            chart.data.datasets.forEach(ds => {
                ds.data = ds.data.filter(p => {
                const t = typeof p?.x === 'number' ? p.x : Date.parse(p?.x);
                return Number.isFinite(t) && t >= minX && t <= lastX;
                });
            });

            // ✅ Hard clamp with numbers (ms), not Date objects
            chart.options.scales.x.min = minX;
            chart.options.scales.x.max = lastX;
            chart.options.scales.x.suggestedMin = undefined;
            chart.options.scales.x.suggestedMax = undefined;

            // ✅ Make ticks play nice with a short window
            const timeCfg = chart.options.scales.x.time || (chart.options.scales.x.time = {});
            timeCfg.unit = 'minute';
            timeCfg.stepSize = windowMinutes >= 5 ? 5 : 1; // 1-min ticks for 1-min window

            chart.update('none');
        }


        // simple “nice” tick distance (≈5 grid lines)
        function niceStep(max) {
        const raw = max / 5;
        const exp = Math.pow(10, Math.floor(Math.log10(raw)));
        return Math.ceil(raw / exp) * exp;
        }

        // first draw
        drawChart();

        function normalise(label) {
        // “Insulin Dose” → “Insulin”
            return label.replace(/\s*dose$/i, '').trim();
        }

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

          document.getElementById('btn-sensor-pct').addEventListener('click', () => {
            sensorMode = 'pct';
            document.getElementById('btn-sensor-pct').classList.replace('bg-gray-500', 'bg-blue-500');
            document.getElementById('btn-sensor-abs').classList.replace('bg-blue-500', 'bg-gray-500');
            drawChart();
        });
        document.getElementById('btn-sensor-abs').addEventListener('click', () => {
            sensorMode = 'abs';
            document.getElementById('btn-sensor-abs').classList.replace('bg-gray-500', 'bg-blue-500');
            document.getElementById('btn-sensor-pct').classList.replace('bg-blue-500', 'bg-gray-500');
            drawChart();
        });

        
        // Initial button state
        document.getElementById('btn-normalized').click();
        document.getElementById('btn-sensor-pct').click(); // sensors as % of ref

       // === Line click zoom handler ===
        // chart.canvas.addEventListener('click', (event) => {
        //     const points = chart.getElementsAtEventForMode(
        //         event,
        //         'nearest',
        //         { intersect: false },
        //         false
        //     );

        //     if (points.length) {
        //         const datasetIndex = points[0].datasetIndex;
        //         const dataset = chart.data.datasets[datasetIndex];
        //         if (!dataset || !dataset.label) return;

        //         // Extract therapy name (remove " Dose" suffix)
        //         // const therapy = dataset.label.replace(' Dose', '');
        //         const therapyKey = normalise(dataset.label);
        //         // console.log('Clicked on therapy:', therapyKey);
        //         zoomYAxis(therapyKey);
        //     }
        // });

        chart.canvas.addEventListener('click', async (event) => {
  // 1) Did we click a conflict point?
            const hits = chart.getElementsAtEventForMode(
                event,
                'nearest',
                { intersect: true },  // require clicking on the icon/point
                true
            );

            if (hits.length) {
                const el = hits[0];
                const ds = chart.data.datasets[el.datasetIndex];

                if (ds?.isConflict) {
                const pt = ds.data[el.index];
                try {
                    const res = await fetch(`/conflict/${pt.id}`, { headers: { 'Accept': 'application/json' }});
                    const data = await res.json();
                    openConflictModal(data);
                } catch (e) {
                    console.error(e);
                }
                return; // stop; don't trigger line-zoom code
                }
            }

            // 2) Otherwise, keep your existing "zoomYAxis" behavior
            const points = chart.getElementsAtEventForMode(event, 'nearest', { intersect: false }, false);
            if (points.length) {
                const datasetIndex = points[0].datasetIndex;
                const dataset = chart.data.datasets[datasetIndex];
                if (!dataset || !dataset.label) return;
                const therapyKey = normalise(dataset.label);
                zoomYAxis(therapyKey);
            }
        });
        // === Live update interval (every 500 ms) ===
        // if (!window.__icuLiveInterval) {
        //     window.__icuLiveInterval = setInterval(() => {
        //         Livewire.emit('refreshChart');
        //     }, 1000); // adjust interval if needed
        // }

        let __pollTimer;
        function schedulePoll() {
            clearTimeout(__pollTimer);
            const ms = (selectedWindowMinutes <= 1) ? 2000 : 5000;
            __pollTimer = setTimeout(() => {
                Livewire.emit('refreshChart'); // server returns fresh data window
                schedulePoll();
            }, ms);
        }
        schedulePoll();

        // === Listen for Livewire re-render ===
        // document.addEventListener("livewire:load", () => {
        //     Livewire.hook('message.processed', (message, component) => {
        //         // When Livewire refreshes data, re-draw chart with new series
        //         if (component.fingerprint.name === 'icu-dashboard-live') {
        //             drawChart();
        //         }
        //     });
        // });

        window.addEventListener('icu-data', (e) => {
            pctSeries = e.detail.chartSeries || {};
            triggerMetrics = e.detail.triggerMetricSeries || {};
            conflictMarks  = e.detail.conflicts || [];
            console.log('Received ICU data update', e.detail.conflicts);

            // redraw with the latest series
            drawChart();
        });

        let keys = Object.keys(window.pairingMap);
        let currentIndex = -1; // -1 = show all

        function showPair(index, full = false) {
            const label = keys[index];
            const sensors = full ? window.pairingMap[label] : [window.pairingMap[label][0]];
            // console.log('sensors', window.pairingMap);
            const show = new Set([label, ...sensors]);

            chart.data.datasets.forEach(ds => {
                // console.log('Dataset', ds.label, show);
                ds.hidden = !show.has(ds.label);
            });
            chart.update('none');
        }

        function showAll() {
            chart.data.datasets.forEach(ds => ds.hidden = false);
            chart.update('none');
            currentIndex = -1;
        }

        // ── Buttons ───────────────────────────────────────────────
        document.getElementById('btn-next').onclick = () => {
            currentIndex = (currentIndex + 1) % keys.length;
            showPair(currentIndex, false); // tier-1
        };

        document.getElementById('btn-prev').onclick = () => {
            currentIndex = (currentIndex - 1 + keys.length) % keys.length;
            showPair(currentIndex, false);
        };

        document.getElementById('btn-up').onclick = () => {
            currentIndex = (currentIndex + 1) % keys.length;
            showPair(currentIndex, true); // tier-1
        };

        document.getElementById('btn-down').onclick = () => {
            currentIndex = (currentIndex - 1 + keys.length) % keys.length;
            showPair(currentIndex, true);
        };

        document.getElementById('btn-reset').onclick = showAll;

        // ── Optional: keyboard arrows ─────────────────────────────
        // document.addEventListener('keydown', e => {
        //     if (e.key === 'ArrowRight') document.getElementById('btn-next').click();
        //     if (e.key === 'ArrowLeft')  document.getElementById('btn-prev').click();
        //     if (e.key === 'ArrowUp') document.getElementById('btn-Up').click();
        //     if (e.key === 'ArrowDown')  document.getElementById('btn-Down').click();
        // });

        document.addEventListener('keydown', e => {
            console.log('Keydown', e.key, e.ctrlKey);
            if (e.key === 'ArrowRight') document.getElementById('btn-next').click();
            if (e.key === 'ArrowLeft')  document.getElementById('btn-prev').click();
            if (e.key.toLowerCase() === 'n') document.getElementById('btn-up').click();
            if (e.key.toLowerCase() === 'm') document.getElementById('btn-down').click();
        });


    });
</script>