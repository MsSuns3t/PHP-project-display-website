<?php
// Sessie start en requires/includes
session_start();
require_once 'includes/db.php';
require_once 'classes/Project.php';

// Login check
if (!isset($_GET['id'])) {
    header("Location: dashboard.php?error=noid");
    exit();
}

// id opslaan en nieuw project object creëren
$id = intval($_GET['id']);
$project = new Project($conn);

// foutmelding indien er voor het meegegeven id geen corresponderend project in de database is
if (!$project->loadById($id)) {
    die("<div class='container mt-5'><div class='alert alert-danger'>Project niet gevonden.</div></div>");
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($project->getTitle()); ?> - Projectdetails</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Header -->
<?php include 'includes/header.php'; ?>

<!-- Projectfoto -->
<div class="container mt-5 mb-5">
    <div class="card shadow-lg">
        <img src="assets/img/<?php echo htmlspecialchars($project->getImage() ?: 'image.png'); ?>" 
             class="card-img-top" 
             alt="<?php echo htmlspecialchars($project->getTitle()); ?>">

        <!-- Grote card die alle gedetaïleerde projectinformatie weergeeft -->
        <div class="card-body">
            <h2 class="card-title mb-3"><?php echo htmlspecialchars($project->getTitle()); ?></h2>

            <p class="text-muted">
                <strong>Categorie:</strong> <?php echo ucfirst(htmlspecialchars($project->getCategory())); ?><br>
                <strong>Datum:</strong> <?php echo htmlspecialchars($project->getDate()); ?>
            </p>

            <hr>

            <p class="card-text"><?php echo nl2br(htmlspecialchars($project->getDescription())); ?></p>

            <?php if ($project->getCategory() === 'school' || $project->getCategory() === 'freelance'): ?>
                <div class="alert alert-info mt-4">
                    <strong>Extra Info:</strong><br>
                    <?php echo nl2br(htmlspecialchars($project->getImage())); ?>
                </div>
            <?php endif; ?>

            <!-- Buttons om terug te gaan naar dashboard, project te bewerken of te verwijderen -->
            <div class="mt-4">
                <a href="dashboard.php" class="btn btn-secondary">← Terug naar dashboard</a>
                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $project->getUserId()): ?>
                    <a href="project_form.php?id=<?php echo $project->getId(); ?>" class="btn btn-warning">Bewerken</a>
                    <a href="delete_project.php?id=<?php echo $project->getId(); ?>" 
                       onclick="return confirm('Weet je zeker dat je dit project wilt verwijderen?')" 
                       class="btn btn-danger">Verwijderen</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
