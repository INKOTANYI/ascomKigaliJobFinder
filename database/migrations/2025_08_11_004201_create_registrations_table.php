<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('user_profiles');

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->unique()->index()->comment('Links to users table');
            $table->string('first_name')->nullable()->comment('User first name');
            $table->string('last_name')->nullable()->comment('User last name');
            $table->string('email')->nullable()->comment('Mirrors users.email, disabled in form');
            $table->string('phone')->nullable()->comment('Mirrors users.phone, disabled in form');
            $table->foreignId('province_id')->nullable()->constrained()->onDelete('set null')->comment('Province for location');
            $table->foreignId('district_id')->nullable()->constrained()->onDelete('set null')->comment('District for location');
            $table->foreignId('sector_id')->nullable()->constrained()->onDelete('set null')->comment('Sector for location');
            $table->foreignId('department_id')->constrained()->onDelete('set null')->comment('Department user belongs to');
            $table->date('graduation_date')->nullable()->comment('Proxy for experience');
            $table->string('cv_path')->nullable()->comment('Path to uploaded CV (PDF)');
            $table->string('degree_path')->nullable()->comment('Path to degree (PDF/image)');
            $table->string('id_document_path')->nullable()->comment('Path to NID/passport (PDF/image)');
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->comment('Optional gender field');
            $table->date('date_of_birth')->nullable()->comment('Optional for age calculation');
            $table->text('skills')->nullable()->comment('Comma-separated skills for job matching');
            $table->string('profile_photo_path')->nullable()->comment('Path to profile photo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
