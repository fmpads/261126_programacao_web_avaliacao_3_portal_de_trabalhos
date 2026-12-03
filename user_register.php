<?php
session_start();
include "conn.php";
include_once "include/ui.php";

$return_form = $_GET['form_id'] ?? '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $safe_name = $conn->real_escape_string($name);
    $safe_email = $conn->real_escape_string($email);
    $safe_mobile = $conn->real_escape_string($mobile);

    $check = $conn->query("SELECT id FROM useers WHERE email='$safe_email'");
    if ($check->num_rows > 0) {
        $error = "Este e-mail já está cadastrado.";
    } else {
        $query = "INSERT INTO useers (name, username, email, mobile, password, role) VALUES ('$safe_name', '$safe_email', '$safe_email', '$safe_mobile', '$password', 'user')";
        if ($conn->query($query)) {
            $form_id = $_POST['form_id'] ?? '';

            if (!isset($_SESSION['logged_in']) || $_SESSION['userrole'] !== 'admin') {
                // Cadastro público: autentica automaticamente o novo usuário
                $_SESSION['logged_in'] = true;
                $_SESSION['userid'] = $conn->insert_id;
                $_SESSION['username'] = $name;
                $_SESSION['userrole'] = 'user';

                if (!empty($form_id)) {
                    echo "<script>window.location='apply.php?form_id=" . htmlspecialchars($form_id, ENT_QUOTES) . "';</script>";
                } else {
                    echo "<script>window.location='index.php';</script>";
                }
            } else {
                // Cadastro feito pelo admin: mantém o usuário administrador logado
                echo "<script>window.location='users_list.php?created=1';</script>";
            }
            exit();
        } else {
            $error = "Não foi possível concluir o cadastro.";
        }
    }
}

head_comum('Cadastro');
?>
<body>
<?php topo_publico('<a href="index.php" class="btn btn-outline-primary btn-sm">Voltar</a>'); ?>

    <main class="container py-4">
        <div class="row g-4 split justify-content-center">
            <aside class="col-lg-5 d-none d-lg-block">
                <div class="auth-art d-flex flex-column justify-content-center">
                    <img src="img/hero.svg" alt="" class="mb-3">
                    <h2 class="h4">Crie sua conta</h2>
                    <p class="mb-0">Com o cadastro você envia candidaturas direto pelo portal.</p>
                </div>
            </aside>
            <div class="col-md-8 col-lg-6">
                <div class="panel p-3 p-md-4">
                    <h1 class="h4 mb-3">Cadastro</h1>
                    <?php if (!empty($error)) { ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php } ?>
                    <form method="POST">
                        <?php if (!empty($return_form)) { ?><input type="hidden" name="form_id" value="<?= e($return_form) ?>"><?php } ?>
                        <div class="mb-3"><label class="form-label" for="name">Nome</label><input type="text" id="name" name="name" class="form-control" autocomplete="name" required></div>
                        <div class="mb-3"><label class="form-label" for="email">E-mail</label><input type="email" id="email" name="email" class="form-control" autocomplete="email" required></div>
                        <div class="mb-3"><label class="form-label" for="mobile">Telefone celular</label><input type="tel" id="mobile" name="mobile" class="form-control" autocomplete="tel" required></div>
                        <div class="mb-4"><label class="form-label" for="password">Senha</label><input type="password" id="password" name="password" class="form-control" autocomplete="new-password" required></div>
                        <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
