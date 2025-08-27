<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Luas Persegi Panjang (GET)</title>
<style>
body {font-family: Arial;background:#f0f2f5;display:flex;justify-content:center;align-items:center;height:100vh;}
.container {background:#fff;padding:20px;border-radius:12px;width:320px;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
h2{text-align:center;margin-bottom:20px;}
input[type="text"],input[type="submit"]{width:100%;padding:10px;margin-bottom:15px;border-radius:8px;border:1px solid #ccc;}
input[type="submit"]{background:#007BFF;color:#fff;font-weight:bold;cursor:pointer;}
input[type="submit"]:hover{background:#0056b3;}
.result{text-align:center;font-weight:bold;color:#333;}
</style>
</head>
<body>
<div class="container">
<h2>Luas Persegi Panjang</h2>
<form method="GET">
<input type="text" name="p" placeholder="Masukkan Panjang" required>
<input type="text" name="l" placeholder="Masukkan Lebar" required>
<input type="submit" value="Hitung">
</form>
<?php
if(isset($_GET['p']) && isset($_GET['l'])){
    $p=floatval($_GET['p']);
    $l=floatval($_GET['l']);
    echo "<div class='result'>Luas = ".($p*$l)."</div>";
}
?>
</div>
</body>
</html>
