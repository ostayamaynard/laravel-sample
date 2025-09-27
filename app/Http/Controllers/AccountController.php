<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
class AccountController extends Controller
{
    public function user()
    {
        /** @var User */
        $user = auth()->user();

        return response()
            ->json($user);
    }

    public function update_profile(Request $request)
    {
        $user = auth()->user();

        $this->validate($request, [
            'name' => 'required|string|max:191',
            'email' => 'required|string|email|max:191|unique:users,email,' . $user->id,
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($user->save()) {
            return response()->json(['status' => true, 'message' => 'User updated successfully']);
        } else {
            return response()->json(['status' => false, 'message' => 'There is some problem. Please try again!']);
        }
    }

    public function update_password(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|max:100',
            'password_confirm' => 'required|same:password',
        ]);

        $password = $request->get('password');
        $user = auth()->user();

        $user->password = Hash::make($password);
        $user->save();

        return response([
            'message' => 'success'
        ]);
    }

    public function update_redmine_key(Request $request) {
        $request->validate([
            'redmine_api_key' => 'required',
        ]);

        $user = auth()->user();

        $user->redmine_api_key = $request->get('redmine_api_key');
        $user->save();

        return response([
            'message' => 'success'
        ]);
    }

    
}
