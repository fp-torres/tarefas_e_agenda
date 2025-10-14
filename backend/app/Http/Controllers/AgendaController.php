<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agenda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AgendaController extends Controller
{ 
public function create (Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'string|max:7',
        ]);

        $agenda = new Agenda();
        $agenda->name = $request->name;
        $agenda->description = $request->description;
        $agenda->color = $request->color ?? '#FFFFFF'; // Cor padrão branca
        $agenda->user_id = Auth::id(); // Associa a agenda ao usuário autenticado
        $agenda->save();


        return response()->json([
            'message' => 'Agenda criada com sucesso!',
            'agenda' => $agenda,
        ], 201);
    }
    public function index()
    {
        $user = Auth::user();
        $agendas = $user->agendas; // Usa o relacionamento definido no modelo User

        return response()->json($agendas);
    }
    public function show($id)
    {
        $agenda = Agenda::find($id);

        if (!$agenda || $agenda->user_id !== Auth::id()) {
            return response()->json(['message' => 'Agenda não encontrada ou acesso negado.'], 404);
        }

        return response()->json($agenda);
    }
    public function update(Request $request, $id)
    {
        $agenda = Agenda::find($id);

        if (!$agenda || $agenda->user_id !== Auth::id()) {
            return response()->json(['message' => 'Agenda não encontrada ou acesso negado.'], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'string|max:7',
        ]);

        if ($request->has('name')) {
            $agenda->name = $request->name;
        }
        if ($request->has('description')) {
            $agenda->description = $request->description;
        }
        if ($request->has('color')) {
            $agenda->color = $request->color;
        }

        $agenda->save();

        return response()->json([
            'message' => 'Agenda atualizada com sucesso!',
            'agenda' => $agenda,
        ]);
    }
    public function destroy($id)
    {
        $agenda = Agenda::find($id);

        if (!$agenda || $agenda->user_id !== Auth::id()) {
            return response()->json(['message' => 'Agenda não encontrada ou acesso negado.'], 404);
        }

        $agenda->delete();

        return response()->json(['message' => 'Agenda deletada com sucesso!']);
    }
}
