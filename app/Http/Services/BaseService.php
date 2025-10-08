<?php

namespace App\Http\Services;

use App\Http\Repositories\BaseRepository;
use App\Interfaces\Service;
use Illuminate\Database\Eloquent\Model;

class BaseService implements Service
{
    private BaseRepository $repository;

    public function __construct(Model $model)
    {
        $this->repository = new BaseRepository($model);
    }

    public function store(array $data)
    {
        return $this->repository->store($data);
    }

    public function destroy($id)
    {
        $this->repository->destroy($id);
    }

    public function update(array $data, string $id)
    {
        return $this->repository->update($data, $id);
    }
    
    public function show(string $id)
    {
        return $this->repository->show($id);
    }
}
