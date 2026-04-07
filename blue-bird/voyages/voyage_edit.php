<?php
require '../config/db.php';

// Récupérer ID
$id = $_GET['id'];

// Récupérer voyage actuel
$stmt = $pdo->prepare("SELECT * FROM voyages WHERE id_voyage= ?");
$stmt->execute([$id]);
$voyage = $stmt->fetch();

// Récupérer tous les bus
$bus_list = $pdo->query("SELECT * FROM bus")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $depart = $_POST['depart'];
    $destination = $_POST['destination'];
    $date_depart = $_POST['date_depart'];
    $prix = $_POST['prix'];
    $id_bus = $_POST['id_bus'];

    $sql = "UPDATE voyages SET depart=?, destination=?, date_depart=?, prix=?, id_bus=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$depart, $destination, $date_depart, $prix, $id_bus, $id]);

    header("Location: voyage_list.php");
    exit;
}
?>

<?php include '../templates/header.php'; ?>

<h2>Modifier voyage</h2>

<form method="POST">

    <label>Départ</label>
    <input type="text" name="depart" value="<?= $voyage['depart'] ?>" required>

    <label>Destination</label>
    <input type="text" name="destination" value="<?= $voyage['destination'] ?>" required>

    <label>Date départ</label>
    <input type="datetime-local" name="date_depart" value="<?= date('Y-m-d\TH:i', strtotime($voyage['date_depart'])) ?>" required>

    <label>Prix</label>
    <input type="number" name="prix" value="<?= $voyage['prix'] ?>" required>

    <label>Bus</label>
    <select name="id_bus">
        <?php foreach ($bus_list as $b): ?>
            <option value="<?= $b['id_bus'] ?>" <?= ($b['id'] == $voyage['id_bus']) ? 'selected' : '' ?>>
                <?= $b['numero'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Enregistrer</button>

</form>

<?php include '../templates/footer.php'; ?>
