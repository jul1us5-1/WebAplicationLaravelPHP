<!DOCTYPE html>
<html>
<head>
    <title>Activar Cuenta</title>
</head>
<body style="font-family: sans-serif;">
    <h2>¡Hola! Gracias por registrarte.</h2>
    <p>Para poder iniciar sesión, necesitas confirmar tu correo electrónico.</p>
    
    <p>Haz clic en el siguiente enlace:</p>
    
    <a href="{{ route('activation.process', $token) }}" 
       style="background-color: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
       Confirmar mi cuenta
    </a>

    <p>Si el botón no funciona, copia este link: {{ route('activation.process', $token) }}</p>
</body>
</html>