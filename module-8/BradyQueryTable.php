
<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 8.2
Date: 11/29/2026
Description: Retrieves and displays baseball player
records from the database in an HTML table.
*/

$conn = mysqli_connect("localhost", "student1", "pass");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_select_db($conn, "baseball_01");

$sql = "SELECT * FROM baseball_players ORDER BY player_id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Baseball Player Statistics</title>

    <style>
        table {
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #eeeeee;
        }
    </style>
</head>
<body>

    <h1>Baseball Player Statistics</h1>

    <?php if ($result && mysqli_num_rows($result) > 0) { ?>

        <table>
            <tr>
                <th>Player ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Position</th>
                <th>Jersey Number</th>
                <th>Batting Average</th>
                <th>Home Runs</th>
            </tr>

            <?php while ($row = mysqli_fetch_array($result)) { ?>

                <tr>
                    <td><?= $row['player_id'] ?></td>
                    <td><?= htmlspecialchars($row['first_name']) ?></td>
                    <td><?= htmlspecialchars($row['last_name']) ?></td>
                    <td><?= htmlspecialchars($row['position']) ?></td>
                    <td><?= $row['jersey_number'] ?></td>
                    <td><?= number_format($row['batting_average'], 3) ?></td>
                    <td><?= $row['home_runs'] ?></td>
                </tr>

            <?php } ?>

        </table>

        <p>Total players: <?= mysqli_num_rows($result) ?></p>

    <?php } elseif ($result) { ?>

        <p>No player records found.</p>

    <?php } else { ?>

        <p>Error retrieving records: <?= mysqli_error($conn) ?></p>

    <?php } ?>

</body>
</html>

<?php mysqli_close($conn); ?>
