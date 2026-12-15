<?php
namespace App\Models\Mantenimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Awobaz\Compoships\Compoships;

class OrdenTrabajoTarea extends Model
{
    use Compoships;
    
    protected $table = 'WORK_ORDER_TASKS';
    // protected $primaryKey = 'ID';
    public $incrementing = false;
    public $timestamps = false;
    protected $connection = 'Mantenimiento';

    public function TareaTrabajadores()
    {
        return $this->hasMany(TareaTrabajador::class, ['WO_ID', 'TASK_NO'], ['WO_ID', 'TASK_NO']);
    }

}