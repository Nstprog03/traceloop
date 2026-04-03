{{-- resources/views/livewire/icu-dashboard.blade.php --}}
<div class="flex space-x-2 mb-3">
    <button wire:click="toggleNormalize" class="px-3 py-1 bg-blue-600 text-white rounded">
        {{ $normalize ? 'Switch to Absolute Units' : 'Switch to Normalized %' }}
    </button>
    <button id="toggleModeBtn" class="px-3 py-1 bg-green-600 text-white rounded">
        Switch to Stick Chart
    </button>
</div>

<div wire:ignore class="w-full">
    <div class="w-full" style="height:480px;">
        <canvas id="icuChart"></canvas>
    </div>
</div>

@once
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@1.4.0"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.__icuChartInitialized) return;
    window.__icuChartInitialized = true;

    const biomarkerKeys = ['K','Na','Glucose','IL6','NGAL','antiXa','Pct','MAP'];
    const infusionKeys  = ['Insulin','Heparin','CRRT','Norepi'];
    const bolusKeys     = ['KCl','Protamine','HTS','Tocilizumab','ABX'];
    const riskKey       = 'Risk';
    const allKeys       = [...biomarkerKeys, ...infusionKeys, ...bolusKeys, riskKey];

    let mode = 'running'; // running = 6h sliding, stick = full timeline
    const windowHours = 6;
    const totalHours  = 24;

    const ctx = document.getElementById('icuChart').getContext('2d');

    // dataset builder
    function buildDataset(key) {
        if (biomarkerKeys.includes(key)) {
            return {
                label: key,
                data: [],
                borderColor: getColor(key),
                borderWidth: 2,
                fill: false,
                tension: 0.2,
                yAxisID: 'yBiomarkers',
                type: 'line'
            };
        }
        if (infusionKeys.includes(key)) {
            return {
                label: key,
                data: [],
                borderColor: getColor(key),
                borderWidth: 2,
                fill: false,
                stepped: true,  // step-line for titrations
                yAxisID: 'yTherapies',
                type: 'line'
            };
        }
        if (bolusKeys.includes(key)) {
            return {
                label: key,
                data: [],
                backgroundColor: getColor(key)+'90',
                borderColor: getColor(key),
                yAxisID: 'yTherapies',
                type: 'bar'    // bar for boluses
            };
        }
        if (key === riskKey) {
            return {
                label: key,
                data: [],
                borderColor: 'red',
                borderDash: [4,4],
                borderWidth: 2,
                fill: false,
                yAxisID: 'yTherapies',
                type: 'line'
            };
        }
    }

    const datasets = allKeys.map(buildDataset);

    window.icuChart = new Chart(ctx, {
        data: { datasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: false,
            parsing: false,
            scales: {
                x: {
                    type: 'linear',
                    title: { display: true, text: 'Time (hours)' },
                    min: 0,
                    max: windowHours
                },
                yBiomarkers: {
                    type: 'linear',
                    position: 'left',
                    title: { display: true, text: @this.get('normalize') ? 'Normalized %' : 'Biomarkers' },
                },
                yTherapies: {
                    type: 'linear',
                    position: 'right',
                    title: { display: true, text: 'Therapies / Risk' },
                    grid: { drawOnChartArea: false }
                }
            },
            plugins: {
                legend: { position: 'top' },
                annotation: { annotations: {} }
            }
        }
    });

    // Listen for Livewire updates
    window.addEventListener('icu-update', (e) => {
        const p = e.detail.point;
        const chart = window.icuChart;

        // append values
        allKeys.forEach((key, i) => {
            let y = null;
            if (p.biom && key in p.biom) y = p.biom[key];
            if (p.therapy && key in p.therapy) y = p.therapy[key];
            if (y !== null && y !== undefined) {
                chart.data.datasets[i].data.push({ x: p.t, y });
            }
        });

        // adjust x-axis window
        if (mode === 'running') {
            const tMin = p.t - windowHours;
            chart.options.scales.x.min = Math.max(0, tMin);
            chart.options.scales.x.max = p.t;
            // trim old points
            chart.data.datasets.forEach(ds => {
                while (ds.data.length && ds.data[0].x < tMin) ds.data.shift();
            });
        } else {
            chart.options.scales.x.min = 0;
            chart.options.scales.x.max = totalHours;
        }

        // annotations (event markers)
        if (p.events && p.events.length > 0) {
            p.events.forEach((ev, idx) => {
                const id = `ev_${p.t}_${idx}`;
                chart.options.plugins.annotation.annotations[id] = {
                    type: 'line',
                    xMin: p.t,
                    xMax: p.t,
                    borderColor: ev.color || 'red',
                    borderWidth: 2,
                    label: {
                        content: ev.label,
                        enabled: true,
                        rotation: -90,
                        position: 'start',
                        font: { size: 8 },
                        backgroundColor: (ev.color || 'red')+'30',
                        color: ev.color || 'red'
                    }
                };
            });
        }

        chart.update('none');
    });

    // auto tick generator
    if (!window.__icuTickInterval) {
        window.__icuTickInterval = setInterval(() => Livewire.emit('tick'), 500);
    }

    // chart mode toggle
    document.getElementById('toggleModeBtn').addEventListener('click', () => {
        mode = (mode === 'running') ? 'stick' : 'running';
        document.getElementById('toggleModeBtn').innerText = 
            mode === 'running' ? 'Switch to Stick Chart' : 'Switch to Running Chart';
    });

    // color palette
    function getColor(key) {
        const colors = {
            K: '#f6c431', Na: '#4aa3df', Glucose: '#28a745', IL6: '#6f42c1',
            NGAL: '#fd7e14', antiXa: '#343a40', Pct: '#795548', MAP: '#20c997',
            Insulin: '#007bff', Heparin: '#17a2b8', CRRT: '#fd5d93', Norepi: '#20c997',
            KCl: '#6c757d', Protamine: '#6610f2', HTS: '#17a2b8', Tocilizumab: '#e83e8c', ABX: '#ffc107',
            Risk: 'red'
        };
        return colors[key] || '#999';
    }
});
</script>
@endonce
