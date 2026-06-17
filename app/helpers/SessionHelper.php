<?php
require_once 'app/config/database.php';

class SessionHelper {
    
    public static function isLoggedIn() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['username'])) {
            return false;
        }

        // KIỂM TRA REAL-TIME: Xem tài khoản có bị xóa khỏi DB chưa
        try {
            $db = (new Database())->getConnection();
            $query = "SELECT username FROM account WHERE username = :username LIMIT 1";
            $stmt = $db->prepare($query); // Đảm bảo đã có dấu $ trước query
            $stmt->bindParam(':username', $_SESSION['username']);
            $stmt->execute();
            
            if (!$stmt->fetch(PDO::FETCH_OBJ)) {
                // Nếu bị xóa, làm rỗng session tạm thời để view nhận diện đăng xuất
                $_SESSION = array();
                return false;
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public static function isAdmin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['username'])) {
            return false;
        }

        // KIỂM TRA REAL-TIME: Truy vấn quyền trong HeidiSQL
        try {
            $db = (new Database())->getConnection();
            $query = "SELECT role FROM account WHERE username = :username LIMIT 1";
            $stmt = $db->prepare($query); // Đảm bảo đã có dấu $ trước query
            $stmt->bindParam(':username', $_SESSION['username']);
            $stmt->execute();
            
            $account = $stmt->fetch(PDO::FETCH_OBJ);

            // Nếu tài khoản bị XÓA hoặc bị đổi thành 'user'
            if (!$account || strtolower($account->role) !== 'admin') {
                $_SESSION = array(); // Xóa sạch bộ nhớ session tạm thời
                return false;
            }

            $_SESSION['role'] = $account->role;
            return true;

        } catch (Exception $e) {
            return false;
        }
    }
}