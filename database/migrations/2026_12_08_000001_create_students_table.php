<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // បង្កើតតារាង students (សិស្ស)
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();                          // លេខសម្គាល់ 1, 2, 3...
            $table->string('name');                // ឈ្មោះសិស្ស
            $table->string('gender', 10);          // male ឬ female
            $table->string('phone')->nullable();   // nullable = អាចទុកទទេបាន
            $table->timestamps();                  // created_at និង updated_at
        });
    }

    // លុបតារាងវិញ (ពេល php artisan migrate:rollback)
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
