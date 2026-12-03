<?php
$atual = basename($_SERVER['SCRIPT_NAME']);
$menu = [['dashboard.php', 'bi-house-door', 'Painel', []]];
if ($_SESSION['userrole'] == "admin") {
    $menu[] = ['user_register.php', 'bi-person-plus-fill', 'Cadastro de usuário', []];
    $menu[] = ['users_list.php', 'bi-file-earmark-person', 'Lista de usuários', ['edit_user.php']];
}
$menu[] = ['create_job.php', 'bi-file-earmark-plus', 'Criar vaga', []];
$menu[] = ['job_list.php', 'bi-card-list', 'Lista de vagas', []];
$menu[] = ['job_forms.php', 'bi-card-checklist', 'Formulários de vagas', ['edit_job.php']];
$menu[] = ['view_applications.php', 'bi-list-check', 'Ver candidaturas', ['view_application_details.php']];
?>
<aside class="sidebar offcanvas-lg offcanvas-start" id="menu-lateral" tabindex="-1" aria-label="Menu principal">
    <div class="offcanvas-header">
        <span class="fw-bold">Menu</span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#menu-lateral" aria-label="Fechar"></button>
    </div>
    <div class="offcanvas-body">
        <a class="brand d-flex" href="dashboard.php"><span class="brand-mark"><i class="bi bi-briefcase-fill"></i></span> Portal de Trabalhos</a>
        <nav class="d-grid gap-1">
            <?php foreach ($menu as [$link, $icone, $texto, $filhas]) {
                $ativo = $atual == $link || in_array($atual, $filhas); ?>
                <a href="<?= $link ?>" <?= $ativo ? 'class="active" aria-current="page"' : '' ?>><i class="bi <?= $icone ?>" aria-hidden="true"></i> <span><?= $texto ?></span></a>
            <?php } ?>
            <a href="logout.php" class="sair"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> <span>Sair</span></a>
        </nav>
    </div>
</aside>

<div class="content">
    <div class="topbar sticky-top d-flex align-items-center gap-2">
        <button class="btn btn-outline-primary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu-lateral" aria-controls="menu-lateral" aria-label="Abrir menu"><i class="bi bi-list" aria-hidden="true"></i></button>
        <span class="fw-semibold text-truncate">Bem-vindo(a), <?= e($_SESSION['username']) ?></span>
        <a href="logout.php" class="btn btn-outline-danger btn-sm ms-auto">Sair</a>
    </div>
