<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use App\Http\Requests\UserFormRequest;
use App\Models\User;
use Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::all()->except(Auth::id());

        return UserResource::collection($users);
    }

    public function show(Request $request, $user)
    {
        $user = User::with('clients')
        ->find($user);
        
        return new UserResource($user);
    }

    public function store(UserFormRequest $request)
    {
        $this->validate($request, [
            'email' => 'required|email:filter|unique:users,email',
            'password' => 'required',
            'password_confirm' => 'required|same:password',
        ]);
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_type' => $request->user_type,
        ]);

        $user->clients()->attach($request->client_id);

        return new UserResource($user);

    }

    public function update(UserFormRequest $request, $id)
    {
        $user = User::find($id);
        $this->validate($request, [
            'email' => 'required|email:filter|unique:users,email,' .  $user->id,
        ]);

        $params = [
            'name' => $request->name,
            'email' => $request->email,
            'user_type' => $request->user_type,
        ];

        if ($request->password) {
            $this->validate($request, [
                'password_confirm' => 'required|same:password',
            ]);
            $params['password'] = Hash::make($request->password);
        }

        $user->update($params);

        $user->clients()->sync($request->client_id);

        return new UserResource($user);
    }

    public function destroy($id)
    {
        return User::find($id)->delete();
    }
}
