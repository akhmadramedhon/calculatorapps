const ChartBarApp = {
    instance: null,
    elements: { canvas: document.getElementById('operatorChart') },

    update(chartData) {
        if (!this.elements.canvas) return;
        
        const ctx = this.elements.canvas.getContext('2d');
        let labels = chartData.map(item => item.operator);
        let counts = chartData.map(item => item.total_usage);
        let totalUsage = counts.reduce((sum, current) => sum + current, 0);

        if (this.instance !== null) this.instance.destroy();

        this.instance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Penggunaan',
                    data: counts,
                    backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545'],
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let value = context.raw;
                                let percentage = totalUsage > 0 ? ((value / totalUsage) * 100).toFixed(1) : 0;
                                return ` ${value} kali (${percentage}%)`;
                            }
                        }
                    }
                },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }
};