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
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar_path')->nullable()->after('email');
            $table->boolean('is_active')->default(true)->after('avatar_path');
            $table->text('deactivated_reason')->nullable()->after('is_active');
            $table->string('deactivation_duration')->nullable()->after('deactivated_reason');
            $table->text('appeal_reason')->nullable()->after('deactivation_duration');
            $table->string('appeal_status')->default('none')->after('appeal_reason'); // none, pending, approved, rejected
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'avatar_path',
                'is_active',
                'deactivated_reason',
                'deactivation_duration',
                'appeal_reason',
                'appeal_status'
            ]);
        });
    }
};
