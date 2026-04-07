<?php
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../templates/header.php';
?>

<h2>Ajouter un Bus</h2>

<form action="store.php" method="post" novalidate>
  <label for="immatriculation">Immatriculation</label>
  <input type="text" id="immatriculation" name="immatriculation" required maxlength="20" placeholder="ex: LT-123-AA">

  <label for="marque">Marque</label>
  <input type="text" id="marque" name="marque" required maxlength="50" placeholder="ex: Toyota Coaster">

  <label for="capacite">Capacité</label>
  <input type="number" id="capacite" name="capacite" required min="1" max="100">

  <br><br>
  <button type="submit" class="btn btn-green">Enregistrer</button>
  <a class="btn" href="list.php">Annuler</a>
</form>

<?php include __DIR__ . '/../templates/footer.php'; ?>
