<?php
require_once 'app/models/Room.php';
require_once 'app/models/Reservation.php';
require_once 'app/models/Guest.php';
require_once 'app/models/Contact.php';
require_once 'app/models/AdminUser.php';

class AdminController {
    private function requireLogin(): void {
        if (empty($_SESSION['admin_logged_in'])) {
            header('Location: index.php?page=admin&action=login');
            exit;
        }
    }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new AdminUser();
            $admin = $model->findByUsername($_POST['username']);
            if ($admin && password_verify($_POST['password'], $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_name']      = $admin['full_name'];
                header('Location: index.php?page=admin&action=dashboard');
                exit;
            }
            $error = 'Invalid credentials.';
            require_once 'app/views/admin/login.php';
        } else {
            require_once 'app/views/admin/login.php';
        }
    }

    public function logout(): void {
        session_destroy();
        header('Location: index.php?page=admin&action=login');
        exit;
    }

    public function dashboard(): void {
        $this->requireLogin();
        $resModel   = new Reservation();
        $roomModel  = new Room();
        $guestModel = new Guest();
        $stats = [
            'reservations' => count($resModel->getAll()),
            'rooms'        => count($roomModel->getAll()),
            'guests'       => count($guestModel->getAll()),
            'revenue'      => $resModel->totalRevenue(),
            'by_status'    => $resModel->countByStatus(),
        ];
        require_once 'app/views/admin/dashboard.php';
    }

    public function reservations(): void {
        $this->requireLogin();
        $model = new Reservation();
        $reservations = $model->getAll();
        require_once 'app/views/admin/reservations.php';
    }

    public function updateStatus(): void {
        $this->requireLogin();
        $model = new Reservation();
        $model->updateStatus((int)$_POST['id'], $_POST['status']);
        header('Location: index.php?page=admin&action=reservations');
        exit;
    }

    public function rooms(): void {
        $this->requireLogin();
        $model = new Room();
        $rooms = $model->getAll();
        require_once 'app/views/admin/rooms.php';
    }

    public function addRoom(): void {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new Room();
            $model->create([
                ':room_number'  => $_POST['room_number'],
                ':room_type'    => $_POST['room_type'],
                ':capacity'     => (int)$_POST['capacity'],
                ':price'        => (float)$_POST['price'],
                ':description'  => $_POST['description'],
                ':is_available' => isset($_POST['is_available']) ? 1 : 0,
            ]);
            header('Location: index.php?page=admin&action=rooms');
            exit;
        }
        $room = null;
        require_once 'app/views/admin/room_form.php';
    }

    public function editRoom(): void {
        $this->requireLogin();
        $model = new Room();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model->update((int)$_POST['id'], [
                ':room_number'  => $_POST['room_number'],
                ':room_type'    => $_POST['room_type'],
                ':capacity'     => (int)$_POST['capacity'],
                ':price'        => (float)$_POST['price'],
                ':description'  => $_POST['description'],
                ':is_available' => isset($_POST['is_available']) ? 1 : 0,
            ]);
            header('Location: index.php?page=admin&action=rooms');
            exit;
        }
        $room = $model->findById((int)$_GET['id']);
        require_once 'app/views/admin/room_form.php';
    }

    public function deleteRoom(): void {
        $this->requireLogin();
        $model = new Room();
        $model->delete((int)$_GET['id']);
        header('Location: index.php?page=admin&action=rooms');
        exit;
    }

    public function guests(): void {
        $this->requireLogin();
        $model = new Guest();
        $guests = $model->getAll();
        require_once 'app/views/admin/guests.php';
    }

    public function contacts(): void {
        $this->requireLogin();
        $model = new Contact();
        $contacts = $model->getAll();
        require_once 'app/views/admin/contacts.php';
    }
}
?>