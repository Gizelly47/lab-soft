<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:linear-gradient(135deg,#EEF2FF,#F3E8FF);
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    padding:20px;
}

.container{
    width:100%;
    max-width:500px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(79,70,229,.15);
}

h2{
    background:linear-gradient(135deg,#4F46E5,#7C3AED);
    color:white;
    text-align:center;
    padding:15px;
    border-radius:10px;
    margin-bottom:15px;
}

hr{
    margin-bottom:20px;
    border:1px solid #DDD6FE;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#4F46E5;
}

input[type="text"]{
    width:100%;
    padding:10px;
    border:1px solid #C4B5FD;
    border-radius:8px;
    margin-bottom:15px;
}

input[type="text"]:focus{
    outline:none;
    border-color:#7C3AED;
    box-shadow:0 0 8px rgba(124,58,237,.25);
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
    font-weight:bold;
    cursor:pointer;
    text-decoration:none;
    transition:.3s;
}

button{
    background:linear-gradient(135deg,#4F46E5,#7C3AED);
    color:white;
}

button:hover{
    background:linear-gradient(135deg,#4338CA,#6D28D9);
}

.btn-voltar{
    background:linear-gradient(135deg,#7C3AED,#4F46E5);
    color:white;
}

.btn-voltar:hover{
    background:linear-gradient(135deg,#6D28D9,#4338CA);
}