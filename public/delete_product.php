<?php
require_once __DIR__ . '/../src/controllers/ProductController.php';

$controller = new ProductController();

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
if (!$id) {
    header('Location: ./index.php');
    exit;
}

$controller->delete($id); // delete method redirects back to index
