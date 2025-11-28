<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">Mijn Portfolio</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
      <ul class="navbar-nav">


        <!-- Publieke overzichtspagina die altijd zichtbaar is -->
        <li class="nav-item">
          <a class="nav-link" href="project_overzicht.php">Alle Projecten</a>
        </li>

        <!-- Dashboard(projecten van gebruiker) en profielpagina -->
        <!-- Alleen beschikbaar wanneer de gebruiker ingelogd is -->
        <?php if (isset($_SESSION['user_id'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="dashboard.php">Mijn Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="profile.php">Mijn Profiel</a>
          </li>
        <?php endif; ?>
      </ul>

      <!-- Gebruikersnaam en knop om uit te loggen -->
      <!-- Alleen beschikbaar wanneer de gebruiker ingelogd is -->
      <ul class="navbar-nav">
        <?php if (isset($_SESSION['user_id'])): ?>
          <li class="nav-item">
            <span class="navbar-text text-white me-3">
              👤 <?php echo htmlspecialchars($_SESSION['username'] ?? 'Gebruiker'); ?>
            </span>
          </li>
          <li class="nav-item">
            <a class="btn btn-outline-light btn-sm" href="logout.php">Uitloggen</a>
          </li>
        <!-- Knop om in te loggen/regstreren wanneer er geen gebruiker ingelogd is -->
        <?php else: ?>
          <li class="nav-item">
            <a class="btn btn-outline-light btn-sm me-2" href="index.php#pills-login">Inloggen/Registreren</a>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
