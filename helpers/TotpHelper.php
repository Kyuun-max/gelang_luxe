<?php
require_once PROJECT_ROOT . DS . 'vendor' . DS . 'autoload.php';

use Sonata\GoogleAuthenticator\GoogleAuthenticator;
use Sonata\GoogleAuthenticator\GoogleQrUrl;

class TotpHelper {
    
    // Generate Kode Rahasia Baru
    public static function generateSecret() {
        $g = new GoogleAuthenticator();
        return $g->generateSecret();
    }

    // Generate URL QR Code
    public static function getQrUrl($user, $secret) {
        // Format: otpauth://totp/LABEL?secret=SECRET&issuer=ISSUER
        return GoogleQrUrl::generate($user, $secret, SITE_NAME);
    }

    // Cek apakah kode dari HP User benar?
    public static function verify($secret, $code) {
        $g = new GoogleAuthenticator();
        return $g->checkCode($secret, $code);
    }
}
?>