<?php
class Reservation {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array {
        $sql = "SELECT r.*, g.first_name, g.last_name, g.email, g.phone,
                       rm.room_number, rm.room_type
                FROM reservations r
                JOIN guests g  ON r.guest_id = g.id
                JOIN rooms  rm ON r.room_id  = rm.id
                ORDER BY r.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): array|false {
        $sql = "SELECT r.*, g.first_name, g.last_name, g.email, g.phone,
                       rm.room_number, rm.room_type, rm.price
                FROM reservations r
                JOIN guests g  ON r.guest_id = g.id
                JOIN rooms  rm ON r.room_id  = rm.id
                WHERE r.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $guestData, array $resData): int {
        $stmt = $this->db->prepare("SELECT id FROM guests WHERE email = ?");
        $stmt->execute([$guestData['email']]);
        $guest = $stmt->fetch();

        if ($guest) {
            $guestId = $guest['id'];
        } else {
            $ins = $this->db->prepare(
                "INSERT INTO guests (first_name, last_name, email, phone, address)
                 VALUES (:first_name, :last_name, :email, :phone, :address)"
            );
            $ins->execute($guestData);
            $guestId = (int)$this->db->lastInsertId();
        }

        $resData['guest_id'] = $guestId;
        $sql = "INSERT INTO reservations
                    (guest_id, room_id, check_in, check_out, num_guests, total_amount, special_requests, status)
                VALUES
                    (:guest_id, :room_id, :check_in, :check_out, :num_guests, :total_amount, :special_requests, 'Pending')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($resData);
        return (int)$this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->db->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function countByStatus(): array {
        $sql = "SELECT status, COUNT(*) AS cnt FROM reservations GROUP BY status";
        $rows = $this->db->query($sql)->fetchAll();
        $result = [];
        foreach ($rows as $r) { $result[$r['status']] = $r['cnt']; }
        return $result;
    }

    public function totalRevenue(): float {
        $sql = "SELECT COALESCE(SUM(total_amount),0) AS rev FROM reservations WHERE status != 'Cancelled'";
        return (float)$this->db->query($sql)->fetchColumn();
    }
}
?>