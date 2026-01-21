<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petition extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'recipient',
        'signatures',
        'status',
        'image',
        'user_id',
        'category_id'
    ];


    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }


    public function signers()
    {
        return $this->belongsToMany(User::class, 'petition_user', 'petition_id', 'user_id');

    }
    public function files()
    {
        return $this->hasMany(File::class);
    }
}
