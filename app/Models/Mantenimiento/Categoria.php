<?php
namespace App\Models\Mantenimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Categoria extends Model
{
    protected $table = 'MS_MACHINE_CATEGORIES';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $connection = 'Mantenimiento';
}