<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard</title>
    <!-- Load Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .summary-card { border-radius: 1rem; border: none; transition: transform 0.2s; }
        .summary-card:hover { transform: translateY(-5px); }
        .chart-container { position: relative; height: 250px; width: 100%; }
    </style>
</head>
<body class="bg-light py-4">
    
    <div class="container-fluid px-4" style="max-width: 1200px;">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-0">Dashboard Analytics</h2>
                <a href="{{ route('calculator') }}" class="text-decoration-none text-secondary small">← Back to Calculator</a>
            </div>
            
            <div class="d-flex gap-2 align-items-center bg-white p-2 rounded shadow-sm">
                <select id="dateFilter" class="form-select form-select-sm" style="width: auto;">
                    <option value="all">All Time</option>
                    <option value="today">Today</option>
                    <option value="yesterday">Yesterday</option>
                    <option value="last_7_days">Last 7 Days</option>
                    <option value="last_30_days">Last 30 Days</option>
                    <option value="custom">Custom Date</option>
                </select>
                
                <div id="customDateWrap" class="d-none gap-2">
                    <input type="date" id="startDate" class="form-control form-control-sm">
                    <span class="text-muted small">to</span>
                    <input type="date" id="endDate" class="form-control form-control-sm">
                    <button id="applyCustom" class="btn btn-primary btn-sm">Apply</button>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="card summary-card shadow-sm bg-primary text-white h-100 p-3">
                    <div class="small text-white-50 text-uppercase fw-bold">Total Actions</div>
                    <div class="fs-2 fw-bold" id="card-actions">0</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card summary-card shadow-sm bg-success text-white h-100 p-3">
                    <div class="small text-white-50 text-uppercase fw-bold">Total Calculations</div>
                    <div class="fs-2 fw-bold" id="card-calculations">0</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card summary-card shadow-sm bg-warning text-dark h-100 p-3">
                    <div class="small text-black-50 text-uppercase fw-bold">Most Used Operator</div>
                    <div class="d-flex align-items-baseline gap-2">
                        <div class="fs-2 fw-bold" id="card-operator">-</div>
                        <div class="small text-black-50 fw-bold" id="card-operator-count"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card summary-card shadow-sm bg-info text-white h-100 p-3">
                    <div class="small text-white-50 text-uppercase fw-bold">Total User</div>
                    <div class="fs-2 fw-bold" id="card-sessions">0</div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                        <h6 class="fw-bold mb-0 text-secondary">Operator Usage</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="operatorChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                        <h6 class="fw-bold mb-0 text-secondary">Activity Trend (Timeline)</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="trendChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white border-bottom pt-3 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h6 class="fw-bold mb-0 text-secondary">History</h6>
                        <input type="text" id="searchInput" class="form-control form-control-sm" style="max-width: 250px;" placeholder="Cari (contoh: 10 +)..." autocomplete="off">
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle text-center mb-0">
                                <thead class="table-dark" style="position: sticky; top: 0; z-index: 1;">
                                    <tr>
                                        <th class="py-3">Time</th>
                                        <th class="py-3">Expression</th>
                                        <th class="py-3">Result</th>
                                    </tr>
                                </thead>
                                <tbody id="history-body">
                                    <tr><td colspan="3" class="py-4 text-muted">Loading...</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3 border-top bg-light">
                            <nav aria-label="Page navigation">
                                <ul class="pagination pagination-sm justify-content-center mb-0" id="paginationControls">
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="{{ asset('js/chartbar-logic.js') }}"></script>
    <script src="{{ asset('js/chartline-logic.js') }}"></script>
    <script src="{{ asset('js/history-logic.js') }}"></script>
    <script src="{{ asset('js/dashboard-logic.js') }}"></script>
</body>
</html>