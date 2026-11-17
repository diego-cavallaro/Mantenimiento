<?php
namespace App\Models\Mantenimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrdenTrabajo extends Model
{
    protected $table = 'WORK_ORDER';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $connection = 'Mantenimiento';

    public function Maquina()
    {
        return $this->hasOne(Maquina::class, 'ID', 'MACHINE_ID');
    }

    public function OrdenTrabajoTareas()
    {
        return $this->hasMany(OrdenTrabajoTarea::class, 'WO_ID', 'ID');
    }

    public function OrdenTrabajoPartes()
    {
        return $this->hasMany(OrdenTrabajoParte::class, 'WO_ID', 'ID');
    }
}