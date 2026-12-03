<?php

session_start();
if (!isset($_SESSION['logged_in'])) {
    echo "<script>window.location='index.php';</script>";
    exit();
}
include "conn.php";
include_once __DIR__ . "/ui.php";

head_comum('Portal de Trabalhos');
?>
<body>
    <script src="./js/xlsx.full.min.js"></script>
    <?php include __DIR__ . "/sidebar.php"; ?>
