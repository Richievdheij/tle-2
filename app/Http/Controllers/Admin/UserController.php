<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Every user with their role.
     */
    public function index(): View
    {
        return view('admin.users.index');
    }
}
