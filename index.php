<?php

include "car.php";
include "person.php";

$avanza = new Car("Avanza","Toyota");
$almaz = new Car("Almaz","Wuling");
$mobilio = new Car("Mobilio","Honda");

$eko = new Person("Eko","Eko");
$joko = new Person("Joko","Nugroho");
$budi = new Person("Budi","Nugraha");

?>

<!DOCTYPE html>
<html>
<head>

<title>PHP OOP Example</title>

<style>

body{
font-family: Arial;
background:#f2f3f7;
text-align:center;
}

.box{
background:white;
width:600px;
margin:20px auto;
padding:20px;
border-radius:10px;
box-shadow:0px 0px 10px rgba(0,0,0,0.1);
text-align:left;
}

</style>

</head>

<body>

<h1>PHP Object Oriented Programming Example</h1>

<div class="box">
<h2>Class : Car</h2>

<b>Car Name:</b> <?php echo $avanza->name ?><br>
<b>Brand:</b> <?php echo $avanza->brand ?><br>
<?php echo $avanza->startEngine() ?><br>
<?php echo $avanza->stopEngine() ?><br><br>

<b>Car Name:</b> <?php echo $almaz->name ?><br>
<b>Brand:</b> <?php echo $almaz->brand ?><br>
<?php echo $almaz->startEngine() ?><br>
<?php echo $almaz->stopEngine() ?><br><br>

<b>Car Name:</b> <?php echo $mobilio->name ?><br>
<b>Brand:</b> <?php echo $mobilio->brand ?><br>
<?php echo $mobilio->startEngine() ?><br>
<?php echo $mobilio->stopEngine() ?>

</div>


<div class="box">
<h2>Class : Person</h2>

<b>Name:</b> <?php echo $eko->firstName." ".$eko->lastName ?><br>
<?php echo $eko->sayHello() ?><br>
<?php echo $eko->sayGoodbye() ?><br><br>

<b>Name:</b> <?php echo $joko->firstName." ".$joko->lastName ?><br>
<?php echo $joko->sayHello() ?><br>
<?php echo $joko->sayGoodbye() ?><br><br>

<b>Name:</b> <?php echo $budi->firstName." ".$budi->lastName ?><br>
<?php echo $budi->sayHello() ?><br>
<?php echo $budi->sayGoodbye() ?>

</div>

</body>
</html>