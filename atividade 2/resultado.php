<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado do Boletim</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .boletim {
            background-color: white;
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            width: 320px;
        }

        .boletim h2 {
            margin-bottom: 20px;
            color: #1a1a2e;
            font-size: 22px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead tr {
            background-color: #1a1a2e;
            color: white;
        }

        thead th {
            padding: 10px;
            text-align: center;
            font-size: 14px;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f8f8;
        }

        tbody td {
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
        }

        tbody td:first-child {
            color: #555;
        }

        .linha-media {
            background-color: #1a1a2e !important;
            color: white;
            font-weight: bold;
        }

        .linha-media td {
            border: none;
            color: white;
        }

        .voltar {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #1a1a2e;
            font-size: 13px;
            text-decoration: none;
        }

        .voltar:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php

function calcularMedia($n1, $n2, $n3, $n4) {
    return ($n1 + $n2 + $n3 + $n4) / 4;
}

$nome  = $_POST['nome'];
$curso = $_POST['curso'];
$ano   = $_POST['ano'];
$nota1 = (float) $_POST['nota1'];
$nota2 = (float) $_POST['nota2'];
$nota3 = (float) $_POST['nota3'];
$nota4 = (float) $_POST['nota4'];

$media = calcularMedia($nota1, $nota2, $nota3, $nota4);

?>

<div class="boletim">
    <h2>Boletim Escolar</h2>

    <table>
        <thead>
            <tr>
                <th colspan="2">Dados do Aluno</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Nome</td>
                <td><?php echo $nome; ?></td>
            </tr>
            <tr>
                <td>Curso</td>
                <td><?php echo $curso; ?></td>
            </tr>
            <tr>
                <td>Ano</td>
                <td><?php echo $ano; ?></td>
            </tr>
        </tbody>

        <thead>
            <tr>
                <th colspan="2">Notas</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Nota 1</td>
                <td><?php echo $nota1; ?></td>
            </tr>
            <tr>
                <td>Nota 2</td>
                <td><?php echo $nota2; ?></td>
            </tr>
            <tr>
                <td>Nota 3</td>
                <td><?php echo $nota3; ?></td>
            </tr>
            <tr>
                <td>Nota 4</td>
                <td><?php echo $nota4; ?></td>
            </tr>
            <tr class="linha-media">
                <td>Média</td>
                <td><?php echo number_format($media, 2); ?></td>
            </tr>
        </tbody>
    </table>

    <a class="voltar" href="index.php">Voltar</a>
</div>

</body>
</html>
