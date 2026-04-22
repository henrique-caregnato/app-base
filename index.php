<html>
    <head>
        <meta charset="utf-8">
    </head>
    <body>
        <header>
            <h1>Ecommercer Brasil</h1>
            <a href="#" id="home">Home</a>
            <a href="#" id="destaques"> Destaques</a>
        </head>
        <div id="main">
            <div id="conteudo"></div>
            <div id="esquerda">
                <p><strong>Bem vindo a nossa Loja!</strong></p>
                <p>Você pode pesquisar por itens clicando no botão abaixo</p>

                <form name="pesquisar">
                    <input type="text" name="texto">
                    <input type="button" name="btn" value="pesquisar">
                </form>
            </div>
            <div id="rodape">Todos os direitos reservados</div>
        </div>

        <script>
            document.getElementById("home").onclick = function(evento){
                evento.preventDefault();
                request("home.php",exibir);
            }
            document.getElementById("destaques").onclick = function(evento){
                evento.preventDefault();
                request("destaques.php",exibir);
            }
            //exibe o conteudo da pagina
            function exibir(conteudo){
                document.getElementById("conteudo").innerHTML = conteudo;
            }
            //requisicao json
            function request(url,fun){
                var ajax = new XMLHttpRequest();
                ajax.open("get",url,true);
                ajax.onreadystatechange = function(){
                    if(ajax.readyState == 4 && ajax.status == 200){
                        var conteudo = ajax.responseText;
                        fun(conteudo);
                        //pushSate é utilizado para salvar 
                        history.pushState({conteudo: conteudo}, "", url);
                    }
                }
                ajax.send();               
            }
            //window pop state é utilizada para chamar o estado salvo
            window.onpopstate = function(evento){
                if(evento.state)
                    exibir(evento.state.conteudo);
            }
        </script>

        <style>
            input[type="text"]{margin-left:10px;}
            input[type="button"]{display:block;margin:10px 0 0 10px;}
            header{width:800px;margin-left:auto;margin-right:auto;}
            #main{width:800px;margin-left:auto;margin-right:auto;}
            #conteudo{width:500px;height:400px;background-color:#aabbcc;float:left;}
            #conteudo:after{content:"";display:block;clear:both;}
            #esquerda{width:300px;height:400px;background-color:#aacccc;margin-left:500px;}
            #rodape{width:800px;height:50px;background-color:#aaccdd;}
        </style>
    </body>
</html>