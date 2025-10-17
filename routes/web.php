<?php
<<<<<<< HEAD
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RsvpController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'index'])->name('index');
Route::get('/show/{event}', [EventController::class, 'show'])->name('showEvent');
//admin middleware
Route::middleware(['auth', 'can:admin-panel'])->group(function () {
    Route::resource('admin', AdminController::class)->parameters(['admin'=>'event'])->names([
        'index' => 'admin', // Forces the 'admin' route name for the index method
        // You may want to rename others if your old code relied on those names too
         // Renames 'admin.create' to 'create'
         'create'=>'create',
         'show'=>'showPage',
         'edit'=>'editPage',
         'destroy'=>'deleteEvent',
         'store'=>'store',
         'update'=>'update',
         
    ]);
});
Route::post('store/{event}', [RsvpController::class, 'store'])->name('rsvp.store');
Route::delete('delete/{event}', [RsvpController::class, 'destroy'])->name('rsvp.destroy');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


// Route::get('/admin/create', [AdminController::class, 'create'])->name('create')->middleware('auth');
// Route::post('/admin/store', [AdminController::class, 'store'])->name('store')->middleware('auth');
// Route::get('/admin', [AdminController::class, 'admin'])->name('admin')->middleware('auth');
// Route::get('/admin/show/{event}', [AdminController::class, 'show'])->name('showPage')->middleware('auth');
// Route::get('/admin/edit/{event}', [AdminController::class, 'edit'])->name('editPage')->middleware('auth');
// Route::put('/admin/update/{event}', [AdminController::class, 'update'])->name('update')->middleware('auth');
// Route::delete('admin/{event}', [AdminController::class, 'destroy'])->name('deleteEvent')->middleware('auth');
=======
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// This will be the main page showing all blog posts
Route::get('/', [PostController::class, 'index'])->name('posts.index');


// All posts-related routes, except for the index and show methods, require authentication.
Route::middleware('auth')->group(function() {
    Route::resource('posts', PostController::class)->except(['index', 'show']);
 });

 //create a public route for viewing individual post
 Route::get('/posts/{post}',[PostController::class, 'show'])->name('posts.show');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashbord', [PostController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');
Route::post('/comment', [CommentController::class, 'store'])->name('comment.store');

Route::middleware(['auth'])->group(function(){
Route::get('/comment/{comment}/edit', [CommentController::class, 'edit'])->name('comment.edit');
Route::put('/comment/{comment}/edit', [CommentController::class, 'update'])->name('comment.update');
});


Route::post('/posts/{post}/like', [LikeController::class, 'store'])->name('posts.like');
Route::delete('/posts/{post}/unlike', [LikeController::class, 'destroy'])->name('posts.unlike');


Route::get('/follow/{id}', [FollowController::class, 'FollowPage'])->name('posts.followPage');
Route::post('/user/{user}/follow', [FollowController::class, 'store'])->name('user.follow');
Route::delete('/user/{user}/follow', [FollowController::class, 'destroy'])->name('user.unfollow');

 // The profile routes from Laravel Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
require __DIR__.'/auth.php';
>>>>>>> 828cbbd4797896ecbeca35beb17f0289eb03b4a9
