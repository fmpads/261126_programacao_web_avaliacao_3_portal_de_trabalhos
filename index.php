<?php
session_start();
include "conn.php";
include_once "include/ui.php";

$return_form = $_GET['form_id'] ?? '';
$show_login = isset($_GET['login']) || !empty($return_form);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $result = $conn->query("SELECT * FROM useers WHERE email='$username'");
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['logged_in'] = true;
        $_SESSION['userid'] = $user['id'];
        $_SESSION['username'] = $user['name'];
        $_SESSION['userrole'] = $user['role'];

        $form_id = $_POST['form_id'] ?? '';
        if (!empty($form_id)) {
            echo "<script>window.location='apply.php?form_id=" . htmlspecialchars($form_id, ENT_QUOTES) . "';</script>";
        } else {
            echo "<script>window.location='dashboard.php';</script>";
        }
        exit();
    }

    $error = "Usuário ou senha inválidos!";
}

include "include/vagas.php";
