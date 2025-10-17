<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    //
       use HasFactory;
      protected $fillable = [
      'title',
        'location',
        'content',
        'img_path',
        'EventDate',
        'user_id',
     
    ];
    //event can be rsvp by many users 
     public function attendees(){
        return $this->belongsToMany(User::class, 'rsvps');
    }
    public $timestamps = false; 
}
