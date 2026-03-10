<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Variable extends Model
{
    protected $fillable = ['project_id', 'name', 'type', 'order'];
    // Types: 'text', 'numeric', 'categorical'
}