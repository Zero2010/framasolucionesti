<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $smtpServer = "c2002823.ferozo.com";  // Asegúrate de que este sea el servidor correcto
    $smtpPort = 465;  // Usar el puerto 465 para SSL/TLS
    $smtpUser = "contacto@framasolucionesti.com";
    $smtpPassword = "/@/10Jul1982";

    // Obtener datos del formulario
    $nombre = htmlspecialchars($_POST['nombre']);
    $telefono = htmlspecialchars($_POST['telefono']);
    $email = htmlspecialchars($_POST['email']);
    $asunto = htmlspecialchars($_POST['title']);
    $contenido = htmlspecialchars($_POST['content']);

    // Conectar al servidor SMTP con SSL/TLS usando stream_socket_client()
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true, // Para aceptar certificados autofirmados
        ]
    ]);

    $socket = stream_socket_client(
        "ssl://$smtpServer:$smtpPort",
        $errno,
        $errstr,
        10,  // Timeout de 10 segundos
        STREAM_CLIENT_CONNECT,
        $context
    );

    if (!$socket) {
        echo "<script>alert('Error: No se pudo conectar al servidor SMTP.\\nDetalles: $errstr (Código: $errno)'); window.location.href='http://www.framasolucionesti.com';</script>";
        exit;
    }

    // Leer la respuesta del servidor
    fgets($socket, 1024); // Respuesta del servidor

    // Enviar HELO (saludo inicial)
    fputs($socket, "EHLO " . $smtpServer . "\r\n");
    fgets($socket, 1024); // Respuesta HELO

    // Solicitar autenticación
    fputs($socket, "AUTH LOGIN\r\n");
    fgets($socket, 1024); // Respuesta AUTH LOGIN

    // Enviar el nombre de usuario codificado en base64
    fputs($socket, base64_encode($smtpUser) . "\r\n");
    fgets($socket, 1024); // Respuesta usuario

    // Enviar la contraseña codificada en base64
    fputs($socket, base64_encode($smtpPassword) . "\r\n");
    fgets($socket, 1024); // Respuesta contraseña

    // Componer el mensaje de correo
    $from = $smtpUser;
    
    // Cambia aquí para enviar a contacto@framasolucionesti.com
    $to = "contacto@framasolucionesti.com"; 

    // Asunto y cuerpo del mensaje en formato HTML
    $subject = "$asunto (Enviado por: $nombre)";
    
   // Cuerpo del mensaje en HTML
   $body = "
   <html>
   <head>
       <title>Nuevo Mensaje de Contacto</title>
       <style>
           body { font-family: Arial, sans-serif; }
           .container { width: 80%; margin: auto; }
           h2 { color: #333; }
           p { margin: 5px 0; }
           .info { background-color: #f9f9f9; padding: 10px; border-radius: 5px; }
       </style>
   </head>
   <body>
       <div class='container'>
           <h2>Nuevo Mensaje de Contacto</h2>
           <div class='info'>
               <p><strong>Nombre:</strong> $nombre</p>
               <p><strong>Teléfono:</strong> $telefono</p>
               <p><strong>Email:</strong> $email</p>
               <p><strong>Contenido:</strong></p>
               <p>$contenido</p>
           </div>
       </div>
   </body>
   </html>";

   // Enviar MAIL FROM
   fputs($socket, "MAIL FROM:<$from>\r\n");
   fgets($socket, 1024); // Respuesta MAIL FROM

   // Enviar RCPT TO
   fputs($socket, "RCPT TO:<$to>\r\n");
   fgets($socket, 1024); // Respuesta RCPT TO

   // Agregar copias a los otros destinatarios
   fputs($socket, "RCPT TO:<francisco.silva@framasolucionesti.com>\r\n");
   fgets($socket, 1024); // Respuesta RCPT TO para Francisco
   
   fputs($socket, "RCPT TO:<mario.isla@framasolucionesti.com>\r\n");
   fgets($socket, 1024); // Respuesta RCPT TO para Mario

   // Enviar DATA
   fputs($socket, "DATA\r\n");
   fgets($socket, 1024); // Respuesta DATA

   // Componer el mensaje completo con cabeceras para HTML
   $message = "Subject: $subject\r\n";
   $message .= "To: $to\r\n";
   $message .= "Cc: francisco.silva@framasolucionesti.com\r\n"; 
   $message .= "Cc: mario.isla@framasolucionesti.com\r\n"; 
   $message .= "From: $from\r\n";
   $message .= "MIME-Version: 1.0\r\n";
   $message .= "Content-Type: text/html; charset=UTF-8\r\n";
   $message .= "\r\n"; // Separador de cabeceras y cuerpo
   $message .= "$body\r\n";
   $message .= "\r\n.\r\n";  // Finalizar el mensaje

   // Enviar el mensaje
   fputs($socket, $message);
   
   if (fgets($socket, 1024) === false) { 
       echo "<script>alert('Lo sentimos, ha ocurrido un error al enviar su mensaje.\\nPor favor, intente nuevamente más tarde.'); window.location.href='http://www.framasolucionesti.com/contact.html';</script>";
   } else {
       echo "<script>alert('¡Éxito! Su correo ha sido enviado exitosamente.\\nGracias por contactarnos.'); window.location.href='http://www.framasolucionesti.com';</script>";
   }

   // Enviar el comando QUIT para cerrar la conexión
   fputs($socket, "QUIT\r\n");
   fclose($socket);
} else {
   echo "<p>No se ha enviado ningún dato.</p>";
}
?>
