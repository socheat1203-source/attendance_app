<div class="mb-3">
    <label class="form-label">ឈ្មោះថ្នាក់ <span class="text-danger">*</span></label>
    <input type="text" name="name" placeholder="ឧ. 10A" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $classroom->name ?? '') }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">គ្រូបន្ទុកថ្នាក់</label>
    {{-- បង្ហាញតែគ្រូដែលកាន់ថ្នាក់មិនទាន់គ្រប់ 2 --}}
    <select name="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror">
        <option value="">-- មិនទាន់មានគ្រូ --</option>
        @foreach ($teachers as $teacher)
            <option value="{{ $teacher->id }}" @selected(old('teacher_id', $classroom->teacher_id ?? '') == $teacher->id)>
                {{ $teacher->name }}
            </option>
        @endforeach
    </select>
    @error('teacher_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if ($teachers->isEmpty())
        <div class="form-text">គ្រូទាំងអស់កាន់ថ្នាក់គ្រប់ 2 រួចហើយ។ <a href="{{ route('teachers.create') }}">បង្កើតគណនីគ្រូថ្មី</a></div>
    @endif
</div>
