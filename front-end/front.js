// API URL - Make sure to adjust it according to your file path
const API_URL = '/back-end/api.php';

// Function to display results
function showResult(message, type = 'info') {
    const resultDiv = document.getElementById('result');
    resultDiv.innerHTML = `<div class="${type}">${message}</div>`;
}

// Function to display results as formatted JSON
function showJsonResult(data, title = 'Result:') {
    const resultDiv = document.getElementById('result');
    resultDiv.innerHTML = `
        <strong>${title}</strong>
        <pre>${JSON.stringify(data, null, 2)}</pre>
    `;
}

// Function to display an error
function showError(error) {
    showResult(`❌ Error: ${error}`, 'error');
}

// Function to display success
function showSuccess(message) {
    showResult(`✅ ${message}`, 'success');
}

// 1. Function to create new data
async function createData() {
    const key = document.getElementById('key').value;
    const value = document.getElementById('value').value;
    const ttl = document.getElementById('ttl').value;

    if (!key || !value || !ttl) {
        showError('All fields are required');
        return;
    }

    try {
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                key: key,
                value: value,
                ttl: parseInt(ttl)
            })
        });

        const data = await response.json();

        if (response.ok) {
            showSuccess(data.message);
            clearForm();
        } else {
            showError(data.error);
        }
    } catch (error) {
        showError('Connection error: ' + error.message);
    }
}

// 2. Function to retrieve data
async function getData() {
    const key = document.getElementById('getKey').value;

    if (!key) {
        showError('Please enter the key');
        return;
    }

    try {
        const response = await fetch(`${API_URL}?key=${encodeURIComponent(key)}`);
        const data = await response.json();

        if (response.ok) {
            showJsonResult(data, 'Data found:');
        } else {
            showError(data.error);
        }
    } catch (error) {
        showError('Connection error: ' + error.message);
    }
}

// 3. Function to update data
async function updateData() {
    const key = document.getElementById('key').value;
    const value = document.getElementById('value').value;
    const ttl = document.getElementById('ttl').value;

    if (!key || !value || !ttl) {
        showError('All fields are required');
        return;
    }

    try {
        const response = await fetch(API_URL, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                key: key,
                value: value,
                ttl: parseInt(ttl)
            })
        });

        const data = await response.json();

        if (response.ok) {
            showSuccess(data.message);
            clearForm();
        } else {
            showError(data.error);
        }
    } catch (error) {
        showError('Connection error: ' + error.message);
    }
}

// 4. Function to delete data
async function deleteData() {
    const key = document.getElementById('getKey').value;

    if (!key) {
        showError('Please enter the key');
        return;
    }

    if (!confirm(`Are you sure you want to delete the key "${key}"?`)) {
        return;
    }

    try {
        const response = await fetch(`${API_URL}?key=${encodeURIComponent(key)}`, {
            method: 'DELETE'
        });

        const data = await response.json();

        if (response.ok) {
            showSuccess(data.message);
            document.getElementById('getKey').value = '';
        } else {
            showError(data.error);
        }
    } catch (error) {
        showError('Connection error: ' + error.message);
    }
}

// Function to clear form fields
function clearForm() {
    document.getElementById('key').value = '';
    document.getElementById('value').value = '';
    document.getElementById('ttl').value = '60';
}

// Log message when interface is ready
window.onload = function() {
    console.log('✅ Cache system interface is ready');
};
