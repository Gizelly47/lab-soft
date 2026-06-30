<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Principal</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background: linear-gradient(135deg, #ffffff, #7C3AED);
            padding:20px;
        }

        .container{
            width:380px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius:20px;
            padding:35px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        h1{
            text-align:center;
            color:#4F46E5;
            margin-bottom:25px;
            font-size:28px;
            font-weight:700;
        }

        ul{
            list-style:none;
        }

        li{
            margin-bottom:15px;
        }

        a{
            display:block;
            text-decoration:none;
            text-align:center;
            padding:14px;
            border-radius:12px;
            background: linear-gradient(140deg, #0b69f7, #8B5CF6);
            color:white;
            font-weight:600;
            font-size:16px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(99, 102, 241, 0.3);
        }

        a:hover{
            transform: translateY(-3px);
            background: linear-gradient(135deg, #0b69f7, #8B5CF6);
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.4);
        }

        a:active{
            transform: scale(0.98);
        }

        .container::before{
            content:"";
            display:block;
            width:70px;
            height:5px;
            margin:0 auto 20px;
            border-radius:10px;
            background: linear-gradient(90deg, #4F46E5, #8B5CF6);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🚀 Menu do Sistema</h1>

    <ul>
        <?php foreach($lista as $item) : ?>
            <li>
                <?= anchor(
                    $item . 'Controller/index',
                    $item
                ) ?>
            </li>
        <?php endforeach ?>
    </ul>
</div>

</body>
</html>