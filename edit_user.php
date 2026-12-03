<?php
include "./include/header.php";
$id = $_GET['id'];
$user = $conn->query("SELECT * FROM useers WHERE id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $update_query = "UPDATE useers SET name='$name', email='$email', mobile='$mobile', password='$hashed_password' WHERE id=$id";
    } else {
        $update_query = "UPDATE useers SET name='$name', email='$email', mobile='$mobile' WHERE id=$id";
    }

    if ($conn->query($update_query)) {
        echo "<script>window.location='users_list.php';</script>";
    } else {
        echo "<script>alert('Erro ao atualizar o usuário!');</script>";
    }
}
?>

<div class="mx-auto" style="max-width: 560px">
    <div class="page-head"><h1>Editar usuário</h1></div>
    <div class="panel p-3 p-md-4">
        <form method="POST">
            <div class="mb-3"><label class="form-label" for="name">Nome</label><input type="text" id="name" name="name" class="form-control" value="<?= e($user['name']) ?>" required></div>
            <div class="mb-3"><label class="form-label" for="email">E-mail</label><input type="email" id="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required></div>
            <div class="mb-3"><label class="form-label" for="mobile">Telefone celular</label><input type="text" id="mobile" name="mobile" class="form-control" value="<?= e($user['mobile']) ?>" required></div>
            <div class="mb-3"><label class="form-label" for="password">Nova senha (deixe em branco para manter a senha atual)</label><input type="password" id="password" name="password" class="form-control" autocomplete="new-password"></div>
            <button type="submit" class="btn btn-primary w-100">Atualizar</button>
        </form>
    </div>
</div>

<?php include "./include/footer.php"; ?>
