
<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 8.2
Date: 11/29/2026
Description: Drops the baseball players table.
*/

$conn = mysqli_connect("localhost", "student1", "pass");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_select_db($conn, "baseball_01");

$sql = "DROP TABLE IF EXISTS baseball_players";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Drop Baseball Table</title>
</head>
<body>

    <h1>Drop Baseball Players Table</h1>

    <?php if ($result) { ?>
        <p>Baseball players table removed successfully.</p>
    <?php } else { ?>
        <p>Error dropping table: <?= mysqli_error($conn) ?></p>
    <?php } ?>

</body>
</html>

<?php mysqli_close($conn); ?>
