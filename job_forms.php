<?php
include "./include/header.php";

if (isset($_GET['delete'])) {
    $form_id = $_GET['delete'];
    $conn->query("DELETE FROM job_forms WHERE id = $form_id");
    echo "<script>window.location='job_forms.php';</script>";
}

$forms = $conn->query("SELECT * FROM job_forms where user_id='{$_SESSION["userid"]}' ORDER BY created_at DESC");
?>

<div class="page-head">
    <h1>Formulários de vagas</h1>
    <a href="create_job.php" class="btn btn-primary">+ Criar novo formulário</a>
</div>

<div class="panel table-panel">
    <table class="table table-hover table-stack">
        <thead>
            <tr>
                <th>Título do formulário</th>
                <th>Data de criação</th>
                <th>Link do formulário</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($form = $forms->fetch_assoc()) { ?>
                <tr>
                    <td data-label="Título do formulário"><img class="thumb" src="<?= e(area_da_vaga($form['title'])['imagem']) ?>" alt=""><strong><?= e($form['title']) ?></strong></td>
                    <td data-label="Data de criação"><?= date('d/m/Y H:i', strtotime($form['created_at'])) ?></td>
                    <td data-label="Link do formulário">
                        <a href="apply.php?form_id=<?= base64_encode($form['id']) ?>" target="_blank" class="btn btn-outline-primary btn-sm">Abrir formulário</a>
                    </td>
                    <td data-label="Ações">
                        <a href="edit_job.php?id=<?= $form['id'] ?>" class="btn btn-outline-secondary btn-sm">Editar</a>
                        <a href="?delete=<?= $form['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Tem certeza de que deseja excluir?')">Excluir</a>
                    </td>
                </tr>
            <?php } ?>

            <?php if ($forms->num_rows == 0) { ?>
                <tr><td colspan="4" class="text-center">Nenhum formulário encontrado.</td></tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include "./include/footer.php" ?>
