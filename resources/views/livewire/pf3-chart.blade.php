<div class="flex space-x-2 mb-4">
    <?php $id = request()->route('id'); ?>
    @foreach ([30 => '30 min', 60 => '1 hr', 360 => '6 hr', 1440 => '24 hr'] as $min => $label)
        <button onclick="loadChart({{ $min }})" data-min="{{ $min }}"
                class="px-3 py-1 time-label {{ $min }}-time border rounded bg-gray-200">
                <!-- class="px-3 py-1 time-label {{ $min }}-time border rounded {{ $timeframe === $min ? 'bg-blue-600 text-white' : 'bg-gray-200' }}"> -->
            {{ $label }}
        </button>
    @endforeach
</div>
<div class="w-full overflow-x-auto">
    <div style="min-width:1200px">
        <canvas id="pf3Chart" height="450"></canvas>
    </div>
</div>
<div class="flex justify-between mb-4">
    <button onclick="loadChart(null, 'previous')" class="px-3 py-1 border rounded">← Previous</button>
    <button onclick="loadChart(null, 'next')" class="px-3 py-1 border rounded">Next →</button>
</div>
<div class="bg-white p-4 rounded-lg shadow mt-6">
    <h3 class="text-lg font-semibold mb-4">All Sensor Logs</h3>
    <div class="overflow-x-auto">
        <div style="max-height: 400px; overflow-y: auto;">
            <table id="sensor-log-table" class="min-w-full text-sm divide-y divide-gray-200">
                <thead class="bg-gray-50 sticky left-0 z-10">
                    <tr id="sensor-log-head">
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Sensor</th>
                        <!-- Time headers injected by JS -->
                    </tr>
                </thead>
                <tbody id="sensor-log-body" class="bg-white divide-y divide-gray-200">
                    <tr><td colspan="99" class="px-4 py-2 text-center text-gray-400">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>




