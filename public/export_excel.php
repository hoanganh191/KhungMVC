<?php
require_once __DIR__ . '/../src/controllers/ProductController.php';

$controller = new ProductController();
$controller->exportToExcel();
// exportToExcel will send headers and exit
