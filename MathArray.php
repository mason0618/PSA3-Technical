<?php
$numbers = [1, 2, 3, 4, 5, 6, 7, 8, 10];

$sum = array_sum($numbers);

$difference = $numbers[0];
for ($i = 1; $i < count($numbers); $i++) {
    $difference -= $numbers[$i];
}

$product = 1;
foreach ($numbers as $num) {
    $product *= $num;
}

$quotient = $numbers[0];
for ($i = 1; $i < count($numbers); $i++) {
    $quotient /= $numbers[$i];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Array Operations</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial;
            background-color: #f2f2f2;
        }

        .container {
            text-align: center;
        }

        h3 {
            font-size: 24px;
        }

        table {
            border-collapse: collapse;
            margin: auto;
            font-size: 20px;
        }

        td {
            border: 1px solid black;
            padding: 12px 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h3>Array list: <?php echo implode(", ", $numbers); ?></h3>

    <table>
        <tr>
            <td>Addition</td>
            <td><?php echo $sum; ?></td>
        </tr>
        <tr>
            <td>Subtraction</td>
            <td><?php echo $difference; ?></td>
        </tr>
        <tr>
            <td>Multiplication</td>
            <td><?php echo $product; ?></td>
        </tr>
        <tr>
            <td>Division</td>
            <td><?php echo $quotient; ?></td>
        </tr>
    </table>
</div>

</body>
</html>
