<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\FoundPetController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LostPetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VetController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (MVC Flow: URL -> Route -> Controller -> Model -> Blade View)
|--------------------------------------------------------------------------
| Every page in PetWelfare is served through a Controller method rather than
| returning views directly from routes/web.php.
*/

// Public Landing Page & Assignment Route-Parameter Demo
Route::get('/', [HomeController::class, 'index'])->name('home');

// Optional {name?} parameter typed in the URL flows: Route -> HomeController@greeting -> greeting.blade.php
Route::get('/greeting/{name?}', [HomeController::class, 'greeting'])->name('greeting');

/*
|--------------------------------------------------------------------------
| Guest-Only Authentication Routes ('guest' middleware)
|--------------------------------------------------------------------------
| Logged-in users visiting /login or /register are redirected to /dashboard
| (configured in bootstrap/app.php).
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

/*
|--------------------------------------------------------------------------
| Authenticated User Routes ('auth' middleware)
|--------------------------------------------------------------------------
| Only logged-in users can access the dashboard, profile, create forms,
| adoption actions, and clinic registration.
| Note: Specific `/create` routes are placed BEFORE `/.../{id}` wildcard routes
| so Laravel does not treat the word "create" as a numeric ID.
*/
Route::middleware('auth')->group(function () {
    // Personal Dashboard & Logout
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile Settings (view & update name, email, password)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Lost Pet Submission
    Route::get('/lost-pets/create', [LostPetController::class, 'create'])->name('lost.create');
    Route::post('/lost-pets', [LostPetController::class, 'store'])->name('lost.store');

    // Found / Spotted Pet Submission
    Route::get('/found-pets/create', [FoundPetController::class, 'create'])->name('found.create');
    Route::post('/found-pets', [FoundPetController::class, 'store'])->name('found.store');

    // Adoption Listing Creation & Adoption Request Action
    Route::get('/adoption/create', [AdoptionController::class, 'create'])->name('adoption.create');
    Route::post('/adoption', [AdoptionController::class, 'store'])->name('adoption.store');
    Route::post('/adoption/{adoption}/adopt', [AdoptionController::class, 'adopt'])->name('adoption.adopt');

    // Veterinarian Clinic Registration (further restricted to 'vet' and 'admin' roles in VetController)
    Route::post('/veterinarians', [VetController::class, 'store'])->name('vets.store');

    // Community Forum Post Creation
    Route::get('/forum/create', [ForumController::class, 'create'])->name('forum.create');
    Route::post('/forum', [ForumController::class, 'store'])->name('forum.store');
});

/*
|--------------------------------------------------------------------------
| Public Browsing & Detail Pages
|--------------------------------------------------------------------------
| Accessible without logging in. `whereNumber('id')` ensures {id} only matches
| numeric IDs and passes the parameter cleanly from Controller to Blade view.
*/
Route::get('/lost-pets', [LostPetController::class, 'index'])->name('lost.index');
Route::get('/lost-pets/{id}', [LostPetController::class, 'show'])->whereNumber('id')->name('lost.show');

Route::get('/found-pets', [FoundPetController::class, 'index'])->name('found.index');
Route::get('/found-pets/{id}', [FoundPetController::class, 'show'])->whereNumber('id')->name('found.show');

Route::get('/adoption', [AdoptionController::class, 'index'])->name('adoption.index');
Route::get('/adoption/{id}', [AdoptionController::class, 'show'])->whereNumber('id')->name('adoption.show');

Route::get('/veterinarians', [VetController::class, 'index'])->name('vets.index');
Route::get('/veterinarians/{id}', [VetController::class, 'show'])->whereNumber('id')->name('vets.show');

Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes ('auth' + AdminMiddleware)
|--------------------------------------------------------------------------
| All URLs start with `/admin` and route names start with `admin.`.
| AdminMiddleware verifies the user has `role === 'admin'`.
*/
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    // Admin Overview Metrics
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // User Management (list, change role, delete user)
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users');
    Route::post('/users/{user}/role', [Admin\UserController::class, 'updateRole'])->name('users.role');
    Route::post('/users/{user}/delete', [Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Lost & Found Reports Moderation
    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports');
    Route::post('/reports/lost/{lostPet}/toggle', [Admin\ReportController::class, 'toggleLost'])->name('reports.lost.toggle');
    Route::post('/reports/lost/{lostPet}/delete', [Admin\ReportController::class, 'destroyLost'])->name('reports.lost.destroy');
    Route::post('/reports/found/{foundPet}/delete', [Admin\ReportController::class, 'destroyFound'])->name('reports.found.destroy');

    // Adoption Listings Moderation
    Route::get('/adoptions', [Admin\AdoptionController::class, 'index'])->name('adoptions');
    Route::post('/adoptions/{adoption}/toggle', [Admin\AdoptionController::class, 'toggle'])->name('adoptions.toggle');
    Route::post('/adoptions/{adoption}/delete', [Admin\AdoptionController::class, 'destroy'])->name('adoptions.destroy');

    // Community Forum Moderation
    Route::get('/forum', [Admin\ForumController::class, 'index'])->name('forum');
    Route::post('/forum/{forumPost}/delete', [Admin\ForumController::class, 'destroy'])->name('forum.destroy');
});
