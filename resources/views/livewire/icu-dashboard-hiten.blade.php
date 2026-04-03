<!-- ICU Dashboard Layout - Screenshot Matched Version -->
<div class="p-4 space-y-6 bg-[#f9fbfd] min-h-screen">

  <!-- Priority Signal Cards -->
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
    <!-- Example Card (repeat for each signal) -->
    <div class="bg-white rounded-xl shadow-sm p-4 flex flex-col items-center">
      <div class="text-sm font-semibold text-[#2f3a56] mb-1">IL-6</div>
      <div class="text-2xl font-bold text-[#2f3a56]">12.3</div>

      <!-- Sparkline stub -->
      <div class="mt-2 w-full h-6">
        <svg viewBox="0 0 100 20" preserveAspectRatio="none" class="w-full h-full">
          <polyline fill="none" stroke="#6dd5fa" stroke-width="2" 
            points="0,15 10,10 20,12 30,7 40,9 50,6 60,10 70,12 80,8 90,6 100,4" />
        </svg>
      </div>

      <!-- Alert icon -->
      <div class="mt-2">
        <div class="flex items-center gap-1 text-red-500">
          <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.721-1.36 3.486 0l6.518 11.59c.75 1.335-.213 3.01-1.742 3.01H3.48c-1.53 0-2.492-1.675-1.742-3.01l6.518-11.59zM11 13a1 1 0 10-2 0 1 1 0 002 0zm-1-2a1 1 0 01-1-1V7a1 1 0 112 0v3a1 1 0 01-1 1z" clip-rule="evenodd" />
          </svg>
          <span class="text-xs">Critical</span>
        </div>
      </div>
    </div>
    <!-- Repeat for Lactate, MAP, Glucose, INR -->
  </div>

  <!-- Domain Heatmap Strip -->
  <div class="overflow-hidden rounded-xl shadow-sm">
    <div class="grid grid-cols-5 text-center text-white text-sm font-semibold">
      <div class="bg-[#2b6cb0] py-2">Cardiovascular</div>
      <div class="bg-[#38b2ac] py-2">Metabolic</div>
      <div class="bg-[#7f56d9] py-2">Renal/CRRT</div>
      <div class="bg-[#f56565] py-2">Inflammatory</div>
      <div class="bg-[#4a5568] py-2">Support</div>
    </div>
    <div class="grid grid-cols-5">
      <!-- Row for each domain -->
      <div class="flex">
        <!-- Simulated 12 time blocks -->
        <template x-for="i in 12">
          <div class="w-4 h-6" style="background-color: rgba(59,130,246,0.2)"></div>
        </template>
      </div>
      <div class="flex">
        <template x-for="i in 12">
          <div class="w-4 h-6" style="background-color: rgba(56,178,172,0.2)"></div>
        </template>
      </div>
      <div class="flex">
        <template x-for="i in 12">
          <div class="w-4 h-6" style="background-color: rgba(127,86,217,0.2)"></div>
        </template>
      </div>
      <div class="flex">
        <template x-for="i in 12">
          <div class="w-4 h-6" style="background-color: rgba(245,101,101,0.3)"></div>
        </template>
      </div>
      <div class="flex">
        <template x-for="i in 12">
          <div class="w-4 h-6" style="background-color: rgba(74,85,104,0.1)"></div>
        </template>
      </div>
    </div>
  </div>

  <!-- Dose–Effect Chart Panel -->
  <div class="rounded-xl shadow-sm p-4 bg-white">
    <div class="mb-2 text-sm font-semibold text-[#2f3a56]">Dose–effect: Insulin vs Glucose</div>
    <canvas id="chart"></canvas>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('chart');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: Array.from({length: 20}, (_, i) => i),
      datasets: [
        { label: 'Insulin dose', data: [5,6,7,5,3,2,4,5,6,7,8,7,6], borderWidth: 2, fill: false, tension: 0.4, yAxisID: 'y1' },
        { label: 'Glucose', data: [180,170,165,160,158,155,150,148,147,145,140], borderWidth: 2, fill: false, tension: 0.4, yAxisID: 'y2' },
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        x: { display: false },
        y1: {
          position: 'left',
          title: { display: true, text: 'Insulin (U/hr)' }
        },
        y2: {
          position: 'right',
          title: { display: true, text: 'Glucose (mg/dL)' },
          grid: { drawOnChartArea: false }
        }
      },
      plugins: { legend: { display: false } }
    }
  });
</script>