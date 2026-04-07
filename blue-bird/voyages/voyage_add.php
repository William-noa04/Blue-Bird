<?php
require '../config/db.php';

// Récupérer les bus pour la liste déroulante
$stmt = $pdo->query("SELECT * FROM bus");
$bus_list = $stmt->fetchAll();

// Si formulaire envoyé
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $depart = $_POST['depart'];
    $destination = $_POST['destination'];
    $date_depart = $_POST['date_depart'];
    $prix = $_POST['prix'];
    $id_bus = $_POST['id_bus'];

    // Validation simple
    if (!empty($depart) && !empty($destination) && !empty($date_depart) && !empty($prix)) {

        $sql = "INSERT INTO voyages (depart, destination, date_depart, prix, id_bus)
                VALUES (:depart, :destination, :date_depart, :prix, :id_bus)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':depart' => $depart,
            ':destination' => $destination,
            ':date_depart' => $date_depart,
            ':prix' => $prix,
            ':id_bus' => $id_bus
        ]);

        header("Location: voyage_list.php");
        exit;
    }
}
?>

<?php include '../templates/header.php'; ?>

<h2>Ajouter un voyage</h2>

<form method="POST">

    <label>Ville de départ</label>
    <input type="text" name="depart" required>

    <label>Destination</label>
    <input type="text" name="destination" required>

    <label>Date et heure de départ</label>
    <input type="datetime-local" name="date_depart" required>

    <label>Prix (FCFA)</label>
    <input type="number" name="prix" required>

    <label>Bus utilisé</label>
    <select name="id_bus" required>
        <?php foreach ($bus_list as $b): ?>
            <option value="<?= $b['id_bus'] ?>"><?= $b['numero'] ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Ajouter</button>

</form>

<?php include '../templates/footer.php'; ?>
