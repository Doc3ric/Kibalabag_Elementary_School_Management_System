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
            $table->boolean('is_4ps')->default(false);
            $table->boolean('paid_homeroom')->default(false);
            $table->boolean('brigada_completed')->default(false);
            $table->json('brigada_months')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parents', function (Blueprint $table) {
            $table->dropColumn(['is_4ps', 'paid_homeroom', 'brigada_completed', 'brigada_months']);
        });
    }
};
