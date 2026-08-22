const ChartLineApp = {
    instance: null,
    elements: { canvas: document.getElementById('trendChart') },

    update(trendData) {
        if (!this.elements.canvas) return;
        
        const ctx = this.elements.canvas.getContext('2d');
        
        let labels = trendData.map(item => {
            let date = new Date(item.date);
            return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
        });
        let counts = trendData.map(item => item.total);

        if (this.instance !== null) this.instance.destroy();

        this.instance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Aktivitas',
                    data: counts,
                    borderColor: '#0dcaf0', // Warna biru muda Bootstrap info
                    backgroundColor: 'rgba(13, 202, 240, 0.2)',
                    borderWidth: 2,
                    pointBackgroundColor: '#0dcaf0',
                    fill: true,
                    tension: 0.4 // Membuat garis melengkung (smooth)
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }
};