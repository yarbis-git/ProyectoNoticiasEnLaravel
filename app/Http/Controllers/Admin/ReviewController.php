<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReviewController extends Controller
{
    // Listar las propuestas de contenido que no han sido revisadas
    public function index()
    {
        // Se eliminó Gate::authorize por redundancia con el middleware de roles

        // Selecciona propuestas que NO existan en la tabla de revisiones aún
        $pendingProposals = DB::table('tablecontent')
            ->join('editors', 'tablecontent.idEditor', '=', 'editors.idEditor')
            ->leftJoin('publication_reviews', 'tablecontent.idContent', '=', 'publication_reviews.idContent')
            ->whereNull('publication_reviews.idReview')
            ->select('tablecontent.*', 'editors.publicName as editor_name')
            ->get();

        return view('admin.dashboard', compact('pendingProposals'));
    }

    // Procesar la aprobación o rechazo técnico de la propuesta
    public function review(Request $request, $idContent)
    {
        // Se eliminó Gate::authorize por redundancia con el middleware de roles

        $request->validate([
            'approve' => 'required|boolean',
            'comments' => 'nullable|string',
        ]);

        // Buscamos el registro del administrador operativo usando el correo electrónico del usuario autenticado
        $admin = DB::table('administrators')->where('email', Auth::user()->email)->first();

        // Validación preventiva para asegurar la integridad referencial en la BD
        if (!$admin) {
            return abort(403, 'Tu usuario no está registrado en la tabla de administradores operativos.');
        }

        // 1. Insertar la auditoría en publication_reviews
        $reviewId = DB::table('publication_reviews')->insertGetId([
            'idContent' => $idContent,
            'idAdmin' => $admin->idAdmin,
            'dateReview' => Carbon::now(),
            'archiveChecked' => null,
            'approve' => $request->approve,
            'comments' => $request->comments
        ]);

        // 2. Si es aprobada, se inserta inmediatamente en la tabla publications para que el Lector la vea
        if ($request->approve) {
            DB::table('publications')->insert([
                'idReview' => $reviewId,
                'datePublished' => Carbon::now()
            ]);
            $msg = "La noticia ha sido aprobada y publicada en el portal público.";
        } else {
            $msg = "La propuesta ha sido rechazada y archivada con los comentarios correspondientes.";
        }

        return redirect()->route('admin.index')->with('success', $msg);
    }
}
