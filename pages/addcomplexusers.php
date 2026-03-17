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
            <h2>Add User Information</h2>
            <p>This forms allows not only to add the name, but more information about the user</p>
        </div>

        <form action="addcomplexrecord.php" method="post">
            <label for="name">Name</label>
            <input type="text" name="name" placeholder="Enter full name">
            <label for="universe">Universe</label>
            <input type="text" name="universe" placeholder="Enter Universe">
            <label for="firstappearance">First Appearance</label>
            <input type="text" name="firstappearance" placeholder="Enter First Appearance">
            <input type="submit" value="Add Name">
        </form>
    </main>
</body>
</html>

