<?php
class AdminUser {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByUsername(string $username): array|false {
        $stmt = $this->db->prepare(
            "SELECT * FROM admin_users WHERE username = ?"
        );
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
}
?>