<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classroom extends Model
{
    protected $fillable = ['name', 'teacher_id'];

    // ថ្នាក់មួយ មានគ្រូបន្ទុកថ្នាក់ម្នាក់
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // ថ្នាក់មួយ មានសិស្សច្រើននាក់
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}
