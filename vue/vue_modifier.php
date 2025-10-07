<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un enfant</title>
</head>
<body>
<?php var_dump($enfant); ?>
<h2>Modifier : <?php echo htmlspecialchars($enfant["nom"]).' '. htmlspecialchars($enfant["prenom"]); ?></h2>

<form method="post" action="index.php?Section=modifier2">
    <label>ID (non modifiable) : </label>
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($enfant["id"]); ?>" ><br><br>

    <label>Adresse :</label><br>
    <input type="text" name="adresse" value="<?php echo htmlspecialchars($enfant['adresse'] ?? ''); ?>"><br><br>

    <label>Commentaire :</label><br>
    <input type="text" name="commentaire" value="<?php echo htmlspecialchars($enfant['commentaire'] ?? ''); ?>"><br><br>

    <label>Date inscription :</label><br>
    <input type="date" name="date_inscription" value="<?php echo $enfant['dateNaissance']; ?>"><br><br>

    <label>Date intervention :</label><br>
    <input type="date" name="date_intervention" value="<?php echo $enfant['dateIntervention']; ?>"><br><br>

    <label>Date naissance :</label><br>
    <input type="date" name="date_naissance" value="<?php echo $enfant['dateNaissance']; ?>"><br><br>

    <label>Email :</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($enfant['email'] ?? ''); ?>"><br><br>

    <label>Nom :</label><br>
    <input type="text" name="nom" value="<?php echo htmlspecialchars($enfant['nom'] ?? ''); ?>"><br><br>

    <label>Nom parent :</label><br>
    <input type="text" name="nom_parent" value="<?php echo htmlspecialchars($enfant['nomParent'] ?? ''); ?>"><br><br>

    <label>Prénom :</label><br>
    <input type="text" name="prenom" value="<?php echo htmlspecialchars($enfant['prenom'] ?? ''); ?>"><br><br>

    <label>Prénom parent :</label><br>
    <input type="text" name="prenom_parent" value="<?php echo htmlspecialchars($enfant['prenomParent'] ?? ''); ?>"><br><br>

    <label>Sexe :</label><br>
    <select name="sexe">
        <option value="M" <?php if (($enfant['sexe'] ?? '') === 'M') echo 'selected'; ?>>Masculin</option>
        <option value="F" <?php if (($enfant['sexe'] ?? '') === 'F') echo 'selected'; ?>>Féminin</option>
        <option value="Autre" <?php if (($enfant['sexe'] ?? '') === 'Autre') echo 'selected'; ?>>Autre</option>
    </select><br><br>

    <label>Téléphone :</label><br>
    <input type="text" name="telephone" value="<?php echo htmlspecialchars($enfant['telephone'] ?? ''); ?>"><br><br>

    <input type="submit">Modifier</input>
</form>

</body>
</html>