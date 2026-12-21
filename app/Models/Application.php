<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Application  extends Model
{
    use HasFactory;
    protected $primaryKey=  'application_id';
    protected $fillable = [
      
        'user_name',
        'user_email',
        'role_id',
        'letter_txt',
        'resume_file',
        'created_at',
        'updated_at'

        
    ];
    public function job(){
       return  $this ->belongsTo(Job::class,'role_id','id');
    }
   
}
