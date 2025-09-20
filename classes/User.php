<?php
require_once 'Database.php';

/**
 * Class for handling User-related operations.
 * Shared by both client and freelancer panels.
 */
class User extends Database {

    public function __construct() {
        parent::__construct(); // ✅ Initializes $this->conn from Database
    }

    public function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function usernameExists($username) {
        $sql = "SELECT COUNT(*) as username_count FROM fiverr_clone_users WHERE username = ?";
        $count = $this->executeQuerySingle($sql, [$username]);
        return $count['username_count'] > 0;
    }

    public function registerUser($username, $email, $password, $contact_number, $is_client) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO fiverr_clone_users (username, email, password, is_client, contact_number) VALUES (?, ?, ?, ?, ?)";
        try {
            $this->executeNonQuery($sql, [$username, $email, $hashed_password, $is_client, $contact_number]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function loginUser($email, $password) {
        $sql = "SELECT user_id, username, password, is_client FROM fiverr_clone_users WHERE email = ?";
        $user = $this->executeQuerySingle($sql, [$email]);

        if ($user && password_verify($password, $user['password'])) {
            $this->startSession();
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_client'] = (bool)$user['is_client'];
            return true;
        }
        return false;
    }

    public function isLoggedIn() {
        $this->startSession();
        return isset($_SESSION['user_id']);
    }

    public function isAdmin() {
        $this->startSession();
        return isset($_SESSION['is_client']) && $_SESSION['is_client'];
    }

    public function isFreelancer() {
        $this->startSession();
        return isset($_SESSION['is_client']) && !$_SESSION['is_client'];
    }

    public function logout() {
        $this->startSession();
        session_unset();
        session_destroy();
    }

    public function getUsers($id = null) {
        if ($id) {
            $sql = "SELECT * FROM fiverr_clone_users WHERE user_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM fiverr_clone_users";
        return $this->executeQuery($sql);
    }

    public function updateUser($contact_number, $bio_description, $user_id, $display_picture = "") {
        if (empty($display_picture)) {
            $sql = "UPDATE fiverr_clone_users SET contact_number = ?, bio_description = ? WHERE user_id = ?";
            return $this->executeNonQuery($sql, [$contact_number, $bio_description, $user_id]);
        } else {
            $sql = "UPDATE fiverr_clone_users SET contact_number = ?, bio_description = ?, display_picture = ? WHERE user_id = ?";
            return $this->executeNonQuery($sql, [$contact_number, $bio_description, $display_picture, $user_id]);
        }
    }

    public function deleteUser($id) {
        $sql = "DELETE FROM fiverr_clone_users WHERE user_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    public function getUserByEmail($email) {
        $sql = "SELECT * FROM fiverr_clone_users WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
