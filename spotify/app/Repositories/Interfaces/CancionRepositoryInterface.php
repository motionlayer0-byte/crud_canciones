<?php

namespace App\Repositories\Interfaces;

interface CancionRepositoryInterface
{
    public function getAllCanciones();

    public function getCancionById($id);

    public function createCancion(array $data);

    public function updateCancion($id, array $data);

    public function deleteCancion($id);
}