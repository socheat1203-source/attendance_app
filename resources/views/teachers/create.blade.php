@extends('layouts.app')

@section('title', 'បង្កើតគណនីគ្រូ')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 560px">
    <div class="card-header fw-semibold">បង្កើតគណនីគ្រូ</div>
    <div class="card-body">
        <form action="{{ route('teachers.store') }}" method="POST">
            @csrf
            @include('teachers._form')
            <button class="btn btn-success">រក្សាទុក</button>
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">ត្រឡប់ក្រោយ</a>
        </form>
    </div>
</div>
@endsection
