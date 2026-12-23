<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // សិស្សម្នាក់ៗ រៀននៅថ្នាក់មួយ
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('classroom_id')->nullable()->after('id')
                ->constrained()->nullOnDelete(); // លុបថ្នាក់ → សិស្សនៅដដែល តែគ្មានថ្នាក់
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropConstrainedForeignId('classroom_id');
        });
    }
};
