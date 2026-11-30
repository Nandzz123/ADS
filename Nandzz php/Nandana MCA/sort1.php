<html>
<html>
<head>
<title>Student Names Array</title>
<body>

<?php
$name=["arya","karthika","rohan","megha"];

echo"<h3>Displaying using print_r()</h3>";
print_r($name);
echo"<br><br>";


echo"<h3>sorting using asort()</h3>";
asort($name);
print_r($name);
echo"<br><br>";


echo"<h3>sorting using arsort()</h3>";
arsort($name);
print_r($name);
?>
</body>
</html>