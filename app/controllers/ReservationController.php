<?php
class ReservationController {
    public function index(): void {
        require_once dirname(__DIR__) . '/models/Room.php';
        $roomModel = new Room();
        $checkIn  = $_GET['check_in']  ?? date('Y-m-d');
        $checkOut = $_GET['check_out'] ?? date('Y-m-d', strtotime('+1 day'));
        $rooms = $roomModel->getAvailable($checkIn, $checkOut);
        require_once __DIR__ . '/../views/reservations/index.php';
    }

    public function store(): void {
        require_once dirname(__DIR__) . '/models/Room.php';
        require_once dirname(__DIR__) . '/models/Reservation.php';
        $roomModel = new Room();
        $resModel  = new Reservation();
        $room      = $roomModel->findById((int)$_POST['room_id']);
        $checkIn   = $_POST['check_in'];
        $checkOut  = $_POST['check_out'];
        $nights    = (int)((strtotime($checkOut) - strtotime($checkIn)) / 86400);
        $total     = $nights * $room['price'];

        $guestData = [
            'first_name' => htmlspecialchars(trim($_POST['first_name'])),
            'last_name'  => htmlspecialchars(trim($_POST['last_name'])),
            'email'      => htmlspecialchars(trim($_POST['email'])),
            'phone'      => htmlspecialchars(trim($_POST['phone'] ?? '')),
            'address'    => htmlspecialchars(trim($_POST['address'] ?? '')),
        ];
        $resData = [
            'room_id'          => (int)$_POST['room_id'],
            'check_in'         => $checkIn,
            'check_out'        => $checkOut,
            'num_guests'       => (int)$_POST['num_guests'],
            'total_amount'     => $total,
            'special_requests' => htmlspecialchars(trim($_POST['special_requests'] ?? '')),
        ];

        $id = $resModel->create($guestData, $resData);
        header("Location: index.php?page=reservation&action=success&id=$id");
        exit;
    }

    public function success(): void {
        require_once dirname(__DIR__) . '/models/Reservation.php';
        $model = new Reservation();
        $reservation = $model->findById((int)$_GET['id']);
        require_once dirname(__DIR__) . '/../views/reservation/success.php';
    }
}
?>