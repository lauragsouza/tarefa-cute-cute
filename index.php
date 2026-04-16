<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="index.css">
    <title>Frete</title>
</head>
<body>
    

   <div class="box">
    <h2>SISTEMA DE CÁLCULO DE FRETE</h2>

    <div class="container">
        <form action="processa.php" method="POST">

            <label>Nome do Cliente:</label>
            <input type="text" name="nome">

            <label>Valor da Compra (R$):</label>
            <input type="number" name="valor">

            <label>Peso do Produto (kg):</label>
            <input type="number" name="peso">

            <label>Distância (km):</label>
            <input type="number" name="distancia">

            <label>Tipo de Produto:</label>
            <select name="produto">
                <option value="normal">Normal</option>
                <option value="fragil">Frágil</option>
            </select>

            <label>Tipo de Entrega:</label>
            <select name="entrega">
            <option value="economica">Econômica</option>
            <option value="normal">Normal</option>
            <option value="expressa">Expressa</option>
            </select>

<button type="submit">Calcular Frete</button>

        </form>
    </div>
</div>

</body>
</html>