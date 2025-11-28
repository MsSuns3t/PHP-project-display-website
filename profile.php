<?php
// Sessie start met includes/requires
session_start();
require_once 'includes/db.php';
require_once 'classes/UserProfile.php';
require_once 'classes/User.php';

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=nosession");
    exit();
}

// user id opslaan in variabele en nieuw userprofile object aanmaken
$user_id = $_SESSION['user_id'];
$profile = new UserProfile($conn);

// Profielgegevens laden
$profile->load();
$successMessage = "";

// Als formulier verzonden is
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Waarden ophalen uit database en toepassen
        $bio = trim($_POST['bio']);
        $website = trim($_POST['website']);
        $imageName = $profile->getProfileImage(); 

        // Als er een nieuwe afbeelding is geüpload 
        if (!empty($_FILES['profileImage']['name'])) {
            // Opslaan in correcte map
            $uploadDir = 'assets/img/';
            $imageName = basename($_FILES['profileImage']['name']);
            $targetPath = $uploadDir . $imageName;
            $imageFileType = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));

            // Validatie
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($imageFileType, $allowedTypes)) {
                throw new Exception("Ongeldig bestandsformaat. Alleen JPG, PNG of GIF toegestaan.");
            }

            // Upload verplaatsen
            if (!move_uploaded_file($_FILES['profileImage']['tmp_name'], $targetPath)) {
                // error check
                throw new Exception("Fout bij uploaden van afbeelding.");
            }
        }

        // Opslaan in database
        $profile->setBio($bio);
        $profile->setWebsite($website);
        $profile->setProfileImage($imageName);
        $profile->save();

        $successMessage = "Profiel succesvol bijgewerkt!";
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mijn Profiel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- header -->
    <?php include 'includes/header.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center mb-4">Mijn Profiel</h1>

        <!-- Success/Fout meldingen voor aanpassen profiel -->
        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success text-center"><?php echo htmlspecialchars($successMessage); ?></div>
        <?php elseif (!empty($errorMessage)): ?>
            <div class="alert alert-danger text-center"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>

        <!-- Aanpasbaar gebruikersprofiel -->
        <div class="row">
            <div class="col-md-4 text-center">
                <img src="assets/img/<?php echo htmlspecialchars($profile->getProfileImage() ?: 'default.png'); ?>" 
                    alt="Profielfoto" class="img-fluid rounded-circle mb-3" style="max-width: 200px;">
            </div>
            <div class="col-md-8">
                <form method="post" enctype="multipart/form-data" class="p-4 border rounded bg-light">
                    <div class="mb-3">
                        <label for="bio" class="form-label">Bio</label>
                        <textarea class="form-control" id="bio" name="bio" rows="4"><?php echo htmlspecialchars($profile->getBio()); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="website" class="form-label">Website</label>
                        <input type="url" class="form-control" id="website" name="website" 
                               value="<?php echo htmlspecialchars($profile->getWebsite()); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="profileImage" class="form-label">Profielfoto</label>
                        <input type="file" class="form-control" id="profileImage" name="profileImage">
                    </div>

                    <button type="submit" class="btn btn-success w-100">Opslaan</button>
                </form>
            </div>
        </div>
    </div>

    <!-- footer -->
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
