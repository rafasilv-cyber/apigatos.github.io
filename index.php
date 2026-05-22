<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PIB dos EUA</title>
    <style>
        /* Estilização Base da Página */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(black, purple);
            color: #333;
            margin: 0;
            padding: 30px;
        }

        /* Container central para segurar o conteúdo */
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        /* Títulos */
        h1 {
            text-align: center;
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        h2.subtitle {
            text-align: center;
            color: #34495e;
            margin-top: 40px;
            margin-bottom: 20px;
        }

        /* Cabeçalho de informações gerais */
        .info-header {
            background: #ecf0f1;
            padding: 20px;
            border-radius: 8px;
            border-left: 6px solid #2980b9;
            margin-bottom: 30px;
        }

        .info-header p {
            margin: 8px 0;
            font-size: 1.1em;
            color: #2c3e50;
        }

        /* Grade (Grid) para os resultados do PIB */
        .grid-resultados {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        /* Estilo individual de cada ano (Cartão) */
        .card {
            background: #ffffff;
            border: 1px solid #dfe6e9;
            border-top: 5px solid #27ae60;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        /* Efeito ao passar o mouse por cima do cartão */
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        .card-ano {
            font-weight: bold;
            color: #7f8c8d;
            font-size: 1em;
            margin-bottom: 10px;
        }

        .card-valor {
            font-size: 1.4em;
            color: #27ae60;
            font-weight: bold;
        }

        /* Mensagem de erro */
        .erro {
            color: #e74c3c;
            text-align: center;
            font-weight: bold;
            padding: 20px;
            background: #fadbd8;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <?php
    // 1. URL da API
    $url = "https://www.alphavantage.co/query?function=REAL_GDP&interval=annual&apikey=demo";

    // 2. Fazendo a requisição (APENAS UMA VEZ)
    $response = file_get_contents($url);
    $data = json_decode($response, true);

    // Exibição do Título Principal
    echo "<h1>Indicadores Econômicos: EUA</h1>";

    // 3. Verificamos se a API retornou os dados corretamente para evitar tela quebra
    if (isset($data['data'])) {
        
        // Exibição das informações gerais (Cabeçalho)
        echo "<div class='info-header'>";
        echo "<p><strong>Intervalo:</strong> " . ucfirst($data["interval"]) . "</p>";
        echo "<p><strong>Unidade de medida:</strong> " . $data["unit"] . "</p>";
        echo "</div>";

        echo "<h2 class='subtitle'>Histórico de Épocas e Valor do PIB Real</h2>";

        // 4. Passamos o array COMPLETO para o foreach, gerando um "Card" para cada ano
        echo "<div class='grid-resultados'>";
        foreach ($data['data'] as $pib) {
            echo "<div class='card'>";
            
            // Formatamos a data para pegar apenas os primeiros 4 caracteres (O Ano)
            $ano = substr($pib["date"], 0, 4);
            
            echo "<div class='card-ano'>Ano: " . $ano . "</div>";
            
            // Formatamos o número para ficar mais bonito na tela
            $valorFormatado = number_format($pib["value"], 2, ',', '.');
            echo "<div class='card-valor'>$ " . $valorFormatado . " bi</div>";
            
            echo "</div>";
        }
        echo "</div>";

    } else {
        // Caso o limite da API "demo" seja atingido
        echo "<div class='erro'>Não foi possível carregar os dados da API. Tente novamente em alguns minutos.</div>";
    }
    ?>
</div>

</body>
</html>