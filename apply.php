<?php
session_start();
include "conn.php";
include_once "include/ui.php";

if (!isset($_GET['form_id'])) die("Link do formulário inválido!");

$form_id = base64_decode($_GET['form_id']);
$form = $conn->query("SELECT * FROM job_forms WHERE id = $form_id")->fetch_assoc();

if (!$form) die("Vaga não encontrada.");

if (empty($_SESSION['logged_in'])) {
    header("Location: index.php?form_id=" . urlencode($_GET['form_id']) . "#login");
    exit();
}

$questions = $conn->query("SELECT * FROM job_questions WHERE form_id = $form_id");
$user = $conn->query("SELECT * FROM useers WHERE id=" . intval($_SESSION['userid']))->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);

    $resume = NULL;
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
        if ($_FILES['resume']['size'] <= 2 * 1024 * 1024) {
            $resume = "uploads/" . time() . "_" . basename($_FILES['resume']['name']);
            move_uploaded_file($_FILES['resume']['tmp_name'], $resume);
        } else {
            die("Tipo de arquivo inválido ou arquivo maior que o limite de 2 MB.");
        }
    }

    $safe_name = $conn->real_escape_string($name);
    $safe_email = $conn->real_escape_string($email);
    $safe_mobile = $conn->real_escape_string($mobile);

    $conn->query("INSERT INTO job_responses (user_id, form_id, applicant_name, applicant_email, applicant_mobile, resume) VALUES ('{$form['user_id']}', $form_id, '$safe_name', '$safe_email', '$safe_mobile', '$resume')");
    $conn->query("INSERT INTO job_applications (user_id, form_id, applicant_name, applicant_email, applicant_mobile, resume) VALUES ('{$form['user_id']}', $form_id, '$safe_name', '$safe_email', '$safe_mobile', '$resume')");
    $response_id = $conn->insert_id;

    foreach ($_POST['answers'] ?? [] as $question_id => $user_answer) {
        $safe_answer = $conn->real_escape_string($user_answer);
        $conn->query("INSERT INTO job_answers (response_id, question_id, answer_text) VALUES ($response_id, $question_id, '$safe_answer')");
    }

    echo "<script>alert('Candidatura enviada com sucesso!');window.location='thankyou.php';</script>";
}

$area = area_da_vaga($form['title']);
head_comum('Candidatar-se a ' . $form['title']);
?>
<body>
<?php topo_publico('<a href="index.php" class="btn btn-outline-primary btn-sm">Voltar às vagas</a>'); ?>

    <main class="container py-4">
        <div class="row g-4 split">
            <aside class="col-lg-5">
                <div class="panel aside-art">
                    <img src="<?= e($area['imagem']) ?>" alt="">
                    <div class="p-4">
                        <p class="text-muted fw-semibold mb-1"><?= e($area['rotulo']) ?></p>
                        <h1 class="h4 mb-0"><?= e($form['title']) ?></h1>
                    </div>
                </div>
            </aside>
            <div class="col-lg-7">
                <div class="panel p-3 p-md-4">
                    <h2 class="h5 mb-3">Sua candidatura</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3"><label class="form-label" for="name">Nome completo</label><input type="text" id="name" name="name" class="form-control" value="<?= e($user['name'] ?? '') ?>" required></div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-7"><label class="form-label" for="email">E-mail</label><input type="email" id="email" name="email" class="form-control" value="<?= e($user['email'] ?? '') ?>" required></div>
                            <div class="col-sm-5"><label class="form-label" for="mobile">Telefone celular</label><input type="tel" id="mobile" name="mobile" class="form-control" value="<?= e($user['mobile'] ?? '') ?>" required></div>
                        </div>

                        <?php while ($question = $questions->fetch_assoc()) {
                            $nome = 'answers[' . (int) $question['id'] . ']';
                            $campo = 'q' . (int) $question['id']; ?>
                            <div class="mb-3">
                                <label class="form-label" for="<?= $campo ?>"><?= e($question['question_text']) ?></label>
                                <?php if ($question['question_type'] == 'text') { ?><input type="text" id="<?= $campo ?>" name="<?= $nome ?>" class="form-control">
                                <?php } elseif ($question['question_type'] == 'textarea') { ?><textarea id="<?= $campo ?>" name="<?= $nome ?>" class="form-control" rows="4"></textarea>
                                <?php } elseif ($question['question_type'] == 'file') { ?><input type="file" id="<?= $campo ?>" name="<?= $nome ?>" class="form-control" required>
                                <?php } elseif ($question['question_type'] == 'number') { ?><input type="number" id="<?= $campo ?>" name="<?= $nome ?>" class="form-control">
                                <?php } elseif ($question['question_type'] == 'select') { ?><select id="<?= $campo ?>" name="<?= $nome ?>" class="form-select"><?php foreach (explode(",", $question['options']) as $option) { ?><option value="<?= e(trim($option)) ?>"><?= e(trim($option)) ?></option><?php } ?></select><?php } ?>
                            </div>
                        <?php } ?>

                        <div class="mb-4"><label class="form-label" for="resume">Enviar currículo</label><input type="file" id="resume" name="resume" class="form-control" required><div class="form-text">Tamanho máximo: 2 MB.</div></div>
                        <button type="submit" class="btn btn-primary w-100">Enviar candidatura</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
