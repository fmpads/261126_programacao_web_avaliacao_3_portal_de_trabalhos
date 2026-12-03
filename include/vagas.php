<?php
// Listagem de vagas compartilhada por index.php e job_list.php.
$pagina_atual = basename($_SERVER['SCRIPT_NAME']);

$search = trim($_GET['search'] ?? '');
$filter = $_GET['filter'] ?? 'recentes';
$limit = 10;
$page = max(1, intval($_GET['page'] ?? 1));

$where = "WHERE jf.title LIKE '%" . $conn->real_escape_string($search) . "%'";
if ($filter == 'sem_candidaturas') {
    $where .= " AND (SELECT COUNT(*) FROM job_applications ja WHERE ja.form_id = jf.id) = 0";
} elseif ($filter == 'com_candidaturas') {
    $where .= " AND (SELECT COUNT(*) FROM job_applications ja WHERE ja.form_id = jf.id) > 0";
}

$total = $conn->query("SELECT COUNT(*) AS total FROM job_forms jf $where")->fetch_assoc()['total'];
$total_pages = max(1, (int) ceil($total / $limit));
$page = min($page, $total_pages);
$offset = ($page - 1) * $limit;

$forms = $conn->query("SELECT jf.*, u.email AS author_email, (SELECT COUNT(*) FROM job_applications ja WHERE ja.form_id = jf.id) AS total_candidaturas FROM job_forms jf JOIN useers u ON u.id = jf.user_id $where ORDER BY jf.created_at DESC LIMIT $limit OFFSET $offset");

$cartoes = '';
if ($forms->num_rows == 0) $cartoes = sem_vagas();
while ($form = $forms->fetch_assoc()) $cartoes .= cartao_vaga($form);

if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['html' => $cartoes, 'pagination' => paginacao($page, $total_pages)]);
    exit;
}

head_comum('Portal de Trabalhos');
?>
<body>
<?php
if (!empty($_SESSION['logged_in'])) {
    topo_publico('<a href="dashboard.php" class="btn btn-outline-primary btn-sm">Painel</a><a href="logout.php" class="btn btn-outline-danger btn-sm">Sair</a>');
} else {
    $cadastro = 'user_register.php' . (!empty($return_form) ? '?form_id=' . urlencode($return_form) : '');
    topo_publico('<a href="index.php?login=1#login" class="btn btn-outline-primary btn-sm">Entrar</a><a href="' . e($cadastro) . '" class="btn btn-primary btn-sm">Cadastrar</a>');
}
?>
    <main class="container py-4">
        <?php if (!empty($error)) { ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php } ?>

        <?php if ($show_login && empty($_SESSION['logged_in'])) { ?>
            <section id="login" class="panel p-4 mb-4">
                <h2 class="h5 mb-3"><?= !empty($return_form) ? 'Entre para se candidatar' : 'Entrar' ?></h2>
                <form method="POST" action="index.php" class="row g-2">
                    <?php if (!empty($return_form)) { ?><input type="hidden" name="form_id" value="<?= e($return_form) ?>"><?php } ?>
                    <div class="col-md-5"><input type="email" name="username" class="form-control" placeholder="E-mail" aria-label="E-mail" autocomplete="email" required></div>
                    <div class="col-md-4"><input type="password" name="password" class="form-control" placeholder="Senha" aria-label="Senha" autocomplete="current-password" required></div>
                    <div class="col-md-3 d-grid"><button type="submit" class="btn btn-primary">Entrar</button></div>
                </form>
            </section>
        <?php } ?>

        <section class="hero">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h1>Encontre sua próxima oportunidade</h1>
                    <p class="mb-0">Pesquise as vagas abertas, envie seu currículo e candidate-se online.</p>
                </div>
                <div class="col-lg-5 d-none d-md-block"><img src="img/hero.svg" alt=""></div>
            </div>
        </section>

        <form id="busca-trabalhos" method="GET" action="<?= e($pagina_atual) ?>" class="panel search-bar row g-2 mx-0 mb-4" role="search">
            <?php if (!empty($return_form)) { ?><input type="hidden" name="form_id" value="<?= e($return_form) ?>"><?php } ?>
            <div class="col-md-8"><input id="campo-busca" type="search" name="search" value="<?= e($search) ?>" class="form-control" placeholder="Pesquisar trabalho" aria-label="Pesquisar trabalho"></div>
            <div class="col-md-4">
                <select id="filtro-trabalhos" name="filter" class="form-select" aria-label="Filtrar vagas">
                    <option value="recentes" <?= $filter == 'recentes' ? 'selected' : '' ?>>Mais recentes</option>
                    <option value="sem_candidaturas" <?= $filter == 'sem_candidaturas' ? 'selected' : '' ?>>Nenhuma candidatura</option>
                    <option value="com_candidaturas" <?= $filter == 'com_candidaturas' ? 'selected' : '' ?>>Já possui candidatura</option>
                </select>
            </div>
        </form>

        <h2 class="h4 mb-3">Trabalhos disponíveis</h2>
        <div class="row g-4" id="resultado-busca" aria-live="polite"><?= $cartoes ?></div>
        <div id="navegacao-paginas"><?= paginacao($page, $total_pages, $pagina_atual . '?search=' . urlencode($search) . '&filter=' . urlencode($filter)) ?></div>
    </main>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        const formularioBusca = document.getElementById('busca-trabalhos');
        const campoBusca = document.getElementById('campo-busca');
        const filtroBusca = document.getElementById('filtro-trabalhos');
        const resultadoBusca = document.getElementById('resultado-busca');
        const navegacaoPaginas = document.getElementById('navegacao-paginas');
        let buscaTempo;

        function aplicarBusca(pagina = 1) {
            const parametros = new URLSearchParams();
            parametros.set('search', campoBusca.value);
            parametros.set('filter', filtroBusca.value);
            parametros.set('page', pagina);
            parametros.set('ajax', '1');

            fetch(<?= json_encode($pagina_atual) ?> + '?' + parametros.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                resultadoBusca.innerHTML = data.html;
                navegacaoPaginas.innerHTML = data.pagination;
            })
            .catch(error => console.error('Erro ao realizar a busca:', error));
        }

        formularioBusca.addEventListener('submit', e => { e.preventDefault(); aplicarBusca(); });
        campoBusca.addEventListener('input', () => {
            clearTimeout(buscaTempo);
            buscaTempo = setTimeout(() => aplicarBusca(), 300);
        });
        filtroBusca.addEventListener('change', () => aplicarBusca());
        navegacaoPaginas.addEventListener('click', e => {
            const botao = e.target.closest('.page-link[data-page]');
            if (botao) {
                e.preventDefault();
                aplicarBusca(botao.dataset.page);
            }
        });
    </script>
</body>
</html>
