<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Content-Type: application/json");

include("conexao.php");

$dados = json_decode(file_get_contents("php://input"));

$usuario = $dados->usuario;
$senha = $dados->senha;

$sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND senha='$senha'";

$resultado = mysqli_query($conexao, $sql);

if(mysqli_num_rows($resultado) > 0){

    $linha = mysqli_fetch_assoc($resultado);

    echo json_encode([
        "sucesso" => true,
        "tipo" => $linha['tipo']
    ]);

}else{

    echo json_encode([
        "sucesso" => false
    ]);
}
?>