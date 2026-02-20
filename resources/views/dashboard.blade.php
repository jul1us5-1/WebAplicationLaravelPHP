<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/styleDashboard.css'])
    <link rel="icon" href="icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>Control panel</title>
</head>
<body>
@if(! auth()->user()->esInvitado())
<nav class="navbar">
@else
<nav class="navbar guest-mode">
@endif
    <div class="nav-left">
        <p class="welcome">
            Hi, 
            @if(! auth()->user()->esInvitado())
                {{auth()->user()->fullname}}
            @else
                Guest
            @endif
        </p>
    </div>
    <ul class="nav-menu">
        @if(auth()->user()->id != 9999)
            <li><a href="{{ url('/profile') }}">Profile</a></li>    
            @if(auth()->user()->es_admin === true)
                <li><a href="manage_users.php">Manage users</a></li>
            @endif
            <li>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" id="logout" style="color:white;">
                        Log out
                    </button>
                </form>
            </li>
        @else
            <li>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit">
                        Log in (Exit Guest Mode)
                    </button>
                </form>
            </li>
            <li><a href="register.php">Sign up</a></li> 
        @endif
    </ul>
</nav>
<div class="main-feed">
        <section class="create-post-container">
            <div class="user-avatar">
                <img src="https://ui-avatars.com/api/?name={{auth()->user()->fullname}} &background=0D8ABC&color=fff" alt="Avatar">
            </div>
            
            <form action="{{route('process.post')}}" method="POST" enctype="multipart/form-data" class="post-form">
                @csrf 
                <textarea name="contenido" placeholder="¿What are you thinking about, {{auth()->user()->fullname}}?" required></textarea>
                
                <hr class="divider">
                
                <div class="post-actions">
                    <div class="btn-upload">
                        <label for="file-upload" class="action-item">
                            <i class="fas fa-image" style="color: #45bd62;"></i> Picture/video
                        </label>
                        <div class="upload_image">
                            <input id="file-upload" type="file" name="imagen" accept="image/*" style="display: none;">
                        </div>
                    </div>  
                    <div class="action-item">
                        <i class="fas fa-smile" style="color: #f7b928;"></i>Feeling
                    </div>
                    
                    <button type="submit" name="btn-publicar" class="btn-post">Post</button>
                </div>
            </form>
        </section>
    <div id="feed">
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
                    @php
                        $userLiked = $post->likes->contains('user_id',auth()->id());
                    @endphp
                    <div class="post-footer">
                        <form action="{{ route('likes.toggle', $post->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-interact {{ $userLiked ? 'text-blue-600' : '' }}">
                                <i class="{{ $userLiked ? 'fas' : 'far' }} fa-thumbs-up"></i> 
                                
                                {{ $post->likes->count() > 0 ? $post->likes->count() : '' }} Me gusta
                            </button>
                        </form>
                        <button class="btn-interact"><i class="far fa-comment-alt"></i> 
                        {{$post->comentarios->count() > 0 ? $post->comentarios->count() : ''}} Comentar</button>
                        <button class="btn-interact"><i class="fas fa-share"></i> Compartir</button>
                    </div>
                    <div class="comments-section">
                
                <div class="comments-list">
                    @forelse($post->comentarios as $comentario)
                    <div class="single-comment">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($comentario->user->fullname) }}&background=random&color=fff" class="avatar-comment" alt="User">
                        <div class="comment-bubble">
                            <span class="comment-author">{{$comentario->user->fullname}}</span>
                            <p class="comment-text">{{$comentario->contenido}}</p>
                        </div>
                    </div>
                    @empty
                    <div class="no-coment">
                        <i class="fas fa-newspaper"></i>
                        <p>¡Aun no hay comentarios, comenta algo!</p>
                    </div>
                    @endforelse
                </div>
                
                <div class="comment-input-area">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->fullname) }}&background=random&color=fff" class="avatar-comment" alt="Me">
                    
                    <form action="{{route('process.coments')}}" method="POST" class="comment-form">
                        @csrf
                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                        <input type="hidden" name="user_id" value="{{auth()->user()->id}}">
                        <input type="text" name="comentario" placeholder="Escribe un comentario..." autocomplete="off" required>
                        <button type="submit" class="btn-send-comment">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
                </div>
            @empty
                <div class="no-posts">
                    <i class="fas fa-newspaper"></i>
                    <h3>Aún no hay publicaciones</h3>
                    <p>¡Sé el primero en compartir algo en Servissana!</p>
                </div>
            @endforelse
        </div>
</div>
    
</body>
</html>