<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use  Illuminate\Database\Eloquent\Model;   

class Job extends Model{

// create database table columns. 
    use HasFactory;
    
    protected $fillable = [
        // data models
        'role_id',
        'role_name',
        'role_description',
        'role_location',
        'role_salary',
        'role_type',
        'role_company',
        'role_settings',
        'role_level',
        
    ];

}
?>