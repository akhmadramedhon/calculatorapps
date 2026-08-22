const DashboardApp = {
    elements: {
        dateFilter: document.getElementById('dateFilter'),
        customDateWrap: document.getElementById('customDateWrap'),
        btnApplyCustom: document.getElementById('applyCustom'),
        startDate: document.getElementById('startDate'),
        endDate: document.getElementById('endDate'),
        searchInput: document.getElementById('searchInput'),
        cards: {
            actions: document.getElementById('card-actions'),
            calculations: document.getElementById('card-calculations'),
            operator: document.getElementById('card-operator'),
            operatorCount: document.getElementById('card-operator-count'),
            sessions: document.getElementById('card-sessions')
        }
    },

    init() {
        this.elements.dateFilter.addEventListener('change', (e) => {
            if (e.target.value === 'custom') {
                this.elements.customDateWrap.classList.remove('d-none');
                this.elements.customDateWrap.classList.add('d-flex');
            } else {
                this.elements.customDateWrap.classList.add('d-none');
                this.elements.customDateWrap.classList.remove('d-flex');
                this.loadData(); 
            }
        });

        this.elements.btnApplyCustom.addEventListener('click', () => this.loadData());
        
        this.loadData();
    },

    loadData() {
        let filterValue = this.elements.dateFilter.value;
        let url = `/api/dashboard-data?filter=${filterValue}`;

        if (filterValue === 'custom') {
            let start = this.elements.startDate.value;
            let end = this.elements.endDate.value;
            if (!start || !end) return alert('Harap pilih rentang tanggal mulai dan akhir.');
            url += `&start_date=${start}&end_date=${end}`;
        }

        fetch(url)
            .then(res => res.json())
            .then(data => {
                this.updateSummaryCards(data.summary);

                if (typeof ChartBarApp !== 'undefined') ChartBarApp.update(data.chart);
                if (typeof ChartLineApp !== 'undefined') ChartLineApp.update(data.chart_trend);
                
                let currentSearch = this.elements.searchInput ? this.elements.searchInput.value : '';
                if (typeof HistoryApp !== 'undefined') {
                    HistoryApp.fetchHistory(currentSearch, 1);
                }
            })
            .catch(err => console.error("Error loading dashboard data:", err));
    },

    updateSummaryCards(summary) {
        this.elements.cards.actions.innerText = summary.total_actions;
        this.elements.cards.calculations.innerText = summary.total_calculations;
        this.elements.cards.operator.innerText = summary.most_used_operator;
        this.elements.cards.operatorCount.innerText = `(${summary.most_used_count} uses)`;
        this.elements.cards.sessions.innerText = summary.total_sessions;
    }
};

document.addEventListener('DOMContentLoaded', () => {
    DashboardApp.init();
});