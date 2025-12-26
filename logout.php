<?php
require_once './core/Config.php';
require_once './core/Session.php';
require_once './controllers/AuthController.php';

$authController = new AuthController();
$authController->logout();
?>