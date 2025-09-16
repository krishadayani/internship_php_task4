<?php
class Rbac {
    public static function requireRole(string ...$roles): void {
        $user = $_SESSION['user'] ?? null;
        if (!$user || !in_array($user['role'] ?? 'user', $roles, true)) {
            http_response_code(403);
            die('Forbidden');
        }
    }

    public static function is(string ...$roles): bool {
        $user = $_SESSION['user'] ?? null;
        return $user && in_array($user['role'] ?? 'user', $roles, true);
    }
}
