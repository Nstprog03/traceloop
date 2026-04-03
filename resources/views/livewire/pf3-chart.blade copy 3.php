<div class="flex space-x-2 mb-4">
@foreach ([30 => '30 min', 60 => '1 hr', 360 => '6 hr', 1440 => '24 hr', 10080 => '7 days'] as $min => $label)
    <button wire:click="$set('timeframe', {{ $min }})"
            class="px-3 py-1 border rounded {{ $timeframe === $min ? 'bg-blue-600 text-white' : 'bg-gray-200' }}">
        {{ $label }}
    </button>
@endforeach
</div>
<!-- <div class="w-full overflow-x-auto">
    <div style="min-width:1200px">
        <canvas id="pf3Chart" height="350"></canvas>
    </div>
</div> -->
<div class="flex justify-between mb-4">
    <button wire:click="previous" class="px-3 py-1 border rounded">← Previous</button>
    <button wire:click="next" class="px-3 py-1 border rounded">Next →</button>
</div>
<!-- <script>
document.addEventListener('livewire:load', () => {
   const p   = JSON.parse(@js($chartPayload));
   const ts  = p.datasets.flatMap(d => d.data).map(pt => new Date(pt.x).getTime());
   const minX = Math.min(...ts), maxX = Math.max(...ts);
   // pull dose Y values for a tidy suggestedMax
   const doseYs = p.datasets.find(d => d.label === 'Dosage (mL)')?.data.map(pt => pt.y) || [];
   new Chart(document.getElementById('pf3Chart').getContext('2d'), {
       type : 'line',
       data : { datasets: p.datasets },
       options: {
           parsing:false,
           responsive:true,
           maintainAspectRatio:false,
           interaction:{ mode:'nearest', intersect:false },
           scales:{
                x:{ type:'time', min:minX, max:maxX,
                   time:{ unit:'hour', tooltipFormat:'MMM-dd HH:mm' } },
               /* MAIN sensor axis (everything except pH) */
               yMain:{ position:'left', beginAtZero:false,
                       title:{ display:true, text:'Sensor readings' } },
               /* Fine-scale axis for pH only */
               yFine:{ position:'right', offset:true, grid:{drawOnChartArea:false},
                       min:6.5, max:8, title:{ display:true, text:'pH' } },
               /* Dose bars – own axis, no grid */
               yDose:{ position:'right', grid:{drawOnChartArea:false},
                       min:0, suggestedMax: Math.max(...doseYs)*1.2,
                       title:{ display:true, text:'Dose (mL)' } },
           },
           plugins:{
               legend:{ position:'top' },
               title:{ display:true,
                       text:'PF-3 Process — 7 Days sensors + intervention doses' },
           }
       }
   });
});
</script> -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<div x-data="pf3ChartComponent()" x-init="init()" class="w-full h-[350px]">
    <canvas x-ref="canvas" width="1640" height="350"></canvas>
</div>

<script>
function pf3ChartComponent() {
    return {
        chart: null,
        init() {
            this.$watch('$wire.chartPayload', value => {
                const payload = JSON.parse(value);
                const ts = payload.datasets.flatMap(d => d.data).map(pt => new Date(pt.x).getTime());
                const minX = Math.min(...ts), maxX = Math.max(...ts);
                const doseYs = payload.datasets.find(d => d.label === 'Dosage (mL)')?.data.map(pt => pt.y) || [];

                // Destroy existing chart
                if (this.chart) {
                    this.chart.destroy();
                }

                const ctx = this.$refs.canvas.getContext('2d');
                this.chart = new Chart(ctx, {
                    type: 'line',
                    data: { datasets: payload.datasets },
                    options: {
                        parsing: false,
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'nearest', intersect: false },
                        scales: {
                            x: { type: 'time', min: minX, max: maxX, time: { unit: 'hour', tooltipFormat: 'MMM-dd HH:mm' } },
                            yMain: { position: 'left', beginAtZero: false, title: { display: true, text: 'Sensor readings' } },
                            yFine: { position: 'right', offset: true, grid: { drawOnChartArea: false }, min: 6.5, max: 8, title: { display: true, text: 'pH' } },
                            yDose: { position: 'right', grid: { drawOnChartArea: false }, min: 0, suggestedMax: Math.max(...doseYs) * 1.2, title: { display: true, text: 'Dose (mL)' } }
                        },
                        plugins: {
                            legend: { position: 'top' },
                            title: { display: true, text: 'PF-3 Process — Sensor Trends + Doses' }
                        }
                    }
                });
            });
        }
    };
}
</script>
