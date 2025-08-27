<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Luas Segitiga (POST)</title>
<style>
body {font-family: Arial;background:#f0f2f5;display:flex;justify-content:center;align-items:center;height:100vh;}
.container {background:#fff;padding:20px;border-radius:12px;width:320px;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
h2{text-align:center;margin-bottom:20px;}
input[type="text"],input[type="submit"]{width:100%;padding:10px;margin-bottom:15px;border-radius:8px;border:1px solid #ccc;}
input[type="submit"]{background:#FF9800;color:#fff;font-weight:bold;cursor:pointer;}
input[type="submit"]:hover{background:#e68900;}
.result{text-align:center;font-weight:bold;color:#333;}
</style>
</head>
<body>
<div class="container">
<h2>Luas Segitiga</h2>
<form method="POST">
<input type="text" name="a" placeholder="Masukkan Alas" required>
<input type="text" name="t" placeholder="Masukkan Tinggi" required>
<input type="submit" value="Hitung">
</form>
<?php
if($_SERVER['REQUEST_METHOD']=="POST"){
    $a=floatval($_POST['a']);
    $t=floatval($_POST['t']);
    $luas=0.5*$a*$t;
    echo "<div class='result'>Luas = ".$luas."</div>";
}
?>
</div>
</body>
</html>
