<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Autores</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family: Arial, sans-serif;
    }

    body{
        background:#4338CA;
        padding:30px;
    }

    .container{
        max-width:800px;
        margin:auto;
        background:#fff;
        padding:25px;
        border-radius:15px;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }

    h2{
        color:#4338CA;
        text-align:center;
        margin-bottom:20px;
    }

    h3{
        color:#4338CA;
        margin-top:20px;
        margin-bottom:10px;
    }

    .btn-home{
        display:inline-block;
        background:#DDD6FE;
        color:#FFFFFF;
        text-decoration:none;
        padding:10px 15px;
        border-radius:8px;
        font-weight:bold;
        margin-bottom:15px;
        transition:.3s;
    }

    .btn-home:hover{
        background:#FFFFFF;
        color:white;
    }

    form{
        display:flex;
        gap:10px;
        align-items:center;
        flex-wrap:wrap;
    }

    input[type="text"]{
        flex:1;
        min-width:250px;
        padding:10px;
        border:1px solid #ccc;
        border-radius:8px;
    }

    button{
        background:#EEF2FF;
        border:none;
        padding:10px 15px;
        border-radius:8px;
        cursor:pointer;
        font-weight:bold;
        transition:.3s;
    }

    button:hover{
        background:#E5E7EB;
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
        border-bottom:1px solid #3e1572;
    }

    tr:nth-child(even){
        background:#f9f9f9;
    }

    .autor-link{
        color:#4CAF50;
        font-weight:bold;
        text-decoration:none;
    }

    .autor-link:hover{
        text-decoration:underline;
    }

    hr{
        margin:15px 0;
        border:1px solid #35adf3;
    }
</style>
</head>
<body>

<div class="container">

    <h2>📚 Autor</h2>

    <?=
        anchor(
            'HomeController/index',
            '🏠 Home',
            ['class' => 'btn-home']
        )
    ?>

    <hr>

    <h3>➕ Novo Autor</h3>

    <?=form_open('AutorController/salvar/')?>

        <label><strong>Nome:</strong></label>

        <input
            type="text"
            name="nome"
            placeholder="Digite o nome do autor"
            required
        >

        <button type="submit">
            Cadastrar
        </button>

    <?=form_close()?>

    <h3>📋 Lista de Autores</h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
            </tr>
        </thead>

        <tbody><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Autores</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family: Arial, sans-serif;
    }

    body{
        background:#E5E7EB;
        padding:30px;
    }

    .container{
        max-width:800px;
        margin:auto;
        background:#fff;
        padding:25px;
        border-radius:15px;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }

    h2{
        color:#4F46E5;
        text-align:center;
        margin-bottom:20px;
    }

    h3{
        color:#4F46E5;
        margin-top:20px;
        margin-bottom:10px;
    }

    .btn-home{
        display:inline-block;
        background:#E5E7EB;
        color:#333;
        text-decoration:none;
        padding:10px 15px;
        border-radius:8px;
        font-weight:bold;
        margin-bottom:15px;
        transition:.3s;
    }

    .btn-home:hover{
        background:#000000;
        color:blak;
    }

    form{
        display:flex;
        gap:10px;
        align-items:center;
        flex-wrap:wrap;
    }

    input[type="text"]{
        flex:1;
        min-width:250px;
        padding:10px;
        border:1px solid #416672;
        border-radius:8px;
    }

    button{
        background:#DB2777;
        border:none;
        padding:10px 15px;
        border-radius:8px;
        cursor:pointer;
        font-weight:bold;
        transition:.3s;
    }

    button:hover{
        background: 	#9400D3;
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
        border-bottom:1px solid #000000;
    }

    tr:nth-child(even){
        background:#f9f9f9;
    }

    .autor-link{
        color:#4CAF50;
        font-weight:bold;
        text-decoration:none;
    }

    .autor-link:hover{
        text-decoration:underline;
    }

    hr{
        margin:15px 0;
        border:1px solid #000000;
    }
</style>
</head>
<body>

