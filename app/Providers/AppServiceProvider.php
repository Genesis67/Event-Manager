<?php
<<<<<<< HEAD

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
=======
namespace App\Providers;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
>>>>>>> 828cbbd4797896ecbeca35beb17f0289eb03b4a9

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
<<<<<<< HEAD
        // Allows anyone with role_level 1 (Contributor) or higher to access the admin routes.
        Gate::define('admin-panel', function(User $user){
            //return true or false if user is contributor (role level = 1 or higher)
            return $user->contributor();
        }); 
       // Only allows Level 3 users to manage critical settings
          Gate::define('manage-roles', function(User $user){
            return $user->superAdmin();
          });

}
=======
        //
          Gate::define('update-comment', function (User $user, Comment $comment) {
            return $user->id === $comment->user_id;
        });
    }
>>>>>>> 828cbbd4797896ecbeca35beb17f0289eb03b4a9
}
