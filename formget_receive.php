<!DOCTYPE html>
<html>

<head>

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


    <div class="container-fluid mt-4">
        <div class="row">
            <nav class="col-md-3" role="navigation" aria-label="Main Navigation">
                <div class="bg-light rounded shadow-sm p-3">
                    <?php require 'inc/menu.php'; ?>
                </div>
            </nav>

            <div class="col-md-9">
                <section class="bg-white p-4 rounded shadow-sm">
                    <h3 class="text-center mb-4">Benvenuto!</h3>
                    <div class="alert alert-success" role="alert">
                        <h4 class="alert-heading"> <?php echo $_GET["nome"]; ?> <?php echo $_GET["cognome"]; ?></h4>
                    </div>
                </section>
            </div>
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