<div class="container">

    <h2>📚 Autor</h2>

    <?=
        anchor(
            'HomeController/index',
            '🏠 Home',
            ['class' => 'btn-home']
        )
    ?>

    <hr>

    <h3>➕ Novo Autor</h3>

    <?=form_open('AutorController/salvar/')?>

        <label><strong>Nome:</strong></label>

        <input
            type="text"
            name="nome"
            placeholder="Digite o nome do autor"
            required
        >

        <button type="submit">
            Cadastrar
        </button>

    <?=form_close()?>

    <h3>📋 Lista de Autores</h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($autores as $a) : ?>
                <tr>
                    <td><?=$a['id']?></td>

                    <td>
                        <?=anchor(
                            'AutorController/editar/'.$a['id'],
                            $a['nome'],
                            ['class' => 'autor-link']
                        )?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Autores</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family: Arial, sans-serif;
    }

    body{
    background: linear-gradient(135deg, #4368df, #9665ca);
    padding:30px;
}

.container{
    max-width:800px;
    margin:auto;
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(79,70,229,0.15);
}

h2{
    color:#4F46E5;
    text-align:center;
    margin-bottom:20px;
}

h3{
    color:#7C3AED;
    margin-top:20px;
    margin-bottom:10px;
}

.btn-home{
    display:inline-block;
    background:linear-gradient(135deg,#4F46E5,#7C3AED);
    color:white;
    text-decoration:none;
    padding:10px 15px;
    border-radius:8px;
    font-weight:bold;
    margin-bottom:15px;
    transition:.3s;
}

.btn-home:hover{
    background:linear-gradient(135deg,#7C3AED,#7C3AED);
    transform:translateY(-2px);
}

input[type="text"]{
    flex:1;
    min-width:250px;
    padding:10px;
    border:1px solid #9187b9;
    border-radius:8px;
}

input[type="text"]:focus{
    outline:none;
    border-color:#4F46E5;
    box-shadow:0 0 8px rgba(79,70,229,0.3);
}

button{
    background:linear-gradient(135deg, #1E90FF, #4169E1);
    color:white;
    border:none;
    padding:10px 15px;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
    transition:.3s;
}

button:hover{
    background:linear-gradient(135deg, #1E90FF, #4169E1);
    transform:translateY(-2px);
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
    overflow:hidden;
    border-radius:10px;
}

th{
    background:linear-gradient(135deg,#4F46E5,#7C3AED);
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #E5E7EB;
}

tr:nth-child(even){
    background:#1E90FF;
}

tr:hover{
    background:#1E90FF;
}

.autor-link{
    color:#4F46E5;
    font-weight:bold;
    text-decoration:none;
}

.autor-link:hover{
    color:#7C3AED;
    text-decoration:underline;
}

hr{
    margin:15px 0;
    border:1px solid #DDD6FE;
}
</style>
</head>
<body>

<div class="container">

    <h2>📚 Autor</h2>

    <?=
        anchor(
            'HomeController/index',
            '🏠 Home',
            ['class' => 'btn-home']
        )
    ?>

    <hr>

    <h3>➕ Novo Autor</h3>

    <?=form_open('AutorController/salvar/')?>

        <label><strong>Nome:</strong></label>

        <input
            type="text"
            name="nome"
            placeholder="Digite o nome do autor"
            required
        >

        <button type="submit">
            Cadastrar
        </button>

    <?=form_close()?>

    <h3>📋 Lista de Autores</h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($autores as $a) : ?>
                <tr>
                    <td><?=$a['id']?></td>

                    <td>
                        <?=anchor(
                            'AutorController/editar/'.$a['id'],
                            $a['nome'],
                            ['class' => 'autor-link']
                        )?>
                    </td>
                </tr>
            <?php endforeach ?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Autores</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family: Arial, sans-serif;
    }

    body{
        background:#f4fff4;
        padding:30px;
    }

    .container{
        max-width:800px;
        margin:auto;
        background:#fff;
        padding:25px;
        border-radius:15px;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }

    h2{
        color:#4CAF50;
        text-align:center;
        margin-bottom:20px;
    }

    h3{
        color:#4CAF50;
        margin-top:20px;
        margin-bottom:10px;
    }

    .btn-home{
        display:inline-block;
        background:#FFF176;
        color:#333;
        text-decoration:none;
        padding:10px 15px;
        border-radius:8px;
        font-weight:bold;
        margin-bottom:15px;
        transition:.3s;
    }

    .btn-home:hover{
        background:#81C784;
        color:white;
    }

    form{
        display:flex;
        gap:10px;
        align-items:center;
        flex-wrap:wrap;
    }

    input[type="text"]{
        flex:1;
        min-width:250px;
        padding:10px;
        border:1px solid #ccc;
        border-radius:8px;
    }

    button{
        background:#FFF176;
        border:none;
        padding:10px 15px;
        border-radius:8px;
        cursor:pointer;
        font-weight:bold;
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
    }

    td{
        padding:12px;
        border-bottom:1px solid #ddd;
    }

    tr:nth-child(even){
        background:#f9f9f9;
    }

    .autor-link{
        color:#4CAF50;
        font-weight:bold;
        text-decoration:none;
    }

    .autor-link:hover{
        text-decoration:underline;
    }

    hr{
        margin:15px 0;
        border:1px solid #e0e0e0;
    }
</style>
</head>
<body>

<div class="container">

    <h2>📚 Autor</h2>

    <?=
        anchor(
            'HomeController/index',
            '🏠 Home',
            ['class' => 'btn-home']
        )
    ?>

    <hr>

    <h3>➕ Novo Autor</h3>

    <?=form_open('AutorController/salvar/')?>

        <label><strong>Nome:</strong></label>

        <input
            type="text"
            name="nome"
            placeholder="Digite o nome do autor"
            required
        >

        <button type="submit">
            Cadastrar
        </button>

    <?=form_close()?>

    <h3>📋 Lista de Autores</h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($autores as $a) : ?>
                <tr>
                    <td><?=$a['id']?></td>

                    <td>
                        <?=anchor(
                            'AutorController/editar/'.$a['id'],
                            $a['nome'],
                            ['class' => 'autor-link']
                        )?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>

    </table>

</div>

</body>
</html>
        </tbody>

    </table>

</div>

</body>
</html>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>

    </table>

</div>

</body>
</html>
            <?php foreach($autores as $a) : ?>
                <tr>
                    <td><?=$a['id']?></td>

                    <td>
                        <?=anchor(
                            'AutorController/editar/'.$a['id'],
                            $a['nome'],
                            ['class' => 'autor-link']
                        )?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>

    </table>

</div>

</body>
</html>