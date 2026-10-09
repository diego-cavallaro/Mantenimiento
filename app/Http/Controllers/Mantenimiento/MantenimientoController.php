<?php

namespace app\Http\Controllers\Mantenimiento;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Mantenimiento\Maquina;
use App\Models\Mantenimiento\Grupo;
use App\Models\Mantenimiento\Categoria;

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
}