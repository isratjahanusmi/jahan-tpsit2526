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

        <div class="row ">
             <nav class="col-md-3" role="navigation" aria-label="Main Navigation">
                <div class="bg-light rounded shadow-sm p-3">
                    <?php require 'inc/menu.php'; ?>
                </div>
            </nav>

            <div class="col-sm-9 p-3">
                <?php
                phpinfo();
                ?>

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