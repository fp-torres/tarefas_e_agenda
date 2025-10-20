<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $tasks = $user->tasks; // Usa o relacionamento definido no modelo User  
        return response()->json($tasks);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'agenda_id' => 'required|exists:agendas,id',
        ]);

        $agenda = Agenda::find($request->agenda_id);
        if (!$agenda || $agenda->user_id !== Auth::id()) {
            return response()->json(['message' => 'Agenda não encontrada ou acesso negado.'], 404);
        }

        $task = new Task();
        $task->title = $request->title;
        $task->description = $request->description;
        $task->due_date = $request->due_date;
        $task->agenda_id = $request->agenda_id;
        $task->user_id = Auth::id(); // Associa a tarefa ao usuário autenticado
        $task->save();

        return response()->json([
            'message' => 'Tarefa criada com sucesso!',
            'task' => $task,
        ], 201);
    }

 
    /**
     * Display the specified resource.
     */
    public function show($id)
    {      
          $task = Task::find($id);
        
          if ($task->user_id !== Auth::id()) {
            return response()->json(['message' => 'Tarefa não encontrada ou acesso negado.'], 404);
        }

        return response()->json($task);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)

    {
         $task = Task::find($id);

        if ($task->user_id !== Auth::id()) {
            return response()->json(['message' => 'Tarefa não encontrada ou acesso negado.'], 404);
        }

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'agenda_id' => 'sometimes|required|exists:agendas,id',
        ]);

        if ($request->has('agenda_id')) {
            $agenda = Agenda::find($request->agenda_id);
            if (!$agenda || $agenda->user_id !== Auth::id()) {
                return response()->json(['message' => 'Agenda não encontrada ou acesso negado.'], 404);
            }
            $task->agenda_id = $request->agenda_id;
        }

        if ($request->has('title')) {
            $task->title = $request->title;
        }
        if ($request->has('description')) {
            $task->description = $request->description;
        }
        if ($request->has('due_date')) {
            $task->due_date = $request->due_date;
        }

        $task->save();

        return response()->json([
            'message' => 'Tarefa atualizada com sucesso!',
            'task' => $task,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            return response()->json(['message' => 'Tarefa não encontrada ou acesso negado.'], 404);
        }

        $task->delete();

        return response()->json(['message' => 'Tarefa deletada com sucesso!']);
    }
}
