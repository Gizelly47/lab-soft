<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Empréstimos</title>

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
    max-width:1100px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
}

h2{
    text-align:center;
    color:#4CAF50;
    margin-bottom:20px;
}

h3{
    color:#4CAF50;
    margin:20px 0 15px;
}

.btn-home{
    display:inline-block;
    background:#7C3AED;
    color:#333;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
    transition:.3s;
}

.btn-home:hover{
    background:#81C784;
    color:white;
}

hr{
    margin:20px 0;
    border:1px solid #ddd;
}

form{
    display:grid;
    gap:12px;
}

label{
    font-weight:bold;
    color:#333;
}

input,
select{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
}

button{
    width:200px;
    background:#7C3AED;
    border:none;
    padding:12px;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#7C3AED;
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
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

tr:nth-child(even){
    background:#7C3AED;
}

.link-id{
    color:#4CAF50;
    text-decoration:none;
    font-weight:bold;
}

.link-id:hover{
    text-decoration:underline;
}
</style>
</head>
<body>

<div class="container">

    <h2>📖 Controle de Empréstimos</h2>

    <?=anchor(
        'HomeController/index',
        '🏠 Home',
        ['class'=>'btn-home']
    )?>

    <hr>

    <h3>➕ Novo Empréstimo</h3>

    <?=form_open('EmprestimoController/salvar')?>

        <label>Data de Início</label>
        <input type="date" name="data_inicio" required>

        <label>Data de Devolução</label>
        <input type="date" name="data_fim" required>

        <label>Usuário</label>
        <select name="id_usuario" required>
            <option value="" selected disabled>
                Selecione um usuário...
            </option>

            <?php foreach($Usuario as $u) : ?>
                <option value="<?=$u['cpf']?>">
                    <?=$u['nome']?>
                </option>
            <?php endforeach ?>
        </select>

        <label>Livro</label>
        <select name="id_livro" required>
            <option value="" selected disabled>
                Selecione um livro...
            </option>

            <?php foreach($Livro as $l) : ?>
                <option value="<?=$l['id']?>">
                    <?=$l['isbn']?>
                </option>
            <?php endforeach ?>
        </select>

        <button type="submit">
            Cadastrar
        </button>

    <?=form_close()?>

    <h3>📋 Empréstimos Cadastrados</h3>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>DATA INÍCIO</th>
                <th>DATA DEVOLUÇÃO</th>
                <th>LIVRO</th>
                <th>USUÁRIO</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($Emprestimo as $e) : ?>

            <tr>

                <td>
                    <?=anchor(
                        'EmprestimoController/editar/'.$e['id'],
                        $e['id'],
                        ['class'=>'link-id']
                    )?>
                </td>

                <td><?=$e['data_inicio']?></td>

                <td><?=$e['data_fim']?></td>

                <td>
                    <?php foreach($Livro as $l) : ?>
                        <?php if($e['id_livro'] == $l['id']) : ?>
                            <?=$l['isbn']?>
                        <?php endif ?>
                    <?php endforeach ?>
                </td>

                <td>
                    <?php foreach($Usuario as $u) : ?>
                        <?php if($e['id_usuario'] == $u['cpf']) : ?>
                            <?=$u['nome']?>
                        <?php endif ?>
                    <?php endforeach ?>
                </td>

            </tr>

        <?php endforeach ?>

        </tbody>

    </table>

</div>

</body>
</html>