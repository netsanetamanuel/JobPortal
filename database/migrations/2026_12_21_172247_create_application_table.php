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
       
    Schema::create('applications', function (Blueprint $table) {
        $table->id('application_id');

        $table->string('user_name');
        $table->string('user_email');

        $table->foreignId('role_id')
            ->constrained('jobs')
            ->cascadeOnDelete();

        $table->text('letter_txt');
        $table->string('resume_file');

        $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application');
    }
};
