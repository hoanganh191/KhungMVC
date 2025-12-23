<?php
require_once __DIR__ . '/../src/controllers/TrangChuController.php';

$controller = new TrangChuController();

$masp = isset($_GET['id']) ? (int) $_GET['id'] : null;
if (!$masp) {
    header('Location: ./index.php');
    exit;
}

$controller->delete($masp);
