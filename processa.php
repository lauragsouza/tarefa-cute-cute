<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="processa.css">
</head>
<body>
<div class="box">
    <h1>Resultado do Frete</h1>

    <div class="nota">

        <?php

        $nome = $_POST['nome'];
        $valor = $_POST['valor'];
        $peso = $_POST['peso'];
        $distancia = $_POST['distancia'];
        $produto = $_POST['produto'];
        $entrega = $_POST['entrega'];

        $frete = 0;
        $prazo = 0;
        $detalhes = [];

        // FRETE GRÁTIS
        if ($valor > 500) {
            $frete = 0;
            $detalhes[] = "Compra acima de R$500 → Frete grátis";
        } else {

            switch ($entrega) {

                case "economica":
                    if ($peso <= 5) {
                        $frete = 10;
                        $detalhes[] = "Base econômica até 5kg = R$10";
                    } else {
                        $frete = 20;
                        $detalhes[] = "Base econômica acima de 5kg = R$20";
                    }

                    if ($distancia > 100) {
                        $frete += 10;
                        $detalhes[] = "Distância > 100km = +R$10";
                    }

                    if ($distancia <= 50) $prazo = 3;
                    elseif ($distancia <= 200) $prazo = 5;
                    else $prazo = 8;
                break;

                case "normal":
                    if ($peso <= 5) {
                        $frete = 20;
                        $detalhes[] = "Base até 5kg = R$20";
                    } elseif ($peso <= 10) {
                        $frete = 35;
                        $detalhes[] = "Base até 10kg = R$35";
                    } else {
                        $frete = 50;
                        $detalhes[] = "Base acima de 10kg = R$50";
                    }

                    if ($distancia > 100) {
                        $frete += 15;
                        $detalhes[] = "Distância > 100km = +R$15";
                    }

                    if ($distancia <= 50) $prazo = 2;
                    elseif ($distancia <= 200) $prazo = 4;
                    else $prazo = 6;
                break;

                case "expressa":
                    $frete = 50;
                    $detalhes[] = "Base expressa = R$50";

                    if ($peso > 10) {
                        $frete += 20;
                        $detalhes[] = "Peso > 10kg = +R$20";
                    }

                    if ($distancia > 100) {
                        $frete += 20;
                        $detalhes[] = "Distância > 100km = +R$20";
                    }

                    $prazo = ($distancia <= 100) ? 1 : 2;
                break;
            }

            // KM EXTRA
            if ($distancia > 200) {
                $extraKm = $distancia - 200;
                $frete += $extraKm;
                $detalhes[] = "Km extra ($extraKm km) = +R$" . $extraKm;
            }

            // PRODUTO FRÁGIL
            if ($produto == "fragil") {
                $frete += 15;
                $detalhes[] = "Produto frágil = +R$15";
            }
        }

        ?>

        <!-- INFORMAÇÕES -->
        <div class="info">
            <strong>Cliente:</strong> <?php echo $nome; ?> <br>
            <strong>Valor da compra:</strong> R$ <?php echo $valor; ?>
        </div>

        <h3>Detalhes do cálculo:</h3>

        <!-- DETALHES -->
        <div class="detalhes">
            <?php
            foreach ($detalhes as $d) {
                echo "• $d <br>";
            }
            ?>
        </div>

        <hr>

        <!-- PRAZO -->
        <div class="prazo">
            Prazo de entrega: <?php echo $prazo; ?> dias
        </div>

        <!-- TOTAL -->
        <div class="total">
            Frete total: R$ <?php echo $frete; ?>
        </div>

        <!-- BOTÃO VOLTAR -->
        <div class="voltar">
            <a href="index.php">Voltar</a>
        </div>

    </div>
</div>  
</body>
</html>


      