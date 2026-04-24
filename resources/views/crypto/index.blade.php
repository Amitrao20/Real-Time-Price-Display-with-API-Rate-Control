<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real-Time Cryptocurrency Price Tracker</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }

        header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .quota-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .quota-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .quota-item {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }

        .quota-item h3 {
            font-size: 0.9em;
            opacity: 0.9;
            margin-bottom: 5px;
        }

        .quota-item .value {
            font-size: 2em;
            font-weight: bold;
        }

        .prices-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .prices-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.5em;
        }

        .controls {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .controls input {
            padding: 10px 15px;
            border: 2px solid #667eea;
            border-radius: 5px;
            font-size: 1em;
        }

        .controls button {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background 0.3s;
        }

        .controls button:hover {
            background: #764ba2;
        }

        .price-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .price-table thead {
            background: #f5f5f5;
        }

        .price-table th {
            padding: 15px;
            text-align: left;
            color: #333;
            font-weight: 600;
            border-bottom: 2px solid #ddd;
        }

        .price-table td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            color: #555;
        }

        .price-table tr:hover {
            background: #f9f9f9;
        }

        .price-row {
            color: #333;
        }

        .price-row.loading {
            opacity: 0.6;
        }

        .symbol {
            font-weight: 600;
            color: #667eea;
        }

        .price {
            font-family: 'Courier New', monospace;
            font-weight: 500;
        }

        .time {
            color: #999;
            font-size: 0.9em;
        }

        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 8px;
        }

        .status-indicator.active {
            background: #4caf50;
            animation: pulse 2s infinite;
        }

        .status-indicator.inactive {
            background: #f44336;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        .error-message {
            background: #f44336;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            display: none;
        }

        .success-message {
            background: #4caf50;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            display: none;
        }

        .endpoint-status {
            background: #e0f2ff;
            color: #0d47a1;
            border: 1px solid #90caf9;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .endpoint-status.warning {
            background: #fff4e5;
            color: #b35900;
            border-color: #ffcc80;
        }

        .endpoint-status.error {
            background: #ffebee;
            color: #c62828;
            border-color: #ef9a9a;
        }

        .endpoint-status.success {
            background: #e8f5e9;
            color: #2e7d32;
            border-color: #a5d6a7;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 10px;
            vertical-align: middle;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            color: #1976d2;
        }

        .countdown {
            color: #667eea;
            font-weight: bold;
        }

        .tab-section {
            margin-top: 30px;
        }

        .tabs {
            display: flex;
            border-bottom: 2px solid #ddd;
            margin-bottom: 20px;
        }

        .tabs button {
            padding: 12px 20px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1em;
            color: #999;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }

        .tabs button.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1em;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
            font-family: 'Courier New', monospace;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .quota-info {
                grid-template-columns: 1fr;
            }

            .price-table {
                font-size: 0.9em;
            }

            .price-table th,
            .price-table td {
                padding: 10px;
            }

            header h1 {
                font-size: 1.8em;
            }

            .controls {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Real-Time Cryptocurrency Price Tracker</h1>
        </header>

        <!-- Quota Information -->
        <div class="quota-section">
            <div class="quota-info">
                <div class="quota-item">
                    <h3>API Calls Today</h3>
                    <div class="value" id="totalCalls">0</div>
                </div>
                <div class="quota-item">
                    <h3>Remaining Calls</h3>
                    <div class="value" id="remainingCalls">3000</div>
                </div>
                <div class="quota-item">
                    <h3>Daily Limit</h3>
                    <div class="value">3000</div>
                </div>
                <div class="quota-item">
                    <h3>Status</h3>
                    <div class="value">
                        <span class="status-indicator active"></span>
                        <span id="statusText">Active</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Prices Section -->
        <div class="prices-section">
            <h2>Cryptocurrency Prices</h2>

            <div class="info-box">
                <strong>ℹInfo:</strong> Prices update every 60 seconds. The next update will occur in 
                <span class="countdown" id="updateCountdown">60</span> seconds. Your browser must remain active to receive updates.
            </div>

            

            <table class="price-table">
                <thead>
                    <tr>
                        <th>Symbol</th>
                        <th>Bid Price</th>
                        <th>Ask Price</th>
                        <th>Last Updated</th>
                    </tr>
                </thead>
                <tbody id="priceTableBody">
                    <tr id="loading-row">
                        <td colspan="4" style="text-align: center; padding: 20px;">
                            <span class="loading-spinner"></span>
                            Loading initial data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>


    </div>

    <script>
        // Configuration
        const CONFIG = {
            UPDATE_INTERVAL: 60, // seconds
            API_ENDPOINT: '/api/crypto/price',
            QUOTA_ENDPOINT: '/api/crypto/quota',
            SYMBOLS: ['BTCUSDT', 'ETHUSDT'],
            AUTO_UPDATE_ENABLED: true,
        };

        // State
        let updateTimer = null;
        let quotaTimer = null;
        let countdownTimer = null;
        let secondsUntilUpdate = CONFIG.UPDATE_INTERVAL;
        let nextUpdateTime = null;
        let isPageActive = true;
        let logs = [];

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            initializeApp();
        });

        // Tab visibility API to detect when user leaves tab
        document.addEventListener('visibilitychange', function() {
            isPageActive = !document.hidden;
            if (isPageActive) {
                log('Tab became active - resuming updates');
                startCountdown();
            } else {
                log('Tab became inactive - pausing updates');
                if (countdownTimer) clearInterval(countdownTimer);
            }
        });

        function initializeApp() {
            log('Initializing Crypto Price Tracker...');
            
            // Load initial prices
            loadAllPrices();
            
            // Load quota info
            updateQuotaInfo();
            
            // Setup timers
            startCountdown();
            
            // Update quota every 10 seconds
            quotaTimer = setInterval(updateQuotaInfo, 10000);
            
            log(' Application initialized successfully');
        }

        function startCountdown() {
            if (!isPageActive) return;

            if (!nextUpdateTime || nextUpdateTime <= Date.now()) {
                nextUpdateTime = Date.now() + CONFIG.UPDATE_INTERVAL * 1000;
            }

            updateCountdownDisplay();

            if (countdownTimer) clearInterval(countdownTimer);

            countdownTimer = setInterval(() => {
                if (!isPageActive) return;

                const remainingMs = nextUpdateTime - Date.now();
                secondsUntilUpdate = Math.max(0, Math.ceil(remainingMs / 1000));
                updateCountdownDisplay();

                if (remainingMs <= 0) {
                    clearInterval(countdownTimer);
                    if (CONFIG.AUTO_UPDATE_ENABLED && isPageActive) {
                        log('Auto-update triggered');
                        loadAllPrices();
                        nextUpdateTime = Date.now() + CONFIG.UPDATE_INTERVAL * 1000;
                        startCountdown();
                    }
                }
            }, 1000);
        }

        function updateCountdownDisplay() {
            document.getElementById('updateCountdown').textContent = secondsUntilUpdate;
        }

        function loadAllPrices() {
            if (!CONFIG.AUTO_UPDATE_ENABLED) return;

            const symbols = CONFIG.SYMBOLS;
            
            symbols.forEach(symbol => {
                fetchPrice(symbol);
            });
        }

        function fetchPrice(symbol) {
            if (!isPageActive && CONFIG.AUTO_UPDATE_ENABLED) return;

            const row = document.getElementById(`row-${symbol}`);
            if (row) row.classList.add('loading');

            fetch(`${CONFIG.API_ENDPOINT}?symbol=${symbol}`)
                .then(response => response.json())
                .then(data => {
                    if (data.data) {
                        updatePriceRow(symbol, data.data, data.quota, data.from_cache);
                    }

                    if (data.success) {
                        if (data.from_cache) {
                            setEndpointStatus(`${symbol}: Cached price shown (API not refreshed)`, 'warning');
                        } else {
                            setEndpointStatus(`${symbol}: Live API price updated`, 'success');
                        }
                        log(`${symbol}: ${data.message}`);
                    } else {
                        setEndpointStatus(`${symbol}: ${data.message}`, 'error');
                        log(`${symbol}: Fallback - ${data.message}`);
                        showError(`Warning for ${symbol}: ${data.message}`);
                    }

                    updateQuotaDisplay(data.quota);
                })
                .catch(error => {
                    setEndpointStatus(`${symbol}: Network error, showing last cached data`, 'error');
                    log(` ${symbol}: Network error - ${error.message}`);
                    showError(`Network error for ${symbol}`);
                })
                .finally(() => {
                    if (row) row.classList.remove('loading');
                });
        }

        function setEndpointStatus(message, type = 'info') {
            const statusEl = document.getElementById('endpointStatus');
            if (!statusEl) return;

            statusEl.textContent = `Status: ${message}`;
            statusEl.className = `endpoint-status ${type}`;
        }

        function updatePriceRow(symbol, priceData, quota, fromCache) {
            let row = document.getElementById(`row-${symbol}`);
            
            if (!row) {
                // Create new row
                const tbody = document.getElementById('priceTableBody');
                if (document.getElementById('loading-row')) {
                    document.getElementById('loading-row').remove();
                }
                row = document.createElement('tr');
                row.id = `row-${symbol}`;
                row.className = 'price-row';
                tbody.appendChild(row);
            }

            row.innerHTML = `
                <td><span class="symbol">${symbol}</span></td>
                <td><span class="price">$${parseFloat(priceData.bid_price).toFixed(8)}</span></td>
                <td><span class="price">$${parseFloat(priceData.ask_price).toFixed(8)}</span></td>
                <td><span class="time">${priceData.last_updated}</span></td>
            `;
        }

        function updateQuotaInfo() {
            fetch(CONFIG.QUOTA_ENDPOINT)
                .then(response => response.json())
                .then(data => {
                    updateQuotaDisplay(data.quota);
                })
                .catch(error => console.error('Quota fetch error:', error));
        }

        function updateQuotaDisplay(quota) {
            if (!quota) return;

            document.getElementById('totalCalls').textContent = quota.total_calls;
            document.getElementById('remainingCalls').textContent = quota.remaining_calls;

            const statusEl = document.getElementById('statusText');
            const indicator = document.querySelector('.status-indicator');

            if (quota.is_limit_reached) {
                statusEl.textContent = 'Limit Reached';
                indicator.className = 'status-indicator inactive';
            } else {
                statusEl.textContent = 'Active';
                indicator.className = 'status-indicator active';
            }
        }



        function showError(message) {
            const errorEl = document.getElementById('errorMessage');
            errorEl.textContent = ' ' + message;
            errorEl.style.display = 'block';
            setTimeout(() => {
                errorEl.style.display = 'none';
            }, 5000);
        }

        function showSuccess(message) {
            const successEl = document.getElementById('successMessage');
            successEl.textContent = ' ' + message;
            successEl.style.display = 'block';
            setTimeout(() => {
                successEl.style.display = 'none';
            }, 5000);
        }

        function log(message) {
            const timestamp = new Date().toLocaleTimeString();
            logs.unshift(`[${timestamp}] ${message}`);
            
            // Keep only last 50 logs
            if (logs.length > 50) logs.pop();
        }

        function clearLogs() {
            logs = [];
        }
    </script>
</body>
</html>
