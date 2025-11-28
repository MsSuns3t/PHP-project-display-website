<?php
// Includes/requires
include 'includes/db.php';
include 'classes/User.php'; 

// Formdata trimmen en opslaan in variabele
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    try{
        // Nieuw userobject aanmaken
        $user = new User($conn);

        // Check of de meegegeven gebruikersnaam al in gebruik is
        if ($user->loadByUsername($username)) {
            header("Location: index.php?error=userexists");
            exit();
        }

        // Alle informatie aan in userobject opslaan en daarna opslaan in de database
        $user->setUsername($username);
        $user->setEmail($email);
        $user->setPassword($password);
        $user->setRole("Student");
        $user->save();

        // Gebruiker terugsturen naar loginpagina met successmelding
        header("Location: index.php?success=1");
        exit;
    } catch (Exception $e) {
        // Check voor overige errors
        echo "<p class='text-danger'>Fout: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}
