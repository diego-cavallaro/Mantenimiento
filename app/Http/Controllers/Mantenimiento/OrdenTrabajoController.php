<?php

namespace app\Http\Controllers\Mantenimiento;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Support\Str;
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
use App\Models\Mantenimiento\OrdenTrabajoParte;

class OrdenTrabajoController extends Controller
{
    /**
     * Listado de estados posibles para las Órdenes de Trabajo.
     */
    public const ESTADOS_OT = [
        'R' => 'Activa',
        'X' => 'Cancelada',
        'C' => 'Cerrada',
    ];

    public function index(): View
    {
        // dd('inicio');
        return view('mantenimiento.mantenimientoInicio');
    }

    public function ConsultaOTs(): View
    {
        // Arrancamos con el status Released (osea OTs Abiertas)
        $statusInicial = 'R';
        $maquinaInicial = null;
        $desde = Carbon::now()->startOfMonth()->subMonth()->startOfDay();
        $hasta = Carbon::now()->endOfDay();
        $estadosOT = self::ESTADOS_OT;

        $ordenesTrabajo = OrdenTrabajo::with('Maquina')
                                      ->where('STATUS', $statusInicial)
                                      ->whereBetween('CREATE_DATE', [
                                          $desde->format('Ymd H:i:s'),
                                          $hasta->format('Ymd H:i:s'),
                                      ])
                                      ->orderBy('ID', 'desc')
                                      ->get();
        
        $maquinas = Maquina::where('DELETED', 'N')
                            ->orderBy('DESCRIPTION', 'asc')
                            ->get();
        // dd($ordenesTrabajo);
        return view('mantenimiento.ot.consultaOTs')
            ->with(compact('ordenesTrabajo'))
            ->with(compact('estadosOT'))
            ->with(compact('maquinas'))
            ->with('fechaDesde', $desde)
            ->with('fechaHasta', $hasta)
            ->with('estado', $statusInicial)
            ->with('idMaquina', $maquinaInicial);
    }

    public function filterOTs(Request $request): View
    {
        $fechaDesde = $request->all()['desde'];
        $fechaHasta = $request->all()['hasta'];
        $maquinaId = $request->all()['maquina'];
        $estado = $request->all()['estado'];
        $estadosOT = self::ESTADOS_OT;

        $ordenesTrabajo = OrdenTrabajo::with('Maquina')
                                      ->where('STATUS', $estado)
                                      ->when(filled($maquinaId), fn ($query) => $query->where('MACHINE_ID', $maquinaId))
                                      ->whereBetween('CREATE_DATE', [
                                          Carbon::Parse($fechaDesde)->format('Ymd H:i:s'),
                                          Carbon::Parse($fechaHasta)->format('Ymd H:i:s')   ,
                                      ])
                                      ->orderBy('ID', 'desc')
                                      ->get();
        
        $maquinas = Maquina::where('DELETED', 'N')
                            ->orderBy('DESCRIPTION', 'asc')
                            ->get();
        // dd($ordenesTrabajo);
        return view('mantenimiento.ot.consultaOTs')
            ->with(compact('ordenesTrabajo'))
            ->with(compact('estadosOT'))
            ->with(compact('maquinas'))
            ->with('fechaDesde', $fechaDesde)
            ->with('fechaHasta', $fechaHasta)
            ->with('estado', $estado)
            ->with('idMaquina', $maquinaId);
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

    public function update(Request $request): RedirectResponse
    {
        
        DB::beginTransaction();
        try {
            $usuario = Auth::user()->name; // conservo $usuario por si necesacita en otra función
            // dd($usuario);

            //Obtenemos la OT para modificarla y sus partes asociadas
            $ordenTrabajo = OrdenTrabajo::with('OrdenTrabajoPartes')
                                          ->where('ID', $request->all()["otNro"])->first();

            //uArmamos el array con los Ids de Partes que vienen de la OT
            $partesMaquinaOT = $ordenTrabajo->OrdenTrabajoPartes()->pluck('PART_ID')->toArray();
            // dd($partesMaquinaOT);

            //Armamos el Array de Partes de maquina que vino de la vista
            $partesVista = collect($request->all())
                    ->keys()
                    ->filter(fn (string $key) => str_starts_with($key, 'part_'))
                    ->map(fn ($key) => Str::after($key, 'part_'))
                    ->values()
                    ->all();
            // dd($partesVista);

            // 1 - Grabamos los datos de la OT
            if($request->has('chkFechaProgramacion'))
            {
                $ordenTrabajo->PROGRAMMING_DATE = Carbon::parse($request->all()['fechaProgramacion'])->format('Ymd');
            }
            else
            {
                $ordenTrabajo->PROGRAMMING_DATE = null;
            }
            $ordenTrabajo->MAINTENANCE_TYPE = $request->all()['tipoMantenimiento'];
            $ordenTrabajo->JOB_TYPE = $request->all()['tipoTrabajo'];
            $ordenTrabajo->ID_STOP_CAUSE = $request->all()['causa'];
            $ordenTrabajo->OBSERVATIONS = $request->all()['observaciones'];
            $ordenTrabajo->FECHA_UPDATE = Carbon::now()->format('Ymd H:i:s');
            $ordenTrabajo->USUARIO_UPDATE = $usuario;

            $ordenTrabajo->save();

            // 2 - Grabamos las partes nuevas asociadas en la Vista
            foreach ($partesVista as $parteId) {
                if (!in_array($parteId, $partesMaquinaOT)) 
                {
                    $ordenParte = new OrdenTrabajoParte();
                    $ordenParte->WO_ID = $request->all()["otNro"];
                    $ordenParte->MACHINE_ID = $ordenTrabajo->MACHINE_ID;
                    $ordenParte->PART_ID = $parteId;

                    $ordenParte->save();
                }
            }

            // 3 - Eliminamos las partes que no vinieron de la Vista
            foreach ($partesMaquinaOT as $parteId) {
                if (!in_array($parteId, $partesVista)) 
                {
                    $ordenParte = OrdenTrabajoParte::where('WO_ID', $request->all()["otNro"])
                                    ->where('MACHINE_ID', $ordenTrabajo->MACHINE_ID)
                                    ->where('PART_ID', $parteId)
                                    ->delete();
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return redirect()->route('mantenimiento.parquemaquinas')->with("error","Error al intentar grabar");
        }
        return redirect()->route('mantenimiento.parquemaquinas')->with("success","Modificado con éxito");
    }
}