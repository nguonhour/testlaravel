<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\job;

class Tag extends Model
{
    /** @use HasFactory<\Database\Factories\TagFactory> */
    use HasFactory;
    protected $table = "tags";
    protected $fillable = ['name'];

    public function job() {
        return $this->belongsToMany(Job::class,'tag_job');
        // return $this->belongsToMany(Job::class, 'job_tag', 'tag_id', 'job_list');
    }
}
