<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // បង្កើតតារាង attendances (វត្តមាន)៖ មួយជួរ = សិស្សម្នាក់ ក្នុងមួយថ្ងៃ
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            // ភ្ជាប់ទៅតារាង students (លុបសិស្ស → វត្តមានរបស់គាត់ក៏ត្រូវលុបដែរ)
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->date('date');                  // ថ្ងៃខែ
            $table->string('status', 20);          // present / absent / permission
            $table->string('note')->nullable();    // កំណត់សម្គាល់
            $table->timestamps();

            // សិស្សម្នាក់ មានវត្តមានតែ 1 ជួរ ក្នុង 1 ថ្ងៃ
            $table->unique(['student_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
