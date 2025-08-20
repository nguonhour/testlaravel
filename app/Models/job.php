<?php
    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Support\Arr;

    class job extends Model{
        use HasFactory;
        protected $table = 'job_list';

        protected $fillable = ['employer_id','title','salary'];
        public function employer() {
            return $this->belongsTo(related: Employer::class);
        }
        public function tags() {
            return $this->belongsToMany(Tag::class,'tag_job');
            // return $this->belongsToMany(Tag::class, 'job_tag', 'job_list', 'tag_id');foreignPivotKey:"job_list_id"
        }
        // public static function all():array {
        //     return[
        //         [
        //             'id' => 1,
        //             'title' => 'software',
        //             'salary' => '2000$',
        //         ],
        //         [
        //             'id' => 2,
        //             'title' => 'programmer',
        //             'salary' => '4000$',
        //         ],
        //         [
        //             'id' => 3,
        //             'title' => 'teacher',
        //             'salary' => '3000$',
        //         ]
        //     ];
        // }

        // public static function find(int $id):array {
            
        //     $jobs = Arr::first(static::all(), fn($job) => $job['id'] == $id);
        //     // return Arr::first(job::all(), fn($job) => $job['id'] == $id);
        //     if(!$jobs) { abort(404);}
        //     return $jobs;
        // }
    }