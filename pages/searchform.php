<?php 
    include_once('../functions/functions.php');
    $dbConnect = dbLink();
    if ($dbConnect) {
        echo '<!-- Connection Established  -->';
    }

    $dbName = 'dnd';
    $collection = 'spells';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP-MongoDB API Configuration</title>
    <link rel="stylesheet" href="../css/style.css">

</head>
<body>
    
    <header>
        <?php navigation('content') ?>
    </header>

    <main>
        <div class="title">
            <h2>Search Spells</h2>
            <p>This form helps you search by name, level and school.</p>
        </div>

        <form action="searchresult.php" method="post">
            <label for="name">Name</label>
            <input type="text" name="name" placeholder="Enter full name">

            <label for="level">Level</label>
            <select name="level" id="level">
                <option value="none" selected disabled>Select a level</option>
                <?php createSelectOptions($dbConnect, $dbName, $collection, 'level') ?>
            </select>

            <label for="school">School</label>
            <select name="school" id="school">
                <option value="none" selected disabled>Select a school</option>
                <?php createSelectOptions($dbConnect, $dbName, $collection, 'school') ?>
            </select>

            <input type="submit" value="Search">
        </form>
    </main>
</body>
</html>

