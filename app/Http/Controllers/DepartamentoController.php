<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Requests\GuardarDepartamentoRequest;
use App\Http\Requests\ActualizarDepartamentoRequest;
use App\Http\Requests\CambiarEstadoDepartamentoRequest;
use Illuminate\Http\RedirectResponse;


class DepartamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $buscar = $request->query('buscar','');
        $estado = $request->query('estado','');

        $buscar = is_string($buscar) ? trim($buscar) : '';

        $consulta = Departamento::query()
            ->withCount('usuarios');
        
        if($buscar !== ''){
            $consulta->where('nombre', 'like', '%' . $buscar . '%');
        }

        if($estado === 'activo'){
            $consulta->where('activo' , true);
        }

        if($estado === 'inactivo'){
            $consulta->where('activo', false);
        }

        $departamentos = $consulta
            ->orderBy('nombre')
            ->paginate(5)
            ->withQueryString();
            
        return view('departamentos.index',compact(
            'departamentos',
            'buscar',
            'estado'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('departamentos.crear');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GuardarDepartamentoRequest $request): RedirectResponse
    {
        Departamento::create($request->validated());

        return redirect()
            ->route('departamentos.index')
            ->with('exito', 'Departamento registrado correctamente');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Departamento $departamento): View
    {
        return view('departamentos.editar', compact(
            'departamento'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ActualizarDepartamentoRequest $request, Departamento $departamento): RedirectResponse
    {
        $departamento->update($request->validated());

        return redirect()
            ->route('departamentos.index')
            ->with('exito', 'Departamento actualizado correctamente');
    }

    public function cambiarEstado(
        CambiarEstadoDepartamentoRequest $request,
        Departamento $departamento
    ): RedirectResponse
    {

        $activo = $request->boolean('activo');

        $departamento->update([
            'activo' => $activo,
        ]);

        $mensaje = $activo
            ? 'Departamento activado correctamente'
            : 'Departamento desactivado correctamente';
        
        return redirect()
            ->route('departamentos.index')
            ->with('exito', $mensaje);
    }
}
