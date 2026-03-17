<?php 
    include_once('../functions/functions.php');
    $dbConnect = dbLink();
    if ($dbConnect) {
        echo '<!-- Connection Established  -->';
    }

    $name = $_POST['name'];
    $universe = $_POST['universe'];
    $firstappearance = $_POST['firstappearance'];
    $dbCollection = 'dnd.users';
    $result = insertComplexName($dbConnect, $name, $universe, $firstappearance, $dbCollection);
    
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
            <h2><?php if($result) {
                echo 'Record Added';
            } else {
                echo 'There was performing your action';
            } ?></h2>
        </div>

    </main>
</body>
</html>

