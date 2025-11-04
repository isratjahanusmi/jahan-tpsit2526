<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TPSIT JAHAN ISRAT</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>

<body>
    <header class="container-fluid bg-dark text-white py-4">
        <div class="row">
            <div class="col-12 text-center">
                <?php require 'inc/header.php'; ?>
            </div>
        </div>
    </header>
        
        <div class="row">
            <nav class="col-md-3" role="navigation" aria-label="Main Navigation">
                <div class="bg-light rounded shadow-sm p-3">
                    <?php require 'inc/menu.php'; ?>
                </div>
            </nav>
            <div class="col-sm-9 p-3">
                <form method="GET" action="formget_receive.php">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome:</label>
                        <input type="text" class="form-control" id="nome" name="nome" required>
                    </div>

                    <div class="mb-3">
                        <label for="cognome" class="form-label">Cognome:</label>
                        <input type="text" class="form-control" id="cognome" name="cognome" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg mt-3">Invia</button>
                </form>
            </div>
        </div>

        <footer class="container-fluid bg-dark text-white py-3 mt-5">
            <div class="row">
                <div class="col-12 text-center">
                    <?php require 'inc/footer.php'; ?>
                </div>
            </div>
        </footer>
</body>

</html>
