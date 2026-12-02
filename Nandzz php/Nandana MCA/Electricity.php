<html>
<head>
<title>Electricity Bill</title>
<body>
<form method="post" action="">
Name:<input type="text" name="name">
Consumer unit:<input type="number" name="cu"><br>
<button type="submit">send</button><br>
</form>
<?php
$name=$_POST['name']??" ";
$cons_unit=(int)($_POST['cu']?? " ");
echo "Name:-" .$name;
	if($cons_unit<=100)
	{
		$amount=$cons_unit* 1.50;
	}
	elseif($cons_unit>=200 && $cons_unit<101)
	{
                $amount=$cons_unit* 2.50;
         }   		
        elseif($cons_unit>=300 && $cons_unit<200)
	{
	  $amount=$cons_unit* 4.50;
	}
     else
       {
        $amount=$cons_unit* 5.0;
       }
       echo "<br>consumer unit:".$cons_unit;
       echo "<br>amount:" .$amount;
		
        	
?>
</body>
</html>


