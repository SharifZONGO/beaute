<?php
session_start();

try {
    $connexion = new PDO("mysql:host=localhost;dbname=hackathon;charset=utf8", "root", "");
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

// Ajouter des points
$message = "";
if (isset($_POST['ajouter_points'])) {
    $equipe_id = intval($_POST['equipe_id']);
    $pts       = intval($_POST['points_gagnes']);
    $challenge = trim($_POST['challenge']);

    $connexion->prepare(
        "INSERT INTO participations (equipe_id, challenge, points_gagnes) VALUES (?, ?, ?)"
    )->execute([$equipe_id, $challenge, $pts]);

    $connexion->prepare(
        "UPDATE equipes SET points = points + ?, victoires = victoires + 1, matchs = matchs + 1 WHERE id = ?"
    )->execute([$pts, $equipe_id]);

    $message = "<p style='color:green;'>Points ajoutés avec succès !</p>";
}

// Récupération données
$top3 = $connexion->query(
    "SELECT * FROM equipes ORDER BY points DESC LIMIT 3"
)->fetchAll(PDO::FETCH_ASSOC);

$classement = $connexion->query(
    "SELECT * FROM equipes ORDER BY points DESC"
)->fetchAll(PDO::FETCH_ASSOC);

$stats = $connexion->query(
    "SELECT COUNT(*) AS total, SUM(membres) AS total_membres FROM equipes"
)->fetch(PDO::FETCH_ASSOC);

$total_points = $connexion->query(
    "SELECT SUM(points) AS total FROM equipes"
)->fetch(PDO::FETCH_ASSOC);

$medailles = [1 => '🥇', 2 => '🥈', 3 => '🥉'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Classement - Hackathon</title>
    <link rel="stylesheet" href="./css/leaderboard.css">
</head>
<body>

<?php include("entete.php"); ?>

<div id="contenu">

<h2>Classement des Equipes</h2>

<!-- STATS -->
<table border="1">
    <tr>
        <th>Equipes inscrites</th>
        <th>Participants</th>
        <th>Points distribues</th>
    </tr>
    <tr>
        <td><?= $stats['total'] ?></td>
        <td><?= $stats['total_membres'] ?></td>
        <td><?= number_format($total_points['total'], 0, ',', ' ') ?> pts</td>
    </tr>
</table>

<br>

<!-- PODIUM TOP 3 -->
<h3>Podium Top 3</h3>
<table border="1">
    <tr>
        <th>Rang</th>
        <th>Equipe</th>
        <th>Points</th>
        <th>Victoires</th>
        <th>Matchs</th>
        <th>Membres</th>
    </tr>
    <?php $rang = 1; foreach ($top3 as $e): ?>
    <tr>
        <td><?= $medailles[$rang] ?? '#'.$rang ?></td>
        <td><strong><?= htmlspecialchars($e['nom']) ?></strong></td>
        <td><strong><?= number_format($e['points'], 0, ',', ' ') ?> pts</strong></td>
        <td><?= $e['victoires'] ?></td>
        <td><?= $e['matchs'] ?></td>
        <td><?= $e['membres'] ?></td>
    </tr>
    <?php $rang++; endforeach; ?>
</table>

<br>

<!-- CLASSEMENT COMPLET -->
<h3>Classement General</h3>
<table border="1">
    <tr>
        <th>Rang</th>
        <th>Equipe</th>
        <th>Membres</th>
        <th>Victoires</th>
        <th>Matchs</th>
        <th>% Victoires</th>
        <th>Points</th>
    </tr>
    <?php $rang = 1; foreach ($classement as $e):
        $pct = $e['matchs'] > 0 ? round(($e['victoires'] / $e['matchs']) * 100) : 0;
    ?>
    <tr>
        <td><?= $medailles[$rang] ?? '#'.$rang ?></td>
        <td><?= htmlspecialchars($e['nom']) ?></td>
        <td><?= $e['membres'] ?></td>
        <td><?= $e['victoires'] ?></td>
        <td><?= $e['matchs'] ?></td>
        <td><?= $pct ?>%</td>
        <td><strong><?= number_format($e['points'], 0, ',', ' ') ?> pts</strong></td>
    </tr>
    <?php $rang++; endforeach; ?>
</table>

<br>

<!-- AJOUTER DES POINTS -->
<h3>Ajouter des points a une equipe</h3>

<?= $message ?>

<form method="POST">
    <label>Equipe :</label><br>
    <select name="equipe_id" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($classement as $e): ?>
        <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nom']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Nom du challenge :</label><br>
    <input type="text" name="challenge" required><br><br>

    <label>Points gagnes :</label><br>
    <input type="number" name="points_gagnes" min="1" required><br><br>

    <input type="submit" name="ajouter_points" value="Ajouter les points">
</form>

</div>

<?php include("footer.php"); ?>

</body>
</html>