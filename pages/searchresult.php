<?php 

    include_once('../functions/functions.php');
    $dbConnect = dbLink();
    if ($dbConnect) {
        echo '<!-- Connection Established  -->';
    }

    $searchQuery = [];

    if ($_POST['name'] != "") {
        $searchQuery['name'] = $_POST['name'];
    }

    if (!empty($_POST['level'])) {
        $searchQuery['level'] = (int) $_POST['level']; 
    }

    if (!empty($_POST['school'])) {
        $searchQuery['school'] = $_POST['school'];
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
        <?php search($dbConnect,'dnd.spells',$searchQuery) ?>
    </main>
</body>
</html>

