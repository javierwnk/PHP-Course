<?php 
    include_once('../functions/functions.php');
    $dbConnect = dbLink();
    if ($dbConnect) {
        echo '<!-- Connection Established  -->';
    }

    $id = $_GET['id'];
    $name = $_GET['name'];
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
            <h2>Update Name for: <?php echo $name;?></h2>
            <p>This form updates a record on the users collection</p>
        </div>

        <form action="update.php" method="post">

            <input type="hidden" name="id"  value="<?php echo $id; ?>">
            <input type="hidden" name="name" value="<?php echo $name; ?>">

            <label for="updatedName">Updated Name</label>
            <input type="text" name="updatedName" placeholder="Enter new name">
            <input type="submit" value="Update">
        </form>
    </main>
</body>
</html>
