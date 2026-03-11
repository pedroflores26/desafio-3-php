<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Funções PHP - Strings e Matemática</title>

<style>

body{
    font-family: Arial;
    background: linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
    margin:0;
    padding:40px;
}

h1{
    text-align:center;
    margin-bottom:40px;
}

.container{
    max-width:1100px;
    margin:auto;
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(320px,1fr));
    gap:20px;
}

.card{
    background:#1e293b;
    padding:20px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.4);
}

.card h2{
    margin-top:0;
    color:#38bdf8;
}

.resultado{
    background:#0f172a;
    padding:10px;
    border-radius:6px;
    margin-top:10px;
    color:#22c55e;
}

</style>
</head>
<body>

<h1>Funções de String e Matemáticas em PHP</h1>

<div class="container">

<div class="card">
<h2>1. strlen()</h2>
<?php
$texto = "Olá, mundo!";
echo "<div class='resultado'>Resultado: ".strlen($texto)."</div>";
?>
</div>

<div class="card">
<h2>2. str_replace()</h2>
<?php
$frase = "Eu gosto de maçã.";
$nova_frase = str_replace("maçã","banana",$frase);
echo "<div class='resultado'>$nova_frase</div>";
?>
</div>

<div class="card">
<h2>3. substr()</h2>
<?php
$email = "contato@exemplo.com";
$dominio = substr($email,8);
$usuario = substr($email,0,7);

echo "<div class='resultado'>Domínio: $dominio</div>";
echo "<div class='resultado'>Usuário: $usuario</div>";
?>
</div>

<div class="card">
<h2>4. strtolower()</h2>
<?php
$texto = "Isso É Um TESTE";
echo "<div class='resultado'>".strtolower($texto)."</div>";
?>
</div>

<div class="card">
<h2>5. strtoupper()</h2>
<?php
$texto = "Isso É Um TESTE";
echo "<div class='resultado'>".strtoupper($texto)."</div>";
?>
</div>

<div class="card">
<h2>6. ucfirst()</h2>
<?php
$nome = "joão";
echo "<div class='resultado'>".ucfirst($nome)."</div>";
?>
</div>

<div class="card">
<h2>7. trim()</h2>
<?php
$entrada = " olá ";
$limpo = trim($entrada);
echo "<div class='resultado'>$limpo</div>";
?>
</div>

<div class="card">
<h2>8. explode()</h2>
<?php
$data = "29-10-2025";
$partes = explode("-",$data);
echo "<div class='resultado'>Dia: ".$partes[0]."</div>";
?>
</div>

<div class="card">
<h2>9. implode()</h2>
<?php
$array = ["Maçã","Banana","Laranja"];
$lista_compras = implode(", ",$array);
echo "<div class='resultado'>$lista_compras</div>";
?>
</div>

<div class="card">
<h2>10. strpos()</h2>
<?php
$frase = "O gato subiu no telhado.";
$posicao = strpos($frase,"gato");

if($posicao !== false){
echo "<div class='resultado'>A palavra 'gato' foi encontrada na posição: $posicao</div>";
}else{
echo "<div class='resultado'>A palavra 'gato' não foi encontrada.</div>";
}
?>
</div>

<div class="card">
<h2>11. sprintf()</h2>
<?php
$nome = "Maria";
$idade = 30;
$texto = sprintf("O nome dela é %s e ela tem %d anos.",$nome,$idade);
echo "<div class='resultado'>$texto</div>";
?>
</div>

<div class="card">
<h2>12. number_format()</h2>
<?php
$preco = 1250.75;
echo "<div class='resultado'>Brasil: ".number_format($preco,2,',','.')."</div>";
echo "<div class='resultado'>Simples: ".number_format($preco)."</div>";
?>
</div>

<div class="card">
<h2>13. round()</h2>
<?php
echo "<div class='resultado'>round(4.3) = ".round(4.3)."</div>";
echo "<div class='resultado'>round(4.7) = ".round(4.7)."</div>";
echo "<div class='resultado'>round(2.3456,2) = ".round(2.3456,2)."</div>";
?>
</div>

<div class="card">
<h2>14. ceil()</h2>
<?php
echo "<div class='resultado'>ceil(4.3) = ".ceil(4.3)."</div>";
echo "<div class='resultado'>ceil(4.0) = ".ceil(4.0)."</div>";
?>
</div>

<div class="card">
<h2>15. floor()</h2>
<?php
echo "<div class='resultado'>floor(4.7) = ".floor(4.7)."</div>";
echo "<div class='resultado'>floor(4.0) = ".floor(4.0)."</div>";
?>
</div>

</div>

</body>
</html>