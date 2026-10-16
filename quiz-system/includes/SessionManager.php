<?php
class SessionManager {
    private static $started = false;

    public static function start() {
        if (self::$started) {
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
            ini_set('session.use_strict_mode', 1);
            session_start();
            self::$started = true;
        }
    }

    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null) {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function has($key) {
        self::start();
        return isset($_SESSION[$key]);
    }

    public static function remove($key) {
        self::start();
        unset($_SESSION[$key]);
    }

    public static function flash($type, $message) {
        self::start();
        $_SESSION['flash'][$type] = $message;
    }

    public static function getFlash() {
        self::start();
        if (isset($_SESSION['flash'])) {
            foreach ($_SESSION['flash'] as $type => $message) {
                echo "<div class='flash $type'>" . htmlspecialchars($message) . "</div>";
            }
            unset($_SESSION['flash']);
        }
    }

    public static function regenerate() {
        self::start();
        session_regenerate_id(true);
    }

    public static function destroy() {
        self::start();
        session_destroy();
        self::$started = false;
    }

    public static function isLoggedIn() {
        self::start();
        return isset($_SESSION['user_id']);
    }

    public static function isAdminLoggedIn() {
        self::start();
        return isset($_SESSION['admin_id']);
    }

    public static function getUserId() {
        self::start();
        return $_SESSION['user_id'] ?? null;
    }

    public static function getAdminId() {
        self::start();
        return $_SESSION['admin_id'] ?? null;
    }

    public static function loginUser($user) {
        self::start();
        self::regenerate();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['login_time'] = time();
    }

    public static function loginAdmin($admin) {
        self::start();
        self::regenerate();
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['login_time'] = time();
    }

    public static function logout() {
        self::start();
        $_SESSION = [];
        self::destroy();
    }
}
?>
