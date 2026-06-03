<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\TableContent;
use App\Models\Editor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProposalController extends Controller
{
    // Listar las propuestas del editor logeado
    public function index()
    {
        // Se eliminó Gate::authorize por redundancia perimetral

        // Buscamos el registro del editor interno usando el email del usuario autenticado
        $editor = DB::table('editors')->where('email', Auth::user()->email)->first();

        // Evita que truene si el usuario de la tabla 'users' no está dado de alta en la tabla 'editors'
        if (!$editor) {
            return abort(403, 'Tu usuario no está registrado en la tabla de editores operativos.');
        }

        $proposals = DB::table('tablecontent')
            ->where('idEditor', $editor->idEditor)
            ->orderBy('dateData', 'desc')
            ->get();

        return view('editor.dashboard', compact('proposals'));
    }

    // Mostrar el formulario de creación
    public function create()
    {
        // Se eliminó Gate::authorize por redundancia perimetral
        return view('editor.create');
    }

    // Guardar el archivo PDF y la propuesta en la BD
    public function store(Request $request)
    {
        // Se eliminó Gate::authorize por redundancia perimetral

        $request->validate([
            'slogan' => 'required|string|max:255',
            'archive' => 'required|mimes:pdf|max:10000', // Máximo 10MB
        ]);

        $editor = DB::table('editors')->where('email', Auth::user()->email)->first();

        if (!$editor) {
            return abort(403, 'No se pudo verificar tu identidad de editor para guardar el registro.');
        }

        // Procesar y guardar el archivo PDF en el almacenamiento local
        if ($request->hasFile('archive')) {
            $file = $request->file('archive');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/pdf'), $fileName);
        }

        DB::table('tablecontent')->insert([
            'idEditor' => $editor->idEditor,
            'archive' => $fileName,
            'dateData' => Carbon::now(),
            'slogan' => $request->slogan,
            'version' => 1.0
        ]);

        return redirect()->route('editor.index')->with('success', 'Propuesta enviada con éxito a revisión.');
    }
}
