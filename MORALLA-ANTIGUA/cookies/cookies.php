<?php
/*
Una cooke es un pequeño de fragmento de texto que el servidor encia al navegador y este lo almacena.
El navegador le envía la cookie, de nuevo, al servidor, con una solicitud http.
Por este motivo, se piede recuperar información posteriormente.
Las cookies son ideales para almacenar información que se puede recuperar posteriormente:
    - Nombre de usuario
    - Estado de inicio de sesion
    - Contenido del carrito de la compra
    - Preferencia del idioma
    - Seguimiento de la actividad del ususario
*/

/*
1. Crear cookie:

    Función setcookie(name, value, expire, path, domain, secure, httponly);

    Parámetros:
    - name (obligatorio): Nombre de la cookie
    - value (opcionla): Valor de la cookie.
    - expire (opcional): Cadudcidad de la cookie
    - path (opcional): Ruta del servidor de la cookie
    - domain (opcional): Dominio de la cookie
    - secure(opcional): La cookie solamente de puede transmitir a través de una conexión HTTPS (segura)
    - htttponly (opcional): si esta en true indica que solamente se puede acceder a ella a través de HTTP

Nota:
    A la Funcion setcookie() hay que llamaral antes de que se envie cualequier resultado,
    ya que las cookiers forman parete del encabezado HTTP.
*/

/*
2. Recuperar cookie

    La variable superglobal $_COOKIE nos permite recuperar el valor de una cookie
*/

$cookiename = "username";
$cookievalue = "Pepe";

/*-> Crear cookie */
setcookie($cookiename, $cookievalue);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies</title>
</head>
<body>
<?php
    id (isset($_COOKIE[$cookiename])) {
        echo "Cookie: " . $cookiename . "establecida en el cliente <br>";
        echo "Valor: " . htmlspecialchars($_COOKIE[$cookiename]);
    } else {
        echo "Cookies: " . $cookiename . " no está en el cliente <br>"
    }
?>
</body>
</html>