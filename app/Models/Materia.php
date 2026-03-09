<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    use HasFactory;

    protected $table = 'materias';

    protected $fillable = [
        'nombre',
        'codigo',
        'profesor',
        'color',
        'icono',
        'descripcion',
        'creditos',
        'aula',
        'horario',
        'user_id'
    ];

    protected $casts = [
        'creditos' => 'integer'
    ];

    // Relación con el usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con tareas (a través del nombre de la materia)
    public function tareas()
    {
        return $this->hasMany(Tarea::class, 'materia_id');
    }

    // Scope para el usuario actual
    public function scopeMias($query)
    {
        return $query->where('user_id', auth()->id());
    }

    // Obtener progreso de la materia
    public function getProgresoAttribute()
    {
        $totalTareas = $this->tareas()->count();
        if ($totalTareas === 0) return 0;

        $completadas = $this->tareas()->where('estado', 'completada')->count();
        return round(($completadas / $totalTareas) * 100);
    }

    // Obtener color en formato rgba
    public function getColorRgbaAttribute($opacity = 0.2)
    {
        $color = $this->color ?? '#6366f1';
        // Convertir hex a rgb
        list($r, $g, $b) = sscanf($color, "#%02x%02x%02x");
        return "rgba($r, $g, $b, $opacity)";
    }
}
