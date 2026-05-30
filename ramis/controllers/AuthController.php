<?php
// controllers/AuthController.php
require_once 'config/database.php';
require_once 'models/User.php';
class AuthController {
private $userModel;
public function __construct() {
$database = new Database();
$db = $database->getConnection();
$this->userModel = new User($db);
if (session_status() === PHP_SESSION_NONE) session_start();
}
public function register() {
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
if ($this->userModel->register($name, $email, $password))
{
    header("Location: index.php?action=login");
    } else {
    echo "Registration failed.";
    }
    } else {
    require_once 'views/register.php';
    }
    }
    public function login() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $user = $this->userModel->login($email, $password);
    if ($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    header("Location: index.php?action=dashboard");
    } else {
    echo "Invalid Email or Password.";
    }
    } else {
    require_once 'views/login.php';
    }
    }
    public function logout() {
    session_destroy();
    header("Location: index.php?action=login");
    }
    }
    ?>
    