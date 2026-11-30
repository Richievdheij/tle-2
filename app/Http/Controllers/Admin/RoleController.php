<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class RoleController extends Controller
{
    /**
     * The roles of all users.
     *
     * US-26 (#30).
     */
    public function index(): View
    {
        return view('admin.roles.index');
    }
}
