<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    // Column ដែលអនុញ្ញាតឱ្យបញ្ចូលតាម create() និង update()
    protected $fillable = ['classroom_id', 'last_name', 'first_name', 'name', 'gender', 'phone'];

    // មុនរក្សាទុក៖ រៀបចំ ឈ្មោះពេញ (name) ↔ នាមត្រកូល + នាមខ្លួន ឱ្យត្រូវគ្នាជានិច្ច
    protected static function booted(): void
    {
        static::saving(function (Student $student) {
            if ($student->isDirty(['last_name', 'first_name']) && ($student->last_name || $student->first_name)) {
                // ពី Form៖ last_name + first_name → name ("សុខ" + "ដារា" = "សុខ ដារា")
                $student->name = trim($student->last_name.' '.$student->first_name);
            } elseif ($student->name && ! $student->last_name && ! $student->first_name) {
                // ពី Seeder (មានតែ name)៖ name → last_name + first_name
                $parts = preg_split('/\s+/u', trim($student->name), 2);
                $student->last_name = $parts[0];
                $student->first_name = $parts[1] ?? '';
            }
        });
    }

    // សិស្សម្នាក់ រៀននៅថ្នាក់មួយ
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    // សិស្សម្នាក់ មានវត្តមានច្រើនថ្ងៃ (One to Many)
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    // ភេទជាភាសាខ្មែរ៖ ប្រើ $student->gender_text
    public function getGenderTextAttribute(): string
    {
        return $this->gender === 'male' ? 'ប្រុស' : 'ស្រី';
    }
}
