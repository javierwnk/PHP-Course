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
        <div class="title">
            <h2>Add Name</h2>
            <p>This form adds a single name into the name collection</p>
        </div>

        <form action="addrecord.php" method="post">
            <label for="name">Name</label>
            <input type="text" name="name" placeholder="Enter full name">
            <input type="submit" value="Add Name">
        </form>
    </main>
</body>
</html>

