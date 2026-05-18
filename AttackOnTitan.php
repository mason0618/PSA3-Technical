<?php
$people = [
    ["Eren Yeager", "Images/Eren.webp", "19", "183cm", "098376232"],
    ["Mikasa Ackerman", "Images/Mikasa.webp", "22", "176cm", "098376232"],
    ["Armin Arlelt", "Images/Armin.webp", "22", "168cm", "098376232"],
    ["Jean Kirstein", "Images/Jean.webp", "19", "190cm", "098376232"],
    ["Connie Springer", "Images/Connie.webp", "22", "180cm", "098376232"],
    ["Sasha Braus", "Images/Sasha.webp", "20", "171cm", "098376232"],
    ["Reiner Braun", "Images/Reiner.webp", "24", "188cm", "098376232"],
    ["Annie Leonhart", "Images/Annie.webp", "23", "150cm", "098376232"],
    ["Zeke Yeager", "Images/Zeke.webp", "29", "183cm", "098376232"],
    ["Levi Ackerman", "Images/Levi.webp", "34", "160cm", "098376232"],
];

usort($people, function ($a, $b) {
    return strcmp($a[0], $b[0]);
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>People List</title>
<link rel="stylesheet" href="Style.css">
</head>
<body>

<table>
<thead>
<tr>
<th>No.</th>
<th>Name</th>
<th>Image</th>
<th>Age</th>
<th>Height</th>
<th>Contact Number</th>
</tr>
</thead>

<tbody>
<?php
$count = 1;
foreach ($people as $person):
?>
<tr>
<td><?= $count++; ?></td>
<td><?= htmlspecialchars($person[0]); ?></td>
<td><img src="<?= htmlspecialchars($person[1]); ?>" alt="Person Image"></td>
<td><?= htmlspecialchars($person[2]); ?></td>
<td><?= htmlspecialchars($person[3]); ?></td>
<td><?= htmlspecialchars($person[4]); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</body>
</html>