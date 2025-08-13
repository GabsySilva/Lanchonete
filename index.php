<!doctype html>
<html lang="pt-BR">
	<head>
		<meta charset="utf-8">
		<title>Exercício Lanchonete</title>
        <!-- Exercicio elabore uma pagina em php para montar um lanche e calcular o valor a ser cobrado do cliente. -->
	</head>
	<body>
        <form action="" method="POST">
            <div>

                <select name="lanche" id="lanche">

                    <option value="0.00">---Escolha seu lanche---</option>

                    <option value="4.50">X-Burguer - R$4,50</option>

                    <option value="6.00">X-Frango R$6,00</option>

                    <option value="8.50">X-Tudo - R$8,50</option>

                    <option value="5.00">X-Salada - R$5,00</option>

                </select>
                <br>

            </div>

            <div>
                
                <p>Bebida:</p>
                <input type="radio" id="cocaCola" name="bebida" value="2.50">
                <label for="html">Coca cola - R$2,50</label><br>

                <input type="radio" id="sucoDeLaranja" name="bebida" value="1.90">
                <label for="sucoDeLaranja">Suco de Laranja - R$1,90</label><br>

                <input type="radio" id="fanta" name="bebida" value="2.20">
                <label for="fanta">Fanta - R$2,20</label><br>

                <input type="radio" id="guarana" name="bebida" value="2.50">
                <label for="guarana">Guaraná - R$2,50</label>
                <br>

            </div>

            <div>

                <p>Adicionais:</p>
                <input type="checkbox" id="egg" name="adicionalEgg" value="0.50">
                <label for="egg">Egg - R$0,50</label><br>

                <input type="checkbox" id="bacon" name="adicionalBacon" value="1.50">
                <label for="bacon"> Bacon - R$1,50</label><br>

                <input type="checkbox" id="calabresa" name="adicionalCalabresa" value="1.20">
                <label for="calabresa"> Calabresa - R$1,20</label><br>

                <input type="checkbox" id="maionese" name="adicionalMaionese" value="0.30">
                <label for="maionese"> Maionese - R$0,30</label><br>
                <br>

            </div>

            <div>
                
                <button type="submit">Calcular</button>

                <?php

                    @$lanche = $_POST["lanche"];
                    @$bebida = $_POST["bebida"];
                    @$adicionalEgg = $_POST["adicionalEgg"];
                    @$adicionalBacon = $_POST["adicionalBacon"];
                    @$adicionalCalabresa = $_POST["adicionalCalabresa"];
                    @$adicionalMaionese = $_POST["adicionalMaionese"];
                    @$total = $lanche + $bebida + $adicionalEgg + $adicionalBacon + $adicionalCalabresa + $adicionalMaionese;
                    
                ?>  

                <p>Total:</p>
                <input type="text" id="total" name="total" value="<?php echo $total; ?>" readonly> 

            </div>
        </form>
	</body>
</html>

