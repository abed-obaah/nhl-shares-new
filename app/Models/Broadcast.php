<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Broadcast extends Model
{
    use HasUuids;

    protected $fillable = ['title', 'content', 'type', 'sender_id'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'broadcast_user', 'broadcast_id', 'user_id')
            ->withPivot('read_at')
            ->withTimestamps();
    }
}
