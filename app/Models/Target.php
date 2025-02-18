<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Target extends Model
{
    use HasFactory;
    protected $table = 'target'; // Explicitly define the table name

    protected $fillable = ['user_id', 'target_description'];

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'target_tags');
    }
}
