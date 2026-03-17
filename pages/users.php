<?php 
    include_once('../functions/functions.php');
    $dbConnect = dbLink();
    if ($dbConnect) {
        echo '<!-- Connection Established  -->';
    }

    $dbCollection = 'dnd.users';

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
            <h2>User List</h2>
        </div>

        <table>
            <thead>
                <tr>
                    <td>User Name</td>
                    <td>Actions</td>
                </tr>
            </thead>
            <tbody>
                <?php generateUserList($dbConnect,$dbCollection); ?>
            </tbody>
        </table>
    </main>
</body>
</html>
