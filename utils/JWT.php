<?php

class JWT {
    private static $secret = 'Xiuraldy30*'; 

    public static function encode(array $payload) {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode($payload);

        $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));

        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, self::$secret, true);
        $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }

    public static function decode(string $jwt) {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            return false; // Formato JWT inválido
        }

        list($base64UrlHeader, $base64UrlPayload, $base64UrlSignature) = $parts;

        $header = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $base64UrlHeader)), true);
        $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $base64UrlPayload)), true);

        if (!isset($header['alg']) || $header['alg'] !== 'HS256') {
            return false; // Solo HS256 soportado en este ejemplo
        }

        $signature = base64_decode(str_replace(['-', '_'], ['+', '/'], $base64UrlSignature));
        $expectedSignature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, self::$secret, true);

        // Uso de hash_equals para una comparación segura contra ataques de temporización
        if (!hash_equals($signature, $expectedSignature)) {
            return false; // Firma inválida
        }

        // Verificar la expiración del token
        if (isset($payload['exp']) && $payload['exp'] < time()) {
            return false; // Token expirado
        }

        return $payload;
    }
}

?>