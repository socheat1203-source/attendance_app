@extends('layouts.app')

@section('title', 'ថ្នាក់រៀន')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">ថ្នាក់រៀន</h3>
    <a href="{{ route('classrooms.create') }}" class="btn btn-success">+ បង្កើតថ្នាក់</a>
</div>

<div class="card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>ល.រ</th>
                <th>ថ្នាក់</th>
                <th>គ្រូបន្ទុកថ្នាក់</th>
                <th>ចំនួនសិស្ស</th>
                <th class="text-end">សកម្មភាព</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($classrooms as $classroom)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $classroom->name }}</td>
                    <td>{{ $classroom->teacher?->name ?? '—' }}</td>
                    <td>
                        <a href="{{ route('students.index', ['classroom_id' => $classroom->id]) }}" class="badge text-bg-info text-decoration-none">
                            {{ $classroom->students_count }} នាក់
                        </a>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('classrooms.edit', $classroom) }}" class="btn btn-sm btn-warning">កែ</a>
                        <form action="{{ route('classrooms.destroy', $classroom) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('លុបថ្នាក់ {{ $classroom->name }}? សិស្សនឹងនៅដដែល តែគ្មានថ្នាក់។')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">លុប</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">មិនទាន់មានថ្នាក់</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
