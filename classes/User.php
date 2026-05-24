<?php

/**
 * Admin user. Plain customers don't have accounts in this version
 * (checkout is guest-only) - keeps the project focused.
 */
class User
{
    public static function attemptLogin(string $username, string $password): bool
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM admin_users WHERE username = :u LIMIT 1'
        );
        $stmt->execute([':u' => $username]);
        $row = $stmt->fetch();

        if (!$row) {
            return false;
        }
        if (!password_verify($password, $row['password_hash'])) {
            return false;
        }

        $_SESSION['admin_id']       = (int) $row['id'];
        $_SESSION['admin_username'] = $row['username'];
        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['admin_id'], $_SESSION['admin_username']);
    }

    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['admin_id']);
    }

    public static function register(string $username, string $password): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = Database::connection()->prepare(
            'INSERT INTO admin_users (username, password_hash) VALUES (:u, :h)'
        );
        $stmt->execute([':u' => $username, ':h' => $hash]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function exists(string $username): bool
    {
        $stmt = Database::connection()->prepare(
            'SELECT 1 FROM admin_users WHERE username = :u'
        );
        $stmt->execute([':u' => $username]);
        return (bool) $stmt->fetchColumn();
    }
}
