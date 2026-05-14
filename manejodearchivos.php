<?php
/*
manejo de archivos
fopen w- escribe
        a-añade
        r-lee


fopen (nombre-archivo-forma,apertura);
fcloese (nombre,archivo);
fwrite (nombre-archivo,que-se-escribe);
*/



$archivo = fopen("miarchivo.txt" , "a");
if($archivo){
    fwrite($archivo,"hola \n");
    fclose($archivo);
    echo "se guardo correctamente";
    }




if (isset ($_POST['enviar'])){
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $archivo = fopen("miarchivo.txt" , "a");
    if($archivo){
        $nombrecompleto = $nombre . " " . $apellido . "\n";
        fwrite($archivo,$nombrecompleto);
        fclose($archivo);
        echo "se creo correctamente";
        }
}