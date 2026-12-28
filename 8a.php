<?php
$file = "count.txt";
$count = 0;

if (file_exists($file)) {
    $count = (int) file_get_contents($file);
}
$count++;
file_put_contents($file, $count);
?>
<!DOCTYPE html>
<html>
<head>
<title>Visitor Counter</title>
<style>
  body { font-family: Arial; text-align: center; background: lightyellow; }
  h2 { color: green; }
</style>
</head>
<body>
  <h1>Welcome to My Web Page</h1>
  <h2>Number of Visitors: <?php echo $count; ?></h2>
</body>
</html>
