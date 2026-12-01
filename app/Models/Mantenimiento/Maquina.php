<?php
namespace App\Models\Mantenimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Maquina extends Model
{
    protected $table = 'MS_MACHINES';
    // protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $connection = 'Mantenimiento';

    public function Grupo()
    {
        return $this->hasOne(Grupo::class, 'ID', 'GROUP_ID');
    }

    public function Categoria()
    {
        return $this->hasOne(Categoria::class, 'ID', 'ID_CATEGORY');
    }

    public function MaquinaPartes()
    {
        return $this->hasMany(MaquinaParte::class, 'MACHINE_ID', 'ID');
    }

    public function Estado()
    {
        return $this->hasOne(Estado::class, 'ID', 'STATUS');
    }
}