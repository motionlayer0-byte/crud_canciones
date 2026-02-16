<?php

namespace App\Repositories\Eloquent;

use App\Models\Cancion;
use App\Repositories\Interfaces\CancionRepositoryInterface;

class CancionRepository implements CancionRepositoryInterface
{
    public function getAllCanciones()
    {
        return Cancion::all();
    }

    public function getCancionById($id)
    {
        return Cancion::find($id);
    }

    public function createCancion(array $data)
    {
        return Cancion::create($data);
    }

    public function updateCancion($id, array $data)
    {
        $cancion = Cancion::find($id);
        if (!$cancion) return null;
        $cancion->update($data);
        return $cancion;
    }

    public function deleteCancion($id)
    {
        $cancion = Cancion::find($id);
        if (!$cancion) return false;
        return $cancion->delete();
    }
}
