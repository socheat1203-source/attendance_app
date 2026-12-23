@extends('layouts.app')

@section('title', 'គណនីគ្រូ')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">គណនីគ្រូ <small class="text-muted fs-6">({{ $teachers->count() }} នាក់)</small></h3>
    <a href="{{ route('teachers.create') }}" class="btn btn-success">+ បង្កើតគណនីគ្រូ</a>
</div>

<div class="card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>ល.រ</th>
                <th>ឈ្មោះ</th>
                <th>User name</th>
                <th>អ៊ីមែល</th>
                <th>ថ្នាក់បន្ទុក</th>
                <th class="text-end">សកម្មភាព</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($teachers as $teacher)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $teacher->name }}</td>
                    <td><code>{{ $teacher->username }}</code></td>
                    <td>{{ $teacher->email }}</td>
                    <td>
                        @if ($teacher->classrooms->isNotEmpty())
                            @foreach ($teacher->classrooms as $c)
                                <span class="badge text-bg-success">{{ $c->name }}</span>
                            @endforeach
                        @else
                            <span class="text-muted small">មិនទាន់មានថ្នាក់</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-sm btn-warning">កែ</a>
                        <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('លុបគណនីគ្រូ {{ $teacher->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">លុប</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">មិនទាន់មានគណនីគ្រូ</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
