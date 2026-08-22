<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kalkulator Bootstrap</title>
    <!-- Load Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .calc-bg { background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); }
        .btn-calc { border-radius: 50px; height: 60px; font-weight: bold; font-size: 1.25rem; transition: transform 0.1s; }
        .btn-calc:active { transform: scale(0.95); }
        .display-main { font-size: 3.5rem; font-weight: 300; line-height: 1.2; transition: font-size 0.2s ease-in-out; }
        
        /* Animasi Ekspresi Naik ke Atas */
        @keyframes slideUpFade {
            0% { transform: translateY(30px) scale(1.5); opacity: 0; color: #fff; }
            100% { transform: translateY(0) scale(1); opacity: 1; color: #adb5bd; } /* text-secondary bootstrap */
        }
        .anim-slide-up {
            animation: slideUpFade 0.4s cubic-bezier(0.25, 1, 0.5, 1) forwards;
        }

        /* Animasi Hasil Baru Muncul */
        @keyframes popIn {
            0% { transform: scale(0.8); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        .anim-pop-in {
            animation: popIn 0.3s cubic-bezier(0.25, 1, 0.5, 1) forwards;
        }
    </style>
</head>
<body class="calc-bg vh-100 d-flex align-items-center justify-content-center p-3">

    <div class="card bg-dark text-white shadow-lg border-0" style="width: 100%; max-width: 380px; border-radius: 1.5rem;">
        
        <div class="card-header bg-dark border-secondary p-4 text-end position-relative" style="border-top-left-radius: 1.5rem; border-top-right-radius: 1.5rem; min-height: 140px;">
            <div id="error-msg" class="position-absolute top-0 start-0 m-3 text-danger small fw-bold d-none"></div>
            <div id="display-expression" class="small mb-1 mt-3" style="min-height: 20px; letter-spacing: 1px; color: #adb5bd;"></div>
            <div id="display-main" class="display-main text-truncate w-100">0</div>
        </div>

        <div class="card-body p-3">
            <div class="row g-2 mb-2">
                <div class="col-6"><button onclick="clearDisplay()" class="btn btn-danger w-100 btn-calc">AC</button></div>
                <div class="col-3"><button onclick="deleteLast()" class="btn btn-secondary w-100 btn-calc">DEL</button></div>
                <div class="col-3"><button onclick="appendOperator('/')" class="btn btn-warning text-white w-100 btn-calc">÷</button></div>
            </div>
            <div class="row g-2 mb-2">
                <div class="col-3"><button onclick="appendNumber('7')" class="btn btn-outline-light w-100 btn-calc border-0 bg-secondary bg-opacity-25">7</button></div>
                <div class="col-3"><button onclick="appendNumber('8')" class="btn btn-outline-light w-100 btn-calc border-0 bg-secondary bg-opacity-25">8</button></div>
                <div class="col-3"><button onclick="appendNumber('9')" class="btn btn-outline-light w-100 btn-calc border-0 bg-secondary bg-opacity-25">9</button></div>
                <div class="col-3"><button onclick="appendOperator('*')" class="btn btn-warning text-white w-100 btn-calc">×</button></div>
            </div>
            <div class="row g-2 mb-2">
                <div class="col-3"><button onclick="appendNumber('4')" class="btn btn-outline-light w-100 btn-calc border-0 bg-secondary bg-opacity-25">4</button></div>
                <div class="col-3"><button onclick="appendNumber('5')" class="btn btn-outline-light w-100 btn-calc border-0 bg-secondary bg-opacity-25">5</button></div>
                <div class="col-3"><button onclick="appendNumber('6')" class="btn btn-outline-light w-100 btn-calc border-0 bg-secondary bg-opacity-25">6</button></div>
                <div class="col-3"><button onclick="appendOperator('-')" class="btn btn-warning text-white w-100 btn-calc">−</button></div>
            </div>
            <div class="row g-2 mb-2">
                <div class="col-3"><button onclick="appendNumber('1')" class="btn btn-outline-light w-100 btn-calc border-0 bg-secondary bg-opacity-25">1</button></div>
                <div class="col-3"><button onclick="appendNumber('2')" class="btn btn-outline-light w-100 btn-calc border-0 bg-secondary bg-opacity-25">2</button></div>
                <div class="col-3"><button onclick="appendNumber('3')" class="btn btn-outline-light w-100 btn-calc border-0 bg-secondary bg-opacity-25">3</button></div>
                <div class="col-3"><button onclick="appendOperator('+')" class="btn btn-warning text-white w-100 btn-calc">+</button></div>
            </div>
            <div class="row g-2">
                <div class="col-6"><button onclick="appendNumber('0')" class="btn btn-outline-light w-100 btn-calc border-0 bg-secondary bg-opacity-25">0</button></div>
                <div class="col-3"><button onclick="appendDecimal()" class="btn btn-outline-light w-100 btn-calc border-0 bg-secondary bg-opacity-25">.</button></div>
                <div class="col-3"><button onclick="calculateResult()" class="btn btn-primary w-100 btn-calc">=</button></div>
            </div>
        </div>
        
        <div class="card-footer bg-dark border-secondary p-3 d-flex justify-content-between" style="border-bottom-left-radius: 1.5rem; border-bottom-right-radius: 1.5rem;">
            <a href="{{ route('dashboard') }}" class="text-secondary text-decoration-none small"> Dashboard</a>
        </div>
    </div>

    <script src="{{ asset('js/calc-api.js') }}"></script>
    <script src="{{ asset('js/calc-ui.js') }}"></script>
    <script src="{{ asset('js/calc-main.js') }}"></script>
</body>
</html>