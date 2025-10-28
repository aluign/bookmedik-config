<?php
// autoload.php
// 10 octubre del 2014
// esta funcion elimina el hecho de estar agregando los modelos man


spl_autoload_register(function ($class) {
    include_once $class . '.php';
});





?>
