<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('role_name');
            $table->longText('role_description');
            $table->string('role_location');
            $table->string('role_salary');
            $table->string('role_type');
            $table->string('role_company');
            $table->string('role_settings');
            $table->string('role_level');
         
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }
};
