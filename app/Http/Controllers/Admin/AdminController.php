<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();

        $totalAdmins = User::where('is_admin', true)->count();

        $regularUsers = User::where('is_admin', false)->count();

        return view('admin.dashboard', compact('totalUsers', 'totalAdmins', 'regularUsers'));
    }
    public function users()
    {
        $users = User::orderBy('id', 'desc')->paginate(5);
        return view('admin.users', compact('users'));
    }
    public function toggleAdmin(User $user)
    {
        if($user->id === auth()->id()){
            return back()->with('error', 'Ты не можешь себе изменить права');
        }

        $user->is_admin = !$user->is_admin;

        $user->save();

        $status = $user->is_admin ? 'стал админом' : 'снят с должности';
        return back()->with('success', "Пользователь {$user->name} {$status}");
    }
}
