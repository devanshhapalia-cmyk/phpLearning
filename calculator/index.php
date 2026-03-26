<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>

    <link rel="stylesheet" href="css/calc.css">
</head>
<body>

<div class="card">
    <h1>Calculator</h1>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        
        <input type="number" name="num1" placeholder="First Number" step="any" required>

        <input type="number" name="num2" placeholder="Second Number" step="any" required>

        <select name="operation">
            <option value="add">Add</option>
            <option value="subtract">Subtract</option>
            <option value="multiply">Multiply</option>
            <option value="divide">Divide</option>
        </select>

        <button type="submit">Calculate</button>
    </form>

    <?php
    $error = false;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $num1 = filter_input(INPUT_POST, 'num1', FILTER_VALIDATE_FLOAT);
        $num2 = filter_input(INPUT_POST, 'num2', FILTER_VALIDATE_FLOAT);
        $operation = $_POST['operation'];

        if ($num1 === false || $num2 === false) {
            echo "<div class='error'>Please enter valid numbers.</div>";
            $error = true;
        }

        if (!$error) {
            switch ($operation) {
                case "add":
                    $result = $num1 + $num2;
                    break;

                case "subtract":
                    $result = $num1 - $num2;
                    break;

                case "multiply":
                    $result = $num1 * $num2;
                    break;

                case "divide":
                    if ($num2 == 0) {
                        echo "<div class='error'>Cannot divide by zero.</div>";
                        $error = true;
                    } else {
                        $result = $num1 / $num2;
                    }
                    break;

                default:
                    echo "<div class='error'>Invalid operation.</div>";
                    $error = true;
            }

            if (!$error) {
                echo "<div class='result'>Result: $result</div>";
            }
        }
    }
    ?>

</div>

</body>
</html>