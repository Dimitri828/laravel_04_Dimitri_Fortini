<?php

use App\Http\Controllers\ChromaticController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\MetallicController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/',[PublicController::class, ("homepage")] )->name("homepage");
Route::get("/general",[GeneralController::class,("general")])->name("general");
Route::get("/detail/{id}/chromatic",[ChromaticController::class,("chromatic")])->name("chromatic");
Route::get("/detail/{id}/metallic",[MetallicController::class,("metallic")])->name("metallic");