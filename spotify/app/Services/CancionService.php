<?php
namespace App\Services;

use App\Repositories\Interfaces\CancionRepositoryInterface;

class CancionService
{
    protected $cancionRepository;

    public function __construct(CancionRepositoryInterface $cancionRepository)
    {
        $this->cancionRepository = $cancionRepository;
    }

    public function getAllCanciones()
    {
        return $this->cancionRepository->getAllCanciones();
    }

    public function createCancion(array $data)
    {
        return $this->cancionRepository->createCancion($data);
    }

    public function getCancionById($id)
    {
        return $this->cancionRepository->getCancionById($id);
    }

    public function updateCancion($id, array $data)
    {
        return $this->cancionRepository->updateCancion($id, $data);
    }

    public function deleteCancion($id)
    {
        return $this->cancionRepository->deleteCancion($id);
    }
}