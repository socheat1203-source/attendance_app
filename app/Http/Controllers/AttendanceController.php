<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Classroom;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    // ទំព័រកត់វត្តមាន៖ បង្ហាញសិស្សក្នុងថ្នាក់ ជាមួយស្ថានភាពរបស់ថ្ងៃដែលបានជ្រើស
    public function index(Request $request)
    {
        $classroom = $this->currentClassroom($request);
        $classrooms = $this->classroomChoices($request); // សម្រាប់ admin ជ្រើសថ្នាក់

        // គ្រូដែលមិនទាន់មានថ្នាក់ → បង្ហាញសារ
        if (! $classroom) {
            return view('attendances.no-classroom');
        }

        // បើមិនបានជ្រើសថ្ងៃ → យកថ្ងៃនេះ
        $date = $request->input('date', today()->toDateString());

        $students = $classroom->students()->orderBy('name')->get();

        // វត្តមានដែលបានកត់រួចសម្រាប់ថ្ងៃនោះ  [student_id => Attendance]
        $attendances = Attendance::whereDate('date', $date)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        return view('attendances.index', compact('classroom', 'classrooms', 'date', 'students', 'attendances'));
    }

    // រក្សាទុកវត្តមានរបស់សិស្សទាំងអស់ក្នុងថ្នាក់ សម្រាប់ថ្ងៃមួយ
    public function store(Request $request)
    {
        $classroom = $this->currentClassroom($request);
        abort_unless($classroom, 403);

        $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'status' => 'required|array',
            'status.*' => ['required', Rule::in(array_keys(Attendance::STATUSES))],
            'note.*' => 'nullable|string|max:255',
        ]);

        // សុវត្ថិភាព៖ អនុញ្ញាតឱ្យកត់តែសិស្សក្នុងថ្នាក់នេះប៉ុណ្ណោះ
        $allowedIds = $classroom->students()->pluck('id')->all();

        // $request->status មើលទៅដូចនេះ៖ [student_id => 'present', ...]
        foreach ($request->status as $studentId => $status) {
            if (! in_array((int) $studentId, $allowedIds, true)) {
                abort(403, 'អ្នកមិនអាចកត់វត្តមានសិស្សថ្នាក់ផ្សេងបានទេ។');
            }

            // updateOrCreate៖ បើមានរួចហើយ → កែ, បើមិនទាន់មាន → បង្កើតថ្មី
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $request->date],
                ['status' => $status, 'note' => $request->note[$studentId] ?? null]
            );
        }

        return redirect()
            ->route('attendances.index', ['date' => $request->date, 'classroom_id' => $classroom->id])
            ->with('success', 'បានរក្សាទុកវត្តមានថ្នាក់ '.$classroom->name.' ថ្ងៃ '.Carbon::parse($request->date)->format('d-m-Y').' ដោយជោគជ័យ!');
    }

    // របាយការណ៍ប្រចាំខែ៖ សិស្សម្នាក់ៗ មក/អវត្តមាន/ច្បាប់ ប៉ុន្មានដង
    public function report(Request $request)
    {
        $classroom = $this->currentClassroom($request);
        $classrooms = $this->classroomChoices($request);

        if (! $classroom) {
            return view('attendances.no-classroom');
        }

        $month = $request->input('month', today()->format('Y-m')); // ឧ. 2026-12
        $start = Carbon::parse($month.'-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();

        // withCount រាប់ចំនួនដោយមិនចាំបាច់ Loop ដោយខ្លួនឯង
        $students = $classroom->students()
            ->orderBy('name')
            ->withCount([
                'attendances as present_count' => fn ($q) => $q->whereBetween('date', [$start, $end])->where('status', 'present'),
                'attendances as absent_count' => fn ($q) => $q->whereBetween('date', [$start, $end])->where('status', 'absent'),
                'attendances as permission_count' => fn ($q) => $q->whereBetween('date', [$start, $end])->where('status', 'permission'),
            ])
            ->get();

        // ចំនួនថ្ងៃដែលបានកត់វត្តមានក្នុងខែនេះ (សម្រាប់ថ្នាក់នេះ)
        $totalDays = Attendance::whereBetween('date', [$start, $end])
            ->whereIn('student_id', $students->pluck('id'))
            ->distinct()
            ->count('date');

        return view('attendances.report', compact('classroom', 'classrooms', 'students', 'month', 'totalDays'));
    }

    // ថ្នាក់ដែលកំពុងមើល៖ ជ្រើសពី ?classroom_id=... (ឬថ្នាក់ទីមួយ)
    //  - គ្រូ  → ជ្រើសបានតែក្នុងថ្នាក់ដែលខ្លួនកាន់
    //  - admin → ជ្រើសបានគ្រប់ថ្នាក់
    private function currentClassroom(Request $request): ?Classroom
    {
        $choices = $this->classroomChoices($request);

        return $choices->firstWhere('id', (int) $request->input('classroom_id'))
            ?? $choices->first();
    }

    // បញ្ជីថ្នាក់សម្រាប់ Dropdown (បង្ហាញពេលមានលើសពី 1 ថ្នាក់)
    private function classroomChoices(Request $request)
    {
        return $request->user()->allowedClassrooms();
    }
}
