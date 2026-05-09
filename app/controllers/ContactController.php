<?php
class ContactController {
    public function index(): void {
        $message = $_SESSION['contact_msg'] ?? null;
        unset($_SESSION['contact_msg']);
        require_once 'app/views/contact/index.php';
    }

    public function store(): void {
        $model = new Contact();
        $data = [
            ':name'    => htmlspecialchars(trim($_POST['name'])),
            ':email'   => htmlspecialchars(trim($_POST['email'])),
            ':subject' => htmlspecialchars(trim($_POST['subject'] ?? '')),
            ':message' => htmlspecialchars(trim($_POST['message'])),
        ];
        if ($model->create($data)) {
            $_SESSION['contact_msg'] = 'success';
        }
        header('Location: index.php?page=contact');
        exit;
    }
}
?>