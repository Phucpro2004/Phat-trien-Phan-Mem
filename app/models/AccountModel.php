<?php
class AccountModel {
    private $conn;
    private $table_name = "account";

    public function __construct($db) {
        $this->conn = $db;
    }

    // --- CÁC HÀM XÁC THỰC EMAIL MỚI ---

    public function register($username, $password, $fullname, $email, $role = 'user', $token = null) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (username, password, fullname, email, role, is_active, avatar, is_verified, verification_token) 
                  VALUES (:username, :password, :fullname, :email, :role, 1, 'default-avatar.png', 0, :token)";
                  
        $stmt = $this->conn->prepare($query);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':fullname', $fullname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':token', $token);
    
        return $stmt->execute();
    }

    public function getAccountByToken($token) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE verification_token = :token LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function markAsVerified($username) {
        $query = "UPDATE " . $this->table_name . " 
                  SET is_verified = 1, verification_token = NULL 
                  WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        return $stmt->execute();
    }

    // --- CÁC HÀM CŨ ĐÃ CÓ ---

    public function getAccountByUsername($username) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function updateResetToken($username, $token) {
        $query = "UPDATE " . $this->table_name . " SET reset_token = :token WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':username', $username);
        return $stmt->execute();
    }

    public function resetPassword($username, $newPassword) {
        $query = "UPDATE " . $this->table_name . " SET password = :password, reset_token = NULL WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':username', $username);
        return $stmt->execute();
    }

    public function updateRememberToken($username, $token) {
        $query = "UPDATE " . $this->table_name . " SET remember_token = :token WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':username', $username);
        return $stmt->execute();
    }

    public function getAccountByRememberToken($token) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE remember_token = :token LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
    public function getProfile($username) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
    
    public function updateProfile($username, $fullName) {
        $query = "UPDATE " . $this->table_name . " SET fullname = :fullname WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fullname', $fullName);
        $stmt->bindParam(':username', $username);
        return $stmt->execute();
    }

    public function updateAvatar($username, $avatarName) {
        $query = "UPDATE " . $this->table_name . " SET avatar = :avatar WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':avatar', $avatarName);
        $stmt->bindParam(':username', $username);
        return $stmt->execute();
    }

    public function getAllaccount() {
        $query = "SELECT id, username, fullname, role, avatar, is_active FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function updateRole($id, $role) {
        $query = "UPDATE " . $this->table_name . " SET role = :role WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function deleteUser($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function updateStatus($id, $isActive) {
        $query = "UPDATE " . $this->table_name . " SET is_active = :is_active WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':is_active', $isActive, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>