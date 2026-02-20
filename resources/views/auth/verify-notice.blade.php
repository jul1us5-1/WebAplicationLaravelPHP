
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="icon.png">
    @vite(['resources/css/auth/styleVerify-notice.css'])
    <title>Login</title>
</head>
<body>
    @if(session('acceso_permitido'))
        <div class="contenedor">
            <h1>¡Casi listo!</h1>
            <p>Hemos enviado un enlace de confirmación a tu correo.</p>
            <a href="{{ route('login') }}">Volver al Login</a>
        </div>
    @else
        <script>window.location = "{{ route('login') }}";</script>
        <h1>403 - Acceso Denegado</h1>
    @endif
</body>
</html>