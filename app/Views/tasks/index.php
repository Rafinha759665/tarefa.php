<<!DOCTYPE html>
<html>
<head>
    <title>Lista de Tarefas</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h1 class="text-center mb-4">📋 Lista de Tarefas</h1>

    <!-- Botão nova tarefa -->
    <div class="text-end mb-3">
        <a href="/create" class="btn btn-primary">
            + Nova Tarefa
        </a>
    </div>

    <!-- Card principal -->
    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (empty($tasks)): ?>
                <p class="text-center text-muted">Nenhuma tarefa cadastrada.</p>
            <?php else: ?>

                <ul class="list-group">

                    <?php foreach ($tasks as $t): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">

                            <!-- Informações da tarefa -->
                            <div>
                                <strong><?= esc($t['title']) ?></strong><br>
                                <small class="text-muted">
                                    <?= esc($t['description']) ?>
                                </small>
                            </div>

                            <!-- Botão excluir -->
                            <a href="/delete/<?= $t['id'] ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Tem certeza que deseja excluir?')">
                                Excluir
                            </a>

                        </li>
                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>