<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Диагностика сервера</h1>";

echo "<h3>1. PHP версия: " . phpversion() . "</h3>";

$folders = [
    __DIR__ . '/api',
    __DIR__ . '/api/data',
    __DIR__ . '/uploads'
];

foreach ($folders as $folder) {
    echo "<p>Папка " . basename(dirname($folder)) . "/" . basename($folder) . ": ";
    if (file_exists($folder)) {
        echo "✅ существует, права: " . substr(sprintf('%o', fileperms($folder)), -4);
        if (!is_writable($folder)) {
            echo " ⚠️ НЕТ ПРАВ НА ЗАПИСЬ!";
        }
    } else {
        echo "❌ НЕ СУЩЕСТВУЕТ!";
    }
    echo "</p>";
}

echo "<h3>3. Проверка API/config.php</h3>";
if (file_exists(__DIR__ . '/api/config.php')) {
    echo "✅ config.php существует<br>";
    require_once __DIR__ . '/api/config.php';
    echo "✅ config.php загружен<br>";
    
    $dataFiles = ['categories.json', 'products.json', 'experts.json', 'settings.json'];
    foreach ($dataFiles as $file) {
        $path = DATA_DIR . $file;
        if (file_exists($path)) {
            $size = filesize($path);
            echo "✅ $file создан (размер: $size байт)<br>";
        } else {
            echo "❌ $file НЕ создан!<br>";
        }
    }
} else {
    echo "❌ config.php НЕ НАЙДЕН!<br>";
}

echo "<h3>4. Проверка API endpoints</h3>";

$testUrls = [
    '/api/categories.php',
    '/api/products.php',
    '/api/experts.php',
    '/api/settings.php'
];

foreach ($testUrls as $url) {
    $fullUrl = "http://" . $_SERVER['HTTP_HOST'] . $url;
    echo "<p>$url: ";
    
    $ch = curl_init($fullUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200) {
        echo "✅ HTTP $httpCode - работает";
        $preview = substr($response, 0, 100);
        echo "<br><small>→ " . htmlspecialchars($preview) . "...</small>";
    } else {
        echo "❌ HTTP $httpCode - НЕ РАБОТАЕТ";
    }
    echo "</p>";
}

echo "<h3>5. Проверка сессий</h3>";
session_start();
$_SESSION['test'] = 'working';
echo "Сессия работает: " . ($_SESSION['test'] == 'working' ? '✅ да' : '❌ нет');
?>