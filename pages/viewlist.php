<?php 
    include_once('../functions/functions.php');
    $dbConnect = dbLink();
    if ($dbConnect) {
        echo '<!-- Connection Established  -->';
    }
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

        <a href="../index.php">Go back</a>

        <div class="title">
            <h2>Spells list</h2>
            <p>Here is a list of all the spells name in our collection</p>
        </div>

        <div class="list">
            <ul>
                <?php displayList($dbConnect,'dnd.spells') ?>
            </ul>
        </div>
    </main>
</body>
</html>

