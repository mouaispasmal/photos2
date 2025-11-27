<?php
// app/models/ Photo - Album - Tag
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $fillable = ['titre', 'user_id'];

    use HasFactory;

    public $timestamps = false;

    public function photos()
    {
        return $this->hasMany(Photo::class, "album_id");
    }

    public function user()
    {
        return $this->belongsTo(User::class, "user_id");
    }

    public function getCreationAttribute($value)
    {
        // Si la valeur est non nulle, convertir en instance Carbon
        return $value ? Carbon::parse($value) : null; // Si la valeur est NULL, renvoyer null
    }

}
