<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;

class TeamController extends BaseStaffController
{
    protected string $role = User::ROLE_EQUIPE;
    protected string $routePrefix = 'admin.equipe';
    protected string $label = "Membre d'équipe";
}
