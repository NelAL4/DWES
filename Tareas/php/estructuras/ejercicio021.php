<!DOCTYPE html>
<html lang="en">
<head>
</head>
<body>
    <?php
        $colores = array("negro", "rojo", "azul");
        $colores[] = "Morado";
        $colores[] = "verde";
        var_dump($colores); //da mas info sobre cada elemento
        echo "<br>";
        print_r($colores);
    ?>
</body>
</html>