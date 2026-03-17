<?php 
    include_once('../functions/functions.php');
    $dbConnect = dbLink();
    if ($dbConnect) {
        echo '<!-- Connection Established  -->';
    }

    $id = $_GET['id'];
    $filter = ['_id' => new MongoDB\BSON\ObjectId($id)]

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

        <a href="../index.php">Go to home page</a>

        <div class="title">
            <h2>Spell details</h2>
        </div>

        <table>
            <thead>
                <tr>
                    <td>Spell Name</td>
                    <td>Description</td>
                    <td>Level</td>
                    <td>School</td>
                </tr>
            </thead>
            <tbody>
                 <?php displayDetailedInformation($dbConnect,'dnd.spells',$filter) ?>
            </tbody>
        </table>
    </main>
</body>
</html>
