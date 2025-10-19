<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/setup', function(){
    $credentials = [
        'email' => "admin@admin.com",
        'password' => "password"
    ];
    if (!Auth::guard('web')->attempt($credentials)) {
        $user = new \App\Models\User();
        $user->name = 'admin';
        $user->email = $credentials['email'];
        $user->password = Hash::make($credentials['password']);
        $user->save();
        
    }
    if (Auth::guard('web')->attempt($credentials)) {
        $user = Auth::user();
        $adminToken = $user->createToken('admin-token', ['create','update', 'delete']);
        $updateToken = $user->createToken('update-token', ['create','update']);
        $basicToken = $user->createToken('basic-token', ['create']);
        return[
            'admin' => $adminToken->plainTextToken,
            'update' => $updateToken->plainTextToken,
            'basic' => $basicToken->plainTextToken,
        ];
    }
});
