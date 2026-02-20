<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publicacion extends Model
{
    use HasFactory;

    // Como tu tabla no se llama "publicacions", hay que avisarle a Laravel
    protected $table = 'publicaciones';

    /**
     * Campos que permitimos llenar (Mass Assignment)
     */
    protected $fillable = [
        'user_id',
        'contenido',
        'archivo',
        'tipo_archivo',
    ];

    /**
     * Relación: Una publicación pertenece a un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function comentarios()
    {
        return $this->hasMany(Comentario::class)->latest();
    }
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
}