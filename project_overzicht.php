<?php
require_once 'includes/db.php';

// Filter op categorie (optioneel)
$category = $_GET['category'] ?? null;

// Projecten en makers van projecten laden gebaseerd op categoriefilter
if ($category) {
    $stmt = $conn->prepare("
        SELECT p.id, p.title, p.description, p.category, p.image, p.extra_info, u.username
        FROM projects p
        JOIN users u ON p.user_id = u.id
        WHERE p.category = ?
        ORDER BY p.date DESC
    ");
    $stmt->bind_param("s", $category);
} else {
    // Alle projecten laden
    $stmt = $conn->prepare("
        SELECT p.id, p.title, p.description, p.category, p.image, p.extra_info, u.username
        FROM projects p
        JOIN users u ON p.user_id = u.id
        ORDER BY p.date DESC
    ");
}

// error check
if (!$stmt->execute()) {
    die("Databasefout: " . $stmt->error);
}

// Resultaten opslaan
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projecten Overzicht</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <?php include 'includes/header.php'; ?>

<div class="container mt-5 mb-5">
    <!-- Titel -->
    <h1 class="text-center mb-4">Alle Projecten</h1>

    <!-- Filter buttons -->
    <div class="text-center mb-4">
        <a href="project_overzicht.php" class="btn btn-outline-secondary btn-sm">Alle</a>
        <a href="project_overzicht.php?category=school" class="btn btn-outline-primary btn-sm">School</a>
        <a href="project_overzicht.php?category=freelance" class="btn btn-outline-success btn-sm">Freelance</a>
    </div>

    <!-- Maakt voor elk geladen project een card en weergeeft deze netjes op de pagina met een knop om ze te bekijken -->
    <div class="row">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <img src="assets/img/<?php echo htmlspecialchars($row['image'] ?: 'image.png'); ?>"
                         class="card-img-top"
                         alt="Project image"
                         style="height:200px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($row['description'], 0, 100)); ?>...</p>
                        <p class="text-muted mb-1"><small>Categorie: <?php echo ucfirst($row['category']); ?></small></p>
                        <p class="text-muted"><small>Door: <?php echo htmlspecialchars($row['username']); ?></small></p>
                        <a href="project.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm w-100">Bekijk project</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>

        <!-- placeholder text indien er geen projecten zijn om te weergeven -->
        <?php if ($result->num_rows === 0): ?>
            <p class="text-center text-muted">Er zijn nog geen projecten toegevoegd.</p>
        <?php endif; ?>
    </div>
</div>


<!-- Footer -->
<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
