<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Drop old student FK
            $table->dropForeign(['student_id']);
            $table->dropColumn('student_id');

            // Add parent FK
            $table->foreignId('parent_id')->after('id')
                  ->constrained('parents')->onDelete('cascade');

            // Add voluntary per-learner fee column
            $table->decimal('learner_fee', 10, 2)->default(0)->after('amount_paid')
                  ->comment('Voluntary ₱100 × number of children');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['parent_id', 'learner_fee']);
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
        });
    }
};
