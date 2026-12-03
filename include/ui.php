<?php
// Funções de apresentação compartilhadas pelas telas.

function e($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Escolhe a ilustração e o rótulo da área a partir de palavras no título da vaga.
// Para incluir uma área, acrescente uma linha aqui e um SVG/JPG em img/vagas/.
function area_da_vaga($titulo)
{
    $texto = mb_strtolower((string) $titulo, 'UTF-8');
    $texto = strtr($texto, [
        'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'é' => 'e', 'ê' => 'e', 'í' => 'i',
        'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ú' => 'u', 'ç' => 'c',
    ]);

    // A ordem importa: a primeira área que combinar é usada.
    $areas = [
        'design'      => ['Design', '\b(design|designer|ux|ui|ilustrador|arte|criativ)'],
        'marketing'   => ['Marketing', '\b(marketing|midia|social media|publicidade|conteudo|redator|comunicacao|seo\b)'],
        'saude'       => ['Saúde', '\b(enferm|medic|saude|farmac|dentista|odonto|fisioterap|psicolog|nutri|clinic|hospital)'],
        'educacao'    => ['Educação', '\b(professor|docente|ensino|educa|pedagog|instrutor|tutor|escolar)'],
        'logistica'   => ['Logística', '\b(logistic|motorista|entregador|estoque|almoxarif|transporte|expedicao|armazem)'],
        'atendimento' => ['Atendimento', '\b(atendente|atendimento|recepcion|suporte|call center|telemarketing|sac\b)'],
        'vendas'      => ['Vendas', '\b(vendas?\b|vendedor|comercial|representante|consultor de venda)'],
        'financeiro'  => ['Administrativo e financeiro', '\b(financ|contab|contador|fiscal|administra|escritorio|secretari|recursos humanos|rh\b)'],
        'tecnologia'  => ['Tecnologia', '\b(desenvolv|programa|software|sistema|dados|devops|front|back|full ?stack|php|java|python|ti\b|tecnologia|infra|redes?\b|qa\b)'],
    ];

    foreach ($areas as $slug => [$rotulo, $padrao]) {
        if (preg_match('/' . $padrao . '/', $texto)) {
            return ['imagem' => "img/vagas/$slug.svg", 'rotulo' => $rotulo];
        }
    }
    return ['imagem' => 'img/vagas/geral.svg', 'rotulo' => 'Oportunidade'];
}

// Cartão de vaga: usado na carga da página e na busca AJAX.
function cartao_vaga(array $vaga)
{
    $area = area_da_vaga($vaga['title']);
    $total = (int) $vaga['total_candidaturas'];
    ob_start(); ?>
    <div class="col-12 col-sm-6 col-lg-4">
        <article class="job-card">
            <div class="job-media">
                <img src="<?= e($area['imagem']) ?>" alt="" loading="lazy">
                <span class="job-tag"><?= e($area['rotulo']) ?></span>
            </div>
            <div class="job-body">
                <h3 class="job-title"><?= e($vaga['title']) ?></h3>
                <ul class="job-meta">
                    <li><i class="bi bi-calendar3" aria-hidden="true"></i> Publicado em <?= date('d/m/Y', strtotime($vaga['created_at'])) ?></li>
                    <li><i class="bi bi-envelope" aria-hidden="true"></i> <span class="visually-hidden">E-mail do responsável: </span><?= e($vaga['author_email']) ?></li>
                    <li><i class="bi bi-people" aria-hidden="true"></i> <?= $total ?> candidatura<?= $total == 1 ? '' : 's' ?></li>
                </ul>
                <a href="apply.php?form_id=<?= e(base64_encode($vaga['id'])) ?>" class="btn btn-primary w-100 mt-auto">Candidatar-se</a>
            </div>
        </article>
    </div>
    <?php return ob_get_clean();
}

function sem_vagas()
{
    return '<div class="col-12"><div class="empty-state"><i class="bi bi-search" aria-hidden="true"></i><p class="mb-0">Nenhum trabalho encontrado.</p></div></div>';
}

// $base presente = links normais; ausente = botões usados pela busca AJAX.
function paginacao($pagina, $total, $base = null)
{
    if ($total <= 1) return '';
    $item = function ($destino, $texto, $ativo = false) use ($base) {
        $controle = $base === null
            ? '<button type="button" class="page-link" data-page="' . $destino . '">' . $texto . '</button>'
            : '<a class="page-link" href="' . e($base . '&page=' . $destino) . '">' . $texto . '</a>';
        return '<li class="page-item' . ($ativo ? ' active' : '') . '">' . $controle . '</li>';
    };
    $html = '<nav class="mt-4" aria-label="Paginação"><ul class="pagination justify-content-center flex-wrap">';
    if ($pagina > 1) $html .= $item($pagina - 1, 'Anterior');
    for ($i = 1; $i <= $total; $i++) $html .= $item($i, $i, $i == $pagina);
    if ($pagina < $total) $html .= $item($pagina + 1, 'Próxima');
    return $html . '</ul></nav>';
}

function head_comum($titulo)
{
    ?><!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?></title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="css/app.css" rel="stylesheet">
</head>
<?php
}

// Barra superior das páginas públicas. $acoes é HTML montado pela própria página.
function topo_publico($acoes = '')
{
    ?>
    <header class="topbar sticky-top">
        <div class="container d-flex align-items-center justify-content-between gap-2 flex-wrap">
            <a class="brand" href="index.php"><span class="brand-mark"><i class="bi bi-briefcase-fill" aria-hidden="true"></i></span> Portal de Trabalhos</a>
            <div class="d-flex gap-2"><?= $acoes ?></div>
        </div>
    </header>
<?php
}

function situacao($status)
{
    $mapa = ['Pending' => ['Pendente', 'warning'], 'Reviewed' => ['Avaliada', 'info'], 'Hired' => ['Contratada', 'success']];
    return $mapa[$status] ?? $mapa['Hired'];
}
