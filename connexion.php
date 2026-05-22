<?php
session_start();

// Redirection si déjà connecté
if (isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

// Connexion base de données
try {
    $connexion = new PDO("mysql:host=localhost;dbname=hackathon", "root", "");
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$message = "";

// Traitement du formulaire
if (isset($_POST['connexion'])) {

    $email = trim($_POST['email']);
    $mdp   = $_POST['mot_de_passe'];

    if (empty($email) || empty($mdp)) {
        $message = "<div class='message error'>Veuillez remplir tous les champs.</div>";
    } else {
        $requete = $connexion->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $requete->execute([$email]);
        $user = $requete->fetch();

        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['id']    = $user['id'];
            $_SESSION['nom']   = $user['nom'];
            $_SESSION['email'] = $user['email'];

            header("Location: index.php");
            exit();
        } else {
            $message = "<div class='message error'>Email ou mot de passe incorrect.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Hackathon</title>
    <link rel="stylesheet" href="./css/utilisateur.css">
</head>
<body>
    
    <!-- Header -->
    <?php include("entete.php") ?>
    <main>
    <div class="container">
        <div class="form-container">
            <h2>Connexion</h2>

            <?= $message ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Adresse email</label>
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
                </div>

                <button type="submit" name="connexion" class="btn-submit">Se connecter</button>
            </form>

            <div class="links">
                <p>Pas encore inscrit ? <a href="inscription.php">Inscrivez-vous ici</a></p>
            </div>
        </div>
    </div>
</main>
    <!-- Footer -->
    <?php include("footer.php") ?>
</body>
</html>