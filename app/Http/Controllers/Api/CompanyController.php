<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Services\BaseService;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    private BaseService $service;

    public function __construct(BaseService $service)
    {
        $this->service = new BaseService(new Company);
    }

    public function index()
    {
        //
    }

    public function store(Request $request)
    {
        return response()->json(['data'=> $this->service->store($request->all())]);
    }

    public function show(string $id)
    {
        return response()->json(['data'=> $this->service->show($id)]);
    }

    public function update(Request $request, string $id)
    {
        return response()->json(['data'=> $this->service->update($request->all(), $id)]);
    }

    public function destroy(string $id)
    {
        $this->service->destroy($id);
        return response()->json(['data'=>'Usuário deletado']);
    }
}
