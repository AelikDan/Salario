<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Calcular Salário Mínimo</title>
</head>
<body>
    <div class="container">
        <h2>Calcular Salários</h2>
        <form method="POST">
            <label for="numero">Informe o salário: </label>
            <input type="number" name="salario" id="salario" placeholder="Ex: 1621.00" required>
            <input type="submit" value="Calcular">    
        </form>
        <?php 
            if(isset($_POST['salario'])){
                $salario = (float)$_POST['salario'];
                $salario_minimo = 1621.00;
                $quantidade_salarios = floor($salario / $salario_minimo);
                $resto_Dinheiro = fmod($salario, $salario_minimo);

                if($quantidade_salarios < 1){
                    echo "O salário informado é menor que o salário mínimo.";
                } else {
                    echo "Quem recebe R$ $salario recebe $quantidade_salarios salário(s) mínimo(s)<br>";
                    echo "E sobra R$ $resto_Dinheiro";
                }
            }
        ?>
    </div>
</body>
</html>