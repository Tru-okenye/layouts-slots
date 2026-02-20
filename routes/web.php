<?php

use Illuminate\Support\Facades\Route;
$users = [
        ["name"=>"truphy", "age"=>"24", "id"=>"1"],
        ["name"=>"kerubo", "age"=>"23", "id"=>"3"],
    ];


Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/friends', function () use ($users){

    return view('friends', ["users"=>$users]);
});

Route::get('/friends/{id}', function ($id)use ($users){

  
    $selectedUser = null;

    foreach ($users as $user) {
        if ($user['id'] == $id) {
            $selectedUser = $user;
            break;
        }
    }

    return view('show', ["id"=>$id], ["user" => $selectedUser]);
});
