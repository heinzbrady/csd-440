
<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 8.2
Date: 11/29/2026
Description: Creates the baseball players table.
*/

$conn = mysqli_connect("localhost", "student1", "pass");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_select_db($conn, "baseball_01");

$sql = "CREATE TABLE IF NOT EXISTS baseball_players (
    player_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    position VARCHAR(30) NOT NULL,
    jersey_number INT NOT NULL,
    batting_average DECIMAL(4,3) NOT NULL,
    home_runs INT NOT NULL
)";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Baseball Table</title>
</head>
<body>

    <h1>Create Baseball Players Table</h1>

    <?php if ($result) { ?>
        <p>Baseball players table created successfully.</p>
    <?php } else { ?>
        <p>Error creating table: <?= mysqli_error($conn) ?></p>
    <?php } ?>

</body>
</html>

<?php mysqli_close($conn); ?>
