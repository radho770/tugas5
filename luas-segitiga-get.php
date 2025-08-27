<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Luas Segitiga (GET)</title>
<style>
body {font-family: Arial;background:#f0f2f5;display:flex;justify-content:center;align-items:center;height:100vh;}
.container {background:#fff;padding:20px;border-radius:12px;width:320px;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
h2{text-align:center;margin-bottom:20px;}
input[type="text"],input[type="submit"]{width:100%;padding:10px;margin-bottom:15px;border-radius:8px;border:1px solid #ccc;}
input[type="submit"]{background:#9C27B0;color:#fff;font-weight:bold;cursor:pointer;}
input[type="submit"]:hover{background:#7b1fa2;}
.result{text-align:center;font-weight:bold;color:#333;}
</style>
</head>
<body>
<div class="container">
<h2>Luas Segitiga</h2>
<form method="GET">
<input type="text" name="a" placeholder="Masukkan Alas" required>
<input type="text" name="t" placeholder="Masukkan Tinggi" required>
<input type="submit" value="Hitung">
</form>
<?php
if(isset($_GET['a']) && isset($_GET['t'])){
    $a=floatval($_GET['a']);
    $t=floatval($_GET['t']);
    $luas=0.5*$a*$t;
    echo "<div class='result'>Luas = ".$luas."</div>";
}
?>
</div>
</body>
</html>
