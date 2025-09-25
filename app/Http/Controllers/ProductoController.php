<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Http\Resources\ProductoResource;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::query();

        // Búsqueda por nombre
        if ($search = $request->query('search')) {
            $query->where('nombre', 'like', "%{$search}%");
        }

        // Devolver productos paginados (9 por página)
        return ProductoResource::collection(
            $query->orderBy('id', 'asc')->paginate(9)
        );
    }
}
