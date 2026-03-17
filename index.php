<?php 
    include_once('functions/functions.php');
    $dbConnect = dbLink();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP-MongoDB API Configuration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <header>
        <?php navigation('index') ?>
    </header>

    <main>
        
        <?php 
            if($dbConnect) {
                echo '<br>Connection Established<br?';
            }
        ?>


        <ul>
            <li><b>DND Spells Collection</b></li>
            <li><a href="pages/viewlist.php">View Spell List</a></li>
            <li><a href="pages/detailedtable.php">View Detailed Spell List</a></li>
            <li><a href="pages/sorteddetailedtable.php">View Detailed Spell List Sorted by Name and Level</a></li>
            <li><a href="pages/searchform.php">Search by name, level and/or school</a></li>
        </ul>

        <hr>

        <ul>
            <li><b>DND Users Collection</b></li>
            <li><a href="pages/users.php">Users List</a></li>
        </ul>
    </main>

    
</body>
</html>