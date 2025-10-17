<?php
<<<<<<< HEAD

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
=======
namespace App\Models;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
>>>>>>> 828cbbd4797896ecbeca35beb17f0289eb03b4a9
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
<<<<<<< HEAD
        'is_admin',
=======
>>>>>>> 828cbbd4797896ecbeca35beb17f0289eb03b4a9
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

<<<<<<< HEAD
//a user can rsvp many events
    public function events(){
        return $this->belongsToMany(Event::class, 'rsvps');
    }
=======
>>>>>>> 828cbbd4797896ecbeca35beb17f0289eb03b4a9
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
<<<<<<< HEAD
    public function superAdmin(): bool {
        return $this->role_level === 3;

    }

    public function eventManager(): bool {
        return $this->role_level >= 2;
    }

    public function contributor(): bool {
        return $this->role_level >= 1;
    }
//method for policies
public function createdEvents(){
    return $this->hasMany(Event::class, 'user_id');
}
=======
    public function posts(): HasMany {
        return $this->hasMany(Post::class);
    }

    public function likedPosts(){
        return $this->belongsToMany(Post::class, 'likes', 'user_id', 'post_id');
    }
//this function allows u to find all users a specific user is following,
 
    public function following(): BelongsToMany{
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id');
    }
//The following relationship defines an inverse relationship to find all the users who are following them
    public function followers(): BelongsToMany{
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id');
    }
    //Helper method: check if the current user is following another user.
    public function isFollowing(User $user): bool {
        return $this->following->contains($user->id);
    }
>>>>>>> 828cbbd4797896ecbeca35beb17f0289eb03b4a9
}
