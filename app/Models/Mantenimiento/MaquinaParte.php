<?php
namespace App\Models\Mantenimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MaquinaParte extends Model
{
    protected $table = 'MS_MACHINE_PARTS';
    // protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $connection = 'Mantenimiento';

    public function Maquina()
    {
        return $this->hasOne(Maquina::class, 'ID', 'MACHINE_ID');
    }

    public function PartePadre()
    {
        return $this->hasOne(MaquinaParte::class, 'PART_ID', 'FATHER_PART_ID');
    }

    public function Partes()
    {
        return $this->hasMany(MaquinaParte::class, 'FATHER_PART_ID', 'PART_ID');
    }
}