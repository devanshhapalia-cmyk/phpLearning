<?php
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $firstname = htmlspecialchars($_POST["firstname"]);
        $lastname = htmlspecialchars($_POST["lastname"]);
        $favouritepet = htmlspecialchars($_POST["favouritepet"]);
    }else{
        header("Location: ../index/php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <main>
        <div class="card">
            <h2>Submission Result</h2>
            <div class="result-row">
                <span class="result-label">First Name</span>
                <span class="result-value"><?php echo $firstname; ?></span>
            </div>
            <div class="result-row">
                <span class="result-label">Last Name</span>
                <span class="result-value"><?php echo $lastname; ?></span>
            </div>
            <div class="result-row">
                <span class="result-label">Favourite Pet</span>
                <span class="result-value"><?php echo $favouritepet; ?></span>
            </div>
            <a href="../index.php" class="back-btn">Go Back</a>
        </div>
    </main>
</body>
</html>