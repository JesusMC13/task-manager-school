<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    use HasFactory;

    protected $table = 'tareas';

    protected $fillable = [
        'materia',
        'descripcion',
        'fecha_entrega',
        'email_estudiante',
        'estado',
        'recordatorio_activo',
        'materia_id'
    ];

    protected $casts = [
        'fecha_entrega' => 'date',
        'recordatorio_activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $attributes = [
        'estado' => 'pendiente',
        'recordatorio_activo' => false
    ];

    // Relación con Materia
    public function materiaRelacionada()
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeCompletadas($query)
    {
        return $query->where('estado', 'completada');
    }

    public function scopeVencidas($query)
    {
        return $query->where('fecha_entrega', '<', now())
            ->where('estado', '!=', 'completada');
    }

    public function scopeProximasAVencer($query)
    {
        return $query->where('estado', 'pendiente')
            ->whereBetween('fecha_entrega', [now(), now()->addDays(3)]);
    }

    // Accesors
    public function getFechaEntregaFormateadaAttribute()
    {
        return $this->fecha_entrega->format('d/m/Y');
    }

    public function getEstadoColorAttribute()
    {
        return match($this->estado) {
            'pendiente' => 'warning',
            'completada' => 'success',
            'vencida' => 'danger',
            default => 'secondary'
        };
    }

    public function getEstadoIconoAttribute()
    {
        return match($this->estado) {
            'pendiente' => 'bi-hourglass-split',
            'completada' => 'bi-check-circle',
            'vencida' => 'bi-exclamation-triangle',
            default => 'bi-question-circle'
        };
    }

    public function getEstaVencidaAttribute()
    {
        return $this->fecha_entrega->isPast() && $this->estado != 'completada';
    }

    public function getDiasRestantesAttribute()
    {
        if ($this->estado == 'completada') {
            return 0;
        }
        $hoy = now()->startOfDay();
        $entrega = $this->fecha_entrega->startOfDay();
        return $hoy->diffInDays($entrega, false);
    }

    // Mutators
    public function setEmailEstudianteAttribute($value)
    {
        $this->attributes['email_estudiante'] = strtolower($value);
    }

    public function setMateriaAttribute($value)
    {
        $this->attributes['materia'] = ucfirst(strtolower($value));
    }

    // Métodos útiles
    public function puedeEditarse()
    {
        return $this->estado != 'completada';
    }

    public function marcarComoCompletada()
    {
        $this->update(['estado' => 'completada']);
    }

    public function activarRecordatorio()
    {
        $this->update(['recordatorio_activo' => true]);
    }

    public function desactivarRecordatorio()
    {
        $this->update(['recordatorio_activo' => false]);
    }
    public function getFechaEntregaIsoAttribute()
    {
        return $this->fecha_entrega->format('Y-m-d');
    }
}
