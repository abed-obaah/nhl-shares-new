<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\AdminUser;
use App\Models\User;

class AuditLog extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'audit_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'actor_admin_id',
        'actor_user_id',
        'action',
        'target_table',
        'target_id',
        'diff',
    ];

    protected $casts = [
        'diff' => 'array',
    ];

    public function actorAdmin()
    {
        return $this->belongsTo(AdminUser::class, 'actor_admin_id');
    }

    public function actorUser()
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}
