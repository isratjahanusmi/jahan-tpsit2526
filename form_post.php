<!DOCTYPE html>
<html lang="en">
<head>
  <title>TPSIT JAHAN ISRAT</title>
  <link href="css/bootstrap.css" rel="stylesheet">


</head>
<body>

    <header class="container-fluid bg-dark text-white py-4">
        <div class="row">
            <div class="col-12 text-center">
                <?php require 'inc/header.php'; ?>
            </div>
        </div>
    </header>
  
 <div>
        <div class="row" >
            <nav class="col-md-3" role="navigation" aria-label="Main Navigation">
                <div class="bg-light rounded shadow-sm p-3">
                    <?php require 'inc/menu.php'; ?>
                </div>
            </nav>


            <?php if(isset($_POST ['submit'])){?> 
              <div class="col-9 main_body">
                 <section class="bg-white p-4 rounded shadow-sm">
                    <h3 class="text-center mb-4">Benvenuto!</h3>
                    <div class="alert alert-success" role="alert">
                        <h4 class="alert-heading"><?php echo $_POST["nome"]; ?> <?php echo $_POST["cognome"]; ?></h4>
                    </div>
                </section>
            </div>

            <?php }else{?>
            <div class="col-sm-9 p-3">
              <form method ="POST" action="form_post.php">
                <div class="mb-3">
                  <label for="nome">Nome:</label>
                  <input type="text" class="form-control" id="nome" placeholder="Inserisci il tuo nome" name="nome">
               </div>
               <div class="mb-3">
                  <label for="cognome">Cognome:</label>
                  <input type="text" class="form-control" id="cognome" placeholder="Inserisci il tuo cognome" name="cognome">
                </div>
                <button type="submit" class="btn btn-primary" name="submit">Invia</button>
              </form>
            </div>
            <?php }?>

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