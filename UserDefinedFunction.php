<?php
// Function with 3 parameters
function calculate($a, $b, $c) {
    // Addition
    $add = $a + $b + $c;

    // Subtraction
    $sub = $a - $b - $c;

    // Multiplication
    $mul = $a * $b * $c;

    // Division
    $div = $a / $b / $c;

    // Display results
    echo "<tr><td>Addition</td><td>$add</td></tr>";
    echo "<tr><td>Subtraction</td><td>$sub</td></tr>";
    echo "<tr><td>Multiplication</td><td>$mul</td></tr>";
    echo "<tr><td>Division</td><td>$div</td></tr>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Function Example</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial;
        }

        table {
            border-collapse: collapse;
            font-size: 20px;
        }

        td {
            border: 1px solid black;
            padding: 12px 20px;
            text-align: center;
        }

        h3 {
            text-align: center;
            font-size: 24px;
        }
    </style>
</head>
<body>

<div>
    <h3>My Parameter values: 25, 13, 6</h3>

    <table>
        <?php
        calculate(25, 13, 6);
        ?>
    </table>
</div>

</body>
</html>
