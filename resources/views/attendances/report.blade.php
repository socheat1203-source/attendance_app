@extends('layouts.app')

@section('title', 'របាយការណ៍')

@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
    <div>
        <h3 class="mb-1">របាយការណ៍ប្រចាំខែ · ថ្នាក់ {{ $classroom->name }}</h3>
        <div class="text-muted">បានកត់វត្តមានសរុប {{ $totalDays }} ថ្ងៃ ក្នុងខែនេះ</div>
    </div>

    {{-- ជ្រើសថ្នាក់ (ពេលមានលើស 1 ថ្នាក់) និងខែ (?classroom_id=1&month=2026-12) --}}
    <form method="GET" action="{{ route('attendances.report') }}" class="d-flex gap-2">
        @if ($classrooms->count() > 1)
            <select name="classroom_id" class="form-select" onchange="this.form.submit()">
                @foreach ($classrooms as $c)
                    <option value="{{ $c->id }}" @selected($c->id === $classroom->id)>ថ្នាក់ {{ $c->name }}</option>
                @endforeach
            </select>
        @endif
        <input type="month" name="month" value="{{ $month }}" class="form-control" onchange="this.form.submit()">
    </form>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ល.រ</th>
                    <th>ឈ្មោះ</th>
                    <th class="text-center text-success">មក</th>
                    <th class="text-center text-danger">អវត្តមាន</th>
                    <th class="text-center text-warning">ច្បាប់</th>
                    <th style="width: 30%">ភាគរយមករៀន</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    @php($recorded = $student->present_count + $student->absent_count + $student->permission_count)
                    @php($percent = $recorded ? round($student->present_count * 100 / $recorded) : 0)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $student->name }}
                            {{-- អវត្តមានលើសពី 3 ដង → បង្ហាញការព្រមាន --}}
                            @if ($student->absent_count > 3)
                                <span class="badge text-bg-danger">⚠ អវត្តមានច្រើន</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $student->present_count }}</td>
                        <td class="text-center">{{ $student->absent_count }}</td>
                        <td class="text-center">{{ $student->permission_count }}</td>
                        <td>
                            @if ($recorded)
                                <div class="progress" style="height: 20px">
                                    <div class="progress-bar {{ $percent >= 80 ? 'bg-success' : ($percent >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                         style="width: {{ $percent }}%">{{ $percent }}%</div>
                                </div>
                            @else
                                <span class="text-muted small">គ្មានទិន្នន័យ</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">មិនទាន់មានសិស្ស</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
