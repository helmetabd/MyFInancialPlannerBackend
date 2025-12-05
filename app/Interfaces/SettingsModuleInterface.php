<?php

namespace App\Interfaces;

use Illuminate\Support\Collection;


interface SettingsModuleInterface
{
    public function index(): Collection;
    public function update(object $request): void;
    public function getUsers(): Collection;
}