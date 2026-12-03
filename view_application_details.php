<?php
include "include/header.php";

if (!isset($_GET['id'])) {
    die("O ID da candidatura não foi informado.");
}

$app_id = $_GET['id'];
$app_query = "SELECT a.*, j.title AS job_title FROM job_applications a JOIN job_forms j ON a.form_id = j.id WHERE a.id = $app_id";
$app_result = $conn->query($app_query);
$application = $app_result->fetch_assoc();

if (!$application) {
    die("Candidatura não encontrada.");
}
[$rotulo, $cor] = situacao($application['status']);
?>

<div class="page-head">
    <h1>Detalhes da candidatura</h1>
    <div class="d-flex flex-wrap gap-2">
        <a href="view_applications.php" class="btn btn-outline-secondary">Voltar</a>
        <a href="export_application.php?id=<?= (int) $app_id ?>" class="btn btn-success">Exportar para Excel</a>
    </div>
</div>

<?php if (isset($_GET['status_updated'])): ?><div class="alert alert-success">Situação da candidatura atualizada com sucesso.</div><?php endif; ?>
<?php if (isset($_GET['email_sent'])): ?><div class="alert alert-success">E-mail enviado ao candidato.</div><?php endif; ?>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="panel aside-art">
            <img src="<?= e(area_da_vaga($application['job_title'])['imagem']) ?>" alt="">
            <div class="p-4">
                <h2 class="h5"><?= e($application['job_title']) ?></h2>
                <p class="mb-2"><b>Nome:</b> <?= e($application['applicant_name']) ?></p>
                <p class="mb-2 text-break"><b>E-mail:</b> <?= e($application['applicant_email']) ?></p>
                <p class="mb-2"><b>Candidatou-se em:</b> <?= date('d/m/Y, H:i', strtotime($application['submitted_at'])) ?></p>
                <p class="mb-3"><b>Situação:</b> <span class="badge text-bg-<?= $cor ?>"><?= $rotulo ?></span></p>
                <a href="<?= e($application['resume']) ?>" target="_blank" class="btn btn-primary w-100">Baixar currículo</a>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="panel p-4">
            <h2 class="h5 mb-3">Respostas</h2>
            <?php
            $answers = $conn->query("SELECT job_questions.question_text, job_questions.question_type, job_answers.answer_text FROM job_answers JOIN job_questions ON job_answers.question_id = job_questions.id WHERE response_id = {$application['id']}");
            while ($answer = $answers->fetch_assoc()) { ?>
                <div class="answer">
                    <b><?= e($answer['question_text']) ?></b><br>
                    <?php if ($answer['question_type'] == "file") { ?>
                        <a href="<?= e($answer['answer_text']) ?>" target="_blank" class="btn btn-outline-primary btn-sm">Baixar arquivo</a>
                    <?php } else { echo nl2br(e($answer['answer_text'])); } ?>
                </div>
            <?php }
            if ($answers->num_rows == 0) echo '<p class="text-muted mb-0">Esta candidatura não tem respostas adicionais.</p>';
            ?>
        </div>
    </div>
</div>

<?php include "include/footer.php"; ?>
