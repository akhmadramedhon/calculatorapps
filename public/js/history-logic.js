const HistoryApp = {
    elements: {
        searchInput: document.getElementById('searchInput'),
        historyBody: document.getElementById('history-body'),
        dateFilter: document.getElementById('dateFilter'),
        startDate: document.getElementById('startDate'),
        endDate: document.getElementById('endDate'),
        paginationControls: document.getElementById('paginationControls') 
    },

    init() {
        if (this.elements.searchInput) {
            this.elements.searchInput.addEventListener('input', (e) => {
                this.fetchHistory(e.target.value, 1);
            });
        }
        this.fetchHistory();
    },

    fetchHistory(searchQuery = '', page = 1) {
        let url = `/api/history-data?search=${encodeURIComponent(searchQuery)}&page=${page}`;

        if (this.elements.dateFilter) {
            let filterValue = this.elements.dateFilter.value;
            url += `&filter=${filterValue}`;

            if (filterValue === 'custom') {
                let start = this.elements.startDate.value;
                let end = this.elements.endDate.value;
                if (start && end) {
                    url += `&start_date=${start}&end_date=${end}`;
                }
            }
        }

        fetch(url)
            .then(response => response.json())
            .then(data => {
                this.renderTable(data.data);
                this.renderPagination(data, searchQuery);
            })
            .catch(error => {
                console.error('Error fetching history:', error);
                this.elements.historyBody.innerHTML = `<tr><td colspan="3" class="text-danger py-4">Gagal memuat data.</td></tr>`;
            });
    },

    renderTable(data) {
        this.elements.historyBody.innerHTML = ''; 

        if (!data || data.length === 0) {
            this.elements.historyBody.innerHTML = `<tr><td colspan="3" class="text-muted py-4">Tidak ada riwayat yang ditemukan.</td></tr>`;
            return;
        }

        data.forEach(item => {
            let dateObj = new Date(item.created_at);
            let formattedDate = dateObj.toLocaleString('id-ID', { 
                day: '2-digit', month: 'short', year: 'numeric', 
                hour: '2-digit', minute: '2-digit', second: '2-digit'
            });

            this.elements.historyBody.innerHTML += `
                <tr>
                    <td class="text-muted small">${formattedDate}</td>
                    <td class="fw-bold text-secondary" style="letter-spacing: 1px;">${item.expression}</td>
                    <td class="fw-bold text-primary fs-5">${item.result}</td>
                </tr>
            `;
        });
    },

    renderPagination(meta, currentSearch) {
        if (!this.elements.paginationControls) return;

        this.elements.paginationControls.innerHTML = '';
        
        if (meta.last_page <= 1) return;

        let safeSearch = currentSearch.replace(/'/g, "\\'"); 

        let prevDisabled = meta.current_page === 1 ? 'disabled' : '';
        this.elements.paginationControls.innerHTML += `
            <li class="page-item ${prevDisabled}">
                <a class="page-link text-dark" href="#" onclick="event.preventDefault(); HistoryApp.fetchHistory('${safeSearch}', ${meta.current_page - 1})">Prev</a>
            </li>
        `;

        for (let i = 1; i <= meta.last_page; i++) {
            if (i >= meta.current_page - 2 && i <= meta.current_page + 2) {
                let active = meta.current_page === i ? 'active bg-primary border-primary' : '';
                let textClass = meta.current_page === i ? 'text-white' : 'text-dark';
                this.elements.paginationControls.innerHTML += `
                    <li class="page-item ${active}">
                        <a class="page-link ${textClass}" href="#" onclick="event.preventDefault(); HistoryApp.fetchHistory('${safeSearch}', ${i})">${i}</a>
                    </li>
                `;
            }
        }

        let nextDisabled = meta.current_page === meta.last_page ? 'disabled' : '';
        this.elements.paginationControls.innerHTML += `
            <li class="page-item ${nextDisabled}">
                <a class="page-link text-dark" href="#" onclick="event.preventDefault(); HistoryApp.fetchHistory('${safeSearch}', ${meta.current_page + 1})">Next</a>
            </li>
        `;
    }
};

document.addEventListener('DOMContentLoaded', () => {
    HistoryApp.init();
});