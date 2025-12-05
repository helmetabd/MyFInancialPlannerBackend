<?php
namespace App\Interfaces;
use App\Http\Requests\UserForm;
use App\Http\Requests\UserUpdateForm;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserModuleInterface
{
    public function index(Request $request): AnonymousResourceCollection;
    public function create(): array;
    public function store(UserForm $request): void;
    public function show($id): UserResource;
    public function edit($id): object;
    public function update(UserUpdateForm $request, $id): void;
}