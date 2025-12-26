<?php
/**
 * Session Management Class
 * Quản lý session người dùng
 */

class Session {
    public static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null) {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
    }

    public static function has($key) {
        return isset($_SESSION[$key]);
    }

    public static function remove($key) {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public static function destroy() {
        session_destroy();
        $_SESSION = [];
    }

    public static function isLoggedIn() {
        return self::has('user');
    }

    public static function getUser() {
        $user = self::get('user');
        // Return username nếu $user là array, return string nếu là string
        return is_array($user) ? $user['username'] : $user;
    }

    public static function setUser($username) {
        // Legacy: just set username (deprecated, use AuthController instead)
        self::set('user', $username);
    }

    public static function logout() {
        self::remove('user');
        self::destroy();
    }
}

// Khởi tạo session
Session::init();
?>
