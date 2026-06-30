<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editoras</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:Arial, sans-serif;
    }

    body{
        background:#7C3AED;
        padding:30px;
    }

    .container{
        max-width:1000px;
        margin:auto;
        background:#fff;
        padding:30px;
        border-radius:15px;
        box-shadow:0 4px 10px rgba(0,0,0,.1);
    }

    h2{
        color:#4CAF50;
        text-align:center;
        margin-bottom:20px;
    }

    h3{
        color:#4CAF50;
        margin:20px 0 10px;
    }

    .btn-home{
        display:inline-block;
        padding:10px 15px;
        background:#FFF176;
        color:#333;
        text-decoration:none;
        border-radius:8px;
        font-weight:bold;
        transition:.3s;
    }

    .btn-home:hover{
        background:#81C784;
        color:white;
    }

    hr{
        margin:20px 0;
        border:1px solid #e0e0e0;
    }

    form p{
        margin-bottom:15px;
    }

    label{
        display:block;
        margin-bottom:5px;
        font-weight:bold;
    }

    input{
        width:100%;
        padding:10px;
        border:1px solid #ccc;
        border-radius:8px;
    }

    button{
        background:#FFF176;
        color:#333;
        border:none;
        padding:12px 20px;
        border-radius:8px;
        font-weight:bold;
        cursor:pointer;
        transition:.3s;
    }

    button:hover{
        background:#81C784;
        color:white;
    }

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:15px;
    }

    th{
        background:#81C784;
        color:white;
        padding:12px;
        text-align:left;
    }

    td{
        padding:12px;
        border-bottom:1px solid #ddd;
    }

    tr:nth-child(even){
        background:#f9f9f9;
    }

    .editora-link{
        color:#4CAF50;
        text-decoration:none;
        font-weight:bold;
    }

    .editora-link:hover{
        text-decoration:underline;
    }
</style>

</head>
<body>

<div class="container">

    <h2>🏢 Cadastro de Editoras</h2>

    <?=anchor(
        'HomeController/index',
        '🏠 Home',
        ['class'=>'btn-home']
    )?>

    <hr>

    <h3>➕ Nova Editora</h3>

    <?=form_open('EditoraController/salvar')?>

        <p>
            <label>Nome</label>
            <input
                name="nome"
                type="text"
                placeholder="Digite o nome da editora"
                required
            >
        </p>

        <p>
            <label>E-mail</label>
            <input
                name="email"
                type="email"
                placeholder="Digite o e-mail"
                required
            >
        </p>

        <p>
            <label>Telefone</label>
            <input
                name="telefone"
                type="text"
                placeholder="Digite o telefone"
                required
            >
        </p>

        <p>
            <button type="submit">
                Cadastrar
            </button>
        </p>

    <?=form_close()?>

    <h3>📋 Editoras Cadastradas</h3>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
                <th>E-MAIL</th>
                <th>TELEFONE</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($editoras as $e) : ?>
                <tr>

                    <td><?=$e['id']?></td>

                    <td>
                        <?=anchor(
                            'EditoraController/editar/'.$e['id'],
                            $e['nome'],
                            ['class'=>'editora-link']
                        )?>
                    </td>

                    <td><?=$e['email']?></td>

                    <td><?=$e['telefone']?></td>

                </tr>
            <?php endforeach ?>
        </tbody>

    </table>

</div>

</body>
</html>