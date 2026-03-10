<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{HasMany, BelongsTo, BelongsToMany};

class Project extends Model
{
    protected $fillable = ['name', 'description', 'owner_id'];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function studies(): HasMany
    {
        return $this->hasMany(Study::class);
    }

    public function variables(): HasMany
    {
        return $this->hasMany(Variable::class);
    }

    public function researchers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    // Get all users associated with the project (including owner)
    public function allUsers()
    {
        return $this->researchers->push($this->owner)->unique();
    }
}