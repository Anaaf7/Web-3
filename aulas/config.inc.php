<?php
/*Conectar com o banco de dados
dns => IP do banco de dados
usuario =: nome do usuario do banco
senha => senha do usuario do banco*/

define('usuario','root');
define('senha','1234');
define('host','localhost');
define('porta','3306');
define('bd','escola');
define('dsn','mysql:host='.host.';port='.porta.';dbname='.bd);

?>