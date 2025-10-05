<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora em PHP</title>
</head>
<body>
    <h2>Calculadora Simples</h2>

    <form method="post">
     <input type="number" name="num1"
placeholder="Número 1" required>
     <input type="number" name="num2"
placeholder="Número 2" required>     
      <select name="operacao">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
        </select>
        <button type="submit">Calcular</button>
       </form>

   <?php
   if ($_SERVER["REQUEST_METHOD"] === "POST") {
     $n1 = (float)$_POST["num1"];
     $n2 = (float)$_POST["num2"];
     $op = $_POST["operacao"];
     $resultado = "";

    if ($op === "+") {
        $resultado = $n1 + $n2;
    } elseif ($op === "-") {
        $resultado = $n1 - $n2;
    } elseif ($op === "*") {
        $resultado = $n1 * $n2;
    } elseif ($op === "/") {
        $resultado = $n2 !=0 ? $n1 / $n2 : "Erro: divisão por zero";

    }

          echo "<h3>Resultado: $resultado</h3>";

        }

?>
</body>
</html>