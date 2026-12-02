<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

    <!-- title -->
    <title>Cadastro de novo cliente</title>

    <!-- favicon -->
    <link rel="icon" type="image/png" href="assets/img/mw_definitiva.png">
    <!-- google font -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <!-- fontawesome -->
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <!-- bootstrap -->
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <!-- owl carousel -->
    <link rel="stylesheet" href="assets/css/owl.carousel.css">
    <!-- magnific popup -->
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <!-- animate css -->
    <link rel="stylesheet" href="assets/css/animate.css">
    <!-- mean menu css -->
    <link rel="stylesheet" href="assets/css/meanmenu.min.css">
    <!-- main style -->
    <link rel="stylesheet" href="assets/css/main.css">
    <!-- responsive -->
    <link rel="stylesheet" href="assets/css/responsive.css">

</head>

<body class="register-body" cz-shortcut-listen="true">
    <!--PreLoader-->
    <div class="loader">
        <div class="loader-inner">
            <div class="circle"></div>
        </div>
    </div>
    <!--PreLoader Ends-->
    <div class="d-flex register-container">
        <div class="register-img">
            <header>
                <h1 class="mt-5" style="color: white; position: relative; z-index: 2;">Cadastro de <span class="brasika"
                        style="color: #cb6be9;">clientes</span></h1>
            </header>
        </div>
        <div class="register-form">
            <header class="mt-5 mb-5" style="margin-left: 13%;">
                <h2 class="cstucker" style="color:rgb(54, 0, 92); font-weight: 200;">Registre-se</h2>

            </header>
            <div class="register-inputs">
                <form method="POST">
                    <h5 class="register-input-title">Insira o seu <span style="color: #cb6be9;">nome completo</span>
                    </h5><br>
                    <input class="register-input" type="text" name="Nome" id="nome-cliente" placeholder="Seu nome"><br>
                    <div class="d-flex" style="gap: 60px;">
                        <h5 class="register-input-title">Insira o seu <span style="color: #cb6be9;">CPF</span></h5>
                        <h5 class="register-input-title " style="margin-bottom: 10px;"> Insira sua <span
                                style="color: #cb6be9;">idade</span></h5><br>
                    </div>
                    <input class="register-input" type="text" name="CPF" id="cpf-cliente" placeholder="Seu CPF"
                        style="width: 50%;">
                    <input class="register-input breaker-mobile" type="text" name="idade" id="idd_cliente"
                        placeholder="Sua idade"><br>
                    <h5 class="register-input-title">Insira o seu <span style="color: #cb6be9;">e-mail</span> </h5> <br>
                    <input class="register-input" type="text" name="email" id="email-cliente"
                        placeholder="Seu e-mail"><br>
                    <a href="compras.php" class="boxed-btn mt-5">
                        Cadastrar!<!--<input type="submit" class="boxed-btn">--></a>
                </form>
            </div>
            <?php
// Conexão com o banco de dados (ajuste os valores conforme seu ambiente)
include 'conecta.php';

try {
    

    // Verifica se o formulário foi enviado
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Obtém os dados do formulário e realiza validações básicas
        $nome = filter_input(INPUT_POST, 'Nome');
        $cpf = filter_input(INPUT_POST, 'CPF');
        $idade = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT);
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

        // Verifica se todos os campos estão preenchidos
        if ($nome && $cpf && $idade && $email) {
            // Prepara o comando SQL para inserção
            $sql = "INSERT INTO cliente (nome, cpf, idade, email) VALUES (:nome, :cpf, :idade, :email)";
            $stmt = $pdo->prepare($sql);

            // Executa o comando com os dados do formulário
            $stmt->execute([
                ':nome' => $nome,
                ':cpf' => $cpf,
                ':idade' => $idade,
                ':email' => $email
            ]);

            echo "Cliente cadastrado com sucesso!";
        } else {
            echo "Preencha todos os campos corretamente.";
        }
    }
} catch (PDOException $e) {
    // Exibe erros de conexão ou execução
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}
?>


        </div>
    </div>


    <!-- jquery -->
    <script src="assets/js/jquery-1.11.3.min.js"></script>
    <!-- bootstrap -->
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <!-- count down -->
    <script src="assets/js/jquery.countdown.js"></script>
    <!-- isotope -->
    <script src="assets/js/jquery.isotope-3.0.6.min.js"></script>
    <!-- waypoints -->
    <script src="assets/js/waypoints.js"></script>
    <!-- owl carousel -->
    <script src="assets/js/owl.carousel.min.js"></script>
    <!-- magnific popup -->
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <!-- mean menu -->
    <script src="assets/js/jquery.meanmenu.min.js"></script>
    <!-- sticker js -->
    <script src="assets/js/sticker.js"></script>
    <!-- main js -->
    <script src="assets/js/main.js"></script>
</body>

</html>