<?php
namespace App\Models\Mantenimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TipoMantenimiento extends Model
{
    protected $table = 'WORK_ORDER_MAINTENANCE_TYPE';
    // protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $connection = 'Mantenimiento';
}