<?php
class Contact {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO contacts (name, email, subject, message)
             VALUES (:name, :email, :subject, :message)"
        );
        return $stmt->execute($data);
    }

    public function getAll(): array {
        return $this->db->query(
            "SELECT * FROM contacts ORDER BY created_at DESC"
        )->fetchAll();
    }
}
?>