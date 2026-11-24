<!DOCTYPE html>
<html lang="en">
<head>
</head>
<body>
    <?php
        $coches = array ("marca" => "toyota", "modelo"=>"corolla");
        $coches["color"] = "Negro mate";
        $coches += ["año" => 2026]; //modifica array
        $coches + ["año" => 2026]; //devuelve nuevo array
        //var_dump($coches);
        print_r($coches);
    ?>
</body>
</html>