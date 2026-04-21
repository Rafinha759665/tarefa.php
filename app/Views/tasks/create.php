<!DOCTYPE html>
<html>
<head>
    <title>Nova Tarefa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h1 class="mb-4">➕ Nova Tarefa</h1>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="post" action="/store">

                <div class="mb-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descrição</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>

                <button class="btn btn-success">Salvar</button>
                <a href="/" class="btn btn-secondary">Voltar</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>