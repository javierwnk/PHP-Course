<?php 
    include_once('../functions/functions.php');
    $dbConnect = dbLink();
    if ($dbConnect) {
        echo '<!-- Connection Established  -->';
    }

    $id = $_POST['id'];
    $name = $_POST['name'];
    $updatedName = $_POST['updatedName'];
    $dbCollection = 'dnd.users';
    $id = 'ObjectId("'.$id.'")';
    $result = updateRecord($dbConnect, $id, $name, $updatedName, $dbCollection);
    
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
                echo 'Record Updated';
            } else {
                echo 'There was performing your action';
            } ?></h2>
        </div>

    </main>
</body>
</html>

