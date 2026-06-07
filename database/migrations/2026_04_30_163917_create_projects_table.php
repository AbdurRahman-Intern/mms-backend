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
        Schema::create('projects', function (Blueprint $table) {
             $table->id();
            $table->string('student_name');
            $table->enum('type', ['monograph', 'thesis']);
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrined('user');

        // workflow control
            $table->integer('current_step')->default(1);
            $table->enum('status', ['in_progress', 'completed'])->default('in_progress');

        // step 5 (group approval)
            $table->integer('step5_required')->nullable();
            $table->integer('step5_current')->default(0);
            $table->json('step5_approved_users')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
