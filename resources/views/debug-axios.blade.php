<!DOCTYPE html>
<html>
<head>
    <title>Debug Axios Test</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .test-btn { padding: 10px 20px; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer; margin: 10px 0; }
        .test-btn:hover { background: #2563eb; }
        .result { margin-top: 20px; padding: 15px; background: #f0f0f0; border-left: 4px solid #3b82f6; border-radius: 4px; }
        .error { border-left-color: #ef4444; background: #fee2e2; }
        .success { border-left-color: #10b981; background: #d1fae5; }
        pre { background: #1e1e1e; color: #d4d4d4; padding: 10px; border-radius: 4px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Debug Axios Test</h1>
        <p>Test apakah axios berfungsi dan backend menerima data</p>

        <button class="test-btn" onclick="testAxios()">
            <i class="fas fa-rocket"></i> Test Axios
        </button>

        <button class="test-btn" onclick="testAnnouncement()">
            <i class="fas fa-bullhorn"></i> Test Create Announcement
        </button>

        <div id="result"></div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // Check if axios exists
        console.log('Checking axios...', typeof window.axios);

        async function testAxios() {
            const resultDiv = document.getElementById('result');
            resultDiv.innerHTML = '<div class="result"><i class="fas fa-spinner fa-spin"></i> Testing...</div>';

            try {
                const response = await window.axios.post('/debug/test-announcement-submit', {
                    test: 'data',
                    timestamp: new Date().toISOString()
                });

                resultDiv.innerHTML = `
                    <div class="result success">
                        <h3>✓ Axios Test Sukses!</h3>
                        <pre>${JSON.stringify(response.data, null, 2)}</pre>
                    </div>
                `;
                console.log('Axios response:', response.data);
            } catch (error) {
                console.error('Axios error:', error);
                resultDiv.innerHTML = `
                    <div class="result error">
                        <h3>✗ Axios Test Gagal!</h3>
                        <pre>${error.message}\n${error.response ? JSON.stringify(error.response.data, null, 2) : 'No response'}</pre>
                    </div>
                `;
            }
        }

        async function testAnnouncement() {
            const resultDiv = document.getElementById('result');
            resultDiv.innerHTML = '<div class="result"><i class="fas fa-spinner fa-spin"></i> Creating announcement...</div>';

            const formData = {
                title: 'Test Announcement ' + Date.now(),
                content: 'Test content from debug page',
                category: 'Test',
                target_role: 'all',
                status: 'published',
                start_date: new Date().toISOString().split('T')[0],
                end_date: null,
                is_important: 0
            };

            console.log('Submitting:', formData);

            try {
                const response = await window.axios.post('/announcements', formData);

                resultDiv.innerHTML = `
                    <div class="result success">
                        <h3>✓ Announcement Created!</h3>
                        <pre>${JSON.stringify(response.data, null, 2)}</pre>
                    </div>
                `;
                console.log('Announcement response:', response.data);
            } catch (error) {
                console.error('Announcement error:', error);
                resultDiv.innerHTML = `
                    <div class="result error">
                        <h3>✗ Failed to create announcement!</h3>
                        <pre>${error.message}\n${error.response ? JSON.stringify(error.response.data, null, 2) : 'No response'}</pre>
                    </div>
                `;
            }
        }

        // Auto-check if axios available
        if (typeof window.axios === 'undefined') {
            console.warn('Axios not found! Waiting...');
            setTimeout(() => {
                console.log('Axios now available:', typeof window.axios);
            }, 2000);
        } else {
            console.log('Axios is available!');
        }
    </script>
</body>
</html>
