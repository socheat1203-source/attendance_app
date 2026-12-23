@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h3 class="mb-0">Dashboard</h3>
        <p class="text-muted mb-0">សង្ខេបវត្តមានថ្ងៃនេះ · {{ today()->format('d-m-Y') }}</p>
    </div>
    <a href="{{ route('attendances.index') }}" class="btn btn-success btn-lg">✅ Take Attendance (ថ្ងៃនេះ)</a>
</div>

{{-- 1. កាតសរុប --}}
<div class="row g-3 mb-4">
    @foreach ([
        ['សិស្សសរុប', $stats['students'], 'primary', '👨‍🎓'],
        ['មក', $stats['present'], 'success', '✅'],
        ['អវត្តមាន', $stats['absent'], 'danger', '❌'],
        ['ច្បាប់', $stats['permission'], 'warning', '📝'],
        ['មិនទាន់កត់', $stats['not_taken'], 'secondary', '⏳'],
    ] as [$label, $value, $color, $icon])
        <div class="col-6 col-md">
            <div class="card stat-card border-0 shadow-sm h-100 border-start border-4 border-{{ $color }}">
                <div class="card-body">
                    <div class="text-muted small">{{ $icon }} {{ $label }}</div>
                    <div class="fs-2 fw-bold text-{{ $color }}">{{ $value }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    {{-- 2. ថ្នាក់នីមួយៗ (10A, 10B) --}}
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-semibold">🏫 ថ្នាក់របស់ខ្ញុំ · វត្តមានថ្ងៃនេះ</div>
            <div class="card-body">
                @forelse ($classrooms as $classroom)
                    @php
                        $c = $byClass[$classroom->id] ?? collect();
                        $taken = $c->sum();
                        $present = $c['present'] ?? 0;
                        $percent = $classroom->students_count ? round($present * 100 / $classroom->students_count) : 0;
                    @endphp
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <div>
                                <span class="fs-5 fw-semibold">ថ្នាក់ {{ $classroom->name }}</span>
                                <span class="text-muted small">· សិស្ស {{ $classroom->students_count }} នាក់</span>
                            </div>
                            @if ($classroom->students_count === 0)
                                <span class="badge text-bg-light border">មិនទាន់មានសិស្ស</span>
                            @elseif ($taken >= $classroom->students_count)
                                <span class="badge text-bg-success">✔ បានកត់រួច</span>
                            @else
                                <span class="badge text-bg-warning">⏳ មិនទាន់កត់ {{ $classroom->students_count - $taken }} នាក់</span>
                            @endif
                        </div>

                        <div class="progress mb-2" style="height: 10px" role="progressbar" aria-label="ភាគរយមកថ្ងៃនេះ ថ្នាក់ {{ $classroom->name }}" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-success" style="width: {{ $percent }}%"></div>
                        </div>
                        <div class="small text-muted mb-3">
                            មក {{ $present }} · អវត្តមាន {{ $c['absent'] ?? 0 }} · ច្បាប់ {{ $c['permission'] ?? 0 }} · មក {{ $percent }}%
                        </div>

                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('attendances.index', ['classroom_id' => $classroom->id]) }}" class="btn btn-sm btn-success">កត់វត្តមាន</a>
                            <a href="{{ route('students.index', ['classroom_id' => $classroom->id]) }}" class="btn btn-sm btn-outline-primary">មើលសិស្ស</a>
                            <a href="{{ route('attendances.report', ['classroom_id' => $classroom->id]) }}" class="btn btn-sm btn-outline-secondary">របាយការណ៍</a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">អ្នកមិនទាន់មានថ្នាក់បន្ទុកទេ។ សូមទាក់ទង Admin។</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- 3. សិស្សអវត្តមាន / ច្បាប់ ថ្ងៃនេះ --}}
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-semibold">🔔 សិស្សអវត្តមាន / ច្បាប់ ថ្ងៃនេះ</div>
            <ul class="list-group list-group-flush">
                @forelse ($missing as $a)
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-semibold">{{ $a->student->name }}</div>
                            <div class="small text-muted">ថ្នាក់ {{ $a->student->classroom?->name }}{{ $a->note ? ' · '.$a->note : '' }}</div>
                        </div>
                        <span class="badge {{ $a->status === 'absent' ? 'text-bg-danger' : 'text-bg-warning' }}">
                            {{ \App\Models\Attendance::STATUSES[$a->status] }}
                        </span>
                    </li>
                @empty
                    <li class="list-group-item text-muted py-4 text-center">មិនមានសិស្សអវត្តមាន ឬសុំច្បាប់ទេ 🎉</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
