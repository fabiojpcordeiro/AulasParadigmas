<?php

namespace App\Http\Services;

use App\Http\Repositories\UserRepository;
use App\Interfaces\Service;

class UserService
{

    public function __construct(private UserRepository $userRepository) {}
    
    public function index(array $data)
    {
        return $this->userRepository->index($data);
    }
    
}
