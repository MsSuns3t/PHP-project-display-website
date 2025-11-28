<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <?php 
    // Start sessie, laadt header, database connectie en Project class
    session_start();
    include 'includes/header.php';
    include 'includes/db.php';
    include 'classes/Project.php';

    // User login check en toewijzing user_id aan variabele via session
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?error=nosession");
        exit();
    }
    $user_id = $_SESSION['user_id'];

    // Categorie variabele voor filteren op project-categorie
    $category = $_GET['category'] ?? null;

    // Projecten laden gebaseerd op selectie van gebruiker
    // toont standaard alle projecten
    if($category) {
        $stmt = $conn->prepare(" 
        SELECT id, title, description, category, image, extra_info
        FROM projects
        WHERE user_id = ? AND category = ?
        ORDER BY date DESC
        ");
        $stmt->bind_param("is", $user_id, $category);
    } else {
        $stmt = $conn->prepare("
        SELECT id, title, description, category, image, extra_info
        FROM projects
        WHERE user_id = ?
        ORDER BY date DESC
        ");
        $stmt->bind_param("i", $user_id);
    }

    // Query/prepared statement uitvoeren
    if(!$stmt->execute()) {
        throw new Exception("Database fout: " . $stmt->error);
    }

    // resultaten query opslaan 
    $result = $stmt->get_result();
    ?>

<!-- Notificatie indien de gebruiker een project opslaat/verwijdert -->
<div class="container mt-5">
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success text-center">
            Project succesvol opgeslagen!
        </div>
    <?php elseif (isset($_GET['delSuccess'])): ?>
        <div class="alert alert-success text-center">
            Project succesvol verwijderd!
        </div>
    <?php endif; ?>
    
        <!-- Header + Categorie als er een filter van toepassing is -->
        <h1 class="text-center">
            Mijn Projecten
            <?php if ($category): ?>
                <small class="text-muted">(<?php echo htmlspecialchars(ucfirst($category)); ?>)</small>
            <?php endif; ?>
        </h1>

        <!-- Knoppen voor het toevoegen van een project of het toepassen van een filter -->
        <div class="text-end mb-3">
            <a href="project_form.php" class="btn btn-primary">Add New Project</a>
        </div>
        <div class="text-center mb-4">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Alle</a>
            <a href="dashboard.php?category=school" class="btn btn-outline-primary btn-sm">School</a>
            <a href="dashboard.php?category=freelance" class="btn btn-outline-success btn-sm">Freelance</a>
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


    <?php include 'includes/footer.php'?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>