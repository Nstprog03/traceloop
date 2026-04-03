<!-- libs -->
<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@2.2.2/dist/chartjs-plugin-annotation.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-matrix@3.0.0/dist/chartjs-chart-matrix.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
<div class="flex space-x-2 mb-4">
    @foreach ([10 => '10 min', 30 => '30 min', 60 => '1 hr', 120 => '2 hr'] as $min => $label)
        <button onclick="loadChart({{ $min }})" data-min="{{ $min }}"
                class="px-3 py-1 time-label {{ $min }}-time border rounded bg-gray-200">
            {{ $label }}
        </button>
    @endforeach
</div>
<!-- main chart canvas -->
<div class="w-full overflow-x-auto">
    <div style="min-width:1200px">
        <canvas id="s3Chart" height="350"></canvas>
    </div>
</div>

<!-- extra canvas for heat-map -->
<div style="min-width:1400px"><canvas id="doseMap" height="140"></canvas></div>

<div class="flex justify-between mb-4">
    <button onclick="loadChart(null, 'previous')" class="px-3 py-1 border rounded">← Previous</button>
    <button onclick="loadChart(null, 'next')" class="px-3 py-1 border rounded">Next →</button>
</div>

<script>
let mainChart = null, mapChart = null;

/* --- helper to render 21×N matrix -------------------------------- */
// function renderDoseHeatMap(lanes, minX, maxX) {
//     if (mapChart) mapChart.destroy();
//     const ctx = document.getElementById('doseMap').getContext('2d');
//     const bucket = 5000; // 5-s columns
//     const ids = Object.keys(lanes).map(Number).sort((a,b) => a-b);
//     const data = [];
    
//     ids.forEach((lane, row) => { 
//         (lanes[lane] || []).forEach(pt => {
//             const col = Math.floor((pt.x - minX)/bucket);
//             data.push({x: col, y: row, v: pt.y});
//         });
//     });
    
//     const maxDose = 60;
//     const color = v => {
//         const t = Math.min(v/maxDose, 1);
//         return `rgba(${255*(1-t)|0},${150*t|0},0,${t<.05?0:0.9})`;
//     };
    
//     // Calculate dimensions before chart creation
//     const timeRange = maxX - minX;
//     const columnCount = Math.ceil(timeRange / bucket);
//     const rowCount = ids.length;
//     try {
    
//         mapChart = new Chart(ctx, {
//             type: 'matrix',
//             data: {
//                 datasets: [{
//                     data, 
//                     borderWidth: 0,
//                     // Use fixed dimensions instead of dynamic calculation
//                     width: ({chart}) => (chart.width / columnCount) - 1,
//                     height: ({chart}) => (chart.height / rowCount) - 1,
//                     backgroundColor: c => color(c.dataset.data[c.dataIndex].v)
//                 }]
//             },
//             options: {
//                 animation: false,
//                 plugins: { legend: { display: false } },
//                 scales: {
//                     x: { 
//                         display: false,
//                         // Add these to ensure proper scaling
//                         min: 0,
//                         max: columnCount - 1
//                     },
//                     y: {
//                         type: 'category',
//                         labels: ids.map(n => 'L'+n),
//                         offset: true,
//                         grid: { drawOnChartArea: false },
//                         // Add these to ensure proper scaling
//                         min: 0,
//                         max: rowCount - 1
//                     }
//                 }
//             }
//         });
//     } catch (e) {
//         console.error("Failed to create matrix chart:", e);
//     }
// }

// function renderDoseHeatMap(lanes, minX, maxX) {
//     if (mapChart) mapChart.destroy();
//     const ctx = document.getElementById('doseMap').getContext('2d');
//     const bucket = 5000; // 5-s columns
//     const ids = Object.keys(lanes).map(Number).sort((a,b) => a-b);
//     const data = [];
    
//     // Collect all values to determine color scaling
//     const allValues = [];
//     console.log("Lanes data:", lanes);
//     ids.forEach((lane, row) => { 
//         (lanes[lane] || []).forEach(pt => {
//             const col = Math.floor((pt.x - minX)/bucket);
//             data.push({x: col, y: row, v: pt.y});
//             allValues.push(pt.y);
//         });
//     });
    
