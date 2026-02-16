<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cancion extends Model
{
    use HasFactory;

    protected $table = 'spotify_db'; // Nombre de la tabla en la base de datos

    protected $fillable = [
        'titulo',
        'artista',
        'album',
        'duracion',
    ];
}