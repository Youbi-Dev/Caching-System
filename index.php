<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/front-end/front.css">
    <title>Cache System</title>
</head>
<body>
    <div class="container">
        <h1>Cache System</h1>
        
        <!-- Section: Add New Data -->
        <div class="form-section">
            <h2>➕ Add New Data</h2>
            <div class="form-group">
                <label for="key">Key:</label>
                <input type="text" id="key" placeholder="Example: username">
            </div>
            <div class="form-group">
                <label for="value">Value:</label>
                <input type="text" id="value" placeholder="Example: Ahmed">
            </div>
            <div class="form-group">
                <label for="ttl">Time To Live (TTL) in seconds:</label>
                <input type="number" id="ttl" value="60" placeholder="Example: 60">
            </div>
            <div class="actions">
                <button onclick="createData()">💾 Save Data</button>
                <button onclick="updateData()" class="btn-get">✏️ Update Data</button>
            </div>
        </div>
        
        <!-- Section: Retrieve Data -->
        <div class="form-section">
            <h2>🔍 Retrieve Data</h2>
            <div class="form-group">
                <label for="getKey">Key:</label>
                <input type="text" id="getKey" placeholder="Enter key to search">
            </div>
            <div class="actions">
                <button onclick="getData()" class="btn-get">🔎 Get Data</button>
                <button onclick="deleteData()" class="btn-delete">🗑️ Delete Data</button>
            </div>
        </div>
        
        <!-- Section: Results -->
        <div class="form-section">
            <h2>📊 Results</h2>
            <div id="result" class="result">
                <p>Results will appear here...</p>
            </div>
        </div>
    </div>

    <script src="/front-end/front.js"></script>
</body>
</html>
