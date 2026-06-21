document.addEventListener('alpine:init', () => {
    Alpine.data('dashboardCharts', (data) => ({
        borrowingsHistory: data.borrowingsHistory,
        categoriesBreakdown: data.categoriesBreakdown,
        availability: data.availability,
        
        historyChart: null,
        categoriesChart: null,
        availabilityChart: null,

        initCharts() {
            this.renderHistoryChart();
            this.renderCategoriesChart();
            this.renderAvailabilityChart();
        },

        renderHistoryChart() {
            const hasData = this.borrowingsHistory.data && this.borrowingsHistory.data.some(val => val > 0);
            const chartEl = document.getElementById('borrowings-history-chart');
            if (!chartEl) return;

            if (!hasData) {
                chartEl.innerHTML = `
                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 280px; color: #94A3B8;">
                        <i data-lucide="trending-up" style="width: 32px; height: 32px; color: #CBD5E1; margin-bottom: 8px;"></i>
                        <p style="font-size: 12px; font-weight: 700; font-style: italic;">Aucune activité d'emprunt enregistrée</p>
                    </div>
                `;
                setTimeout(() => lucide.createIcons(), 50);
                return;
            }

            const options = {
                chart: {
                    height: 280,
                    type: 'area',
                    fontFamily: 'Plus Jakarta Sans, Inter, sans-serif',
                    toolbar: { show: false },
                    sparkline: { enabled: false }
                },
                colors: ['#B5C99A'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.45,
                        opacityTo: 0.05,
                        stops: [0, 100]
                    }
                },
                dataLabels: { enabled: false },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                grid: {
                    borderColor: '#F0F2F5',
                    strokeDashArray: 4,
                    padding: { left: 10, right: 10, top: 0, bottom: 0 }
                },
                series: [{
                    name: 'Emprunts',
                    data: this.borrowingsHistory.data
                }],
                xaxis: {
                    categories: this.borrowingsHistory.labels,
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: {
                        style: {
                            colors: '#94A3B8',
                            fontSize: '11px',
                            fontWeight: 600
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#94A3B8',
                            fontSize: '11px',
                            fontWeight: 600
                        }
                    }
                },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: function(val) {
                            return val + " emprunt(s)";
                        }
                    }
                }
            };

            this.historyChart = new ApexCharts(chartEl, options);
            this.historyChart.render();
        },

        renderCategoriesChart() {
            const sum = this.categoriesBreakdown.data ? this.categoriesBreakdown.data.reduce((a, b) => a + b, 0) : 0;
            const chartEl = document.getElementById('categories-distribution-chart');
            if (!chartEl) return;

            if (sum === 0) {
                chartEl.innerHTML = `
                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 260px; color: #94A3B8;">
                        <i data-lucide="tags" style="width: 32px; height: 32px; color: #CBD5E1; margin-bottom: 8px;"></i>
                        <p style="font-size: 12px; font-weight: 700; font-style: italic;">Aucun livre en stock</p>
                    </div>
                `;
                setTimeout(() => lucide.createIcons(), 50);
                return;
            }

            const options = {
                chart: {
                    height: 260,
                    type: 'donut',
                    fontFamily: 'Plus Jakarta Sans, Inter, sans-serif'
                },
                colors: ['#0F172A', '#B5C99A', '#FFE5EC', '#94A3B8', '#E2E8F0', '#475569'],
                series: this.categoriesBreakdown.data,
                labels: this.categoriesBreakdown.labels,
                stroke: { width: 2, colors: ['#ffffff'] },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '75%',
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    fontSize: '12px',
                                    fontWeight: 700,
                                    color: '#94A3B8',
                                    offsetY: -5
                                },
                                value: {
                                    show: true,
                                    fontSize: '20px',
                                    fontWeight: 900,
                                    color: '#0F172A',
                                    offsetY: 5,
                                    formatter: function(val) {
                                        return val;
                                    }
                                },
                                total: {
                                    show: true,
                                    label: 'Total Livres',
                                    color: '#94A3B8',
                                    fontWeight: 700,
                                    fontSize: '11px',
                                    formatter: function (w) {
                                        return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                    }
                                }
                            }
                        }
                    }
                },
                dataLabels: { enabled: false },
                legend: {
                    position: 'bottom',
                    fontSize: '11px',
                    fontWeight: 700,
                    labels: { colors: '#475569' },
                    markers: { radius: 6 }
                },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: function(val) {
                            return val + " livre(s)";
                        }
                    }
                }
            };

            this.categoriesChart = new ApexCharts(chartEl, options);
            this.categoriesChart.render();
        },

        renderAvailabilityChart() {
            const chartEl = document.getElementById('availability-rate-chart');
            if (!chartEl) return;

            if (this.availability.total === 0) {
                chartEl.innerHTML = `
                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 240px; color: #94A3B8;">
                        <i data-lucide="help-circle" style="width: 32px; height: 32px; color: #CBD5E1; margin-bottom: 8px;"></i>
                        <p style="font-size: 12px; font-weight: 700; font-style: italic;">Aucun exemplaire</p>
                    </div>
                `;
                setTimeout(() => lucide.createIcons(), 50);
                return;
            }

            const options = {
                chart: {
                    height: 240,
                    type: 'radialBar',
                    fontFamily: 'Plus Jakarta Sans, Inter, sans-serif'
                },
                colors: ['#B5C99A'],
                series: [this.availability.rate],
                plotOptions: {
                    radialBar: {
                        hollow: {
                            size: '70%',
                            background: '#FFFFFF'
                        },
                        track: {
                            background: '#F0F2F5',
                            strokeWidth: '100%',
                        },
                        dataLabels: {
                            show: true,
                            name: {
                                offsetY: -10,
                                show: true,
                                color: '#94A3B8',
                                fontSize: '11px',
                                fontWeight: 800,
                                textTransform: 'uppercase'
                            },
                            value: {
                                offsetY: 5,
                                color: '#0F172A',
                                fontSize: '24px',
                                fontWeight: 900,
                                show: true,
                                formatter: function(val) {
                                    return val + "%";
                                }
                            }
                        }
                    }
                },
                labels: ['Disponibles'],
                stroke: { lineCap: 'round' }
            };

            this.availabilityChart = new ApexCharts(chartEl, options);
            this.availabilityChart.render();
        }
    }));
});
