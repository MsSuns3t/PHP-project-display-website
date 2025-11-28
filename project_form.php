<?php
// Start sessie en requires/includes
session_start();
require_once 'includes/db.php';
require_once 'classes/Project.php';
require_once 'classes/SchoolProject.php';
require_once 'classes/FreelanceProject.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=nosession");
    exit();
}

// Bepaal of we een bestaand project bewerken of een nieuw toevoegen
$isEdit = isset($_GET['id']);
$project = null;

// Als het een bewerking is, laad projectgegevens
if ($isEdit) {
    $id = $_GET['id'];
    $project = new Project($conn);
    if (!$project->loadById($id)) {
        die("Project niet gevonden.");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEdit ? 'Project Bewerken' : 'Nieuw Project'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
    <!-- header -->
    <?php include 'includes/header.php'; ?>

<!-- Titel gebaseerd op bewerken/nieuw project -->
<div class="container mt-5">
    <h1 class="text-center mb-4">
        <?php echo $isEdit ? 'Project Bewerken' : 'Nieuw Project Toevoegen'; ?>
    </h1>

    <!-- Form voor het toevoegen van een nieuw project of het bewerken van een bestaand project.
    Als de gebruiker een project bewerkt worden de velden ingevuld met de al bestaande data in de
    database zodat ze weten wat ze bewerken. -->
    <form action="save_project.php" method="post" enctype="multipart/form-data" class="border p-4 rounded bg-light">
        <!-- Verborgen veld die id meegeeft met form indien je een bestaand project aanpast -->
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($project->getId()); ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label for="title" class="form-label">Titel</label>
            <input type="text" class="form-control" id="title" name="title" 
                value="<?php echo htmlspecialchars($project ? $project->getTitle() : ''); ?>" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Beschrijving</label>
            <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($project ? $project->getDescription() : ''); ?></textarea>
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Categorie</label>
            <select class="form-select" id="category" name="category" required onchange="toggleExtraFields()">
                <option value="">-- Kies een categorie --</option>
                <option value="school" <?php echo ($project && $project->getCategory() === 'school') ? 'selected' : ''; ?>>School</option>
                <option value="freelance" <?php echo ($project && $project->getCategory() === 'freelance') ? 'selected' : ''; ?>>Freelance</option>
            </select>
        </div>

        <!-- Extra velden -->
        <div id="schoolFields" style="display:none;">
            <div class="mb-3">
                <label for="course" class="form-label">Vak</label>
                <input type="text" class="form-control" id="course" name="course" placeholder="Bijv. Webdevelopment">
            </div>
        </div>

        <div id="freelanceFields" style="display:none;">
            <div class="mb-3">
                <label for="client" class="form-label">Klant</label>
                <input type="text" class="form-control" id="client" name="client" placeholder="Bijv. Bedrijfsnaam">
            </div>
            <div class="mb-3">
                <label for="budget" class="form-label">Budget (€)</label>
                <input type="number" class="form-control" id="budget" name="budget" step="0.01">
            </div>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Afbeelding</label>
            <input type="file" class="form-control" id="image" name="image">
        </div>

        <button type="submit" class="btn btn-success w-100">
            <?php echo $isEdit ? 'Wijzigingen Opslaan' : 'Project Toevoegen'; ?>
        </button>
    </form>
</div>

<script>
// Functie voor het laden van de correcte extra velden gebaseerd op projectcategorie
function toggleExtraFields() {
    const category = document.getElementById('category').value;
    document.getElementById('schoolFields').style.display = (category === 'school') ? 'block' : 'none';
    document.getElementById('freelanceFields').style.display = (category === 'freelance') ? 'block' : 'none';
}

// bij laden alvast juiste sectie tonen
toggleExtraFields();
</script>

<!-- Footer -->
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>