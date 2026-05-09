<?php
class Room {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM rooms ORDER BY room_number");
        return $stmt->fetchAll();
    }

    public function getAvailable(string $checkIn, string $checkOut): array {
        $sql = "SELECT * FROM rooms WHERE is_available = 1
                AND id NOT IN (
                    SELECT room_id FROM reservations
                    WHERE status NOT IN ('Cancelled','Checked-Out')
                    AND check_in < :checkout AND check_out > :checkin
                )
                ORDER BY price ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':checkin' => $checkIn, ':checkout' => $checkOut]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        $sql = "INSERT INTO rooms (room_number, room_type, capacity, price, description, is_available)
                VALUES (:room_number, :room_type, :capacity, :price, :description, :is_available)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function update(int $id, array $data): bool {
        $data['id'] = $id;
        $sql = "UPDATE rooms SET room_number=:room_number, room_type=:room_type,
                capacity=:capacity, price=:price, description=:description,
                is_available=:is_available WHERE id=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM rooms WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>