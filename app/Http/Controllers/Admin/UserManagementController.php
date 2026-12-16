<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function __invoke(Request $request)
    {
        abort_unless($request->user()->can('viewAny', User::class), 403);

        return view('admin.users.index', [
            'users' => User::all()
        ]);
    }
}
