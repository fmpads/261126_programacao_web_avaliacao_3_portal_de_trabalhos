<?php
include "./include/header.php";

$totalJobs = $conn->query("SELECT COUNT(*) AS total FROM job_forms where user_id='{$_SESSION["userid"]}'")->fetch_assoc()['total'];
$totalApplications = $conn->query("SELECT COUNT(*) AS total FROM job_applications where user_id='{$_SESSION["userid"]}'")->fetch_assoc()['total'];
$pendingReviews = $conn->query("SELECT COUNT(*) AS total FROM job_applications WHERE user_id='{$_SESSION["userid"]}' and status = 'Pending'")->fetch_assoc()['total'];

$indicadores = [
    ['Total de trabalhos publicados', $totalJobs, 'bi-briefcase', 'tone-1'],
    ['Candidaturas recebidas', $totalApplications, 'bi-inbox', 'tone-2'],
    ['Avaliações pendentes', $pendingReviews, 'bi-hourglass-split', 'tone-3'],
];
?>

<div class="page-head">
    <h1>Painel</h1>
    <a href="create_job.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Criar vaga</a>
</div>

<div class="row g-3">
    <?php foreach ($indicadores as [$texto, $valor, $icone, $tom]) { ?>
        <div class="col-md-4">
            <div class="panel stat">
                <i class="bi <?= $icone ?> <?= $tom ?>" aria-hidden="true"></i>
                <div><strong><?= (int) $valor ?></strong><span><?= $texto ?></span></div>
            </div>
        </div>
    <?php } ?>
</div>

<?php include "./include/footer.php" ?>
