<?php
namespace App\Models\Mantenimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrdenTrabajoParte extends Model
{
    protected $table = 'WORK_ORDER_PARTS';
    public $timestamps = false;
    protected $connection = 'Mantenimiento';

}