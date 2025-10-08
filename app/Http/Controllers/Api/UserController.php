<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Services\BaseService;
use Illuminate\Http\Request;
use App\Http\Services\UserService;
use App\Models\User;

class UserController extends Controller
{
    //instanciando o $userService para poder se conectar
    
    private $userService;
    private $baseService;
    
    public function __construct(UserService $userService){
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        return response()->json(['data' => $this->userService->index($request->all())]);
    }

    public function store(CreateUserRequest $request)
    {   
        $data = $request->validated();
        return response()->json(['data'=>$this->baseService->store(
            [
                'name' => $data['name'],
                'email'=> $data['email'],
                'password'=> bcrypt($data['password'])
            ]
        )]);
    }

    public function show(string $id)
    {
        return response()->json(['data'=>$this->baseService->show($id)]);
    }

    public function update(UpdateUserRequest $request, string $id)
    {
        return response()->json(['data'=>$this->baseService->update($request->validated(), $id)]);
    }

    public function destroy(string $id)
    {
        $this->baseService->destroy($id);
    }
}
