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
    Schema::create('users', function (Blueprint $table) {
        $table->id(); // id
        $table->string('name'); // name
        $table->string('username')->unique(); // username
        $table->string('email')->unique(); // email
        $table->string('password'); // password
        $table->string('phone')->nullable(); // phone, bisa null
        $table->enum('role', ['admin','user'])->default('user'); // role
        $table->unsignedBigInteger('created_by')->nullable(); // created_by, id user yang membuat
        $table->string('profile_photo')->nullable(); // profile_photo, bisa null
        $table->timestamps(); // created_at dan updated_at

        // foreign key untuk created_by jika mau di-link ke users.id
        $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
