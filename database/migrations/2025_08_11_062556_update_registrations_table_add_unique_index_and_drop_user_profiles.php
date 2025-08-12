<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            // Drop existing foreign key if it exists
            $table->dropForeign(['user_id']);
            // Modify user_id to add unique constraint and index
            $table->bigInteger('user_id')->unsigned()->unique()->index()->comment('Links to users table')->change();
            // Re-add foreign key constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['user_id']);
            $table->dropIndex(['user_id']);
            $table->bigInteger('user_id')->unsigned()->comment('Links to users table')->change();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};