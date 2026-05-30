<?php
// controllers/UserController.php
require_once 'config/database.php';
require_once 'models/User.php';
class UserController {
private $userModel;
public function __construct() {
    $database = new Database();
    $db = $database->getConnection();
    $this->userModel = new User($db);
    if (session_status() === PHP_SESSION_NONE) session_start();
    // Protect Routes
    if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?action=login");
    exit();
    }
    }
    public function dashboard() {
    $users = $this->userModel->getAllUsers();
    require_once 'views/dashboard.php';
    }
    public function edit() {
    $id = $_GET['id'];
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $this->userModel->updateUser($id, $name, $email);
    header("Location: index.php?action=dashboard");
    } else {
    $user = $this->userModel->getUserById($id);
    require_once 'views/edit.php';
    }
    }
    public function delete() {
    $id = $_GET['id'];
    $this->userModel->deleteUser($id);
    header("Location: index.php?action=dashboard");
    }
    }
    ?>