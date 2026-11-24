<?php
namespace App\Models\Mantenimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Awobaz\Compoships\Compoships;

class OrdenTrabajoParte extends Model
{
    use Compoships;
    
    protected $table = 'WORK_ORDER_PARTS';
    public $timestamps = false;
    protected $connection = 'Mantenimiento';

    public function Maquina()
    {
        return $this->hasOne(Maquina::class, 'ID', 'MACHINE_ID');
    }

    public function MaquinaParte()
    {
        return $this->hasOne(MaquinaParte::class, ['MACHINE_ID', 'PART_ID'], ['MACHINE_ID', 'PART_ID']);
    }

}