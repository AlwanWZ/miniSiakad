<!DOCTYPE html>
<html>
<head>
    <title>Calendar API Test</title>
    <meta charset="UTF-8">
</head>
<body>
    <h1>Calendar API Test</h1>
    <button onclick="testSaveEvent()">Test Save Event</button>
    <button onclick="testLoadEvents()">Test Load Events</button>
    <pre id="response"></pre>
    
    <script>
        function testSaveEvent() {
            const data = {
                title: 'Test Event',
                date: '2026-01-10',
                description: 'Testing from debug page',
                type: 'personal',
                color: '#3b82f6'
            };
            
            console.log('Sending:', data);
            
            fetch('/api/calendar/events', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            })
            .then(r => {
                console.log('Status:', r.status);
                return r.json();
            })
            .then(data => {
                console.log('Response:', data);
                document.getElementById('response').textContent = JSON.stringify(data, null, 2);
            })
            .catch(e => {
                console.error('Error:', e);
                document.getElementById('response').textContent = 'ERROR:\n' + e.message;
            });
        }
        
        function testLoadEvents() {
            fetch('/api/calendar/events', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(r => {
                console.log('Status:', r.status);
                return r.json();
            })
            .then(data => {
                console.log('Response:', data);
                document.getElementById('response').textContent = JSON.stringify(data, null, 2);
            })
            .catch(e => {
                console.error('Error:', e);
                document.getElementById('response').textContent = 'ERROR:\n' + e.message;
            });
        }
    </script>
</body>
</html>

