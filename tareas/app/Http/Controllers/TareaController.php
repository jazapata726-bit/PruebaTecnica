<?php

namespace App\Http\Controllers;

use App\Http\Requests\TareaRequest;
use App\Models\Tarea;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TareaController extends Controller
{
    public function index(): View
    {
        $tareas = Tarea::orderByDesc('created_at')->orderByDesc('id')->get();

        return view('tareas.index', compact('tareas'));
    }

    public function create(): View
    {
        return view('tareas.create');
    }

    public function store(TareaRequest $request): RedirectResponse
    {
        Tarea::create($request->validated());

        return redirect()->route('tareas.index')->with('success', 'Tarea creada correctamente.');
    }

    public function edit(string $id): View
    {
        $tarea = Tarea::findOrFail($id);

        return view('tareas.edit', compact('tarea'));
    }

    public function update(TareaRequest $request, string $id): RedirectResponse
    {
        $tarea = Tarea::findOrFail($id);
        $tarea->update($request->validated());

        return redirect()->route('tareas.index')->with('success', 'Tarea actualizada correctamente.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $tarea = Tarea::findOrFail($id);
        $tarea->delete();

        return redirect()->route('tareas.index')->with('success', 'Tarea eliminada.');
    }

    public function toggle(string $id): RedirectResponse
    {
        $tarea = Tarea::findOrFail($id);
        $tarea->completada = ! $tarea->completada;
        $tarea->save();

        return redirect()->route('tareas.index');
    }
}
