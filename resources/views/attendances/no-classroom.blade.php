@extends('layouts.app')

@section('title', 'គ្មានថ្នាក់')

@section('content')
<div class="card shadow-sm mx-auto text-center" style="max-width: 520px">
    <div class="card-body p-5">
        <div class="display-4 mb-3">🏫</div>
        @if (auth()->user()->isAdmin())
            <h4>មិនទាន់មានថ្នាក់រៀន</h4>
            <p class="text-muted">សូមបង្កើតថ្នាក់ និងកំណត់គ្រូបន្ទុកថ្នាក់ជាមុនសិន។</p>
            <a href="{{ route('classrooms.create') }}" class="btn btn-success">+ បង្កើតថ្នាក់</a>
        @else
            <h4>អ្នកមិនទាន់មានថ្នាក់បន្ទុក</h4>
            <p class="text-muted mb-0">សូមទាក់ទងអ្នកគ្រប់គ្រង (Admin) ដើម្បីកំណត់ថ្នាក់ឱ្យអ្នក។</p>
        @endif
    </div>
</div>
@endsection
