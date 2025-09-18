<?php
require_once 'vendor/autoload.php';

$client = new Google\Client();

$client->setRedirectUri('');

// Tambah semua scope yang dibutuhkan
$client->addScope([
    Google\Service\Gmail::GMAIL_SEND,
    Google\Service\Gmail::GMAIL_READONLY,
    Google\Service\Gmail::GMAIL_COMPOSE,
    'https://www.googleapis.com/auth/userinfo.email',
    'https://www.googleapis.com/auth/userinfo.profile'
]);

$client->setAccessType('offline');
$client->setPrompt('consent');

// PERBAIKAN: Parse command line arguments dengan benar
$authCode = null;
if (isset($argv[1])) {
    // Cek apakah argumen dimulai dengan 'code='
    if (strpos($argv[1], 'code=') === 0) {
        $authCode = substr($argv[1], 5); // Ambil setelah 'code='
    } else {
        $authCode = $argv[1]; // Langsung ambil sebagai code
    }
}

if (!$authCode) {
    $authUrl = $client->createAuthUrl();
    echo "=== GMAIL API OAUTH SETUP ===\n\n";
    echo "1. Buka URL ini di browser:\n";
    echo $authUrl . "\n\n";
    echo "2. Login dengan akun Gmail admin\n";
    echo "3. Accept semua permissions yang diminta\n";
    echo "4. Copy code dari URL callback\n";
    echo "5. Jalankan salah satu:\n";
    echo "   php oauth-setup.php \"4/0AUJR-x78C8h9hd...\"\n";
    echo "   atau\n";
    echo "   php oauth-setup.php \"code=4/0AUJR-x78C8h9hd...\"\n\n";
    echo "PENTING: Pastikan accept SEMUA permissions!\n";
} else {
    try {
        echo "Getting access token...\n";
        echo "Using code: " . substr($authCode, 0, 20) . "...\n\n";
        
        $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);
        
        if (isset($accessToken['error'])) {
            echo "ERROR: " . $accessToken['error_description'] . "\n";
            exit;
        }
        
        echo "\n=== TOKEN BERHASIL DIDAPAT ===\n";
        echo "Access Token: " . substr($accessToken['access_token'], 0, 50) . "...\n\n";
        
        if (isset($accessToken['refresh_token'])) {
            echo "Refresh Token: " . substr($accessToken['refresh_token'], 0, 50) . "...\n\n";
        } else {
            echo "WARNING: Refresh token tidak ada. Coba revoke akses di Google Account dan ulangi.\n\n";
        }
        
        echo "=== UPDATE .ENV FILE ===\n";
        echo "GMAIL_ACCESS_TOKEN=" . $accessToken['access_token'] . "\n";
        if (isset($accessToken['refresh_token'])) {
            echo "GMAIL_REFRESH_TOKEN=" . $accessToken['refresh_token'] . "\n";
        }
        echo "\n";
        
        // Test connection langsung
        echo "=== TESTING CONNECTION ===\n";
        $client->setAccessToken($accessToken);
        $service = new Google\Service\Gmail($client);
        $profile = $service->users->getProfile('me');
        echo "✅ SUCCESS! Email: " . $profile->getEmailAddress() . "\n";
        echo "✅ Total Messages: " . $profile->getMessagesTotal() . "\n\n";
        
        echo "Sekarang update .env file dengan token di atas!\n";
        
    } catch (Exception $e) {
        echo "ERROR: " . $e->getMessage() . "\n";
        echo "Debug info: " . $e->getTraceAsString() . "\n";
    }
}
?>