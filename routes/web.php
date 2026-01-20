<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('home');
// });

Route::get("/register", function () {
    return view("register");
})->name('register');

Route::post("/doregister", function () {
    echo "User is registered";
})->name('doregister');

Route::get("/login", function () {
    return view("login");
})->name('login');

Route::post("/dologin", function () {
    echo "User is logged in";
})->name('dologin');

Route::get("/welcome", function () {
    return view("welcome");
})->name('welcome');

Route::get("/logout", function () {
    echo "User is logged out";
})->name('logout');

Route::get("/users", function () {
    return view("showusers");
})->name('showusers');


Route::get("/update", function () {
    return view("update");
})->name('update');

Route::post("/doupdate", function () {
    echo "Record is updated";
})->name('doupdate');