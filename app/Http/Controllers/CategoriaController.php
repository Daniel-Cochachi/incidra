<?php

namespace App\Http\Controllers;

use App\Http\Requests\CambiarEstadoRequest;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Requests\GuardarCategoriaRequest;
use Illuminate\Http\RedirectResponse;

class CategoriaController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $request->query('buscar', '');
        $estado = $request->query('estado', '');

        $buscar = is_string($buscar) ? trim($buscar) : '';

        $consulta = Categoria::query()
            ->withCount('tickets');

        if ($buscar !== '') {
            $consulta->where('nombre', 'like', '%' . $buscar . '%');
        }

        if ($estado === 'activo') {
            $consulta->where('activo', true);
        }

        if ($estado === 'inactivo') {
            $consulta->where('activo', false);
        }

        $categorias = $consulta
            ->orderBy('nombre')
            ->paginate(5)
            ->withQueryString();

        $estadisticas =[
            'total' => Categoria::count(),
            'activos' => Categoria::where('activo',true)
                ->count(),
            'inactivos' => Categoria::where('activo',false)
                ->count()
        ];

        return view('categorias.index', compact(
            'categorias',
            'buscar',
            'estado',
            'estadisticas',
        ));
    }

    public function create(): View
    {
        return view('categorias.crear');
    }

    public function store(GuardarCategoriaRequest $request): RedirectResponse
    {
        Categoria::create($request->validated());

        return redirect()
            ->route('categorias.index')
            ->with('exito', 'Categoria registrada exitosamente');
    }

    public function edit(Categoria $categoria): View
    {
        return view('categorias.editar', compact('categoria'));
    }

    public function update(
        GuardarCategoriaRequest $request, 
        Categoria $categoria
    ): RedirectResponse
    {
        $categoria->update($request->validated());

        return redirect()
            ->route('categorias.index')
            ->with('exito', 'Categoria actualizada correctamente');
    }

    public function cambiarEstado(
        CambiarEstadoRequest $request,
        Categoria $categoria
    ): RedirectResponse
    {

        $activo = $request->boolean('activo');

        $categoria->update([
            'activo' => $activo,
        ]);

        $mensaje = $activo
            ? 'Categoria activado correctamente'
            : 'Categoria desactivado correctamente';
        
        return redirect()
            ->route('categorias.index')
            ->with('exito', $mensaje);
    }
}
