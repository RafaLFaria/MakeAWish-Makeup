<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

    <!-- title -->
    <title>Login</title>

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
            <header class="mt-150" style="margin-left: 25%;">
                <h1 style="color: white; position: relative; z-index: 2;">Log<span class="brasika"
                        style="color: #cb6be9;">in</span></h1>
            </header>
        </div>
        <div class="register-form">
            <header class="mt-5 mb-5" style="margin-left: 13%;">
                <h1 class="cstucker" style="color:rgb(54, 0, 92); font-weight: 200;">Entre</h1>

            </header>
            <div class="register-inputs" style="margin-top: 80px;">
                <form method="POST">
                    <h5 class="register-input-title">Insira o seu <span style="color: #cb6be9;">e-mail</span> </h5> <br>
                    <input class="register-input" type="text" name="email" id="email-cliente"
                        placeholder="E-mail"><br>
                    <h5 class="register-input-title">Insira a sua <span style="color: #cb6be9;">senha</span> </h5> <br>
                    <input class="register-input" type="text" name="senha" id="senha-cliente"
                        placeholder="Senha"><br>
                    <a href="compras.php" class="boxed-btn mt-5">
                        Entrar<!--<input type="submit" class="boxed-btn">--></a>
                </form>

                <?php
                // Conexão com o banco de dados (substitua pelos seus dados)
                include 'conecta.php';

                try {
                    // Conecta ao banco de dados
                    include 'conecta.php';


                    // Verifica se o formulário foi enviado
                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        // Obtém e sanitiza os dados do formulário
                        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
                        $senha = filter_input(INPUT_POST, 'senha');

                        if ($email && $senha) {
                            // Consulta para verificar se o usuário existe e obter os dados
                            $sql = "SELECT id, nome, senha FROM cliente WHERE email = $email";
                            $stmt = $pdo->prepare($sql);
                            $stmt->execute([':email' => $email]);

                            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

                            if ($usuario) {
                                // Verifica se a senha está correta
                                if (password_verify($senha, $usuario['senha'])) {
                                    // Inicia a sessão e armazena informações do usuário
                                    session_start();
                                    $_SESSION['usuario_id'] = $usuario['id'];
                                    $_SESSION['usuario_nome'] = $usuario['nome'];

                                    echo "Login realizado com sucesso! Bem-vindo, " . htmlspecialchars($usuario['nome']) . ".";
                                    // Redireciona para a página desejada (ex.: compras.php)

                                    // Verifica se o HTTP_REFERER está definido
                                    if (isset($_SERVER['HTTP_REFERER'])) {
                                        // Redireciona para a página anterior
                                        header("Location: " . $_SERVER['HTTP_REFERER']);
                                        exit();
                                    } else {
                                        // Caso o REFERER não esteja disponível, redireciona para uma página padrão
                                        header("Location: index.php"); // Substitua pelo caminho desejado
                                        exit();
                                    }
                                } else {
                                    echo "Senha incorreta.";
                                }
                            } else {
                                echo "Usuário não encontrado.";
                            }
                        } else {
                            echo "Preencha todos os campos corretamente.";
                        }
                    }
                } catch (PDOException $e) {
                    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
                }
                ?>

            </div>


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