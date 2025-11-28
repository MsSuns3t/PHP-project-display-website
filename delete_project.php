<?php
// Sessie start, includes en requires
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

// Id wat wordt meegegeven opslaan in variabele om het correcte project te verwijderen en-
// een nieuw project object aanmaken.
$id = intval($_GET['id']);
$project = new Project($conn);

// Het correcte project laden gebaseerd op het meegegeven id,
// indien er geen corresponderend id is in de database een foutmelding.
if (!$project->loadById($id)) {
    die("<div class='container mt-5'><div class='alert alert-danger'>Project niet gevonden.</div></div>");
}

// Delete en reset functie uit de project class aanroepen
$project->delete();
$project->reset();

// Gebruiker terugsturen naar dashboard met code voor notificatie.
header('Location: dashboard.php?delSuccess=1');
