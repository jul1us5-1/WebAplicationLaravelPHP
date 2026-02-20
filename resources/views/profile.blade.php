<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/style_perfil.css'])
    <link rel="icon" href="icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>Mi Perfil - Servissana</title>
</head>
<body>

    <header class="cabecera">
        <div class="logo">Servissana</div>
        <nav class="navbar">
            <a href="{{route('dashboard')}}">Control Panel</a>
        </nav>
    </header>

    <main class="contenedor-perfil">
        <div class="tarjeta-perfil">
            <div class="avatar-seccion">
                <div class="avatar-circulo">
                    {{ strtoupper(substr($user->fullname, 0, 1)) }}
                </div>
                <h2>¡Hola, {{$user->fullname}}!</h2>
                <p class="rol">Usuario Registrado</p>
            </div>

            <div class="info-seccion">
                <h3>Información de la Cuenta</h3>
                <div class="dato">
                    <label>Fullname:</label>
                    <span>{{$user->fullname}}</span>
                </div>
                <div class="dato">
                    <label>Username:</label>
                    <span>{{$user->username}}</span>
                </div>
                <div class="dato">
                    <label>Id:</label>
                    <span>
                        {{$user->id}}
                    </span>
                </div>
                <div class="dato">
                    <label>Fecha de creacion:</label>
                    <span>{{ $user->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="dato">
                    <label>Estado de sesión:</label>
                    <span class="tag-activo">Activo</span>
                </div>
            </div>
            <div class="acciones">
                <a href="{{ route('profile.edit') }}">
                    <button type="button" class="btn-editar">Editar Perfil</button>
                </a>
            </div>
        </div>
        <div id="feed" class="muro-usuario">
            @forelse($publicaciones as $post)
                <div class="post-card">
                    <div class="post-header">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->fullname) }}&background=random&color=fff" class="avatar-mini" alt="User">
                        <div class="post-info">
                            <span class="post-author">{{ $post->user->fullname }}</span>
                            <span class="post-date">
                                {{ $post->created_at->diffForHumans() }} 
                                <i class="fas fa-globe-americas" style="font-size: 10px; margin-left: 5px;"></i>
                            </span>
                        </div>
                        @if(auth()->id() == $post->user_id)
                        <div class="post-options">
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de querer eliminar esto?');">
                                @csrf
                                @method('DELETE') <button type="submit" class="btn-delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                    <div class="post-body">
                        <p>{{ $post->contenido }}</p>
                    </div>

                    @if($post->archivo)
                        <div class="post-img-container">
                            @php
                                $extension = pathinfo($post->archivo, PATHINFO_EXTENSION);
                                $esVideo = in_array(strtolower($extension), ['mp4', 'mov', 'avi', 'webm']);
                            @endphp

                            @if($esVideo)
                                <video width="100%" controls style="border-radius: 8px; margin-top: 10px;">
                                    <source src="{{ asset('storage/' . $post->archivo) }}" type="video/{{ $extension }}">
                                    Tu navegador no soporta videos.
                                </video>
                            @else
                                <img src="{{ asset('storage/' . $post->archivo) }}" alt="Post image">
                            @endif
                        </div>
                    @endif

                    <div class="post-footer">
                        <button class="btn-interact"><i class="far fa-thumbs-up"></i> Me gusta</button>
                        <button class="btn-interact"><i class="far fa-comment-alt"></i> Comentar</button>
                        <button class="btn-interact"><i class="fas fa-share"></i> Compartir</button>
                    </div>
                </div>
            @empty
                <div class="no-posts">
                    <i class="fas fa-newspaper"></i>
                    <h3>Aún no hay publicaciones</h3>
                    <p>¡Postea algo en Servissana!</p>
                </div>
            @endforelse
        </div>
    </main>
<script src="perfil.js"></script>
</body>
</html>