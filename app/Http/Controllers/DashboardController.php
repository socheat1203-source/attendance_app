<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

// Dashboard៖ សង្ខេបវត្តមាន "ថ្ងៃនេះ" នៃថ្នាក់ដែលអ្នកប្រើមានសិទ្ធិ
class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = today()->toDateString();

        // ថ្នាក់៖ គ្រូ = ថ្នាក់ខ្លួន (10A, 10B), admin = គ្រប់ថ្នាក់
        $classrooms = $request->user()->allowedClassrooms()->loadCount('students');
        $classIds = $classrooms->pluck('id');

        // វត្តមានថ្ងៃនេះ របស់សិស្សក្នុងថ្នាក់ទាំងនោះ
        $todayRecords = Attendance::with('student.classroom')
            ->whereDate('date', $today)
            ->whereHas('student', fn ($q) => $q->whereIn('classroom_id', $classIds))
            ->get();

        // សរុបតាមថ្នាក់៖ [classroom_id => ['present' => 5, 'absent' => 1, ...]]
        $byClass = $todayRecords->groupBy('student.classroom_id')
            ->map(fn ($rows) => $rows->countBy('status'));

        $totalStudents = Student::whereIn('classroom_id', $classIds)->count();
        $counts = $todayRecords->countBy('status');

        $stats = [
            'students' => $totalStudents,
            'present' => $counts['present'] ?? 0,
            'absent' => $counts['absent'] ?? 0,
            'permission' => $counts['permission'] ?? 0,
            'not_taken' => $totalStudents - $todayRecords->count(), // មិនទាន់កត់
        ];

        // សិស្សដែល អវត្តមាន ឬសុំច្បាប់ ថ្ងៃនេះ
        $missing = $todayRecords->whereIn('status', ['absent', 'permission'])
            ->sortBy(fn ($a) => $a->student->classroom?->name.$a->student->name);

        return view('dashboard', compact('classrooms', 'byClass', 'stats', 'missing'));
    }
}
