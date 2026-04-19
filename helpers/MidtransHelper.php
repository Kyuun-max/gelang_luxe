<?php
class MidtransHelper {
    
    public static function getSnapToken($params) {
        // Logika Otomatis: Cek apakah Production atau Sandbox
        $isProduction = (defined('MIDTRANS_IS_PRODUCTION') && MIDTRANS_IS_PRODUCTION);
        
        $url = $isProduction 
            ? 'https://app.midtrans.com/snap/v1/transactions' // URL ASLI (Uang Beneran)
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions'; // URL TESTING

        // Ambil Key dari Config
        $serverKeyString = trim(MIDTRANS_SERVER_KEY);
        
        // Encode Key
        $authHeader = base64_encode($serverKeyString . ':');

        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Basic ' . $authHeader
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        // Bypass SSL (Penting untuk XAMPP)
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        
        // Paksa TLS 1.2
        curl_setopt($ch, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        // Debugging jika Gagal
        if ($httpCode != 201) {
            echo "<h3>Gagal Request ke Midtrans ($httpCode)</h3>";
            if ($isProduction) echo "<p class='text-danger'><b>Mode: PRODUCTION (LIVE)</b></p>";
            else echo "<p class='text-warning'><b>Mode: SANDBOX (TEST)</b></p>";
            
            echo "<b>Pesan Error:</b><pre>";
            print_r(json_decode($response, true));
            echo "</pre>";
            die();
        }

        $data = json_decode($response, true);
        return $data['token'];
    }
}
?>