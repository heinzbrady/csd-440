
<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 8.2
Date: 11/29/2026
Description: Populates the baseball players table
with ten sample player records.
*/

$conn = mysqli_connect("localhost", "student1", "pass");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_select_db($conn, "baseball_01");

$sql = "INSERT INTO baseball_players
    (first_name, last_name, position, jersey_number,
    batting_average, home_runs)
    VALUES
    ('Jack', 'Wilson', 'Pitcher', 12, 0.275, 2),
    ('Luke', 'Anderson', 'Catcher', 7, 0.310, 5),
    ('Ryan', 'Johnson', 'First Base', 24, 0.350, 8),
    ('Tyler', 'Smith', 'Second Base', 4, 0.295, 3),
    ('Jake', 'Brown', 'Third Base', 15, 0.320, 6),
    ('Cole', 'Davis', 'Shortstop', 2, 0.340, 4),
    ('Drew', 'Miller', 'Left Field', 18, 0.285, 3),
    ('Ben', 'Taylor', 'Center Field', 9, 0.330, 5),
    ('Alex', 'Moore', 'Right Field', 21, 0.305, 7),
    ('Max', 'Clark', 'Pitcher', 11, 0.260, 1)";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Populate Baseball Table</title>
</head>
<body>

    <h1>Populate Baseball Players Table</h1>

    <?php if ($result) { ?>
        <p>Player records inserted successfully.</p>
        <p>Records added: <?= mysqli_affected_rows($conn) ?></p>
    <?php } else { ?>
        <p>Error inserting records: <?= mysqli_error($conn) ?></p>
    <?php } ?>

</body>
</html>

<?php mysqli_close($conn); ?>
