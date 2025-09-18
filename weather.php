<?php
header("Content-Type: application/json");

$apiKey = "d5bda2259962f72bca9c4c99da924b9e";  // Your API key (no extra symbols)
$city = isset($_GET['city']) ? urlencode($_GET['city']) : '';

if (!$city) {
    echo json_encode(["error" => "City not provided"]);
    exit;
}

// Cache folder
$cacheFile = "cache/" . md5($city) . ".json";
$cacheTime = 600; // 10 minutes

// Use cached data if available and fresh
if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
    echo file_get_contents($cacheFile);
    exit;
}

// Fetch data from OpenWeatherMap using cURL
$url = "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units=metric";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(["error" => curl_error($ch)]);
    curl_close($ch);
    exit;
}

curl_close($ch);

// If API failed
if (!$response) {
    echo json_encode(["error" => "No response from API"]);
    exit;
}

// Save response to cache
if (!file_exists("cache")) {
    mkdir("cache", 0777, true);
}
file_put_contents($cacheFile, $response);

// Output response
echo $response;
?>
