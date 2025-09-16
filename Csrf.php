<?php
class Csrf {
    public static function token(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function field(): string {
        return '<input type="hidden" name="_token" value="' . self::token() . '">';
    }

    public static function verify(): void {
        $valid = isset($_POST['_token'], $_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['_token']);
        if (!$valid) {
            http_response_code(419);
            die('CSRF token mismatch.');
        }
    }
}
