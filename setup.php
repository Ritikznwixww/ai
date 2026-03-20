<?php
require_once 'config.php';

// Check if user forgot to change the URL
if (strpos(WEBHOOK_URL, 'YOUR-DOMAIN-HERE') !== false) {
    die("❌ <b>ERROR:</b> You forgot to edit 'WEBHOOK_URL' in config.php!<br>Please put your actual website link there.");
}

// Prepare the Webhook Request
$url = TG_API . "setWebhook?url=" . WEBHOOK_URL;

// Send Request to Telegram
$result = file_get_contents($url);
$response = json_decode($result, true);

// Show Result
echo "<h1>🤖 Bot Connection Status</h1>";

if ($response['ok']) {
    echo "<h2 style='color:green'>✅ SUCCESS!</h2>";
    echo "<p>Bot is now connected to: <b>" . WEBHOOK_URL . "</b></p>";
    echo "<p>You can now go to Telegram and start your bot.</p>";
} else {
    echo "<h2 style='color:red'>❌ FAILED</h2>";
    echo "<p><b>Telegram said:</b> " . $response['description'] . "</p>";
    echo "<hr>";
    echo "<h3>Troubleshooting:</h3>";
    echo "<ul>";
    echo "<li>Does your URL start with <b>https://</b>? (Required)</li>";
    echo "<li>Is the Token correct?</li>";
    echo "</ul>";
}
?>