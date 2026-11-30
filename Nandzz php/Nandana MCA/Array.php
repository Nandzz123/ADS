<html>
<head>
<title>Student details</title>
</head>
<body>
<h2>List of s3MCA students</h2>
<?php
$students=array("ARUN","AJAY","AMALDA","AMEENA","AMANIKA");
echo"<table border='1'>";
echo"<tr>";
echo"<th>SI.NO</th>";
echo"<th>Student Name</th>";
echo"</tr>";
for($i=0;$i<count($students);$i++)
{
echo"<tr>";
echo"<td>".($i+1)."</td>";
echo"<td>".$students[$i]."</td>";
echo"</tr>";
}
echo"</table>";
?>
</body>
</html>