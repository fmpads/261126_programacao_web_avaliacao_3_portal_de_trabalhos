<?php
include_once "include/ui.php";
head_comum('Obrigado pela candidatura!');
?>
<body>
<?php topo_publico(); ?>

    <main class="container py-5">
        <div class="panel text-center p-4 p-md-5 mx-auto" style="max-width: 620px">
            <img src="img/sucesso.svg" alt="" width="220" class="mb-3">
            <h1 class="h3">Obrigado pela sua candidatura!</h1>
            <p class="text-muted">Sua candidatura foi enviada com sucesso. Analisaremos suas informações e entraremos em contato em breve.</p>
            <a href="index.php" class="btn btn-primary">Ver outras vagas</a>
        </div>
    </main>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
