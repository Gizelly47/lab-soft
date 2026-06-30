Troque todo o bloco `<style>` pelo código abaixo. Ele deixa o layout totalmente em **roxo e azul**, com **texto branco nos títulos e botões**:

```css
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

body{
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:450px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    color:#4F46E5;
    margin-bottom:15px;
}

hr{
    margin-bottom:20px;
    border:1px solid #C4B5FD;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#4F46E5;
}

input[type="text"]{
    width:100%;
    padding:12px;
    border:1px solid #C4B5FD;
    border-radius:8px;
    margin-bottom:20px;
    transition:.3s;
}

input[type="text"]:focus{
    outline:none;
    border-color:#7C3AED;
    box-shadow:0 0 8px rgba(124,58,237,0.3);
}

.botoes{
    display:flex;
    gap:10px;
}

button,
.btn-voltar{
    flex:1;
    padding:12px;
    border:none;
    border-radius:8px;
    text-align:center;
    text-decoration:none;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}


button{
    background:linear-gradient(135deg,#4F46E5,#7C3AED);
    color:white;
}

button:hover{
    background:linear-gradient(135deg,#4338CA,#6D28D9);
    transform:translateY(-2px);
}

.btn-voltar{
    background:linear-gradient(135deg,#7C3AED,#4F46E5);
    color:white;
}

.btn-voltar:hover{
    background:linear-gradient(135deg,#6D28D9,#4338CA);
    transform:translateY(-2px);
}





h2{
    text-align:center;
    color:white;
    background:linear-gradient(135deg,#4F46E5,#7C3AED);
    padding:12px;
    border-radius:10px;
    margin-bottom:15px;
}

