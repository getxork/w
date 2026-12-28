<!DOCTYPE html>
<html>
<head>
<title>Student Records</title>
<style>
  body { font-family: Arial; text-align: center; }
  table { margin: auto; border-collapse: collapse; }
  th, td { border: 1px solid black; padding: 8px 20px; }
  th { background: lightblue; }
</style>
</head>
<body>
<?php
function display($a) {
    echo "<table><tr><th>USN</th><th>Name</th><th>Marks</th></tr>";
    foreach ($a as $s) {
        echo "<tr><td>$s[usn]</td><td>$s[name]</td><td>$s[marks]</td></tr>";
    }
    echo "</table>";
}

$conn = mysqli_connect("localhost", "root", "", "weblab");
$result = mysqli_query($conn, "SELECT * FROM students");

$a = [];
while ($row = mysqli_fetch_assoc($result)) {
    $a[] = $row;
}

echo "<h2>Before Sorting</h2>";
display($a);

$n = count($a);
for ($i = 0; $i < $n - 1; $i++) {
    $min = $i;
    for ($j = $i + 1; $j < $n; $j++) {
        if ($a[$j]["marks"] < $a[$min]["marks"]) {
            $min = $j;
        }
    }
    $temp = $a[$i];
    $a[$i] = $a[$min];
    $a[$min] = $temp;
}

echo "<h2>After Selection Sort (by Marks)</h2>";
display($a);
mysqli_close($conn);
?>
</body>
</html>
