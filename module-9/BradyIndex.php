<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 9.2
Date: 12/06/2026
Description: Provides navigation to all baseball database programs.
*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Baseball Player Database</title>
<style>
body { font-family: Arial, sans-serif; background: #f1f3f5; color: #222; margin: 30px; }
main { max-width: 1100px; margin: auto; background: white; padding: 24px; border-radius: 8px; }
h1, h2 { color: #80152d; } a { color: #80152d; } label { display: block; margin-top: 12px; }
input, select, button { padding: 8px; margin: 4px 0 12px; font: inherit; }
button { background: #80152d; color: white; border: 0; cursor: pointer; }
table { border-collapse: collapse; width: 100%; } th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background: #80152d; color: white; } tr:nth-child(even) { background: #f5f5f5; }
.error { color: #a00000; } .success { color: #176b32; } .table-wrap { overflow-x: auto; }
</style>
</head>
<body>
<main>
<h1>Baseball Player Database</h1>
<p>Manage and search high school baseball player statistics.</p>
<h2>Player Management</h2>
<ul>
<li><a href="BradyQuery.php">Search for players</a></li>
<li><a href="BradyForms.php">Add a player</a></li>
<li><a href="BradyQueryTable.php">View all players</a></li>
</ul>
<h2>Database Setup and Maintenance</h2>
<ul>
<li><a href="BradyCreateTable.php">Create table</a></li>
<li><a href="BradyPopulateTable.php">Populate table with sample players</a></li>
<li><a href="BradyDropTable.php" onclick="return confirm('Delete the table and all player records?');">Drop table</a></li>
</ul>
<p>Warning: Dropping the table permanently deletes all player records. Populate the sample data only once after creating an empty table.</p>
</main>
</body>
</html>
