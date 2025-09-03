 <?php

 $nome = $_POST["nome"];
 $matricula = $_POST["matricula"];
 $nota1 = floatval($_POST["nota1"]);
 $nota2 = floatval($_POST["nota2"]);

 $media = ($nota1 + $nota2) / 2;

 if ($media >=7) {
    $status = "Aprovado(a)";
 }
 elseif ($media >= 4 && $media < 7) {
    $status = "Prova Final";
 }
 else {
    $status = "Reprovado(a)";
 }
 echo "<h2>Resultado Do Aluno(a):</h2>";
 echo "Nome: " . htmlspecialchars($nome) . "<br>";
 echo "Matrícula: " .htmlspecialchars($matricula) . "<br>";
 echo "Média: " .$media  . "<br>";
 echo "Situação: " .$status . "<br>";
 ?>

 <br>
 <a href="Formulario.php">Voltar ao Formulario</q>