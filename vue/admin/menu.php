<!-- CSS Barre latérale modernisée -->
<style>
/* Barre latérale */
.sidebar {
  width: 220px;
  min-height: 100vh;
  background: #1e1e2f;
  color: #fff;
  padding: 20px 10px;
  position: fixed;
  top: 0;
  left: 0;
  transition: width 0.3s;
  overflow: hidden;
  box-shadow: 2px 0 12px rgba(0,0,0,0.2);
  display: flex;
  flex-direction: column;
}

/* Logo / Titre */
.sidebar h4 {
  font-size: 1.3rem;
  font-weight: 700;
  text-align: center;
  margin-bottom: 25px;
  letter-spacing: 1px;
  color: #0d6efd;
}

/* Liens du menu */
.sidebar a {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 15px;
  color: #ddd;
  text-decoration: none;
  font-weight: 500;
  border-radius: 8px;
  margin-bottom: 8px;
  transition: all 0.2s ease-in-out;
}

/* Hover */
.sidebar a:hover {
  background: #0d6efd;
  color: white;
  transform: translateX(5px);
  box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
}

/* Lien actif */
.sidebar a.active {
  background: #0d6efd;
  color: white;
  font-weight: 600;
  box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
}

/* Icon */
.sidebar a i {
  font-size: 1.2rem;
}

/* Responsive: réduire la barre */
@media(max-width: 768px){
  .sidebar {
    width: 70px;
    padding: 15px 5px;
  }
  .sidebar h4 {
    display: none;
  }
  .sidebar a span {
    display: none;
  }
}
</style>

<?php
session_start();
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- HTML Barre latérale modernisée -->
<div class="sidebar">
  <h4>Salle du Royaume</h4>

  <a href="dashboard.php" class="<?= $current_page=='dashboard.php'?'active':'' ?>">
    <i class="bi bi-speedometer2"></i> <span>Tableau de bord</span>
  </a>

  <a href="notification.php" class="<?= $current_page=='notification.php'?'active':'' ?>">
    <i class="bi bi-bell-fill"></i> <span>Actualités</span>
  </a>

  <a href="membre.php" class="<?= $current_page=='membre.php'?'active':'' ?>">
    <i class="bi bi-person-lines-fill"></i> <span>Membres</span>
  </a>



  <a href="calendrier.php" class="<?= $current_page=='calendrier.php'?'active':'' ?>">
    <i class="bi bi-calendar-event-fill"></i> <span>Calendrier</span>
  </a>

  <a href="utilisateur.php" class="<?= $current_page=='utilisateur.php'?'active':'' ?>">
    <i class="bi bi-people-fill"></i> <span>Utilisateurs</span>
  </a>

  <a href="logout.php">
    <i class="bi bi-box-arrow-right"></i> <span>Déconnexion</span>
  </a>
</div>
