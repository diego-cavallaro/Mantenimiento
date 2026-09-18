<?php

namespace app\Http\Controllers\Mantenimiento;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
// use App\Models\Extras\Extra;
// use App\Models\Extras\ExtraReason;
// use App\Models\Extras\Employee;
// use App\Models\Extras\ExtraEstado;
// use App\Models\Extras\HistoricoCierre;
// use App\Http\Requests\Extras\StoreExtra;
// use App\Http\Requests\Extras\UpdateExtra;
// use App\Exports\ExtrasExport;
// use Maatwebsite\Excel\Facades\Excel;

class MantenimientoController extends Controller
{
    public function index(): View
    {
        // dd('inicio');
        return view('mantenimiento.mantenimientoInicio');
    }

    public function parqueMaquinas(): View
    {
        // dd('hola');
        //Ruta: http://mantenimiento.test/Mantenimiento/ParqueMaquinas
        return view('mantenimiento.parqueMaquinas');
    }
}