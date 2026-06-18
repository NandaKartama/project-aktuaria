<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Actuarial Nexus | Ultra Premium Actuarial Intelligence Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', 'Space Grotesk', sans-serif;
            background: #050510;
            color: #e8e9f0;
            overflow-x: hidden;
        }
        .grid-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            background: linear-gradient(135deg, #050510 0%, #0a0a1a 50%, #050510 100%);
        }
        .grid-bg::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            top: -50%;
            left: -50%;
            background-image: linear-gradient(rgba(255,215,0,0.03) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,215,0,0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 40s linear infinite;
        }
        @keyframes gridMove { from { transform: translate(0,0); } to { transform: translate(50px,50px); } }
        #particlesCanvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100%;
            background: rgba(8,8,20,0.95);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255,215,0,0.15);
            z-index: 100;
            transition: all 0.3s;
            overflow-y: auto;
        }
        .sidebar-header { padding: 28px 24px; border-bottom: 1px solid rgba(255,215,0,0.1); }
        .sidebar-header h2 { font-family: 'Space Grotesk', monospace; font-size: 1.3rem; font-weight: 700; background: linear-gradient(135deg, #FFD700, #FFB800); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .sidebar-header p { font-size: 0.6rem; color: #6b7280; margin-top: 5px; letter-spacing: 1px; }
        .sidebar-menu { padding: 20px 16px; }
        .menu-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            margin-bottom: 8px;
            border-radius: 14px;
            color: #9ca3af;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .menu-item i { width: 22px; font-size: 1rem; }
        .menu-item:hover { background: rgba(255,215,0,0.1); color: #FFD700; transform: translateX(5px); }
        .menu-item.active { background: linear-gradient(135deg, rgba(255,215,0,0.15), rgba(255,184,0,0.05)); color: #FFD700; border-left: 2px solid #FFD700; }
        .main-content { margin-left: 280px; padding: 20px 30px; min-height: 100vh; }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 12px 20px;
            background: rgba(10,10,26,0.6);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            border: 1px solid rgba(255,215,0,0.1);
        }
        .page-title { font-size: 1.3rem; font-weight: 700; background: linear-gradient(135deg, #fff, #FFD700); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .datetime { font-family: monospace; font-size: 0.8rem; color: #6b7280; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: rgba(15,20,40,0.7);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            border: 1px solid rgba(255,215,0,0.1);
            padding: 20px;
            transition: all 0.3s;
        }
        .stat-card:hover { border-color: rgba(255,215,0,0.3); transform: translateY(-3px); }
        .stat-title { font-size: 0.7rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; }
        .stat-value { font-size: 2rem; font-weight: 800; color: #FFD700; margin: 8px 0; }
        .slider-container { margin-bottom: 25px; }
        .slider-label { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.75rem; color: #9ca3af; }
        input[type="range"] {
            width: 100%;
            height: 4px;
            -webkit-appearance: none;
            background: linear-gradient(90deg, #FFD700, #FF8C00);
            border-radius: 5px;
            outline: none;
        }
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            background: #FFD700;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 0 10px #FFD700;
            border: 2px solid #fff;
        }
        .toggle-group {
            display: flex;
            gap: 15px;
            background: rgba(0,0,0,0.4);
            padding: 6px;
            border-radius: 60px;
            margin-bottom: 25px;
        }
        .toggle-btn {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s;
            color: #9ca3af;
        }
        .toggle-btn.active { background: linear-gradient(135deg, #FFD700, #FF8C00); color: #050510; box-shadow: 0 0 15px rgba(255,215,0,0.3); }
        .comparison-mode {
            background: rgba(255,215,0,0.05);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid rgba(255,215,0,0.15);
        }
        .comparison-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .switch {
            position: relative;
            width: 50px;
            height: 24px;
            background: #333;
            border-radius: 30px;
            cursor: pointer;
            transition: 0.3s;
        }
        .switch.active { background: linear-gradient(135deg, #FFD700, #FF8C00); }
        .switch::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 50%;
            top: 2px;
            left: 3px;
            transition: 0.3s;
        }
        .switch.active::after { left: 27px; }
        .comparison-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
        .comp-card {
            background: rgba(0,0,0,0.3);
            border-radius: 20px;
            padding: 15px;
            text-align: center;
        }
        .chart-container {
            background: rgba(15,20,40,0.6);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid rgba(255,215,0,0.1);
            padding: 25px;
            margin-bottom: 25px;
        }
        .chart-container h3 { font-size: 1rem; margin-bottom: 20px; color: #FFD700; display: flex; align-items: center; gap: 10px; }
        canvas { max-height: 280px; width: 100% !important; }
        .ai-panel {
            background: linear-gradient(135deg, rgba(139,92,246,0.1), rgba(0,245,255,0.05));
            border-radius: 24px;
            padding: 20px;
            border: 1px solid rgba(139,92,246,0.3);
            margin-bottom: 25px;
        }
        .result-item { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .formula-note { margin-top: 10px; padding: 8px; background: rgba(0,0,0,0.3); border-radius: 12px; font-size: 0.6rem; text-align: center; color: #818cf8; }
        .life-timeline {
            background: rgba(0,0,0,0.3);
            border-radius: 20px;
            padding: 20px;
            margin-top: 20px;
        }
        .timeline-bar {
            height: 8px;
            background: linear-gradient(90deg, #34d399, #FFD700, #ef4444);
            border-radius: 10px;
            margin: 15px 0;
            position: relative;
        }
        .timeline-marker {
            position: absolute;
            width: 16px;
            height: 16px;
            background: #FFD700;
            border-radius: 50%;
            top: -4px;
            transform: translateX(-50%);
            box-shadow: 0 0 10px #FFD700;
        }
        .page-content { display: none; animation: fadeIn 0.4s; }
        .page-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Data Lab Styles */
        .input-panel {
            background: rgba(0,0,0,0.3);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid rgba(255,215,0,0.2);
        }
        .input-panel h3 { color: #FFD700; margin-bottom: 15px; font-size: 1rem; display: flex; align-items: center; gap: 8px; }
        .input-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        .input-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .input-field label { font-size: 0.7rem; color: #9ca3af; letter-spacing: 0.5px; }
        .input-field input, .input-field select {
            background: rgba(0,0,0,0.5);
            border: 1px solid rgba(255,215,0,0.2);
            border-radius: 12px;
            padding: 10px 12px;
            color: white;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .input-field input:focus, .input-field select:focus {
            outline: none;
            border-color: #FFD700;
            box-shadow: 0 0 10px rgba(255,215,0,0.2);
        }
        .btn-primary {
            background: linear-gradient(135deg, #FFD700, #FF8C00);
            border: none;
            padding: 10px 20px;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            color: #050510;
            margin-top: 10px;
        }
        .btn-primary:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(255,215,0,0.3); }
        .calc-choice {
            background: rgba(255,215,0,0.05);
            border-radius: 20px;
            padding: 15px 20px;
            margin-bottom: 20px;
            border: 1px solid rgba(255,215,0,0.15);
        }
        .calc-choice h4 { color: #FFD700; margin-bottom: 12px; font-size: 0.85rem; }
        .radio-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 0.8rem;
            color: #cbd5e1;
        }
        .radio-group input[type="radio"] {
            accent-color: #FFD700;
            width: 16px;
            height: 16px;
        }
        .btn-calc {
            background: rgba(255,215,0,0.2);
            border: 1px solid rgba(255,215,0,0.4);
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
            color: #FFD700;
            margin-left: 20px;
        }
        .btn-calc:hover { background: rgba(255,215,0,0.4); color: #050510; }
        .table-container {
            background: rgba(15,20,40,0.6);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid rgba(255,215,0,0.1);
            padding: 25px;
        }
        .table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
        .search-input { padding: 10px 16px; background: rgba(0,0,0,0.4); border: 1px solid rgba(255,215,0,0.2); border-radius: 40px; color: white; width: 250px; }
        table { width: 100%; border-collapse: collapse; font-size: 0.75rem; }
        th, td { padding: 12px 10px; text-align: left; border-bottom: 1px solid rgba(255,215,0,0.08); }
        th { color: #FFD700; font-weight: 600; }
        .risk-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.65rem; font-weight: 600; }
        .risk-low { background: rgba(52,211,153,0.2); color: #34d399; }
        .risk-mid { background: rgba(245,158,11,0.2); color: #f59e0b; }
        .risk-high { background: rgba(239,68,68,0.2); color: #ef4444; }
        .btn-export { background: linear-gradient(135deg, #FFD700, #FF8C00); border: none; padding: 10px 24px; border-radius: 40px; font-weight: 600; cursor: pointer; transition: 0.3s; color: #050510; }
        .btn-export:hover { transform: scale(1.02); box-shadow: 0 5px 20px rgba(255,215,0,0.3); }
        .btn-delete { background: rgba(239,68,68,0.2); border: none; padding: 4px 10px; border-radius: 20px; color: #ef4444; cursor: pointer; font-size: 0.7rem; transition: 0.3s; }
        .btn-delete:hover { background: rgba(239,68,68,0.4); }
        
        /* Finance Tracker Styles */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        .summary-card {
            background: rgba(15,20,40,0.7);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            border: 1px solid rgba(255,215,0,0.1);
            padding: 20px;
            text-align: center;
        }
        .summary-card .label { font-size: 0.7rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; }
        .summary-card .amount { font-size: 1.3rem; font-weight: 800; margin-top: 8px; }
        .summary-card.income .amount { color: #34d399; }
        .summary-card.expense .amount { color: #ef4444; }
        .summary-card.balance .amount { color: #FFD700; }
        .summary-card.investment .amount { color: #8B5CF6; }
        .type-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 600;
        }
        .type-income { background: rgba(52,211,153,0.2); color: #34d399; }
        .type-expense { background: rgba(239,68,68,0.2); color: #ef4444; }
        .type-investment { background: rgba(139,92,246,0.2); color: #8B5CF6; }
        
        /* Investment specific styles */
        .growth-positive { color: #34d399; }
        .growth-negative { color: #ef4444; }
        .btn-invest {
            background: linear-gradient(135deg, #8B5CF6, #6d28d9);
            border: none;
            padding: 8px 16px;
            border-radius: 30px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
            color: white;
        }
        .btn-invest:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(139,92,246,0.3); }
        .invest-tab {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255,215,0,0.2);
            padding-bottom: 10px;
        }
        .invest-tab-btn {
            padding: 8px 20px;
            background: transparent;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            border-radius: 30px;
            transition: 0.3s;
        }
        .invest-tab-btn.active {
            background: rgba(139,92,246,0.2);
            color: #8B5CF6;
        }
        
        @media (max-width: 1000px) {
            .sidebar { left: -280px; }
            .main-content { margin-left: 0; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .comparison-cards { grid-template-columns: 1fr; }
            .summary-cards { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

<div class="grid-bg"></div>
<canvas id="particlesCanvas"></canvas>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-chart-line"></i> ACTUARIAL<br>NEXUS</h2>
        <p>ULTRA PREMIUM • AI POWERED</p>
    </div>
    <div class="sidebar-menu">
        <div class="menu-item" data-page="dashboard"><i class="fas fa-chart-pie"></i> Dashboard</div>
        <div class="menu-item" data-page="simulation"><i class="fas fa-sliders-h"></i> Simulation</div>
        <div class="menu-item" data-page="survival"><i class="fas fa-chart-line"></i> Survival (P9)</div>
        <div class="menu-item" data-page="premium"><i class="fas fa-calculator"></i> Premium (P10)</div>
        <div class="menu-item" data-page="continuous"><i class="fas fa-waveform"></i> Continuous (P11)</div>
        <div class="menu-item" data-page="datalab"><i class="fas fa-database"></i> Data Lab</div>
        <div class="menu-item" data-page="finance"><i class="fas fa-wallet"></i> Keuangan & Investasi</div>
    </div>
</div>

<div class="main-content">
    <div class="top-bar">
        <div class="page-title" id="pageTitle">Keuangan & Investasi</div>
        <div class="datetime" id="datetime"></div>
    </div>

    <!-- DASHBOARD -->
    <div id="dashboard" class="page-content">
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-title">Gompertz μ at Age 40</div><div class="stat-value" id="statMu">0.01498</div><div class="stat-trend">Force of Mortality</div></div>
            <div class="stat-card"><div class="stat-title">Survival 10y (Age 40)</div><div class="stat-value" id="statSurvival">86.07%</div><div class="stat-trend">ₜpₓ</div></div>
            <div class="stat-card"><div class="stat-title">Life Expectancy eₓ</div><div class="stat-value" id="statEx">66.7</div><div class="stat-trend">years remaining</div></div>
            <div class="stat-card"><div class="stat-title">Premium (Rp 100jt)</div><div class="stat-value" id="statPremi">0</div><div class="stat-trend">Term 10 years</div></div>
        </div>
        <div class="chart-container"><h3><i class="fas fa-chart-line"></i> Survival Curve | S(t) = e<sup>-μt</sup> (Gompertz)</h3><canvas id="mainSurvivalChart"></canvas></div>
        <div class="chart-container"><h3><i class="fas fa-chart-bar"></i> Premium by Age (Gompertz μ)</h3><canvas id="premiumSensitivityChart"></canvas></div>
    </div>

    <!-- SIMULATION -->
    <div id="simulation" class="page-content">
        <div class="chart-container">
            <h3><i class="fas fa-sliders-h"></i> Real-Time Actuarial Simulator</h3>
            <div class="slider-container">
                <div class="slider-label"><span>🎂 Age (x) - menentukan μ via Gompertz</span><span id="simAgeVal">40</span></div>
                <input type="range" id="simAge" min="20" max="80" value="40" step="1" oninput="updateSimulation()">
            </div>
            <div class="slider-container">
                <div class="slider-label"><span>⚡ Force of Mortality (μ) - otomatis dari usia</span><span id="simMuVal">0.01498</span></div>
                <input type="range" id="simMu" min="0.001" max="0.2" value="0.01498" step="0.001" oninput="updateSimulationManualMu()">
            </div>
            <div class="slider-container">
                <div class="slider-label"><span>💰 Interest Rate i (%)</span><span id="simIVal">6.0</span></div>
                <input type="range" id="simI" min="0" max="15" value="6" step="0.5" oninput="updateSimulation()">
            </div>
            <div class="toggle-group">
                <div class="toggle-btn active" data-mode="discrete" onclick="setMode('discrete')">📊 Discrete Mode (P10)</div>
                <div class="toggle-btn" data-mode="continuous" onclick="setMode('continuous')">🌊 Continuous Mode (P11)</div>
            </div>
            <div class="comparison-mode">
                <div class="comparison-header">
                    <span><i class="fas fa-chart-simple"></i> Comparison Mode</span>
                    <div class="comparison-switch">
                        <span style="font-size:0.7rem">OFF</span>
                        <div class="switch" id="compareSwitch" onclick="toggleCompareMode()"></div>
                        <span style="font-size:0.7rem">ON</span>
                    </div>
                </div>
                <div id="comparisonContainer" style="display:none">
                    <div class="comparison-cards" id="comparisonCards"></div>
                </div>
            </div>
            <div id="simResult" class="ai-panel" style="background:rgba(255,215,0,0.05)">
                <div class="result-item"><span>Single Premium (Rp 100jt)</span><strong id="simPremi" style="color:#FFD700;font-size:1.2rem">Rp 0</strong></div>
                <div class="result-item"><span>Survival 10 years</span><strong id="simSurvival" style="color:#00F5FF">0%</strong></div>
                <div class="result-item"><span>Life Expectancy eₓ</span><strong id="simHarapan">0 years</strong></div>
                <div class="result-item"><span>Force of Mortality μ</span><strong id="simMuDisplay">0</strong></div>
            </div>
            <canvas id="simChart" style="margin-top:20px; max-height:200px"></canvas>
            <div class="life-timeline">
                <div class="slider-label"><span>📅 Life Projection Timeline</span><span>Risk increases with age</span></div>
                <div class="timeline-bar" id="timelineBar"><div class="timeline-marker" id="timelineMarker"></div></div>
                <div style="display:flex;justify-content:space-between; font-size:0.65rem"><span>Age 20</span><span>Age 40</span><span>Age 60</span><span>Age 80</span><span>Age 100</span></div>
            </div>
        </div>
    </div>

    <!-- P9 SURVIVAL -->
    <div id="survival" class="page-content">
        <div class="chart-container">
            <h3><i class="fas fa-chart-line"></i> Modul P9: Survival Analysis | S(t) = e<sup>-μt</sup></h3>
            <div class="slider-container"><div class="slider-label"><span>Usia (x) - menentukan μ via Gompertz</span><span id="p9AgeVal">40</span></div><input type="range" id="p9Age" min="20" max="80" value="40" oninput="updateP9()"></div>
            <div class="slider-container"><div class="slider-label"><span>Periode (t) tahun</span><span id="p9TVal">10</span></div><input type="range" id="p9T" min="1" max="50" value="10" oninput="updateP9()"></div>
            <div class="ai-panel" style="margin-top:20px" id="p9Result"></div>
            <canvas id="p9Chart" style="margin-top:20px"></canvas>
        </div>
    </div>

    <!-- P10 PREMIUM -->
    <div id="premium" class="page-content">
        <div class="chart-container">
            <h3><i class="fas fa-calculator"></i> Modul P10: Premi Asuransi Berjangka Diskrit</h3>
            <div class="slider-container"><div class="slider-label"><span>Usia (x) - menentukan μ</span><span id="p10AgeVal">35</span></div><input type="range" id="p10Age" min="20" max="80" value="35" oninput="updateP10()"></div>
            <div class="slider-container"><div class="slider-label"><span>Jangka (n) tahun</span><span id="p10NVal">10</span></div><input type="range" id="p10N" min="1" max="30" value="10" oninput="updateP10()"></div>
            <div class="slider-container"><div class="slider-label"><span>Suku Bunga i (%)</span><span id="p10IVal">6.0</span></div><input type="range" id="p10I" min="0" max="15" value="6" step="0.5" oninput="updateP10()"></div>
            <div class="ai-panel" style="margin-top:20px" id="p10Result"></div>
            <canvas id="p10Chart" style="margin-top:20px"></canvas>
        </div>
    </div>

    <!-- P11 CONTINUOUS -->
    <div id="continuous" class="page-content">
        <div class="chart-container">
            <h3><i class="fas fa-waveform"></i> Modul P11: Kontinyu & Endowment</h3>
            <div class="slider-container"><div class="slider-label"><span>Usia (x) - menentukan μ</span><span id="p11AgeVal">40</span></div><input type="range" id="p11Age" min="20" max="80" value="40" oninput="updateP11()"></div>
            <div class="slider-container"><div class="slider-label"><span>Jangka (n) tahun</span><span id="p11NVal">15</span></div><input type="range" id="p11N" min="1" max="30" value="15" oninput="updateP11()"></div>
            <div class="slider-container"><div class="slider-label"><span>Suku Bunga i (%)</span><span id="p11IVal">6.0</span></div><input type="range" id="p11I" min="0" max="15" value="6" step="0.5" oninput="updateP11()"></div>
            <div class="ai-panel" style="margin-top:20px" id="p11Result"></div>
            <canvas id="p11Chart" style="margin-top:20px"></canvas>
        </div>
    </div>

    <!-- DATA LAB -->
    <div id="datalab" class="page-content">
        <div class="table-container">
            <div class="table-header">
                <h3 style="color:#FFD700"><i class="fas fa-database"></i> Actuarial Data Lab</h3>
                <div style="display: flex; gap: 10px;">
                    <input type="text" class="search-input" id="searchInput" placeholder="🔍 Cari nama / usia / risk...">
                    <button class="btn-export" onclick="exportDataLabPDF()"><i class="fas fa-download"></i> Export PDF</button>
                </div>
            </div>
            <div class="input-panel">
                <h3><i class="fas fa-plus-circle"></i> Input Data Baru</h3>
                <div class="input-grid">
                    <div class="input-field"><label>Nama</label><input type="text" id="newNama" placeholder="Contoh: Usia 35"></div>
                    <div class="input-field"><label>Usia</label><input type="number" id="newUsia" placeholder="Usia"></div>
                    <div class="input-field"><label>μ</label><input type="number" step="any" id="newMu" placeholder="0.008"></div>
                    <div class="input-field"><label>Premi Tahunan</label><input type="number" id="newPremiTahunan" placeholder="Opsional"></div>
                </div>
                <button class="btn-primary" id="btnTambahData"><i class="fas fa-save"></i> Tambah Data</button>
            </div>
            <div class="calc-choice">
                <h4><i class="fas fa-calculator"></i> Pilih Perhitungan</h4>
                <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 15px;">
                    <div class="radio-group">
                        <label><input type="radio" name="calcType" value="survival" checked> 📈 Survival 10 Tahun</label>
                        <label><input type="radio" name="calcType" value="premi"> 💰 Premi (Total 10 Tahun)</label>
                        <label><input type="radio" name="calcType" value="continuous"> 🔄 Continuous (μ & S(1))</label>
                    </div>
                    <button class="btn-calc" id="btnHitungUlang"><i class="fas fa-sync-alt"></i> Hitung Ulang Semua Baris</button>
                </div>
            </div>
            <div style="overflow-x: auto;">
                <table id="dataTable"><thead><tr><th>ID</th><th>Nama</th><th>Usia</th><th>μ</th><th id="dynamicColHeader">Survival 10y</th><th>Risk</th><th>Aksi</th></tr></thead><tbody id="tableBody"></tbody></table>
            </div>
        </div>
    </div>

    <!-- FINANCE & INVESTMENT TRACKER -->
    <div id="finance" class="page-content">
        <div class="table-container">
            <div class="table-header">
                <h3 style="color:#FFD700"><i class="fas fa-wallet"></i> Pencatatan Keuangan & Investasi</h3>
                <div style="display: flex; gap: 10px;">
                    <input type="text" class="search-input" id="financeSearch" placeholder="🔍 Cari...">
                    <button class="btn-export" onclick="exportFinancePDF()"><i class="fas fa-download"></i> Export PDF</button>
                </div>
            </div>

            <!-- Summary Cards (4 cards: Income, Expense, Balance, Investment) -->
            <div class="summary-cards">
                <div class="summary-card income">
                    <div class="label"><i class="fas fa-arrow-down"></i> Total Pemasukan</div>
                    <div class="amount" id="totalIncome">Rp 0</div>
                </div>
                <div class="summary-card expense">
                    <div class="label"><i class="fas fa-arrow-up"></i> Total Pengeluaran</div>
                    <div class="amount" id="totalExpense">Rp 0</div>
                </div>
                <div class="summary-card balance">
                    <div class="label"><i class="fas fa-chart-line"></i> Saldo</div>
                    <div class="amount" id="totalBalance">Rp 0</div>
                </div>
                <div class="summary-card investment">
                    <div class="label"><i class="fas fa-chart-line"></i> Total Investasi</div>
                    <div class="amount" id="totalInvestment">Rp 0</div>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="invest-tab">
                <button class="invest-tab-btn active" data-tab="cashflow">💰 Kas & Transaksi</button>
                <button class="invest-tab-btn" data-tab="investment">📈 Portofolio Investasi</button>
                <button class="invest-tab-btn" data-tab="calculator">🧮 Kalkulator Investasi</button>
            </div>

            <!-- TAB 1: Cash Flow (Pemasukan & Pengeluaran) -->
            <div id="tab-cashflow" class="tab-content">
                <div class="input-panel">
                    <h3><i class="fas fa-plus-circle"></i> Tambah Transaksi Baru</h3>
                    <div class="input-grid">
                        <div class="input-field"><label>Tanggal</label><input type="date" id="transDate" value=""></div>
                        <div class="input-field"><label>Deskripsi</label><input type="text" id="transDesc" placeholder="Contoh: Gaji, Makan"></div>
                        <div class="input-field"><label>Jenis</label><select id="transType"><option value="income">💰 Pemasukan</option><option value="expense">💸 Pengeluaran</option></select></div>
                        <div class="input-field"><label>Jumlah (Rp)</label><input type="number" id="transAmount" placeholder="0"></div>
                        <div class="input-field"><label>Kategori</label><select id="transCategory"><option value="Umum">Umum</option><option value="Makanan">🍔 Makanan</option><option value="Transportasi">🚗 Transportasi</option><option value="Tagihan">📄 Tagihan</option><option value="Hiburan">🎮 Hiburan</option><option value="Kesehatan">🏥 Kesehatan</option><option value="Pendidikan">📚 Pendidikan</option></select></div>
                    </div>
                    <button class="btn-primary" id="btnTambahTransaksi"><i class="fas fa-save"></i> Tambah Transaksi</button>
                </div>

                <!-- Filter -->
                <div class="calc-choice" style="margin-bottom: 20px;">
                    <h4><i class="fas fa-filter"></i> Filter Periode</h4>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <select id="filterMonth" class="input-field" style="width: auto;"><option value="all">Semua Waktu</option>
                            <option value="1">Jan</option><option value="2">Feb</option><option value="3">Mar</option><option value="4">Apr</option><option value="5">Mei</option><option value="6">Jun</option>
                            <option value="7">Jul</option><option value="8">Ags</option><option value="9">Sep</option><option value="10">Okt</option><option value="11">Nov</option><option value="12">Des</option>
                        </select>
                        <select id="filterYear" class="input-field" style="width: auto;"></select>
                        <button class="btn-calc" id="applyFilter"><i class="fas fa-search"></i> Filter</button>
                        <button class="btn-calc" id="resetFilter"><i class="fas fa-undo"></i> Reset</button>
                    </div>
                </div>

                <!-- Tabel Transaksi -->
                <div style="overflow-x: auto;">
                    <table id="expenseTable">
                        <thead><tr><th>ID</th><th>Tanggal</th><th>Deskripsi</th><th>Jenis</th><th>Kategori</th><th>Jumlah</th><th>Aksi</th></tr></thead>
                        <tbody id="expenseBody"></tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 2: Investment Portfolio -->
            <div id="tab-investment" class="tab-content" style="display:none;">
                <div class="input-panel">
                    <h3><i class="fas fa-chart-line"></i> Tambah Investasi Baru</h3>
                    <div class="input-grid">
                        <div class="input-field"><label>Nama Investasi</label><input type="text" id="investName" placeholder="Contoh: Reksadana, Saham A, Emas"></div>
                        <div class="input-field"><label>Jenis</label><select id="investType"><option value="Saham">📊 Saham</option><option value="Reksadana">📈 Reksadana</option><option value="Obligasi">📜 Obligasi</option><option value="Emas">🥇 Emas</option><option value="Properti">🏠 Properti</option><option value="Crypto">₿ Crypto</option></select></div>
                        <div class="input-field"><label>Nilai Investasi (Rp)</label><input type="number" id="investAmount" placeholder="Jumlah investasi"></div>
                        <div class="input-field"><label>Tanggal Beli</label><input type="date" id="investDate"></div>
                    </div>
                    <button class="btn-primary" id="btnTambahInvestasi"><i class="fas fa-plus"></i> Tambah Investasi</button>
                </div>

                <!-- Summary Investasi -->
                <div class="summary-cards" style="margin-bottom: 20px;">
                    <div class="summary-card"><div class="label">Total Portofolio</div><div class="amount" id="totalPortfolio">Rp 0</div></div>
                    <div class="summary-card"><div class="label">Jumlah Aset</div><div class="amount" id="totalAssets">0</div></div>
                    <div class="summary-card"><div class="label">Estimasi ROI (thn)</div><div class="amount" id="estRoi">0%</div></div>
                </div>

                <!-- Tabel Investasi -->
                <div style="overflow-x: auto;">
                    <table id="investmentTable">
                        <thead><tr><th>ID</th><th>Nama</th><th>Jenis</th><th>Nilai (Rp)</th><th>Tanggal Beli</th><th>Aksi</th></tr></thead>
                        <tbody id="investmentBody"></tbody>
                    </table>
                </div>
                <div class="formula-note" style="margin-top: 15px;">
                    💡 <strong>Korelasi dengan Aktuaria:</strong> Investasi membantu perencanaan dana pensiun, mengelola risiko keuangan, dan mendukung kemampuan membayar premi asuransi jangka panjang.
                </div>
            </div>

            <!-- TAB 3: Investment Calculator -->
            <div id="tab-calculator" class="tab-content" style="display:none;">
                <div class="input-panel">
                    <h3><i class="fas fa-calculator"></i> Kalkulator Proyeksi Investasi</h3>
                    <div class="input-grid">
                        <div class="input-field"><label>Modal Awal (Rp)</label><input type="number" id="calcPrincipal" placeholder="Jumlah investasi awal" value="10000000"></div>
                        <div class="input-field"><label>Setoran Bulanan (Rp)</label><input type="number" id="calcMonthly" placeholder="Tambahan per bulan" value="500000"></div>
                        <div class="input-field"><label>Return per Tahun (%)</label><input type="number" id="calcReturn" placeholder="Misal: 12" value="12"></div>
                        <div class="input-field"><label>Jangka Waktu (tahun)</label><input type="number" id="calcYears" placeholder="Lama investasi" value="10"></div>
                    </div>
                    <button class="btn-primary" id="btnCalculateInvest"><i class="fas fa-chart-line"></i> Hitung Proyeksi</button>
                </div>
                <div class="ai-panel">
                    <div class="result-item"><span>💰 Nilai Masa Depan</span><strong id="futureValue" style="color:#FFD700;font-size:1.2rem">Rp 0</strong></div>
                    <div class="result-item"><span>📈 Total Investasi</span><strong id="totalInvested">Rp 0</strong></div>
                    <div class="result-item"><span>✨ Keuntungan</span><strong id="totalProfit">Rp 0</strong></div>
                    <div class="result-item"><span>📊 CAGR (Compound Annual Growth Rate)</span><strong id="cagr">0%</strong></div>
                </div>
                <canvas id="investmentGrowthChart" style="max-height: 250px;"></canvas>
                <div class="formula-note" style="margin-top: 15px;">
                    📐 <strong>Rumus:</strong> FV = P × (1+r)^n + PMT × ((1+r)^n - 1)/r | r = return per tahun, n = jumlah tahun
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ==================== FUNGSI AKTUARIA ====================
    function hitungMuDariUsia(usia) { return 0.0005 * Math.exp(0.085 * usia); }
    function hitungSurvival(mu, t) { return Math.exp(-mu * t) * 100; }
    function hitungHarapanHidup(mu) { return 1 / mu; }
    function hitungPremiBerjangka(usia, n, manfaat, i) {
        let mu = hitungMuDariUsia(usia);
        let v = 1/(1 + i/100);
        let A = 0;
        for(let k=0; k<n; k++) A += Math.pow(v, k+1) * (1 - Math.exp(-mu)) * Math.exp(-mu * k);
        return manfaat * A;
    }
    function hitungKontinyu(usia, manfaat, i) {
        let mu = hitungMuDariUsia(usia);
        let delta = Math.log(1 + i/100);
        return manfaat * (mu / (delta + mu));
    }
    function hitungEndowmentMurni(usia, n, manfaat, i) {
        let mu = hitungMuDariUsia(usia);
        let v_n = Math.pow(1/(1 + i/100), n);
        let npx = Math.exp(-mu * n);
        return manfaat * v_n * npx;
    }
    
    // ==================== DATA LAB ====================
    let dataList = [];
    let nextId = 4;
    let currentCalcType = "survival";
    
    function initData() {
        dataList = [
            { id: 1, nama: "Usia 30", usia: 30, mu: 0.006404, premiTahunan: 500000, survival10: 93.8, premiTotal: 4579319, risk: "Low" },
            { id: 2, nama: "Usia 45", usia: 45, mu: 0.022916, premiTahunan: 1800000, survival10: 79.5, premiTotal: 15238918, risk: "Medium" },
            { id: 3, nama: "Usia 60", usia: 60, mu: 0.082011, premiTahunan: 5500000, survival10: 44.0, premiTotal: 42797038, risk: "High" }
        ];
        nextId = 4;
    }
    
    function hitungPremiTotal(mu, usia, premiTahunan) {
        if (!premiTahunan || isNaN(premiTahunan) || premiTahunan === 0) {
            if (usia <= 35) premiTahunan = 500000;
            else if (usia <= 50) premiTahunan = 1800000;
            else premiTahunan = 5500000;
        }
        let pvAnuitas = 0;
        for (let t = 0; t < 10; t++) pvAnuitas += Math.exp(-mu * t);
        return premiTahunan * pvAnuitas;
    }
    function hitungContinuousDisplay(mu) { return `μ = ${mu.toFixed(6)} | S(1) = ${(Math.exp(-mu)*100).toFixed(2)}%`; }
    function tentukanRisk(survivalPercent) { if (survivalPercent >= 85) return "Low"; if (survivalPercent >= 60) return "Medium"; return "High"; }
    
    function hitungUlangBaris(item) {
        item.survival10 = hitungSurvival(item.mu, 10);
        item.premiTotal = hitungPremiTotal(item.mu, item.usia, item.premiTahunan);
        item.continuous = hitungContinuousDisplay(item.mu);
        item.risk = tentukanRisk(item.survival10);
        return item;
    }
    
    function updateTable() {
        let tbody = document.getElementById('tableBody');
        let search = document.getElementById('searchInput')?.value.toLowerCase() || '';
        let filtered = dataList.filter(d => d.nama.toLowerCase().includes(search) || d.usia.toString().includes(search));
        let header = document.getElementById('dynamicColHeader');
        if (currentCalcType === "survival") header.innerHTML = "Survival 10y";
        else if (currentCalcType === "premi") header.innerHTML = "Premi (Total 10th)";
        else header.innerHTML = "Continuous (μ & S(1))";
        
        tbody.innerHTML = '';
        filtered.forEach(d => {
            let riskClass = d.risk === 'Low' ? 'low' : (d.risk === 'Medium' ? 'mid' : 'high');
            let dynamicValue = "";
            if (currentCalcType === "survival") dynamicValue = d.survival10.toFixed(1) + "%";
            else if (currentCalcType === "premi") dynamicValue = "Rp " + new Intl.NumberFormat('id-ID').format(Math.round(d.premiTotal));
            else dynamicValue = d.continuous;
            tbody.innerHTML += `<tr><td>${d.id}</td><td>${d.nama}</td><td>${d.usia}</td><td>${d.mu.toFixed(6)}</td><td>${dynamicValue}</td><td><span class="risk-badge risk-${riskClass}">${d.risk}</span></td><td><button class="btn-delete" onclick="hapusData(${d.id})"><i class="fas fa-trash"></i> Hapus</button></td></tr>`;
        });
    }
    
    function hitungUlangSemua() {
        currentCalcType = document.querySelector('input[name="calcType"]:checked').value;
        for (let i = 0; i < dataList.length; i++) dataList[i] = hitungUlangBaris(dataList[i]);
        updateTable();
    }
    
    function tambahData() {
        let nama = document.getElementById('newNama').value.trim();
        let usia = parseInt(document.getElementById('newUsia').value);
        let mu = parseFloat(document.getElementById('newMu').value);
        let premiTahunan = parseFloat(document.getElementById('newPremiTahunan').value);
        if (!nama || isNaN(usia) || isNaN(mu)) { alert("Harap isi Nama, Usia, dan μ!"); return; }
        if (isNaN(premiTahunan)) premiTahunan = 1000000;
        let newItem = { id: nextId++, nama, usia, mu, premiTahunan };
        dataList.push(hitungUlangBaris(newItem));
        document.getElementById('newNama').value = '';
        document.getElementById('newUsia').value = '';
        document.getElementById('newMu').value = '';
        document.getElementById('newPremiTahunan').value = '';
        updateTable();
    }
    
    function hapusData(id) { dataList = dataList.filter(d => d.id !== id); updateTable(); }
    function exportDataLabPDF() { let element = document.querySelector('#datalab .table-container'); html2pdf().from(element).set({ margin: 0.5, filename: 'Actuarial_Data_Lab.pdf' }).save(); }
    
    // ==================== FINANCE & INVESTMENT ====================
    let transactions = [];
    let investments = [];
    let nextTransId = 5;
    let nextInvestId = 5;
    let investmentGrowthChart = null;
    
    function initFinance() {
        const today = new Date().toISOString().split('T')[0];
        transactions = [
            { id: 1, date: today, description: "Gaji Bulanan", type: "income", category: "Umum", amount: 5000000 },
            { id: 2, date: today, description: "Makan Siang", type: "expense", category: "Makanan", amount: 50000 },
            { id: 3, date: today, description: "Transportasi", type: "expense", category: "Transportasi", amount: 30000 },
            { id: 4, date: today, description: "Bonus Project", type: "income", category: "Umum", amount: 1000000 }
        ];
        investments = [
            { id: 1, name: "Reksadana Syariah", type: "Reksadana", amount: 5000000, date: today },
            { id: 2, name: "Saham BBCA", type: "Saham", amount: 3000000, date: today },
            { id: 3, name: "Emas Batangan", type: "Emas", amount: 2000000, date: today },
            { id: 4, name: "Obligasi Negara", type: "Obligasi", amount: 4000000, date: today }
        ];
        nextTransId = 5;
        nextInvestId = 5;
    }
    
    function filterFinance() {
        let search = document.getElementById('financeSearch')?.value.toLowerCase() || '';
        let monthFilter = document.getElementById('filterMonth')?.value || 'all';
        let yearFilter = document.getElementById('filterYear')?.value || new Date().getFullYear().toString();
        return transactions.filter(t => {
            let matchSearch = t.description.toLowerCase().includes(search);
            let transDate = new Date(t.date);
            let matchMonth = (monthFilter === 'all') || (transDate.getMonth() + 1 === parseInt(monthFilter));
            let matchYear = transDate.getFullYear().toString() === yearFilter;
            return matchSearch && matchMonth && matchYear;
        });
    }
    
    function updateFinanceSummary() {
        let filtered = filterFinance();
        let totalIncome = filtered.filter(t => t.type === 'income').reduce((sum, t) => sum + t.amount, 0);
        let totalExpense = filtered.filter(t => t.type === 'expense').reduce((sum, t) => sum + t.amount, 0);
        let totalInvestment = investments.reduce((sum, i) => sum + i.amount, 0);
        let balance = totalIncome - totalExpense;
        document.getElementById('totalIncome').innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalIncome);
        document.getElementById('totalExpense').innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalExpense);
        document.getElementById('totalBalance').innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(balance);
        document.getElementById('totalInvestment').innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalInvestment);
        document.getElementById('totalPortfolio').innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalInvestment);
        document.getElementById('totalAssets').innerHTML = investments.length;
        let estRoi = totalInvestment > 0 ? ((totalInvestment * 0.12) / totalInvestment * 100).toFixed(1) : 0;
        document.getElementById('estRoi').innerHTML = estRoi + '%';
    }
    
    function updateExpenseTable() {
        let tbody = document.getElementById('expenseBody');
        let filtered = filterFinance();
        tbody.innerHTML = '';
        filtered.forEach(t => {
            let typeClass = t.type === 'income' ? 'type-income' : 'type-expense';
            let typeText = t.type === 'income' ? '💰 Pemasukan' : '💸 Pengeluaran';
            tbody.innerHTML += `<tr><td>${t.id}</td><td>${t.date}</td><td>${t.description}</td><td><span class="type-badge ${typeClass}">${typeText}</span></td><td>${t.category}</td><td style="color: ${t.type === 'income' ? '#34d399' : '#ef4444'}">Rp ${new Intl.NumberFormat('id-ID').format(t.amount)}</td><td><button class="btn-delete" onclick="hapusTransaksi(${t.id})"><i class="fas fa-trash"></i> Hapus</button></td></tr>`;
        });
        updateFinanceSummary();
    }
    
    function updateInvestmentTable() {
        let tbody = document.getElementById('investmentBody');
        tbody.innerHTML = '';
        investments.forEach(i => {
            tbody.innerHTML += `<tr><td>${i.id}</td><td>${i.name}</td><td><span class="type-badge type-investment">📈 ${i.type}</span></td><td style="color:#8B5CF6">Rp ${new Intl.NumberFormat('id-ID').format(i.amount)}</td><td>${i.date}</td><td><button class="btn-delete" onclick="hapusInvestasi(${i.id})"><i class="fas fa-trash"></i> Hapus</button></td></tr>`;
        });
        updateFinanceSummary();
    }
    
    function tambahTransaksi() {
        let date = document.getElementById('transDate').value || new Date().toISOString().split('T')[0];
        let description = document.getElementById('transDesc').value.trim();
        let type = document.getElementById('transType').value;
        let amount = parseFloat(document.getElementById('transAmount').value);
        let category = document.getElementById('transCategory').value;
        if (!description) { alert("Harap isi deskripsi!"); return; }
        if (isNaN(amount) || amount <= 0) { alert("Harap isi jumlah yang valid!"); return; }
        transactions.push({ id: nextTransId++, date, description, type, category, amount });
        document.getElementById('transDesc').value = '';
        document.getElementById('transAmount').value = '';
        updateExpenseTable();
    }
    
    function tambahInvestasi() {
        let name = document.getElementById('investName').value.trim();
        let type = document.getElementById('investType').value;
        let amount = parseFloat(document.getElementById('investAmount').value);
        let date = document.getElementById('investDate').value || new Date().toISOString().split('T')[0];
        if (!name) { alert("Harap isi nama investasi!"); return; }
        if (isNaN(amount) || amount <= 0) { alert("Harap isi nilai investasi yang valid!"); return; }
        investments.push({ id: nextInvestId++, name, type, amount, date });
        document.getElementById('investName').value = '';
        document.getElementById('investAmount').value = '';
        updateInvestmentTable();
    }
    
    function hapusTransaksi(id) { transactions = transactions.filter(t => t.id !== id); updateExpenseTable(); }
    function hapusInvestasi(id) { investments = investments.filter(i => i.id !== id); updateInvestmentTable(); }
    function exportFinancePDF() { let element = document.querySelector('#finance .table-container'); html2pdf().from(element).set({ margin: 0.5, filename: 'Laporan_Keuangan_Investasi.pdf' }).save(); }
    
    function initYearFilter() {
        let yearSelect = document.getElementById('filterYear');
        let currentYear = new Date().getFullYear();
        yearSelect.innerHTML = '';
        for (let y = currentYear - 2; y <= currentYear + 2; y++) {
            let option = document.createElement('option');
            option.value = y;
            option.textContent = y;
            if (y === currentYear) option.selected = true;
            yearSelect.appendChild(option);
        }
    }
    
    function applyFilter() { updateExpenseTable(); }
    function resetFilter() {
        document.getElementById('filterMonth').value = 'all';
        document.getElementById('filterYear').value = new Date().getFullYear().toString();
        document.getElementById('financeSearch').value = '';
        updateExpenseTable();
    }
    
    // Tab switching
    function switchFinanceTab(tabName) {
        document.querySelectorAll('.tab-content').forEach(tab => tab.style.display = 'none');
        document.getElementById(`tab-${tabName}`).style.display = 'block';
        document.querySelectorAll('.invest-tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelector(`.invest-tab-btn[data-tab="${tabName}"]`).classList.add('active');
        if (tabName === 'calculator') updateInvestmentCalculator();
    }
    
    // Investment Calculator
    function calculateInvestmentFuture() {
        let principal = parseFloat(document.getElementById('calcPrincipal').value) || 0;
        let monthly = parseFloat(document.getElementById('calcMonthly').value) || 0;
        let annualReturn = parseFloat(document.getElementById('calcReturn').value) / 100;
        let years = parseFloat(document.getElementById('calcYears').value) || 0;
        
        let totalInvested = principal + (monthly * 12 * years);
        let futureValue = principal * Math.pow(1 + annualReturn, years);
        if (monthly > 0) {
            let monthlyRate = annualReturn / 12;
            let months = years * 12;
            futureValue += monthly * ((Math.pow(1 + monthlyRate, months) - 1) / monthlyRate);
        }
        let profit = futureValue - totalInvested;
        let cagr = (Math.pow(futureValue / principal, 1/years) - 1) * 100;
        
        document.getElementById('futureValue').innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(futureValue));
        document.getElementById('totalInvested').innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(totalInvested));
        document.getElementById('totalProfit').innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(profit));
        document.getElementById('cagr').innerHTML = (cagr || 0).toFixed(2) + '%';
        
        // Update chart
        let yearsArr = [];
        let values = [];
        for (let y = 0; y <= years; y++) {
            yearsArr.push(y);
            let val = principal * Math.pow(1 + annualReturn, y);
            if (monthly > 0) {
                let monthlyRate = annualReturn / 12;
                let months = y * 12;
                val += monthly * ((Math.pow(1 + monthlyRate, months) - 1) / monthlyRate);
            }
            values.push(val);
        }
        let ctx = document.getElementById('investmentGrowthChart')?.getContext('2d');
        if (investmentGrowthChart) investmentGrowthChart.destroy();
        if (ctx) {
            investmentGrowthChart = new Chart(ctx, { type: 'line', data: { labels: yearsArr, datasets: [{ label: 'Nilai Investasi (Rp)', data: values, borderColor: '#8B5CF6', backgroundColor: 'rgba(139,92,246,0.1)', fill: true, tension: 0.4 }] }, options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { labels: { color: '#e8e8e8' } } }, scales: { x: { title: { display: true, text: 'Tahun', color: '#9ca3af' }, ticks: { color: '#9ca3af' } }, y: { ticks: { color: '#9ca3af' }, title: { display: true, text: 'Nilai (Rp)', color: '#9ca3af' } } } } });
        }
    }
    
    function updateInvestmentCalculator() { calculateInvestmentFuture(); }
    
    // ==================== MODULES ====================
    let simChart, p9Chart, p10Chart, p11Chart, mainChart, sensitivityChart;
    let compareMode = false;
    let currentMode = 'discrete';
    
    function updateSimulation() {
        let usia = parseFloat(document.getElementById('simAge').value);
        let mu = hitungMuDariUsia(usia);
        let i = parseFloat(document.getElementById('simI').value);
        let manfaat = 100000000;
        let survival10 = hitungSurvival(mu, 10);
        let harapan = hitungHarapanHidup(mu);
        let premi = currentMode === 'discrete' ? hitungPremiBerjangka(usia, 10, manfaat, i) : hitungKontinyu(usia, manfaat, i);
        document.getElementById('simAgeVal').innerText = usia;
        document.getElementById('simMuVal').innerText = mu.toFixed(6);
        document.getElementById('simIVal').innerText = i.toFixed(1);
        document.getElementById('simMuDisplay').innerHTML = mu.toFixed(6);
        document.getElementById('simPremi').innerHTML = 'Rp ' + new Intl.NumberFormat().format(Math.round(premi));
        document.getElementById('simSurvival').innerHTML = survival10.toFixed(2) + '%';
        document.getElementById('simHarapan').innerHTML = harapan.toFixed(1) + ' years';
        let markerPos = ((usia - 20) / 80) * 100;
        document.getElementById('timelineMarker').style.left = Math.max(0, Math.min(100, markerPos)) + '%';
        let ages = [], survivals = [];
        for(let a=20; a<=100; a++) { ages.push(a); let m = hitungMuDariUsia(a); survivals.push(hitungSurvival(m, a-usia)); }
        if(simChart) simChart.destroy();
        let ctx = document.getElementById('simChart').getContext('2d');
        simChart = new Chart(ctx, { type: 'line', data: { labels: ages, datasets: [{ label: 'Survival Probability (%)', data: survivals, borderColor: '#FFD700', backgroundColor: 'rgba(255,215,0,0.05)', fill: true, tension: 0.4 }] }, options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { labels: { color: '#e8e8e8' } } }, scales: { x: { ticks: { color: '#9ca3af' } }, y: { ticks: { color: '#9ca3af' } } } } });
        if(compareMode) updateComparison();
    }
    
    function updateSimulationManualMu() {
        let mu = parseFloat(document.getElementById('simMu').value);
        let i = parseFloat(document.getElementById('simI').value);
        let manfaat = 100000000;
        let survival10 = hitungSurvival(mu, 10);
        let harapan = hitungHarapanHidup(mu);
        let premi = currentMode === 'discrete' ? hitungPremiBerjangka(40, 10, manfaat, i) : hitungKontinyu(40, manfaat, i);
        document.getElementById('simMuVal').innerText = mu.toFixed(6);
        document.getElementById('simPremi').innerHTML = 'Rp ' + new Intl.NumberFormat().format(Math.round(premi));
        document.getElementById('simSurvival').innerHTML = survival10.toFixed(2) + '%';
        document.getElementById('simHarapan').innerHTML = harapan.toFixed(1) + ' years';
    }
    
    function setMode(mode) {
        currentMode = mode;
        document.querySelectorAll('.toggle-btn').forEach(btn => btn.classList.remove('active'));
        if(mode === 'discrete') document.querySelector('.toggle-btn[data-mode="discrete"]').classList.add('active');
        else document.querySelector('.toggle-btn[data-mode="continuous"]').classList.add('active');
        updateSimulation();
    }
    
    function toggleCompareMode() {
        compareMode = !compareMode;
        document.getElementById('compareSwitch').classList.toggle('active');
        document.getElementById('comparisonContainer').style.display = compareMode ? 'block' : 'none';
        if(compareMode) updateComparison();
    }
    
    function updateComparison() {
        let ages = [25, 40, 60];
        let i = parseFloat(document.getElementById('simI').value);
        let manfaat = 100000000;
        let cards = '';
        for(let age of ages) {
            let prem = currentMode === 'discrete' ? hitungPremiBerjangka(age, 10, manfaat, i) : hitungKontinyu(age, manfaat, i);
            let mu = hitungMuDariUsia(age);
            let surv = hitungSurvival(mu, 10);
            cards += `<div class="comp-card"><div style="font-size:1.2rem;color:#FFD700">Age ${age}</div><div>μ = ${mu.toFixed(5)}</div><div style="margin:10px 0">Premium: Rp ${new Intl.NumberFormat().format(Math.round(prem))}</div><div>Survival: ${surv.toFixed(1)}%</div><div style="font-size:0.7rem;color:#9ca3af">Risk: ${age>50?'High':'Medium'}</div></div>`;
        }
        document.getElementById('comparisonCards').innerHTML = cards;
    }
    
    function updateP9() {
        let usia = parseFloat(document.getElementById('p9Age').value);
        let mu = hitungMuDariUsia(usia);
        let t = parseFloat(document.getElementById('p9T').value);
        document.getElementById('p9AgeVal').innerText = usia;
        document.getElementById('p9TVal').innerText = t;
        let survival = hitungSurvival(mu, t);
        let harapan = hitungHarapanHidup(mu);
        let ages = [], survivals = [];
        for(let a=0; a<=100; a++) { ages.push(a); let m = hitungMuDariUsia(a); survivals.push(hitungSurvival(m, a)); }
        if(p9Chart) p9Chart.destroy();
        let ctx = document.getElementById('p9Chart').getContext('2d');
        p9Chart = new Chart(ctx, { type: 'line', data: { labels: ages, datasets: [{ label: 'S(x) Survival Probability', data: survivals, borderColor: '#FFD700', fill: true, backgroundColor: 'rgba(255,215,0,0.05)', tension: 0.4 }] }, options: { responsive: true, maintainAspectRatio: true } });
        document.getElementById('p9Result').innerHTML = `<div class="result-item"><span>ₜpₓ (${t} years)</span><strong style="color:#FFD700;font-size:1.2rem">${survival.toFixed(2)}%</strong></div><div class="result-item"><span>ₜqₓ (Mortality)</span><strong>${(100-survival).toFixed(2)}%</strong></div><div class="result-item"><span>eₓ (Life Expectancy)</span><strong>${harapan.toFixed(1)} years</strong></div><div class="result-item"><span>μ (Force of Mortality)</span><strong>${mu.toFixed(6)}</strong></div>`;
    }
    
    function updateP10() {
        let usia = parseFloat(document.getElementById('p10Age').value);
        let n = parseFloat(document.getElementById('p10N').value);
        let i = parseFloat(document.getElementById('p10I').value);
        let manfaat = 100000000;
        let mu = hitungMuDariUsia(usia);
        document.getElementById('p10AgeVal').innerText = usia;
        document.getElementById('p10NVal').innerText = n;
        document.getElementById('p10IVal').innerText = i.toFixed(1);
        let premi = hitungPremiBerjangka(usia, n, manfaat, i);
        let ages = [], premiums = [];
        for(let a=20; a<=80; a++) { ages.push(a); premiums.push(hitungPremiBerjangka(a, n, manfaat, i)); }
        if(p10Chart) p10Chart.destroy();
        let ctx = document.getElementById('p10Chart').getContext('2d');
        p10Chart = new Chart(ctx, { type: 'bar', data: { labels: ages, datasets: [{ label: 'Premium (Rp)', data: premiums, backgroundColor: '#FFD700', borderRadius: 8 }] }, options: { responsive: true, maintainAspectRatio: true } });
        document.getElementById('p10Result').innerHTML = `<div class="result-item"><span>Premi Tunggal (${n} tahun)</span><strong style="color:#FFD700;font-size:1.2rem">Rp ${new Intl.NumberFormat().format(Math.round(premi))}</strong></div><div class="result-item"><span>Faktor Aktuaria A</span><strong>${(premi/manfaat).toFixed(6)}</strong></div><div class="result-item"><span>μ (Force of Mortality)</span><strong>${mu.toFixed(6)}</strong></div>`;
    }
    
    function updateP11() {
        let usia = parseFloat(document.getElementById('p11Age').value);
        let n = parseFloat(document.getElementById('p11N').value);
        let i = parseFloat(document.getElementById('p11I').value);
        let manfaat = 100000000;
        let mu = hitungMuDariUsia(usia);
        let delta = Math.log(1 + i/100);
        document.getElementById('p11AgeVal').innerText = usia;
        document.getElementById('p11NVal').innerText = n;
        document.getElementById('p11IVal').innerText = i.toFixed(1);
        let kontinyu = hitungKontinyu(usia, manfaat, i);
        let endowment = hitungEndowmentMurni(usia, n, manfaat, i);
        let ages = [], kontinyuVals = [];
        for(let a=20; a<=80; a++) { ages.push(a); kontinyuVals.push(hitungKontinyu(a, manfaat, i)); }
        if(p11Chart) p11Chart.destroy();
        let ctx = document.getElementById('p11Chart').getContext('2d');
        p11Chart = new Chart(ctx, { type: 'line', data: { labels: ages, datasets: [{ label: 'Continuous Premium', data: kontinyuVals, borderColor: '#FFD700', fill: true, backgroundColor: 'rgba(255,215,0,0.05)', tension: 0.4 }] }, options: { responsive: true, maintainAspectRatio: true } });
        document.getElementById('p11Result').innerHTML = `<div class="result-item"><span>Āₓ (Kontinyu Seumur)</span><strong style="color:#FFD700;font-size:1.2rem">Rp ${new Intl.NumberFormat().format(Math.round(kontinyu))}</strong></div><div class="result-item"><span>Endowment Murni (${n} th)</span><strong>Rp ${new Intl.NumberFormat().format(Math.round(endowment))}</strong></div><div class="result-item"><span>Force of Interest δ</span><strong>${delta.toFixed(6)}</strong></div>`;
    }
    
    function initDashboardCharts() {
        let ages = [];
        let survData = [];
        for(let i=20; i<=90; i++) { ages.push(i); let mu = hitungMuDariUsia(i); survData.push(hitungSurvival(mu, 10)); }
        let ctx1 = document.getElementById('mainSurvivalChart')?.getContext('2d');
        if(ctx1) mainChart = new Chart(ctx1, { type: 'line', data: { labels: ages, datasets: [{ label: 'Survival 10 years (%)', data: survData, borderColor: '#FFD700', backgroundColor: 'rgba(255,215,0,0.05)', fill: true, tension: 0.4 }] }, options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { labels: { color: '#e8e8e8' } } }, scales: { x: { ticks: { color: '#9ca3af' } }, y: { ticks: { color: '#9ca3af' } } } } });
        let premiumByAge = [];
        for(let a=20; a<=70; a++) premiumByAge.push(hitungPremiBerjangka(a, 10, 100000000, 6));
        let ctx2 = document.getElementById('premiumSensitivityChart')?.getContext('2d');
        if(ctx2) sensitivityChart = new Chart(ctx2, { type: 'bar', data: { labels: Array.from({length:51}, (_,i)=>i+20), datasets: [{ label: 'Premium (Rp 100jt, 10yr term)', data: premiumByAge, backgroundColor: '#FFD700', borderRadius: 8 }] }, options: { responsive: true, maintainAspectRatio: true } });
        let mu40 = hitungMuDariUsia(40);
        let surv40 = hitungSurvival(mu40, 10);
        let ex40 = hitungHarapanHidup(mu40);
        let prem40 = hitungPremiBerjangka(40, 10, 100000000, 6);
        document.getElementById('statMu').innerHTML = mu40.toFixed(6);
        document.getElementById('statSurvival').innerHTML = surv40.toFixed(2) + '%';
        document.getElementById('statEx').innerHTML = ex40.toFixed(1);
        document.getElementById('statPremi').innerHTML = 'Rp ' + new Intl.NumberFormat().format(Math.round(prem40));
    }
    
    // Particles
    const pCanvas = document.getElementById('particlesCanvas');
    const pCtx = pCanvas.getContext('2d');
    let pWidth, pHeight, particles = [];
    function resizeParticles() { pWidth = window.innerWidth; pHeight = window.innerHeight; pCanvas.width = pWidth; pCanvas.height = pHeight; }
    window.addEventListener('resize', resizeParticles);
    resizeParticles();
    for(let i=0;i<150;i++) particles.push({ x:Math.random()*pWidth, y:Math.random()*pHeight, radius:Math.random()*2+1, alpha:Math.random()*0.5, speedX:(Math.random()-0.5)*0.3, speedY:(Math.random()-0.5)*0.3 });
    function animateParticles() {
        pCtx.clearRect(0,0,pWidth,pHeight);
        for(let p of particles) {
            pCtx.beginPath(); pCtx.arc(p.x,p.y,p.radius,0,Math.PI*2);
            pCtx.fillStyle = `rgba(255,215,0,${p.alpha*0.3})`;
            pCtx.fill();
            p.x += p.speedX; p.y += p.speedY;
            if(p.x<0) p.x=pWidth; if(p.x>pWidth) p.x=0;
            if(p.y<0) p.y=pHeight; if(p.y>pHeight) p.y=0;
        }
        requestAnimationFrame(animateParticles);
    }
    animateParticles();
    
    function updateDateTime() {
        let now = new Date();
        document.getElementById('datetime').innerHTML = now.toLocaleDateString('id-ID') + ' ' + now.toLocaleTimeString('id-ID');
        let dateInput = document.getElementById('transDate');
        if (dateInput && !dateInput.value) dateInput.value = now.toISOString().split('T')[0];
        let investDateInput = document.getElementById('investDate');
        if (investDateInput && !investDateInput.value) investDateInput.value = now.toISOString().split('T')[0];
    }
    setInterval(updateDateTime, 1000);
    updateDateTime();
    
    // Sidebar navigation
    document.querySelectorAll('.menu-item').forEach(item => {
        item.addEventListener('click', function() {
            document.querySelectorAll('.menu-item').forEach(m => m.classList.remove('active'));
            document.querySelectorAll('.page-content').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            document.getElementById(this.dataset.page).classList.add('active');
            document.getElementById('pageTitle').innerHTML = this.innerText.trim();
        });
    });
    
    // Tab navigation for finance
    document.querySelectorAll('.invest-tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            switchFinanceTab(this.dataset.tab);
        });
    });
    
    // Initialize all
    initData();
    for (let i = 0; i < dataList.length; i++) dataList[i] = hitungUlangBaris(dataList[i]);
    updateTable();
    initDashboardCharts();
    updateSimulation();
    updateP9();
    updateP10();
    updateP11();
    
    initFinance();
    initYearFilter();
    updateExpenseTable();
    updateInvestmentTable();
    updateInvestmentCalculator();
    
    // Event Listeners
    document.getElementById('searchInput')?.addEventListener('keyup', updateTable);
    document.getElementById('btnTambahData')?.addEventListener('click', tambahData);
    document.getElementById('btnHitungUlang')?.addEventListener('click', hitungUlangSemua);
    document.getElementById('btnTambahTransaksi')?.addEventListener('click', tambahTransaksi);
    document.getElementById('btnTambahInvestasi')?.addEventListener('click', tambahInvestasi);
    document.getElementById('btnCalculateInvest')?.addEventListener('click', calculateInvestmentFuture);
    document.getElementById('financeSearch')?.addEventListener('keyup', updateExpenseTable);
    document.getElementById('applyFilter')?.addEventListener('click', applyFilter);
    document.getElementById('resetFilter')?.addEventListener('click', resetFilter);
    document.getElementById('filterMonth')?.addEventListener('change', applyFilter);
    document.getElementById('filterYear')?.addEventListener('change', applyFilter);
    
    // Set default tab to cashflow
    switchFinanceTab('cashflow');
</script>
</body>
</html>