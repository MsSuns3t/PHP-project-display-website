<?php
// Sessie starten en includes/requires
session_start();
require_once 'includes/db.php';
require_once 'classes/Project.php';
require_once 'classes/SchoolProject.php';
require_once 'classes/FreelanceProject.php';

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=nosession");
    exit();
}

// Checken of alle velden zijn ingevuld
if (!isset($_POST['title'], $_POST['description'], $_POST['category'])) {
    die("Ongeldige invoer.");
}

// Alle formdata trimmen en opslaan in variabelen
$user_id = $_SESSION['user_id'];
$title = trim($_POST['title']);
$description = trim($_POST['description']);
$category = trim($_POST['category']);
$date = date('Y-m-d');
$imageName = null;

// Verwerken afbeelding 
if (!empty($_FILES['image']['name'])) {
    $uploadDir = "assets/img/";
    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $targetPath = $uploadDir . $imageName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
        die("Fout bij uploaden van afbeelding.");
    }
}

// checken wat voor een project er wordt opgeslagen en vervolgens
// het correcte object aanmaken en extra info in object opslaan
switch ($category) {
    case 'school':
        $project = new SchoolProject($conn);
        $project->setCourse($_POST['course'] ?? '');
        break;
    case 'freelance':
        $project = new FreelanceProject($conn);
        $project->setClient($_POST['client'] ?? '');
        $project->setBudget($_POST['budget'] ?? 0);
        break;
    default:
        $project = new Project($conn);
        break;
}

// Algemene projectinformatie in object opslaan
$project->setUserId($user_id);
$project->setTitle($title);
$project->setDescription($description);
$project->setCategory($category);
$project->setDate($date);
if ($imageName) {
    $project->setImage($imageName);
}

//  Bestaand project bewerken
if (!empty($_POST['id'])) {
    $project->loadById($_POST['id']); // laad bestaande data
    $project->setTitle($title);
    $project->setDescription($description);
    $project->setCategory($category);
    $project->setDate($date);
    if ($imageName) {
        $project->setImage($imageName);
    }
}

// Project opslaan
try {
    $project->save();
    header("Location: dashboard.php?success=1");
    exit();
} catch (Exception $e) {
    // overige error check
    die("Er is een fout opgetreden: " . $e->getMessage());
}