//     const maxDose = Math.max(...allValues, 60); // Use actual max or 60 as fallback
//     const minDose = Math.min(...allValues, 0);
    
//     const color = v => {
//         // Normalize value between minDose and maxDose
//         const t = (v - minDose) / (maxDose - minDose);
//         const alpha = t < 0.05 ? 0 : 0.9; // Make very small values transparent
//         return `rgba(${255*(1-t)|0},${150*t|0},0,${alpha})`;
//     };
    
//     const timeRange = maxX - minX;
//     const columnCount = Math.max(1, Math.ceil(timeRange / bucket)); // Ensure at least 1 column
//     const rowCount = Math.max(1, ids.length); // Ensure at least 1 row
    
//     try {
//         mapChart = new Chart(ctx, {
//             type: 'matrix',
//             data: {
//                 datasets: [{
//                     data, 
//                     borderWidth: 0,
//                     width: ({chart}) => (chart.width / columnCount) - 1,
//                     height: ({chart}) => (chart.height / rowCount) - 1,
//                     backgroundColor: ctx => {
//                         const value = ctx.dataset.data[ctx.dataIndex].v;
//                         return color(value);
//                     }
//                 }]
//             },
//             options: {
//                 animation: false,
//                 plugins: { 
//                     legend: { display: false },
//                     tooltip: {
//                         callbacks: {
//                             label: ctx => {
//                                 const v = ctx.raw.v;
//                                 const lane = ids[ctx.raw.y];
//                                 return `Lane ${lane}: ${v.toFixed(2)} mL`;
//                             }
//                         }
//                     }
//                 },
//                 scales: {
//                     x: { 
//                         display: false,
//                         min: 0,
//                         max: columnCount - 1
//                     },
//                     y: {
//                         type: 'category',
//                         labels: ids.map(n => 'L'+n),
//                         offset: true,
//                         grid: { drawOnChartArea: false },
//                         min: 0,
//                         max: rowCount - 1
//                     }
//                 }
//             }
//         });
//     } catch (e) {
//         console.error("Failed to create matrix chart:", e);
//     }
// }

function renderDoseHeatMap(lanes, minX, maxX) {
    if (mapChart) mapChart.destroy();
    const ctx = document.getElementById('doseMap').getContext('2d');
    const bucket = 5000; // 5-s columns
    
    // Create ordered list of all lanes (L1-L21)
    const allLanes = Array.from({length: 21}, (_, i) => i + 1);
    const data = [];
    
    // Collect all values for proper color scaling
    const allValues = [];
    
    allLanes.forEach((lane, rowIndex) => {
        const laneData = lanes[lane] || [];
        laneData.forEach(pt => {
            const col = Math.floor((pt.x - minX)/bucket);
            data.push({
                x: col, 
                y: rowIndex, // Use consistent row indexing
                v: pt.y
            });
            allValues.push(pt.y);
        });
    });
    
    // Dynamic max dose calculation with minimum floor
    const maxDose = Math.max(10, ...allValues); // Minimum of 10 for visibility
    const minDose = Math.min(...allValues);
    
    const color = v => {
        const normalized = (v - minDose) / (maxDose - minDose);
        // Make small values more visible by boosting their color
        const boosted = Math.min(normalized * 3, 1); // 3x boost for low values
        return `rgba(${255*(1-boosted)|0},${150*boosted|0},0,0.9)`;
    };
    
    const timeRange = maxX - minX;
    const columnCount = Math.max(1, Math.ceil(timeRange / bucket));
    
    try {
        mapChart = new Chart(ctx, {
            type: 'matrix',
            data: {
                datasets: [{
                    data, 
                    borderWidth: 1, // Add subtle border
                    borderColor: 'rgba(0,0,0,0.1)',
                    width: ({chart}) => (chart.width / columnCount) - 1,
                    height: ({chart}) => (chart.height / 21) - 1, // Fixed 21 rows
                    backgroundColor: ctx => {
                        const value = ctx.dataset.data[ctx.dataIndex].v;
                        return color(value);
                    }
                }]
            },
            options: {
                animation: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => {
                                const v = ctx.raw.v;
                                const laneNum = ctx.raw.y + 1; // Convert back to lane number
                                return `L${laneNum}: ${v.toFixed(2)} mL`;
                            }
                        }
                    }
                },
                scales: {
                    x: { 
                        display: false,
                        min: 0,
                        max: columnCount - 1
                    },
                    y: {
                        type: 'category',
                        labels: allLanes.map(n => 'L'+n), // Explicit L1-L21 labels
                        offset: true,
                        grid: { drawOnChartArea: false },
                        min: 0,
                        max: 20 // 0-based index for 21 lanes
                    }
                }
            }
        });
    } catch (e) {
        console.error("Matrix chart error:", e);
        // Fallback visualization for debugging
        console.log("Heatmap data:", {lanes, data, minX, maxX, allValues});
    }
}

