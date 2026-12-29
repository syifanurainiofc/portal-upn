<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('category')->nullable();
            $table->text('caption')->nullable();
        });

        Schema::table('study_programs', function (Blueprint $table) {
            $table->string('faculty')->nullable();
            $table->string('accreditation')->nullable();
            $table->string('icon')->nullable();
            $table->text('profile')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('study_programs', function (Blueprint $table) {
            $table->dropColumn(['faculty', 'accreditation', 'icon', 'profile']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['category', 'caption']);
        });
    }
};
