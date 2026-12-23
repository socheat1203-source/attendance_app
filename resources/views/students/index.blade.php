@extends('layouts.app')

@section('title', 'View Student')

@section('content')
@php($currentClass = $classrooms->firstWhere('id', (int) request('classroom_id')))

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="mb-0">
        View Student{{ $currentClass ? ' · ថ្នាក់ '.$currentClass->name : '' }}
        <small class="text-muted fs-6">({{ $students->count() }} នាក់)</small>
    </h3>
    <a href="{{ route('students.create', ['classroom_id' => request('classroom_id')]) }}" class="btn btn-success text-nowrap">+ បន្ថែមសិស្ស</a>
</div>

{{-- Show [ថ្នាក់]  ·  Search [ ] --}}
<form method="GET" class="card card-body shadow-sm border-0 mb-3">
    <div class="row g-2 align-items-center">
        <div class="col-auto"><label for="classFilter" class="col-form-label fw-semibold">Show</label></div>
        <div class="col-sm-3 col-6">
            <select name="classroom_id" id="classFilter" class="form-select" onchange="this.form.submit()">
                <option value="">ថ្នាក់ទាំងអស់</option>
                @foreach ($classrooms as $classroom)
                    <option value="{{ $classroom->id }}" @selected(request('classroom_id') == $classroom->id)>{{ $classroom->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto ms-sm-auto"><label for="search" class="col-form-label fw-semibold">Search</label></div>
        <div class="col-sm-4 col-12">
            <div class="input-group">
                <input type="search" name="q" id="search" value="{{ request('q') }}" class="form-control" placeholder="ស្វែងរកឈ្មោះ ឬទូរស័ព្ទ...">
                <button class="btn btn-outline-success">🔍</button>
            </div>
        </div>
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ល.រ</th>
                    <th>First name</th>
                    <th>Last name</th>
                    <th>ភេទ</th>
                    <th>Class</th>
                    <th>ទូរស័ព្ទ</th>
                    <th class="text-end">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $student->first_name }}</td>
                        <td>{{ $student->last_name }}</td>
                        <td>{{ $student->gender_text }}</td>
                        <td>
                            @if ($student->classroom)
                                <span class="badge text-bg-success">{{ $student->classroom->name }}</span>
                            @else
                                <span class="text-muted small">គ្មានថ្នាក់</span>
                            @endif
                        </td>
                        <td>{{ $student->phone }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">កែ</a>

                            {{-- លុបត្រូវប្រើ Form ព្រោះជា DELETE request --}}
                            <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('តើពិតជាចង់លុប {{ $student->name }} មែនទេ? វត្តមានរបស់គាត់ក៏នឹងត្រូវលុបដែរ។')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">លុប</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">
                        {{ request('q') ? 'រកមិនឃើញសិស្សឈ្មោះ "'.request('q').'"' : 'មិនទាន់មានសិស្ស' }}
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
