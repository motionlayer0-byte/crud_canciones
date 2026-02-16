<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancionRequest;
use App\Services\CancionService;

class CancionController extends Controller
{
    protected $cancionService;

    public function __construct(CancionService $cancionService)
    {
        $this->cancionService = $cancionService;
    }

    public function index()
    {
        $canciones = $this->cancionService->getAllCanciones();
        return response()->json($canciones);
    }

    public function store(CancionRequest $request)
    {
        $data = $request->validated();
        $cancion = $this->cancionService->createCancion($data);
        return response()->json($cancion, 201);
    }

    public function show($id)
    {
        $cancion = $this->cancionService->getCancionById($id);
        if (!$cancion) {
            return response()->json(['message' => 'Canción no encontrada'], 404);
        }
        return response()->json($cancion);
    }

    public function update(CancionRequest $request, $id)
    {
        $data = $request->validated();
        $updatedCancion = $this->cancionService->updateCancion($id, $data);
        if (!$updatedCancion) {
            return response()->json(['message' => 'Canción no encontrada'], 404);
        }
        return response()->json($updatedCancion);
    }

    public function destroy($id)
    {
        $deleted = $this->cancionService->deleteCancion($id);
        if (!$deleted) {
            return response()->json(['message' => 'Canción no encontrada'], 404);
        }
        return response()->json(['message' => 'Canción eliminada exitosamente']);
    }
}