<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
<script>
    let chartInstance = null;

    function renderChart(payload) {
        console.log(payload);
        // const ts = payload.datasets.flatMap(d => d.data).map(pt => new Date(pt.x).getTime());
        // const minX = Math.min(...ts), maxX = Math.max(...ts);
        // const doseYs = payload.datasets.find(d => d.label === 'Dosage (mL)')?.data.map(pt => pt.y) || [];
        const ts = payload.datasets.flatMap(d => d.data)
            .map(pt => new Date(pt.x).getTime())
            .filter(t => !isNaN(t));
       let minX = Infinity, maxX = -Infinity;
        for (const t of ts) {
            if (t < minX) minX = t;
            if (t > maxX) maxX = t;
        }

        let doseYs = [];
        const dosageDataset = payload.datasets.find(d => d.label === 'Dosage (mL)');
        if (dosageDataset && Array.isArray(dosageDataset.data)) {
            doseYs = dosageDataset.data.map(pt => typeof pt.y === 'number' ? pt.y : 0);
        }

        // const suggestedMaxDose = doseYs.length > 0 ? Math.max(...doseYs) * 1.2 : 10; // default to 10 if empty

        const suggestedMaxDose = doseYs.length > 0
    ? doseYs.reduce((max, val) => Math.max(max, val), -Infinity) * 1.2
    : 10;
    const allDatasets = payload.datasets;
            // const allDatasets = payload.datasets;
        // const dosageDataset = allDatasets.find(d => d.label === 'Dosage (mL)');
        const sensorDatasets = allDatasets.filter(d => d.label !== 'Dosage (M)' && d.label !== 'Dosage (mL)');

        // Get DOM elements
        const tableHead = document.getElementById('sensor-log-head');
        const tableBody = document.getElementById('sensor-log-body');

        // 1. Collect all unique timestamps
        const timestampSet = new Set();
        [...sensorDatasets, dosageDataset].forEach(ds => {
            ds?.data.forEach(pt => timestampSet.add(pt.x));
        });
        const sortedTimestamps = Array.from(timestampSet).sort((a, b) => a - b);

        // 2. Pre-index all series data by timestamp for fast lookup
        const timeToValueMap = (ds) => {
            const map = {};
            ds?.data.forEach(pt => { map[pt.x] = pt.y; });
            return map;
        };

        const allSeries = [...sensorDatasets];
        if (dosageDataset) allSeries.push(dosageDataset);

        const valueMaps = allSeries.map(ds => timeToValueMap(ds));

        // 3. Build the header row
        const timeLabels = sortedTimestamps.map(ts =>
            new Date(ts).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' })
        );

        tableHead.innerHTML = `<th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Metric</th>` +
            timeLabels.map(time => `<th class="px-4 py-2 text-left text-xs font-medium text-gray-500 rotate-header uppercase">${time}</th>`).join('');

        // 4. Build table body
        tableBody.innerHTML = allSeries.map((ds, i) => {
            const values = sortedTimestamps.map(ts =>
                `<td class="px-4 py-2 text-gray-700">${valueMaps[i][ts] ?? ''}</td>`
            ).join('');
            return `<tr>
                <td class="px-4 py-2 font-medium text-gray-700">${ds.label.replace(/_/g, ' ')}</td>
                ${values}
            </tr>`;
        }).join('');


        if (chartInstance) chartInstance.destroy();

        const ctx = document.getElementById('pf3Chart').getContext('2d');
        chartInstance = new Chart(ctx, {
            type: 'line',
            data: { datasets: payload.datasets },
            options: {
                parsing: false,
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'nearest', intersect: false },
                scales: {
                   x: {
                    type: 'time',
                    min: minX,
                    max: maxX,
                    display: true,
                    time: {
                        unit: 'minute',
                        tooltipFormat: 'hh:mm:ss a',     // Tooltip shows: 02:35:45 PM
                        displayFormats: {
                            second: 'hh:mm:ss a',
                            minute: 'hh:mm:ss a',
                            hour: 'hh:mm:ss a'
                        }
                    },
                    ticks: {
                        autoSkip: true,
                        maxTicksLimit: 10,
                        color: '#555',
                        font: {
                            size: 12
                        }
                    },
                    title: {
                        display: true,
                        text: 'Time',
                        color: '#333',
                        font: {
                            weight: 'bold'
                        }
                    }
                },
                    yMain: { position: 'left', beginAtZero: false, title: { display: true, text: 'Sensor readings' } },
                    yFine: { position: 'right', offset: true, grid: { drawOnChartArea: false }, min: 6.5, max: 8, title: { display: true, text: 'pH' } },
                    yDose: { position: 'right', grid: { drawOnChartArea: false }, min: 0, suggestedMax: suggestedMaxDose, title: { display: true, text: 'Dose (mL)' } }
                },
                plugins: {
                    legend: { position: 'top' },
                    title: { display: true, text: 'PF-3 Process — Sensor Trends + Doses' },
                    tooltip: {
                        enabled: true,
                        intersect: false,
                        mode: 'nearest',
                        callbacks: {
                            label: function (ctx) {
                                // Also scroll table to this timestamp
                                const timestamp = new Date(ctx.parsed.x).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                                console.log(timestamp)
                                scrollToTableColumn(timestamp);
                                return `${ctx.dataset.label}: ${ctx.parsed.y}`;
                            }
                        }
                    },
                    annotation: {
                        annotations: {
                            lowDose: {
                                type: 'box',
                                yScaleID: 'yDose',
                                yMin: 0,
                                yMax: 0.08,
                                backgroundColor: 'rgba(0, 0, 255, 0.1)',
                                borderWidth: 0,
                                label: {
                                    content: 'Below Normal',
                                    enabled: true,
                                    position: 'start'
                                }
                            },
                                highDose: {
                                type: 'box',
                                yScaleID: 'yDose',
                                yMin: 0.22,
                                yMax: suggestedMaxDose,
                                backgroundColor: 'rgba(255, 0, 0, 0.1)',
                                borderWidth: 0,
                                label: {
                                    content: '',
                                    enabled: true,
                                    position: 'start'
                                }
                            },
                            normalDose: {
                                type: 'box',
                                yScaleID: 'yDose',
                                yMin: 0.08,
                                yMax:  0.22,
                                backgroundColor: 'rgba(0,0,0,0)',
                                borderWidth: 0,
                                label: {
                                    content: 'Deviation Zone',
                                    enabled: true,
                                    position: 'start'
                                }
                            }
                        }
                    }
                }
            }
        });
        loaderShow(1)
    }

    function scrollToTableColumn(timeStr) {
        const headers = document.querySelectorAll('#sensor-log-head th');
        headers.forEach((th, index) => {
            if (th.textContent.trim() === timeStr.trim()) {
                th.scrollIntoView({ behavior: 'auto', inline: 'center', block: 'nearest' });

                // Highlight column
                highlightColumn(index);
            }
        });
    }

    function highlightColumn(colIndex) {
        $('.highlight').removeClass('highlight');
        const table = document.getElementById('sensor-log-table');
        if (!table) return;

        // Add highlight class to header cell
        const headCell = table.querySelector(`thead tr th:nth-child(${colIndex + 1})`);
        if (headCell) headCell.classList.add('highlight');

        // Add highlight class to all body cells in the same column
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const cell = row.querySelector(`td:nth-child(${colIndex + 1})`);
            if (cell) cell.classList.add('highlight');
        });

        // Remove highlight after 2 seconds
        setTimeout(() => {
            if (headCell) headCell.classList.remove('highlight');
            rows.forEach(row => {
                const cell = row.querySelector(`td:nth-child(${colIndex + 1})`);
                if (cell) cell.classList.remove('highlight');
            });
        }, 2000);
    }

    function loadChart(timeframe = null, nav = null) {
        loaderShow(2)
        let url = `/admin/pf3-chart-data`; // adjust route as needed
        if(timeframe == null){
            timeframe = $('.time-label.bg-blue-600.text-white').attr('data-min');
        }else{
            $('.time-label').addClass('bg-gray-200').removeClass('bg-blue-600 text-white');
            $('.'+timeframe+'-time').addClass('bg-blue-600 text-white').removeClass('bg-gray-200');
        }
        // console.log(timeframe);
        url += `?timeframe=${timeframe}&id=<?= $id ?>`;
        if (nav === 'next') url += '&nav=next';
        else if (nav === 'previous') url += '&nav=previous';

        fetch(url)
            .then(res => res.json())
            .then(data => renderChart(data))
            .catch(err => console.error('Chart load error:', err));
    }

    document.addEventListener('DOMContentLoaded', () => {
        loadChart(30); // Load default on page load
    });
</script>