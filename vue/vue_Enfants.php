

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des enfants - Neh Educ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background-color: #f5f5f5;
        }
        h1 {
            text-align: center;
        }
        table {
            margin: auto;
            border-collapse: collapse;
            width: 80%;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h1>Liste des enfants</h1>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Date de naissance</th>
            <th>Sexe</th>
            <th>modifier</th>
        </tr>

    </thead>
    <tbody>
        <?php 
        foreach ($lesEnfant as $enfant): ?>
            <tr>
                <td><?= htmlspecialchars($enfant['nom']) ?></td>
                <td><?= htmlspecialchars($enfant['prenom']) ?></td>
                <td><?= htmlspecialchars($enfant['dateNaissance']) ?></td>
                <td><?= htmlspecialchars($enfant['sexe']) ?></td>
                <td><button> <a href="index.php?Section=modifier&Value=<?php echo $enfant['id']; ?>">Modifier</a></button></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="index.php" class="back">← Retour au menu</a>

</body>
</html>
