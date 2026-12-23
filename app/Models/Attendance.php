<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    // ស្ថានភាពវត្តមានទាំង 3 (key = តម្លៃក្នុង Database, value = អក្សរបង្ហាញ)
    public const STATUSES = [
        'present' => 'មក',
        'absent' => 'អវត្តមាន',
        'permission' => 'ច្បាប់',
    ];

    protected $fillable = ['student_id', 'date', 'status', 'note'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    // វត្តមានមួយ ជារបស់សិស្សម្នាក់
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
