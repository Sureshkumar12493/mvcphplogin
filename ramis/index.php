<?php
// index.php
require_once 'controllers/AuthController.php';
require_once 'controllers/UserController.php';
$action = isset($_GET['action']) ? $_GET['action'] : 'login';
switch ($action) {
case 'register':
$authCtrl = new AuthController();
$authCtrl->register();
break;
case 'login':
$authCtrl = new AuthController();
$authCtrl->login();
break;
case 'logout':
$authCtrl = new AuthController();
$authCtrl->logout();
break;
case 'dashboard':
$userCtrl = new UserController();
$userCtrl->dashboard();
break;
case 'edit':
$userCtrl = new UserController();
$userCtrl->edit();
break;
case 'delete':
$userCtrl = new UserController();
$userCtrl->delete();
break;
default:
$authCtrl = new AuthController();
$authCtrl->login();
break;
}
?>