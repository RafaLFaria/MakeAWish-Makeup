
<?php
    $servidor = "localhost:3306";
    $usuario = "root";
    $senha = "root";
    $dbname = "makeawish";
    //cria a conexão
    $con = mysqli_connect($servidor, $usuario, $senha, $dbname);
    //verifica a conexão
    if (!$con) {
        die("Conexão falhou: " . mysqli_connect_error());
    }
    

    

    ?>