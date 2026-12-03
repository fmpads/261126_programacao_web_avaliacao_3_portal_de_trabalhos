<?php
include "./include/header.php";

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM useers WHERE id = $id");
    echo "<script>window.location='users_list.php';</script>";
}

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$where = "WHERE role='user'";
if (!empty($search)) {
    $where .= " AND name LIKE '%$search%'";
}

$total_query = "SELECT COUNT(*) AS total FROM useers $where";
$total_result = $conn->query($total_query);
$total_users = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_users / $limit);

$query = "SELECT * FROM useers $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($query);
?>

<div class="page-head">
    <h1>Lista de usuários</h1>
    <a href="user_register.php" class="btn btn-primary">+ Cadastrar usuário</a>
</div>

<form method="GET" action="users_list.php" class="mb-3 d-flex flex-wrap gap-2">
    <input type="text" name="search" class="form-control flex-grow-1 w-auto" placeholder="Pesquisar pelo nome..." aria-label="Pesquisar pelo nome" value="<?= e($search) ?>">
    <button type="submit" class="btn btn-primary">Pesquisar</button>
    <a href="users_list.php" class="btn btn-outline-secondary">Limpar</a>
</form>

<div class="panel table-panel">
    <table class="table table-hover table-stack">
        <thead><tr><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Ações</th></tr></thead>
        <tbody>
            <?php while ($user = $result->fetch_assoc()) { ?>
                <tr>
                    <td data-label="Nome"><strong><?= e($user['name']) ?></strong></td>
                    <td data-label="E-mail"><?= e($user['email']) ?></td>
                    <td data-label="Telefone"><?= e($user['mobile']) ?></td>
                    <td data-label="Ações">
                        <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn btn-outline-secondary btn-sm">Editar</a>
                        <a href="?delete=<?= $user['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Tem certeza de que deseja excluir?')">Excluir</a>
                    </td>
                </tr>
            <?php } ?>
            <?php if ($result->num_rows == 0) { ?><tr><td colspan="4" class="text-center">Nenhum usuário encontrado.</td></tr><?php } ?>
        </tbody>
    </table>
</div>

<nav class="mt-3">
    <ul class="pagination justify-content-center flex-wrap">
        <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>"><a class="page-link" href="users_list.php?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a></li>
        <?php } ?>
    </ul>
</nav>

<?php include "./include/footer.php"; ?>
