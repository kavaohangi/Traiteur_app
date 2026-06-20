<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;

class LivreurController extends BaseStaffController
{
    protected string $role = User::ROLE_LIVREUR;
    protected string $routePrefix = 'admin.livreurs';
    protected string $label = 'Livreur';
}
