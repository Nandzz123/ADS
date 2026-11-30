<html>
<body>
<form method="post"action="">
Name:<input name="name">
<button type="submit">send</button>
</form>
<?php
$name=$_POST['name'] ??'guest';
$age=(int)($_POST['age'] ??0);
echo"hello," .$name;
?>
</body>
</html>