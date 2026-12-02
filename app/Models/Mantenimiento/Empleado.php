<?php
namespace App\Models\Mantenimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Empleado extends Model
{
    protected $table = 'EMPLOYEE';
    // protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $connection = 'Mantenimiento';
}