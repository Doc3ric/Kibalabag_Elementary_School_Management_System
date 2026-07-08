<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('last_name');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->unsignedTinyInteger('age')->nullable();
            $table->text('address')->nullable();
            $table->enum('grade_level', ['kinder','1','2','3','4','5','6']);
            $table->foreignId('section_id')->constrained()->onDelete('restrict');
            $table->foreignId('school_year_id')->constrained()->onDelete('restrict');
            $table->string('sibling_group_id')->nullable(); // grouping only
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
