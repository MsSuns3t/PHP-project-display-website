<?php
// Sessie start en includes/requires
session_start();
require_once 'includes/db.php';
require_once 'classes/User.php';
require_once 'classes/UserProfile.php';

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=nosession");
    exit();
}

// User id in variabele opslaan
$user_id = $_SESSION['user_id'];

try {
    // nieuw userprofile object aanmaken en informatie van gebruiker laden
    $profile = new UserProfile($conn);
    if (!$profile->loadByUserId($user_id)) {
        $profile->setUserId($user_id);
    }

    if (isset($_POST['bio'])) {
        $profile->setBio(trim($_POST['bio']));
    }

    if (isset($_POST['website'])) {
        $profile->setWebsite(trim($_POST['website']));
    }

    if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'assets/img/profile/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileTmp = $_FILES['profileImage']['tmp_name'];
        $fileName = basename($_FILES['profileImage']['name']);
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($extension, $allowed)) {
            header("Location: profile.php?error=invalidfile");
            exit();
        }

        $newFileName = uniqid('profile_', true) . '.' . $extension;
        $targetPath = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmp, $targetPath)) {
            $profile->setProfileImage($newFileName);
        }
    }

    // Gebruikersinformatie opslaan
    $profile->save();

    // Terugsturen naar profielpagina met successmelding
    header("Location: profile.php?success=1");
    exit();

} catch (Exception $e) {
    // overige error check
    error_log("Profiel opslaan mislukt: " . $e->getMessage());
    header("Location: profile.php?error=savefailed");
    exit();
}
