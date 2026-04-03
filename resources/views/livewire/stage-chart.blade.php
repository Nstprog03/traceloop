<!-- <div wire:ignore>
    <canvas id="stageChart"></canvas>
</div>
<script>
document.addEventListener('livewire:load', () => {
    // Register required controllers
    Chart.register(
        Chart.LineController,
        Chart.BarController,
        Chart.LinearScale,
        Chart.CategoryScale,
        Chart.Legend,
        Chart.Tooltip
    );

    const cfg = json(config('superfract.stages')[$stageSlug]);
    const payload = json(json_decode($chartJson, true));
    
    const datasets = [
        // Line charts for sensors
        ...cfg.sensor_keys.map(key => ({
            label: key,
            data: payload.sensors[key] ?? [],
            borderWidth: 2,
            tension: 0.3,
            yAxisID: 'y',
            fill: false,
            type: 'line' // Explicitly set type
        })),
        // Bar charts for doses
        ...cfg.dose_keys.map(key => ({
            label: key,
            data: payload.doses[key] ?? [],
            backgroundColor: 'rgba(255,180,0,0.6)',
            stack: 'dose',
            yAxisID: 'doseAxis',
            type: 'bar' // Explicitly set type
        }))
    ];

    // Destroy previous chart if exists
    if (window.stageChartInstance) {
        window.stageChartInstance.destroy();
    }

    window.stageChartInstance = new Chart(
        document.getElementById('stageChart'), 
        {
            data: { 
                labels: payload.timestamps || [],
                datasets: datasets 
            },
            options: {
                responsive: true,
                parsing: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                scales: {
                    y: { 
                        type: 'linear',
                        position: 'left',
                        title: { display: true, text: 'Sensor Values' }
                    },
                    doseAxis: { 
                        type: 'linear',
                        position: 'right',
                        stacked: true,
                        title: { display: true, text: 'Dose (mL)' },
                        grid: { drawOnChartArea: false }
                    },
                    x: {
                        type: 'category',
                        title: { display: true, text: 'Time' }
                    }
                },
                plugins: { 
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'rectRounded'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.parsed.y.toFixed(2);
                                if (context.dataset.type === 'bar') {
                                    label += ' mL';
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        }
    );
});
</script> -->

<div>
<canvas id="s3Chart"></canvas>
</div>
<script>
   document.addEventListener('livewire:load', () => {
    setTimeout(() => {
        const ctx1 = document.getElementById('s3Chart').getContext('2d');
        
        const chart = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: @json($timestamps),
                datasets: @json($datasets),
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        type: 'time',
                        time: {
                            parser: 'yyyy-MM-dd HH:mm:ss',
                            tooltipFormat: 'HH:mm',
                            displayFormats: {
                                hour: 'HH:mm'
                            }
                        },
                        display: true,
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        type: 'linear',
                        position: 'left',
                        title: { 
                            display: true, 
                            text: 'Dose (mL)' 
                        },
                        min: 0,
                        max: 0.35,
                        grid: { 
                            drawOnChartArea: false 
                        }
                    },
                    y1: {
                        type: 'linear',
                        position: 'right',
                        title: { 
                            display: true, 
                            text: 'PAT / Hold-time' 
                        },
                        min: 0,
                        grid: { 
                            drawOnChartArea: false 
                        },
                        ticks: {
                            padding: 15
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { 
                            boxWidth: 12,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += context.parsed.y.toFixed(3);
                                }
                                return label;
                            }
                        }
                    }
                },
                parsing: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                elements: {
                    bar: { 
                        borderWidth: 1,
                        borderRadius: 2
                    },
                    line: { 
                        tension: 0.25,
                        borderWidth: 2,
                        fill: false
                    }
                }
            }
        });

        Livewire.on('chartRefresh', () => {
            chart.destroy();
            setTimeout(initChart, 50);
        });

        window.addEventListener('resize', function() {
            chart.resize();
        });
    }, 100);
});
</script>