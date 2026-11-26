<?php
namespace App\Models\Mantenimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HistorialDetencion extends Model
{
    protected $table = 'MS_STOP_HISTORY';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $connection = 'Mantenimiento';

    public function Maquina()
    {
        return $this->hasOne(Maquina::class, 'ID', 'ID_MACHINE');
    }
    
}