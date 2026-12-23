@extends('layouts.app')

@section('title', 'កត់វត្តមាន')

@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
    <div>
        <h3 class="mb-1">Take Attendance · ថ្នាក់ {{ $classroom->name }}
            @if ($date === today()->toDateString()) <span class="badge text-bg-primary fs-6 align-middle">ថ្ងៃនេះ</span> @endif
        </h3>
        <div class="text-muted small mb-1">គ្រូបន្ទុកថ្នាក់៖ {{ $classroom->teacher?->name ?? '—' }} · សិស្ស {{ $students->count() }} នាក់</div>
        @if ($attendances->isEmpty())
            <span class="badge text-bg-warning">ថ្ងៃនេះមិនទាន់បានកត់វត្តមាន</span>
        @else
            <span class="badge text-bg-success">បានកត់វត្តមានរួចហើយ (អាចកែបាន)</span>
        @endif
    </div>

    {{-- ជ្រើសថ្នាក់ (ពេលមានលើស 1 ថ្នាក់) និងថ្ងៃ (GET Form → ?classroom_id=1&date=2026-12-08) --}}
    <form method="GET" action="{{ route('attendances.index') }}" class="d-flex gap-2">
        @if ($classrooms->count() > 1)
            <select name="classroom_id" class="form-select" onchange="this.form.submit()">
                @foreach ($classrooms as $c)
                    <option value="{{ $c->id }}" @selected($c->id === $classroom->id)>ថ្នាក់ {{ $c->name }}</option>
                @endforeach
            </select>
        @endif
        <input type="date" name="date" value="{{ $date }}" max="{{ today()->toDateString() }}"
               class="form-control" onchange="this.form.submit()">
    </form>
</div>

@error('date') <div class="alert alert-danger">{{ $message }}</div> @enderror

@if ($students->isEmpty())
    <div class="alert alert-info">
        ថ្នាក់នេះមិនទាន់មានសិស្សទេ។
        <a href="{{ route('students.create', ['classroom_id' => $classroom->id]) }}">+ បន្ថែមសិស្សជាមុនសិន</a>
    </div>
@else
    <form method="POST" action="{{ route('attendances.store') }}">
        @csrf
        <input type="hidden" name="date" value="{{ $date }}">
        <input type="hidden" name="classroom_id" value="{{ $classroom->id }}">

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">ថ្ងៃ {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}</span>
                <button type="button" class="btn btn-sm btn-outline-success" onclick="markAll('present')">✔ មកទាំងអស់</button>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ល.រ</th>
                            <th>ឈ្មោះ</th>
                            <th>ភេទ</th>
                            <th>ស្ថានភាព</th>
                            <th>កំណត់សម្គាល់</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            {{-- យកស្ថានភាពដែលបានកត់រួច បើមិនទាន់មាន → "មក" --}}
                            @php($current = $attendances[$student->id]->status ?? 'present')
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->gender_text }}</td>
                                <td class="text-nowrap">
                                    {{-- name="status[1]" → Laravel ទទួលបានជា Array [student_id => status] --}}
                                    @foreach (\App\Models\Attendance::STATUSES as $value => $label)
                                        <input type="radio" class="btn-check" name="status[{{ $student->id }}]"
                                               id="s{{ $student->id }}_{{ $value }}" value="{{ $value }}" @checked($current === $value)>
                                        <label class="btn btn-sm btn-outline-{{ ['present' => 'success', 'absent' => 'danger', 'permission' => 'warning'][$value] }}"
                                               for="s{{ $student->id }}_{{ $value }}">{{ $label }}</label>
                                    @endforeach
                                </td>
                                <td>
                                    <input type="text" name="note[{{ $student->id }}]" class="form-control form-control-sm"
                                           value="{{ $attendances[$student->id]->note ?? '' }}" placeholder="ឧ. ឈឺ">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-end">
                <button class="btn btn-success px-4">💾 រក្សាទុកវត្តមាន</button>
            </div>
        </div>
    </form>
@endif

<script>
    // ចុច "មកទាំងអស់" → ជ្រើស "មក" ឱ្យសិស្សគ្រប់គ្នា
    function markAll(status) {
        document.querySelectorAll('input[type=radio][value=' + status + ']').forEach(r => r.checked = true);
    }
</script>
@endsection
