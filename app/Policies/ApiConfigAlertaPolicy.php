<?php

namespace App\Policies;

use App\Models\Usuario;
use App\Models\api\ApiConfigAlerta;
use Illuminate\Auth\Access\Response;

class ApiConfigAlertaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Usuario $usuario): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Usuario $usuario, ApiConfigAlerta $apiConfigAlerta): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Usuario $usuario): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Usuario $usuario, ApiConfigAlerta $apiConfigAlerta): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Usuario $usuario, ApiConfigAlerta $apiConfigAlerta): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Usuario $usuario, ApiConfigAlerta $apiConfigAlerta): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Usuario $usuario, ApiConfigAlerta $apiConfigAlerta): bool
    {
        return false;
    }
}
