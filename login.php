<?php
// Sessie start en includes/requires
session_start();
include 'includes/db.php'; 
include 'classes/User.php'; 

// form verwerking
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = ($_POST['password']);

    try{
        // Nieuw user object maken
        $user = new User($conn);

        // Gebruikersinformatie ophalen via username
        if($user->loadByUsername($username)) {
            // Ingevoerd password verifiëren en indien correct role en id in sessie opslaan
            if ($user->verifyPassword($password)) {
                $_SESSION['role'] = $user->getRole();
                $_SESSION['user_id'] = $user->getId();
                // Gebruiker doorsturen naar zijn dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                // Indien het wachtwoord niet overeenkomt met het wachtwoord in de database-
                // gebruiker terugsturen naar login met foutmelding
                header("Location: index.php?error=wrongpass");
                exit();
            } 
        } else {
            // Indien username niet te vinden is in database gebruiker terugsturen
            // naar login met foutmelding
            header("Location: index.php?error=nouser");
            exit();
        }
    } catch (Exception $e) {
        // Catch voor overige errors
        echo "Fout: " . htmlspecialchars($e->getMessage());
    }
} 