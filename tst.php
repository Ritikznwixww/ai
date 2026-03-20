<?php
// ==========================================
// 🕵️ API INSPECTOR TOOL
// ==========================================

// 1. PUT A VIDEO LINK HERE TO TEST
$test_url = "https://www.redtube.com/198820351"; // <--- CHANGE THIS

// 2. CONFIGURATION
define('API_KEY', '3c409435f781890e402cdf7312aa47f2a7e23594f5615ce524f8e711bc69acc5');
define('BASE_URL', 'https://www.xoffline.com');
define('COOKIE_FILE', __DIR__ . '/cookie.txt');

// ==========================================
// 🚀 LOGIC
// ==========================================
echo "<h1>🔍 Analyzing API Response...</h1>";
echo "Testing URL: <b>$test_url</b><br><hr>";

// STEP 1: GET COOKIES
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => BASE_URL . "/",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEJAR => COOKIE_FILE,
    CURLOPT_COOKIEFILE => COOKIE_FILE,
    CURLOPT_USERAGENT => "Mozilla/5.0 (Windows NT 10.0; Win64; x64)",
    CURLOPT_TIMEOUT => 15
]);
curl_exec($ch);
curl_close($ch);

// STEP 2: GET TOKEN
if (!file_exists(COOKIE_FILE)) die("❌ Error: Cookie file missing.");
$cookies = file_get_contents(COOKIE_FILE);
preg_match('/x-csrf-token\s+([^\s]+)/', $cookies, $matches);
$csrf = $matches[1] ?? null;

if (!$csrf) die("❌ Error: Could not find CSRF Token.");

// STEP 3: CALL API & DUMP RAW DATA
$ch = curl_init();
$payload = json_encode(["apiToken" => API_KEY, "apiValue" => $test_url]);

curl_setopt_array($ch, [
    CURLOPT_URL => BASE_URL . "/callDownloaderApi",
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE => COOKIE_FILE,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Origin: " . BASE_URL,
        "Referer: " . BASE_URL . "/",
        "X-CSRF-Token: " . $csrf,
        "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)"
    ],
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
curl_close($ch);

// ==========================================
// 📊 SHOW RESULTS
// ==========================================
$json = json_decode($response, true);

echo "<pre style='background:#f4f4f4; padding:20px; border:1px solid #ccc;'>";
if ($json) {
    echo "<strong>✅ RAW API RESPONSE:</strong>\n\n";
    print_r($json); 
} else {
    echo "❌ <strong>FAILED:</strong> Raw response below:\n";
    echo htmlspecialchars($response);
}
echo "</pre>";
?>