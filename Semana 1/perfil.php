
<?php

echo "Hello World!\n";
echo "-----------------------------------\n";

$nome = "Lua";
$idade = 23;
$alturaMetros = 1.65;
$estudandoBackend = true;
$linguagem = "PHP";

$statusEstudo = $estudandoBackend ? "Sim" : "Não";


echo "=== CARTÃO DE PERFIL === \n";
echo "Nome: ".$nome."\n";
echo "Idade: ".$idade."\n";
echo "Altura: ".$alturaMetros."\n";
echo "Estudando PHP: ".$statusEstudo."\n";
echo "Linguagem: ".$linguagem."\n";
echo "===========================";


echo "=== DEBUG ===\n";
var_dump($nome);
var_dump($idade);
var_dump($alturaMetros);
var_dump($estudandoBackend);
var_dump($linguagem);

?> 