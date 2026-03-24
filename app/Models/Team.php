<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    //
    protected $fillable = ['name', 'leader_id', 'description'];
    //leader
    public function leader()
    {
        return $this->belongsTo(User::class, 'leader_id');
    }
    //member
    public function members()
    {
        return $this->hasMany(TeamMember::class);
    }
}
