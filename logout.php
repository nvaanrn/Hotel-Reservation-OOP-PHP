<?php
session_start();
require_once 'autoload.php';

use App\Controller\AuthController;

$auth = new AuthController();
$auth->logout();

header('Location: login.php');
exit;
