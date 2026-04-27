<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

<h2>Students Table</h2>

<?php
// المصفوفة
$students = [
    "Ahmad" => 95,
    "Sara" => 88,
    "Lina" => 76,
    "Omar" => 65,
    "Noor" => 50
];

// الدالة
function calculateStatus($grade) {
    if ($grade >= 90) return "Excellent";
    elseif ($grade >= 80) return "Very Good";
    elseif ($grade >= 70) return "Good";
    elseif ($grade >= 60) return "Pass";
    else return "Fail";
}
?>

<table border="1">
<tr>
    <th>Name</th>
    <th>Grade</th>
    <th>Status</th>
</tr>

<?php
foreach ($students as $name => $grade) {
    echo "<tr>";
    echo "<td>$name</td>";
    echo "<td>$grade</td>";
    echo "<td>" . calculateStatus($grade) . "</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>