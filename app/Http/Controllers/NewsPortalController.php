<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;

class NewsPortalController extends Controller
{
    /**
     * Desplegar el listado de noticias procesadas bajo filtros de orden y rango de fechas.
     */
    public function index(Request $request)
    {
        // 1. Inicializar la consulta cargando de forma optimizada las relaciones (Eager Loading)
        $query = Publication::with(['review.content.editor']);

        // 2. Aplicar filtro condicional para rango de fecha inicial
        if ($request->filled('date_from')) {
            $query->whereDate('datePublished', '>=', $request->date_from);
        }

        // 3. Aplicar filtro condicional para rango de fecha final
        if ($request->filled('date_to')) {
            $query->whereDate('datePublished', '<=', $request->date_to);
        }

        // 4. Definir el criterio de ordenamiento cronológico (Predeterminado: DESC)
        $sortOrder = $request->get('order', 'desc');
        if (in_array($sortOrder, ['asc', 'desc'])) {
            $query->orderBy('datePublished', $sortOrder);
        } else {
            $query->orderBy('datePublished', 'desc');
        }

        // 5. Ejecutar la consulta con paginación integrada para optimizar el rendimiento de la memoria
        $publications = $query->paginate(12);

        // 6. Retornar los resultados estructurados a la vista correspondiente
        return view('dashboard', compact('publications'));
    }
}
