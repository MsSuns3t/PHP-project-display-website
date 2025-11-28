<?php
    // Sessie start en database connectie
    include 'includes/db.php';
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>

<!-- header-->
<?php include 'includes/header.php'?>

<div class="container mt-4">
<!-- Al ingelogde gebruikers naar dashboard sturen -->
<?php   if (isset($_SESSION['user_id'])): 
            header('Location: dashboard.php');
        endif;
?>

<!-- verscheidene success/error meldingen -->
<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success text-center">
        Registratie successvol! U kunt nu inloggen.
    </div>
<?php elseif (isset($_GET['logout'])): ?>
    <div class="alert alert-success text-center">
        U bent nu uitgelogd.
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger text-center">
        <?php
        switch ($_GET['error']) {
            case "wrongpass":
                echo "Onjuist wachtwoord, probeer opnieuw";
                break;
            case "nouser":
                echo "Geen gebruiker gevonden met dit e-mailadres.";
                break;
            case "userexists":
                echo "Deze gebruikersnaam of e-mailadres is al in gebruik";
                break;
            case "invalidemail":
                echo "Voer een geldig";
                break;
            case "shortpass":
                echo "Het wachtwoord moet minstens 8 tekens lang zijn.";
                break;
            case "nosession":
                echo "Je moet ingelogd zijn om deze pagina te gebruiken.";
                break;
            default:
                echo "er is een fout opgetreden, probeer het later opnieuw.";
                break;
        }
        ?>
    </div>
<?php endif; ?>
</div>


<!-- Navigatie voor pills -->
<ul class="nav nav-pills nav-justified mt-3 mb-3 justify-content-center" id="navpillslist" role="tablist">
    <li class="nav-item w-25" role="presentation">
        <a class="nav-link active" id="tab-login" data-bs-toggle="pill" href="#pills-login" role="tab"
        aria-controls="pills-login" aria-selected="true">Login</a>
    </li>
    <li class="nav-item w-25" role="presentation">
        <a class="nav-link" id="tab-register" data-bs-toggle="pill" href="#pills-register" role="tab"
        aria-controls="pills-register" aria-selected="false">Register</a>
    </li>
</ul>

<!-- Content voor pills (form) -->
<div class="tab-content d-flex justify-content-center border mx-auto w-25 center">
    <div class="tab-pane fade show active" id="pills-login" role="tabpanel" aria-labelledby="tab-login">
        <form action="login.php" method="post" class="text-center">
            <div data-mdb-input-init class="form-outline mt-4 mb-4">
                <label class="form-label" for="loginName">Username: </label>
                <input type="text" id="loginName" name="username" class="form-control">
            </div>
            <div data-mdb-input-init class="form-outline mb-4">
                <label class="form-label" for="loginPassword">Password: </label>
                <input type="password" id="loginPassword" name="password" class="form-control"/>
            </div>
            <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block mb-5">Sign In</button>
            <div class="text-center">
                <p>Niet geregistreerd? <a href=#!>Registreer!</a></p>
            </div>
        </form>
    </div>
    <div class="tab-pane fade" id="pills-register" role="tabpanel" aria-labelledby="tab-register">
        <form method="post" action="register.php" class="text-center">
            <div data-mdb-input-init class="form-outline mt-4 mb-4">
                <label class="form-label" for="registerName">Username: </label>
                <input type="text" id="registerName" name="username" class="form-control"/>
            </div>
            <div data-mdb-input-init class="form-outline mb-4">
                <label class="form-label" for="registerEmail">Email: </label>
                <input type="email" id="registerEmail" name="email" class="form-control"/>
            </div>
            <div data-mdb-input-init class="form-outline mb-4">
                <label class="form-label" for="registerPassword">Password: </label>
                <input type="password" id="registerPassword" name="password" class="form-control"/>
            </div>
            <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block mb3">Register</button>
        </form>
    </div>
</div>

<!-- footer -->
<?php include 'includes/footer.php'?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>