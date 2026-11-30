<html>
<body>
<form method="get" action="">
Name:<input name="name">
<button type="submit">send </button>
</form>
<?php
$name=$_get['name']??'guest';
$age=(int)($_get['age']?? 0);
echo "hello" .htmlspecialchars($name);
?></body>
</html>