<?php
include "./include/header.php";

if (isset($_POST['update_status'])) {
    $app_id = $_POST['app_id'];
    $new_status = $_POST['update_status'];
    $conn->query("UPDATE job_applications SET status='$new_status' WHERE id=$app_id");
}

$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$job_filter = isset($_GET['job_filter']) ? $_GET['job_filter'] : '';
$status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : '';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';

$sql = "SELECT ja.*, jf.title AS job_title FROM job_applications ja JOIN job_forms jf ON ja.form_id = jf.id WHERE ja.user_id= '{$_SESSION["userid"]}'";
if (!empty($search)) $sql .= " AND (ja.applicant_name LIKE '%$search%' OR ja.applicant_email LIKE '%$search%')";
if (!empty($job_filter)) $sql .= " AND ja.form_id = $job_filter";
if (!empty($status_filter)) $sql .= " AND ja.status = '$status_filter'";
if (!empty($date_from) && !empty($date_to)) $sql .= " AND ja.submitted_at BETWEEN '$date_from 00:00:00' AND '$date_to 23:59:59'";

$total_records = $conn->query($sql)->num_rows;
$total_pages = ceil($total_records / $limit);
$sql .= " ORDER BY ja.submitted_at DESC LIMIT $limit OFFSET $offset";
$applications = $conn->query($sql);
$jobs = $conn->query("SELECT * FROM job_forms where user_id='{$_SESSION["userid"]}'");
?>

<div class="page-head">
    <h1>Candidaturas</h1>
    <a href="dashboard.php" class="btn btn-outline-secondary">Voltar ao painel</a>
</div>

<form method="GET" class="panel p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-xl-3"><label class="form-label" for="f-busca">Candidato</label><input id="f-busca" type="text" name="search" class="form-control" placeholder="Nome ou e-mail" value="<?= e($search) ?>"></div>
        <div class="col-sm-6 col-xl-2"><label class="form-label" for="f-vaga">Vaga</label><select id="f-vaga" name="job_filter" class="form-select"><option value="">Todas</option><?php while ($job = $jobs->fetch_assoc()) { ?><option value="<?= $job['id'] ?>" <?= ($job_filter == $job['id']) ? 'selected' : '' ?>><?= e($job['title']) ?></option><?php } ?></select></div>
        <div class="col-sm-6 col-xl-2"><label class="form-label" for="f-situacao">Situação</label><select id="f-situacao" name="status_filter" class="form-select"><option value="">Todas</option><option value="Pending" <?= ($status_filter == 'Pending') ? 'selected' : '' ?>>Pendente</option><option value="Reviewed" <?= ($status_filter == 'Reviewed') ? 'selected' : '' ?>>Avaliada</option><option value="Hired" <?= ($status_filter == 'Hired') ? 'selected' : '' ?>>Contratada</option></select></div>
        <div class="col-6 col-xl-2"><label class="form-label" for="f-de">De</label><input id="f-de" type="date" name="date_from" class="form-control" value="<?= e($date_from) ?>"></div>
        <div class="col-6 col-xl-2"><label class="form-label" for="f-ate">Até</label><input id="f-ate" type="date" name="date_to" class="form-control" value="<?= e($date_to) ?>"></div>
        <div class="col-12 col-xl-1 d-grid"><button type="submit" class="btn btn-primary px-2">Filtrar</button></div>
    </div>
</form>

<div class="panel table-panel table-responsive">
    <table class="table table-hover table-stack">
        <thead><tr><th>Vaga</th><th>Nome do candidato</th><th>E-mail</th><th>Telefone</th><th>Currículo</th><th>Situação</th><th>Enviada em</th></tr></thead>
        <tbody>
            <?php while ($app = $applications->fetch_assoc()) { ?>
                <tr>
                    <td data-label="Vaga"><a href="view_application_details.php?id=<?= $app['id'] ?>" class="fw-semibold"><?= e($app['job_title']) ?></a></td>
                    <td data-label="Nome do candidato"><?= e($app['applicant_name']) ?></td>
                    <td data-label="E-mail"><?= e($app['applicant_email']) ?></td>
                    <td data-label="Telefone"><?= e($app['applicant_mobile']) ?></td>
                    <td data-label="Currículo"><a href="<?= e($app['resume']) ?>" target="_blank" class="btn btn-outline-primary btn-sm text-nowrap">Ver currículo</a></td>
                    <td data-label="Situação"><form method="POST"><input type="hidden" name="app_id" value="<?= $app['id'] ?>"><select name="update_status" class="form-select form-select-sm" aria-label="Situação" style="min-width: 8.5rem" onchange="this.form.submit()"><option value="Pending" <?= ($app['status'] == 'Pending') ? 'selected' : '' ?>>Pendente</option><option value="Reviewed" <?= ($app['status'] == 'Reviewed') ? 'selected' : '' ?>>Avaliada</option><option value="Hired" <?= ($app['status'] == 'Hired') ? 'selected' : '' ?>>Contratada</option></select></form></td>
                    <td data-label="Enviada em"><?= date('d/m/Y H:i', strtotime($app['submitted_at'])) ?></td>
                </tr>
            <?php } ?>
            <?php if ($applications->num_rows == 0) { ?><tr><td colspan="7" class="text-center">Nenhuma candidatura encontrada.</td></tr><?php } ?>
        </tbody>
    </table>
</div>

<nav class="mt-3"><ul class="pagination justify-content-center flex-wrap"><?php for ($i = 1; $i <= $total_pages; $i++) { ?><li class="page-item <?= ($i == $page) ? 'active' : '' ?>"><a class="page-link" href="view_applications.php?page=<?= $i ?>&search=<?= urlencode($search) ?>&job_filter=<?= urlencode($job_filter) ?>&status_filter=<?= urlencode($status_filter) ?>&date_from=<?= urlencode($date_from) ?>&date_to=<?= urlencode($date_to) ?>"><?= $i ?></a></li><?php } ?></ul></nav>

<?php include "./include/footer.php"; ?>
