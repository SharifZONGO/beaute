<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Hackathon</title>
    <link rel="stylesheet" href="./css/utilisateur.css">
</head>
<body>

<!-- Header -->
    <?php include("entete.php") ?>
    <main>
    <div class="container2">
        <div class="form-container">
            <h2>Créer un compte</h2>
            
            <form action="" method="POST">
                <div class="form-group">
                    <label>Nom complet</label>
                    <input type="text" name="nom" placeholder="Nom" required>
                </div>
                
                <div class="form-group">
                    <label>Adresse email</label>
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required minlength="6">
                </div>
                
                <button type="submit" name="inscription" class="btn-submit">S'inscrire</button>
            </form>
            
            <div class="links">
                <p>Déjà inscrit ? <a href="connexion.php">Connectez-vous ici</a></p>
            </div>

            <?php
            // Connexion à la base de données
            try {
                $connexion = new PDO("mysql:host=localhost;dbname=hackathon", "root", "");
                $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch(PDOException $e) {
                die("Erreur de connexion : " . $e->getMessage());
            }
            
            if(isset($_POST['inscription'])){
                if(!empty($_POST['nom']) && !empty($_POST['email']) && !empty($_POST['mot_de_passe'])){
                    $nom = htmlspecialchars($_POST['nom']);
                    $email = htmlspecialchars($_POST['email']);
                    
                    $check = $connexion->prepare("SELECT id FROM utilisateurs WHERE email = ?");
                    $check->execute([$email]);
                    
                    if($check->rowCount() > 0){
                        echo '<div class="message error">Cet email est déjà utilisé</div>';
                    } else {
                        $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
                        
                        $requete = $connexion->prepare(
                            "INSERT INTO utilisateurs(nom, email, mot_de_passe, date_inscription)
                             VALUES(?, ?, ?, NOW())"
                        );
                        
                        if($requete->execute([$nom, $email, $mot_de_passe])){
                            echo '<div class="message success">Inscription réussie ! <a href="connexion.php">Connectez-vous</a></div>';
                        } else {
                            echo '<div class="message error">Erreur lors de l\'inscription</div>';
                        }
                    }
                } else {
                    echo '<div class="message error">Veuillez remplir tous les champs</div>';
                }
            }
            ?>
        </div>
    </div>
</main>

    <!-- Footer -->
    <?php include("footer.php") ?>
</body>
</html>