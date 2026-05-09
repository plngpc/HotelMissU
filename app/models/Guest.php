<?php
class Guest {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array {
        return $this->db->query("SELECT * FROM guests ORDER BY last_name")->fetchAll();
    }
}
?>