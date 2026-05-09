<?php
class HomeController {
    public function index(): void {
        require_once 'app/models/Room.php';
        $roomModel = new Room();
        $rooms = $roomModel->getAll();
        require_once 'app/views/home/index.php';
    }
}
?>