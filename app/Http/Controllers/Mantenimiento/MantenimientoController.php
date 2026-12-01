<?php

namespace app\Http\Controllers\Mantenimiento;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Mantenimiento\Causa;
use App\Models\Mantenimiento\Estado;
use App\Models\Mantenimiento\Maquina;
use App\Models\Mantenimiento\Grupo;
use App\Models\Mantenimiento\Categoria;
use App\Models\Mantenimiento\MaquinaParte;
use App\Models\Mantenimiento\TipoMantenimiento;
use App\Models\Mantenimiento\TipoTrabajo;
use App\Models\Mantenimiento\OrdenTrabajo;
use App\Models\Mantenimiento\HistorialDetencion;

class MantenimientoController extends Controller
{
    public function index(): View
    {
        // dd('inicio');
        return view('mantenimiento.mantenimientoInicio');
    }

    //Ruta: http://mantenimiento.test/Mantenimiento/ParqueMaquinas
    public function parqueMaquinas(): View
    {
        $grupos = Grupo::orderBy('ORDER', 'asc')->get();
        //dd($grupos);

        $categorias = Categoria::orderBy('DESCRIPTION', 'asc')->get();

        $parqueMaquinas = Maquina::with(['Grupo', 'Categoria'])
            ->where('INVIEWER', 1)
            ->where('DELETED', 'N')
            ->orderBy('GROUP_ID', 'asc')
            ->orderBy('ID_CATEGORY', 'asc')
            ->orderBy('DESCRIPTION', 'asc')
            ->get();

        return view('mantenimiento.parqueMaquinas')
            ->with(compact('parqueMaquinas'))
            ->with(compact('grupos'))
            ->with(compact('categorias'));
    }

    //Ruta: http://mantenimiento.test/Mantenimiento/OT/Crear/Crisol N° 9
    public function nuevaOT(string $machineId): View
    {
        $causas = Causa::get();
        $tiposMantenimiento = TipoMantenimiento::get(); 
        $tiposTrabajo = TipoTrabajo::get();
        $estados = Estado::get();
        
        $maquina = Maquina::where('ID', $machineId)->get();
        
        $maquinaPartes = MaquinaParte::where('MACHINE_ID', $machineId)
                          ->whereNot('DELETED', 'Y')
                          ->whereNull('FATHER_PART_ID')
                          ->orderBy('FATHER_PART_ID')
                          ->orderBy('PART_ID')
                          ->get();
        // dd($maquinaPartes);
        return view('mantenimiento.ot.nuevaOT')
            ->with(compact('maquinaPartes'))
            ->with(compact('maquina'))
            ->with(compact('causas'))
            ->with(compact('tiposMantenimiento'))
            ->with(compact('tiposTrabajo'))
            ->with(compact('estados'));
    }

    //Ruta: http://mantenimiento.test/Mantenimiento/OT/Modificar/147623
    public function modificarOT(int $otNro): View
    {
        $causas = Causa::get();
        $tiposMantenimiento = TipoMantenimiento::get(); 
        $tiposTrabajo = TipoTrabajo::get();
        $estados = Estado::get();
        
        $ordenTrabajo = OrdenTrabajo::with('Maquina')
                                      ->with('OrdenTrabajoTareas')
                                      ->with('OrdenTrabajoTareas.TareaTrabajadores')
                                      ->with('OrdenTrabajoPartes')
                                      ->where('ID', $otNro)->first();
        $machineId = $ordenTrabajo->MACHINE_ID;
 
        $maquina = Maquina::with('Estado')
                            ->where('ID', $machineId)
                            ->get();
        
        $maquinaPartes = MaquinaParte::where('MACHINE_ID', $machineId)
                          ->whereNot('DELETED', 'Y')
                          ->whereNull('FATHER_PART_ID')
                          ->orderBy('FATHER_PART_ID')
                          ->orderBy('PART_ID')
                          ->get();
        
        // $ultimaDetencion = HistorialDetencion::where('ID_MACHINE', $machineId)
        //                     ->whereNot('DELETED', 'Y')
        //                     ->orderBy('STOP', 'desc')
        //                     ->first();

        //Armamos el array con los Ids de Partes que vienen de la OT
        $parteMaquinasOT = $ordenTrabajo->OrdenTrabajoPartes()->pluck('PART_ID')->toArray();
        
        // dd($maquinaPartes);
        return view('mantenimiento.ot.modificarOT')
            ->with(compact('ordenTrabajo'))
            ->with(compact('maquinaPartes'))
            ->With(compact('parteMaquinasOT'))
            ->with(compact('maquina'))
            // ->with(compact('ultimaDetencion'))
            ->with(compact('causas'))
            ->with(compact('tiposMantenimiento'))
            ->with(compact('tiposTrabajo'))
            ->with(compact('estados'));
    }
}