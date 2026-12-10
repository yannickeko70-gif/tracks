<?php

use App\Http\Controllers\ClasseResourceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserResourceController;
use App\Http\Controllers\HomeResourceController;
use App\Http\Controllers\DepartementResourceController;
use App\Http\Controllers\EnseignantResourceController;
use App\Http\Controllers\EtudiantResourceController;
use App\Http\Controllers\FiliereResourceController;
use App\Http\Controllers\NiveauResourceController;
use App\Http\Controllers\ParentResourceController;
use App\Http\Controllers\ResponsableAcademiqueResourceController;
use App\Http\Controllers\RolePermissionResourceController;

//La route de la page d'accueil qui est la page Welcome
Route::get('/', [HomeResourceController::class, 'index']);

//Départements routes : liste + ajout + modification + suppression via le modal
Route::prefix("departement")
    ->name("departement.")
    ->controller(DepartementResourceController::class)
    ->group(function(){
        Route::get("/index", "index")->name("index");
        Route::post("/store", "store")->name("store");
        Route::put("/update/{departement}", "update")->name("update");
        Route::delete("/delete/{departement}", "destroy")->name("delete");
    });

Route::get('/filiere', [FiliereResourceController::class, 'index']);

//Filières routes : liste + ajout + modification + suppression via le modal
Route::prefix("filiere")
    ->name("filiere.")
    ->controller(FiliereResourceController::class)
    ->group(function(){
        Route::get("/index", "index")->name("index");
        Route::post("/store", "store")->name("store");
        Route::put("/update/{filiere}", "update")->name("update");
        Route::delete("/delete/{filiere}", "destroy")->name("delete");
    });

//Niveaux routes : liste + ajout + modification + suppression via le modal
Route::prefix("niveau")
    ->name("niveau.")
    ->controller(NiveauResourceController::class)
    ->group(function(){
        Route::get("/index", "index")->name("index");
        Route::post("/store", "store")->name("store");
        Route::put("/update/{niveau}", "update")->name("update");
        Route::delete("/delete/{niveau}", "destroy")->name("delete");
    });

//Classes routes : liste + ajout + modification + suppression via le modal
Route::prefix("classe")
    ->name("classe.")
    ->controller(ClasseResourceController::class)
    ->group(function(){
        Route::get("/index", "index")->name("index");
        Route::post("/store", "store")->name("store");
        Route::put("/update/{classe}", "update")->name("update");
        Route::delete("/delete/{classe}", "destroy")->name("delete");
    });

//Etudiants routes : liste + ajout + modification + suppression via le modal
Route::prefix("etudiant")
    ->name("etudiant.")
    ->controller(EtudiantResourceController::class)
    ->group(function(){
        Route::get("/index", "index")->name("index");
        Route::post("/store", "store")->name("store");
        Route::put("/update/{etudiant}", "update")->name("update");
        Route::delete("/delete/{etudiant}", "destroy")->name("delete");
    });

//Enseignants routes : liste + ajout + modification + suppression via le modal
Route::prefix("enseignant")
    ->name("enseignant.")
    ->controller(EnseignantResourceController::class)
    ->group(function(){
        Route::get("/index", "index")->name("index");
        Route::post("/store", "store")->name("store");
        Route::put("/update/{enseignant}", "update")->name("update");
        Route::delete("/delete/{enseignant}", "destroy")->name("delete");
    });

//Responsables Académique routes : liste + ajout + modification + suppression via le modal
Route::prefix("responsableAcademique")
    ->name("responsableAcademique.")
    ->controller(ResponsableAcademiqueResourceController::class)
    ->group(function(){
        Route::get("/index", "index")->name("index");
        Route::post("/store", "store")->name("store");
        Route::put("/update/{responsableAcademique}", "update")->name("update");
        Route::delete("/delete/{responsableAcademique}", "destroy")->name("delete");
    });

//Parents routes : liste + ajout + modification + suppression via le modal
Route::prefix("parent")
    ->name("parent.")
    ->controller(ParentResourceController::class)
    ->group(function(){
        Route::get("/index", "index")->name("index");
        Route::post("/store", "store")->name("store");
        Route::put("/update/{parent}", "update")->name("update");
        Route::delete("/delete/{parent}", "destroy")->name("delete");
    });

//Rôles et Permissions routes : liste + ajout + modification + suppression via le modal
Route::prefix("rolePermission")
    ->name("rolePermission.")
    ->controller(RolePermissionResourceController::class)
    ->group(function(){
        Route::get("/index", "index")->name("index");
        Route::post("/store", "store")->name("store");
        Route::put("/update/{rolePermission}", "update")->name("update");
        Route::delete("/delete/{rolePermission}", "destroy")->name("delete");
    });


//Utilisateurs routes : liste + fiche + ajout + modification + suppression
Route::prefix("users")
    ->name("users.")
    ->controller(UserResourceController::class)
    ->group(function(){
        Route::get("/index", "index")->name("index");
        Route::get("/show/{user}", "show")->name("show");
        Route::post("/store", "store")->name("store");
        Route::put("/update/{user}", "update")->name("update");
        Route::delete("/delete/{user}", "destroy")->name("delete");
    });
