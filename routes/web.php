<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Http\Middleware\EnsureTokenIsValid;

Route::get('/welcome', function () {
    $name = "Gomathi";
    return view('welcome', compact('name'));
});

Route::get('/user', [UserController::class, 'index']);

Route::get('/tasks', function () {
    $tasks = DB::table('tasks')->get();
    return $tasks;
});

Route::get('/log-example', function () {

    Log::info('Laravel application started');
    return 'Log created successfully';
});

// view() loads the Blade file.
// compact('name') passes the PHP variable to the view.
// {{ $name }} displays the variable.

//named routes
Route::get('/profile', function () {
    return 'User Profile';
})->name('profile');

//route param
Route::get('/user/{id}', function (string $id) {
    return 'User ID: '.$id;
});

//multi param
Route::get('/user/{id}/post/{post}', function ($id, $post) {
    return "User: $id, Post: $post";
});

//optional param
Route::get('/user/{name?}', function ($name = 'Guest') {
    return $name;
});

//regular expresion constraint
Route::get('/user/{id}', function ($id) {
    return $id;
})->where('id', '[0-9]+');

//route groups - allow multiple routes to share common configurations
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return 'Dashboard';
    });

    Route::get('/profile', function () {
        return 'Profile';
    });
    //Both routes use the authentication middleware
});

//You can define routes for different subdomains.(subdomain)
Route::domain('{account}.example.com')->group(function () {
    Route::get('/user/{id}', function ($account, $id) {
        return "Account: $account, User: $id";
    });
}); // eg->company.example.com/user/10

//Route Prefixes - You can add a common prefix to multiple routes
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return 'Admin Dashboard';
    });

    Route::get('/users', function () {
        return 'Admin Users';
    });
});// eg -> /admin/dashboard, /admin/users

// Route Name Prefixes - You can add a common prefix to route names
Route::name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return 'Dashboard';
    })->name('dashboard');
});// eg -> admin.dashboard


// Route Model Binding
// Implicit Binding
Route::get('/user/{user}', function (User $user) {
    return $user;
}); // Laravel automatically retrieves the user based on the ID

// Implicit enum binding
enum Category: string
{
    case Admin = 'admin';
    case User = 'user';
}

//route
Route::get('/category/{category}', function (Category $category) {
    return $category->value;
}); // eg -> /category/admin -> o/p: admin

// Explicit Binding
Route::model('user', User::class); // Laravel resolves the {user} parameter into a User model

//Fallback Routes - Fallback routes handle requests that don't match any registered route
Route::fallback(function () {
    return 'Page Not Found';
});

//If the user exceeds the limit, Laravel returns HTTP 429 (Too Many Requests)
Route::get('/test', function () {
    return 'Hello';
})->middleware('throttle:global');

Route::get('/dashboard', function () {
    return 'Welcome to Dashboard';
})->middleware(EnsureTokenIsValid::class);

Route::get('/admin/dashboard', function () {
    return 'Welcome Admin';
})->middleware('role:admin');

//csrf
Route::get('/register', function () {
    return view('register');
});

Route::post('/register', function () {
    return "Registration successful";
});