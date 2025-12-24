<?php
// bingo_natal.php
// (Deixe este arquivo em UTF-8)

header('Content-Type: text/html; charset=utf-8');

// 1) JSON com palavras "boas" relacionadas ao Natal
$json = '[
  "Fé","Amor","Caridade","Perdão","Jesus","Paz","Alegria","Esperança","Gratidão","Bondade",
  "Gentileza","Compaixão","Empatia","Solidariedade","União","Família","Amizade","Respeito","Humildade","Oração",
  "Bênção","Luz","Renovação","Reconciliação","Misericórdia","Partilha","Cuidado","Consolo","Harmonia","Ternura",
  "Sorriso","Abraço","Acolhimento","Generosidade","Confiança","Serenidade","Calma","Proteção","Saúde","Prosperidade",
  "Sabedoria","Coragem","Graciosidade","Boa Vontade","Noite Santa","Boa Nova","Nascimento","Presépio","Anjos","Estrela",
  "Estrela Guia","Fraternidade","Gratidão no coração","Servir","Doação","Verdade","Esperança viva","Coração aberto","Benignidade","Recomeço",
  "Comunhão","Paciência","Discernimento","Fidelidade","Lealdade","Compromisso","Cortesia","Tolerância","Justiça","Equilíbrio",
  "Sinceridade","Pureza","Contentamento","Generosidade de alma","Cuidar do próximo","Olhar fraterno","Mãos que ajudam","Palavra amiga","Bons encontros","Boas lembranças"
]';

$palavras = json_decode($json, true);
if (!is_array($palavras) || count($palavras) < 12) {
    die("JSON inválido ou com poucas palavras.");
}

// Configurações
$TOTAL_CARTELAS = 60;
$PALAVRAS_POR_CARTELA = 12; // você pediu 12
$COLS = 4;
$ROWS_TOTAL = 5;          // 1 linha é cabeçalho (imagem)
$SLOTS = ($ROWS_TOTAL - 1) * $COLS; // 4*4 = 16 células
$LIVRES = $SLOTS - $PALAVRAS_POR_CARTELA; // 4 células "LIVRE"

// 2) Gera cartelas diferentes (sem repetir o mesmo conjunto de 12 palavras)
$cartelas = [];
$usadas = []; // chave do conjunto (ordenado)

while (count($cartelas) < $TOTAL_CARTELAS) {
    $tmp = $palavras;
    shuffle($tmp);
    $selecionadas = array_slice($tmp, 0, $PALAVRAS_POR_CARTELA);

    // chave para garantir "diferentes" (mesmo conjunto não repete)
    $chaveArr = $selecionadas;
    sort($chaveArr, SORT_STRING);
    $chave = implode('|', $chaveArr);

    if (isset($usadas[$chave]))
        continue;
    $usadas[$chave] = true;

    // monta os 16 slots: 12 palavras + 4 "LIVRE"
    $slots = $selecionadas;
    for ($i = 0; $i < $LIVRES; $i++)
        $slots[] = "LIVRE";
    shuffle($slots);

    $cartelas[] = $slots;
}
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8" />
    <title>Bingo de Natal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 14px;
        }

        h1,
        h2 {
            margin: 8px 0;
        }

        .grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: flex-start;
        }

        .card {
            width: calc(50% - 5px);
            /* duas colunas */
            box-sizing: border-box;
            border: 2px solid #000;
            padding: 6px;
            page-break-inside: avoid;
        }

        .bingo {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .bingo td {
            border: 1px solid #000;
            text-align: center;
            padding: 6px 4px;
            height: 40px;
            word-wrap: break-word;
        }

        /* .header {
      height: 70px;
      padding: 0;
    }
    .header .img-area {
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
    }*/
        .header {
            height: 85px;
            padding: 0;
        }

        .header .img-area {
            height: 85px;
            display: flex;
            align-items: center;
            /* centraliza verticalmente tudo */
            justify-content: space-between;
            padding: 0 10px;
            /* margem interna esquerda/direita */
            box-sizing: border-box;
        }

        .header .logo {
            max-height: 70px;
            /* controla o tamanho das imagens */
            width: auto;
            display: block;
        }

        .header .titulo {
            flex: 1;
            font-family: 'Edwardian Script ITC Regular';
            /* ocupa o miolo entre as imagens */
            text-align: center;
            /* centraliza horizontalmente o texto */
            display: flex;
            flex-direction: column;
            justify-content: center;
            /* centraliza verticalmente o texto */
            align-items: center;
            font-weight: bold;
            font-size: 20pt;
            line-height: 1.1;
        }

        .small {
            font-size: 12px;
            margin-top: 6px;
        }

        /* Tabela de sorteio */
        .draw-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            table-layout: fixed;
        }

        .draw-table td,
        .draw-table th {
            border: 1px solid #000;
            padding: 6px;
            font-size: 13px;
        }

        .check {
            display: inline-block;
            width: 12px;
            height: 12px;
            border: 1px solid #000;
            margin-right: 6px;
            vertical-align: middle;
        }

        /* Impressão: tenta organizar 4 cartelas por folha */
        @media print {
            body {
                margin: 8mm;
            }

            .card {
                width: calc(50% - 5px);
            }

            .card:nth-child(4n) {
                page-break-after: always;
            }
        }
    </style>
</head>

<body>

    <div class="grid">
        <?php foreach ($cartelas as $idx => $slots): ?>
            <div class="card">
                <table class="bingo">
                    <tr>
                        <td class="header" colspan="4">
                            <div class="img-area">
                                <img class="logo left" src="img1.jpg" alt="">
                                <div class="titulo">
                                    <div>Bingo de Natal</div>
                                    <div>2025</div>
                                </div>
                                <img class="logo right" src="img2.jpg" alt="">
                            </div>

                        </td>
                    </tr>

                    <?php
                    $p = 0;
                    for ($r = 0; $r < 4; $r++):
                        echo "<tr>";
                        for ($c = 0; $c < 4; $c++):
                            $val = htmlspecialchars($slots[$p++], ENT_QUOTES, 'UTF-8');
                            echo "<td>{$val}</td>";
                        endfor;
                        echo "</tr>";
                    endfor;
                    ?>
                </table>
            </div>
        <?php endforeach; ?>
    </div>

    <h2>Palavras para sorteio</h2>
    <p class="small">Você pode ir marcando o quadradinho conforme for saindo.</p>

    <?php
    // organiza a tabela de sorteio em colunas
    $colsDraw = 4;
    $lista = $palavras;
    sort($lista, SORT_STRING);
    $total = count($lista);
    $rows = (int) ceil($total / $colsDraw);
    ?>

    <table class="draw-table">
        <tr>
            <th colspan="<?php echo $colsDraw; ?>">Lista de palavras (<?php echo $total; ?>)</th>
        </tr>
        <?php for ($r = 0; $r < $rows; $r++): ?>
            <tr>
                <?php for ($c = 0; $c < $colsDraw; $c++):
                    $i = $r + $c * $rows;
                    if ($i < $total):
                        $w = htmlspecialchars($lista[$i], ENT_QUOTES, 'UTF-8');
                        ?>
                        <td style="font-size: 32px;"><?php echo $w; ?></td>
                    <?php else: ?>
                        <td>&nbsp;</td>
                    <?php endif; endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>

</body>

</html>