
<<<<<<< HEAD
    <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="GET" >   <div class="form-group">
=======
    <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="GET" enctype="multipart/form-data" >   <div class="form-group">
>>>>>>> 0b50ab704eba8a5cbb5c78b4ee11f1ae8cbd2be8
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required placeholder="Entrez votre nom"  value=" <?php echo $nom??""; ?>" >
        </div>

        <div class="form-group">
            <label for="revenu">Revenu (€) :</label>
            <input type="number" id="revenu" name="revenu"  value = "<?php echo $revenu??0; ?>" required>
        </div>
        
        <div class="form-group">
        <label for="impot">Impôt sur le revenu :</label>
        <input type="text" name="impot" id="impot" readonly="true" value=" <?php echo $montant??"0 €" ?>" >
        </div>
<<<<<<< HEAD
<!-- <input type="submit" name="test" value="envoyer"> -->
        <button type="submit" name="envoyer" >OK</button>
    </form>

=======

        <button type="submit" name="envoyer">OK</button>
    </form>
>>>>>>> 0b50ab704eba8a5cbb5c78b4ee11f1ae8cbd2be8
