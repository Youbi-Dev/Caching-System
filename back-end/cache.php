<?php
// Data storage file
$cache_file = 'cache_data.json';

// Function to load data from file
function loadCache() {
    global $cache_file;
    
    if (!file_exists($cache_file)) {
        return [];
    }
    
    $data = file_get_contents($cache_file);
    $cache = json_decode($data, true);
    
    if ($cache === null) {
        return [];
    }
    
    return $cache;
}

// Function to save data to file
function saveCache($cache) {
    global $cache_file;
    $json_data = json_encode($cache, JSON_PRETTY_PRINT);
    file_put_contents($cache_file, $json_data);
}

// Function to clean expired data
function cleanExpired() {
    $cache = loadCache();
    $now = time();
    $changed = false;
    
    foreach ($cache as $key => $item) {
        if ($now > $item['expires_at']) {
            unset($cache[$key]);
            $changed = true;
        }
    }
    
    if ($changed) {
        saveCache($cache);
    }
}

// Function to add or update data
function setCache($key, $value, $ttl) {
    $cache = loadCache();
    
    $cache[$key] = [
        'value' => $value,
        'expires_at' => time() + $ttl
    ];
    
    saveCache($cache);
    return true;
}

// Function to retrieve data
function getCache($key) {
    cleanExpired();
    $cache = loadCache();
    
    if (isset($cache[$key])) {
        return $cache[$key]['value'];
    }
    
    return null;
}

// Function to delete data
function deleteCache($key) {
    $cache = loadCache();
    
    if (isset($cache[$key])) {
        unset($cache[$key]);
        saveCache($cache);
        return true;
    }
    
    return false;
}

// Function to check if data exists
function hasCache($key) {
    cleanExpired();
    $cache = loadCache();
    return isset($cache[$key]);
}
?>
