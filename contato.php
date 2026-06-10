<?php
//puxamos ototdo do siten(menu,css etc.)
include'header php';
?> <div style="text-aling/;center;margin-bottom: 30px,">
<h1>📞📞📱📲📲📴 fale com a guilda</h1>
<p>manda sua mensagen ou nos visite na nosso base em curitiba !</p>
</div>
<div style="diplay: flex; flex: wrap; justify-content: center; gap: 30px; padding;20px;">
    <div style="background: #2c3e50; pdding:20px; border-radius: 10px:300px: color: white;"> 
        <h3> envie seu pergaminho </3h>
<?php
        //a logica php do formulario 
        //verificar se o botão com o o nome "enviar_menssagem" foi clicado
        if (isset($_POST['enviar_mensagem'])){

// segurança nivel 1: htmlspecialchars limpa o texto para evitar ataque de hackers(XSS)
$noem = htmlspecialchars($_POST['nome_usuario']);
$email = htmlspecialchars($_POST['email-usuario']);

//aqui em u sitema real, enviaremos em e-mail de vordade eu salvarmos no banco de dados.
//por enquanto, vamos apenas dar o feedback visual:
echo "<div style="background: #27 ae60: padding: 10px: margin-bottom : 15 border-radius: 5pz:'>";
echo "mensagem recibida, ,strong>$nome/strong>!responderemono e-mail:$email.";
echo "</div>";

}
?> 
<from method="post"aciton="">
<label>seu nome: </label><br>
<input type= "text" name= "nome_usuario" required style = " width 90%;padding: 8px; margin: 5px 0 15px 0;"><br>

<label>seu e-mail: </label><br>
<input type="email" name= "email_usuario" required style = " width 90%;padding: 8px; margin: 5px 0 15px 0;"><br>

<label>seu mensagem: </label><br>
<textarea name="mensagem_usuario" rows= "4" required style = " width 90%;padding: 8px; margin: 5px 0 15px 0;"><br>

0;">< testarea><br>

<button type="submbit"name="eviar_mensagem" style="background:#f1c4of; color: #333; font- weight: bold; padding:10px; 100%; border: nome;cursor: pointer;">enviar mensagem </botton>
</form>
</div>
<div style=" background #ffff; padding:10px border-radius: width:400px border:2px solid #2c3c5o;">

<h3 style=" color #333; margin-top: 0; "> ⚽ nossa llocalização </h3>
<p style ="color :#666: font-siza: 0.9rem;"> curitiba, parana, brasil</p>

<iframe src= "https://WWW.google.com/maps/embed?pb= !1m18!1m12!1m3!1s115259.96766487574!2d-49.36294717141548!3d-25494951433290642!2m3!1f0!2f0!3f0!3m 


