/* --- CV colour callback ------------------------------------------ */
function cvColour(ctx) {
    const lo = ctx.p0.parsed.y, 
          hi = ctx.p1.parsed.y;
    if (lo >= 2.5 && hi <= 3) return '#4caf50';
    if (lo > 3.5 || hi > 3.5) return '#e53935';
    return '#ff5722';
}

/* --- main render ------------------------------------------------- */
function renderChart(payload) {
    /* strip any residual lane bars */
     if (!payload || !Array.isArray(payload.datasets)) {
        console.error('Invalid payload structure:', payload);
        return;
    }

    // Original processing
    payload.datasets = payload.datasets.filter(ds => ds.stack !== 'laneDose');
    const ts = payload.datasets.flatMap(d => d.data).map(p => +new Date(p.x));
    const minX = Math.min(...ts), 
          maxX = Math.max(...ts);

    if (payload.meta?.lanes) renderDoseHeatMap(payload.meta.lanes, minX, maxX);

    const cvDs = payload.datasets.find(d => d.label === 'Mixing CV (fold)');
    if (cvDs) {
        cvDs.segment = { borderColor: cvColour };
        cvDs.borderWidth = 2;
    }

    if (mainChart) mainChart.destroy();
    const ctx = document.getElementById('s3Chart').getContext('2d');
    mainChart=new Chart(ctx,{type:'line',data:{datasets:payload.datasets},
    options:{parsing:false,responsive:true,maintainAspectRatio:false,
      interaction:{mode:'nearest',intersect:false},
      scales:{
        x:{type:'time',min:minX,max:maxX,time:{unit:'minute'}},
        yMain:{position:'left',title:{display:true,text:'Sensors (mV/EU)'}},
        yDose:{position:'right',title:{display:true,text:'Dose per lane (mL)'},
               min:0,suggestedMax:60,grid:{drawOnChartArea:false}},
        yAggDose:{position:'right',offset:true,title:{display:true,text:'Aggregate dose (L)'},
                  min:0,suggestedMax:3,grid:{drawOnChartArea:false}},
        yCV:{position:'right',offset:true,title:{display:true,text:'Mixing CV (fold)'},
             min:0,suggestedMax:4,grid:{drawOnChartArea:false}},
        yHold:{position:'right',offset:true,title:{display:true,text:'Hold-time (min)'},
               min:0,suggestedMax:40,grid:{drawOnChartArea:false}}
      },
      plugins:{legend:{position:'top',labels:{boxWidth:12,usePointStyle:true}},
        title:{display:true,text:'S3 Virus-Inactivation — Sensors + Heat-map Doses'}}
    }});

    loaderShow(1)
}

/* --- fetch helper ------------------------------------------------ */
function loadChart(tf = null, nav = null) {
    const url = `/admin/s3-chart-data?timeframe=${tf || 10}${nav ? `&nav=${nav}` : ''}`;
    loaderShow(2)
    fetch(url)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(payload => {
            // Handle potential Laravel wrapping
            const data = payload.data || payload;
            
            // Debug the received structure
            console.log('API Response:', data);
            
            // Handle nested datasets if they exist
            const finalData = data.datasets?.datasets ? {
                datasets: data.datasets.datasets,
                meta: data.datasets.meta
            } : data;
            
            if (!finalData || !Array.isArray(finalData.datasets)) {
                throw new Error(`Invalid payload: Expected {datasets: Array}, got ${JSON.stringify(finalData)}`);
            }
            
            renderChart(finalData);
        })
        .catch(error => {
            console.error('Failed to load chart:', error);
            alert('Error loading chart data. See console for details.');
        });
}

document.addEventListener('DOMContentLoaded', () => loadChart(10));
</script>