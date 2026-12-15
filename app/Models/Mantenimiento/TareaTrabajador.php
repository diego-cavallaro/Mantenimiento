<?php
namespace App\Models\Mantenimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Awobaz\Compoships\Compoships;

class TareaTrabajador extends Model
{
    use Compoships;

    protected $table = 'WORK_ORDER_WORKERS';
    // protected $primaryKey = 'ID';
    public $incrementing = false;
    public $timestamps = false;
    protected $connection = 'Mantenimiento';

    public function Empleado()
    {
        return $this->hasOne(Empleado::class, 'ID', 'EMPLOYEE_ID');
    }
}