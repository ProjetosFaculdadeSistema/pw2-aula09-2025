<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Boletim Escolar</title>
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

        .formulario {
            background-color: white;
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            width: 340px;
        }

        .formulario h2 {
            margin-bottom: 20px;
            color: #1a1a2e;
            font-size: 22px;
        }

        .campo {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .campo label {
            width: 80px;
            font-size: 14px;
            color: #333;
        }

        .campo input {
            flex: 1;
            padding: 6px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        .botoes {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            justify-content: flex-end;
        }

        .botoes input[type="submit"] {
            background-color: #1a1a2e;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .botoes input[type="reset"] {
            background-color: #e0e0e0;
            color: #333;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .botoes input[type="submit"]:hover {
            background-color: #16213e;
        }
    </style>
</head>
<body>

<div class="formulario">
    <h2>Boletim Escolar</h2>

    <form action="resultado.php" method="POST">
        <div class="campo">
            <label>Nome:</label>
            <input type="text" name="nome" required>
        </div>
        <div class="campo">
            <label>Curso:</label>
            <input type="text" name="curso" required>
        </div>
        <div class="campo">
            <label>Ano:</label>
            <input type="number" name="ano" required>
        </div>
        <div class="campo">
            <label>Nota 1:</label>
            <input type="number" name="nota1" step="0.1" min="0" max="10" required>
        </div>
        <div class="campo">
            <label>Nota 2:</label>
            <input type="number" name="nota2" step="0.1" min="0" max="10" required>
        </div>
        <div class="campo">
            <label>Nota 3:</label>
            <input type="number" name="nota3" step="0.1" min="0" max="10" required>
        </div>
        <div class="campo">
            <label>Nota 4:</label>
            <input type="number" name="nota4" step="0.1" min="0" max="10" required>
        </div>

        <div class="botoes">
            <input type="reset" value="Limpar">
            <input type="submit" value="Enviar">
        </div>
    </form>
</div>

</body>
</html>
