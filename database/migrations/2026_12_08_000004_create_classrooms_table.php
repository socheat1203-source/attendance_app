<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // តារាងថ្នាក់រៀន៖ ថ្នាក់មួយ មានគ្រូបន្ទុកថ្នាក់ម្នាក់
    public function up(): void
    {
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();     // ឧ. 10A (មិនអាចស្ទួន)

            // គ្រូបន្ទុកថ្នាក់ (ភ្ជាប់ទៅ users.id)
            // unique  = គ្រូម្នាក់ កាន់បានតែ 1 ថ្នាក់
            // nullOnDelete = លុបគ្រូ → ថ្នាក់នៅដដែល តែគ្មានគ្រូ
            $table->foreignId('teacher_id')->nullable()->unique()
                ->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classrooms');
    }
};
