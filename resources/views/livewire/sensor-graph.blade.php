<!-- <div style="height: 400px;">
    <canvas id="sensorChart" style="width: 100%; height: 100%;"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>

    <script>
        document.addEventListener('livewire:load', () => {
            const ctx = document.getElementById('sensorChart').getContext('2d');

            let sensorChart = new Chart(ctx, {
                type: 'line',
                data: {
                    datasets: [
                        {
                            label: 'Sensor Reading',
                            data: [],
                            borderColor: 'rgba(54, 162, 235, 1)',
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            fill: false,
                            tension: 0.1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            suggestedMin: 0,
                            suggestedMax: 100
                        },
                        x: {
                            type: 'time',
                            time: {
                                unit: 'minute',
                                tooltipFormat: 'yyyy-MM-dd HH:mm:ss'
                            },
                            title: {
                                display: true,
                                text: 'Time'
                            }
                        }
                    },
                    plugins: {
                        annotation: {
                            annotations: {}
                        },
                        legend: {
                            display: true
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    }
                }
            });

            function updateAnnotations(interventions) {
                sensorChart.options.plugins.annotation.annotations = {};

                interventions.forEach((intervention, index) => {
                    sensorChart.options.plugins.annotation.annotations[`line${index}`] = {
                        type: 'line',
                        scaleID: 'x',
                        value: intervention.timestamp,
                        borderColor: 'rgba(255,99,132,0.8)',
                        borderWidth: 2,
                        label: {
                            content: `Dosage: ${intervention.dosage}`,
                            enabled: true,
                            position: 'start',
                            backgroundColor: 'rgba(255,99,132,0.7)',
                            color: '#fff'
                        }
                    };
                });
            }

            window.addEventListener('update-chart', event => {
                const { sensorData, timestamps, interventions } = event.detail;

                const chartData = sensorData.map((value, i) => ({
                    x: timestamps[i],
                    y: value
                }));

                sensorChart.data.datasets[0].data = chartData;

                updateAnnotations(interventions);
                sensorChart.update();
                alert(1111);
            });
        });
    </script>
</div> -->


<div style="height: 400px;">
    <canvas id="sensorChart" style="width: 100%; height: 100%;"></canvas>
   
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('sensorChart').getContext('2d');

        let chartData = JSON.parse(@json($chartDataJson));

        // Filter out obvious outliers for better scale (example: keep 0–200)
        chartData = chartData.filter(point => point.y >= 0 && point.y <= 200);

        new Chart(ctx, {
            type: 'line',
            data: {
                datasets: [{
                    label: 'Sensor Reading',
                    data: chartData,
                   borderColor: 'rgba(54, 162, 235, 1)',
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    tension: 0.4,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    annotation: {
                        annotations: {
                            upperLimit: {
                                type: 'box',
                                yMin: 4.5,
                                yMax: 10,
                                backgroundColor: 'rgba(255, 0, 0, 0.1)',
                                borderWidth: 0,
                                label: {
                                    content: 'Deviation Zone',
                                    enabled: true,
                                    position: 'start'
                                }
                            },
                            lowerLimit: {
                                type: 'box',
                                yMin: 0,
                                yMax: 1.0,
                                backgroundColor: 'rgba(0, 0, 255, 0.1)',
                                borderWidth: 0,
                                label: {
                                    content: 'Below Normal',
                                    enabled: true,
                                    position: 'start'
                                }
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        type: 'time',
                        time: {
                            unit: 'minute',
                            tooltipFormat: 'HH:mm',
                            displayFormats: {
                                minute: 'HH:mm'
                            }
                        },
                        title: {
                            display: true,
                            text: 'Time'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Sensor Value'
                        }
                    }
                }
            },
            plugins: [Chart.registry.getPlugin('annotation')]
        });
    });
</script>

</div>