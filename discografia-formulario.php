<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Discografia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">
    <div class>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h1 class="card-title fs-4 text-center mb-4">Cadastro de Discografia</h1>
                            <form action="discografia-salvar.php" method="post">
                                <div class="mb-3">
                                    <label for="artista" class="form-label">Artista</label>
                                    <input type="text" id="artista" name="artista" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="nome" class="form-label">Nome do álbum</label>
                                    <input type="text" id="nome" name="nome" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="ano" class="form-label">Ano de lançamento</label>
                                    <input type="number" id="ano" name="ano" class="form-control" min="1900" max="2100" required>
                                </div>
                                <div class="mb-3">
                                    <label for="tipo" class="form-label">Tipo</label>
                                    <select id="tipo" name="tipo" class="form-select" required>
                                        <option value="">Selecione</option>
                                        <option value="Álbum">Álbum</option>
                                        <option value="Single">Single</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="foto" class="form-label">Foto</label>
                                    <input type="text" id="foto" name="foto" class="form-control">
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="reset" class="btn btn-outline-secondary">Limpar</button>
                                    <button type="submit" class="btn btn-primary">Salvar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<footer class="bg-dark text-white text-center py-3">
    <p>&copy; Miguel G. - miguadanholo@gmail.com</p>

</footer>
</html>