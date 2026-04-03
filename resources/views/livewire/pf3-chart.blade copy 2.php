
<div class="w-full h-80">
<!-- <canvas id="pf3Chart"></canvas> -->
 <canvas id="pf3Chart" width="1640" height="350" style="display: block;box-sizing: border-box;height: 350px;width: 1640px;"></canvas>
</div>
<script>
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
</script>