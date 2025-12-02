<?php

$host = "localhost";
$user = "root";
$password = "mysql";
$database = "reservation_car";

$conn = mysqli_connect($host, $user, $password, $database);

// Vérification
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Requête SQL
$sql = "SELECT id_reservation, id_client, id_depart, nb_places, statut, date_reservation FROM reservations";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des reservation</title>

    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 80%; margin: auto; }
        th, td { border: 1px solid #444; padding: 10px; text-align: center; }
        th { background-color: #e4e4e4; }
        h2 { text-align: center; }
    </style>

</head>
<body>

<h2>Liste des reservation</h2>

<table>
    <tr>
        <th>ID Reservation</th>
        <th>Client</th>
        <th>Depart</th>
        <th>Nombre de place</th>
        <th>Statut</th>
        <th>Date de reservation</th>
    </tr>

    <?php
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".$row['id_reservation']."</td>";
            echo "<td>".$row['id_client']."</td>";
            echo "<td>".$row['id_depart']."</td>";
            echo "<td>".$row['nb_places']."</td>";
            echo "<td>".$row['statut']."</td>";
            echo "<td>".$row['date_reservation']."</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>Aucune voiture trouvé.</td></tr>";
    }

    mysqli_close($conn);
    ?>

</table>

</body>
</html>