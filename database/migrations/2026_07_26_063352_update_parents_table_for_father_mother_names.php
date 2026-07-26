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
        Schema::table('parents', function (Blueprint $table) {
            $table->renameColumn('last_name', 'father_last_name');
            $table->renameColumn('first_name', 'father_first_name');
            $table->renameColumn('middle_name', 'father_middle_name');
        });

        Schema::table('parents', function (Blueprint $table) {
            $table->string('father_last_name')->nullable()->change();
            $table->string('father_first_name')->nullable()->change();

            $table->string('mother_last_name')->nullable()->after('father_middle_name');
            $table->string('mother_first_name')->nullable()->after('mother_last_name');
            $table->string('mother_middle_name')->nullable()->after('mother_first_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parents', function (Blueprint $table) {
            $table->dropColumn(['mother_last_name', 'mother_first_name', 'mother_middle_name']);
        });

        Schema::table('parents', function (Blueprint $table) {
            $table->renameColumn('father_last_name', 'last_name');
            $table->renameColumn('father_first_name', 'first_name');
            $table->renameColumn('father_middle_name', 'middle_name');
        });
    }
};
