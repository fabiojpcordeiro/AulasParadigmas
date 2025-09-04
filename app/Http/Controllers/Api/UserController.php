<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateUserRequest;
use Illuminate\Http\Request;
use App\Http\Services\UserService;
use App\Models\User;

class UserController extends Controller
{
    //instanciando o $userService para poder se conectar
    public function __construct(private UserService $userService){}

    public function index(Request $request)
    {
        return response()->json(['data' => $this->userService->index($request->all())]);
    }


    public function store(CreateUserRequest $request)
    {   
        return response()->json(['data'=>$this->userService->store($request->validated())]);
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        //
    }


    public function update(Request $request, string $id)
    {
        //
    }


    public function destroy(string $id)
    {
        $this->userService->destroy($id);
    }
}
