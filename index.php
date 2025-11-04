<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>calcul</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>

<body>

    <div class="container">
        <h2>Informations Utilisateur</h2>
        <?php

        // require "vues/formulaire.php";
        require "model/Contribuable.php";
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {

<<<<<<< HEAD
            if (isset($_GET['envoyer']) && isset($_GET["nom"]) && !empty(["nom"]) && isset($_GET['revenu']) && !empty($_GET["revenu"]) && strlen($_GET["nom"])>0) {
=======
            if (isset($_GET['envoyer']) && $_GET["nom"]!="" && !empty($_GET["revenu"]) && strlen($_GET["nom"])>1) {
>>>>>>> 0b50ab704eba8a5cbb5c78b4ee11f1ae8cbd2be8
             echo "test";
             
                $nom = htmlspecialchars($_GET['nom']);
                $revenu = floatval($_GET['revenu']);


                $monContribuable = new Contribuable($nom, $revenu);
                $montant = $monContribuable->calculImpot();
            }
             else {
             $montant="remplir tous les champs";
        
        }
        }
       
     
        ?>

<?php

include "vues/formulaires.php";
?>



    </div>
</body>

</html>