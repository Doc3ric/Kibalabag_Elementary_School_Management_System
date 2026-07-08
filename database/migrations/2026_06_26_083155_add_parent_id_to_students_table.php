<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Remove old sibling grouping column
            $table->dropColumn('sibling_group_id');
            // Link each child to their parent
            $table->foreignId('parent_id')->nullable()->after('school_year_id')
                  ->constrained('parents')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn('parent_id');
            $table->string('sibling_group_id')->nullable();
        });
    }
};
