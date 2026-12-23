{{-- Form ប្រើរួមគ្នាសម្រាប់ create និង edit --}}
{{-- old('name') = តម្លៃដែលបានវាយមុន (ពេល Validation បរាជ័យ) --}}

<div class="mb-3">
    <label class="form-label">ថ្នាក់ <span class="text-danger">*</span></label>
    <select name="classroom_id" class="form-select @error('classroom_id') is-invalid @enderror">
        <option value="">-- ជ្រើសរើសថ្នាក់ --</option>
        @foreach ($classrooms as $classroom)
            <option value="{{ $classroom->id }}"
                    @selected(old('classroom_id', $student->classroom_id ?? request('classroom_id')) == $classroom->id)>
                {{ $classroom->name }}
            </option>
        @endforeach
    </select>
    @error('classroom_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-sm-6 mb-3">
        <label class="form-label">First name <small class="text-muted">(នាមខ្លួន)</small> <span class="text-danger">*</span></label>
        <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
               value="{{ old('first_name', $student->first_name ?? '') }}" placeholder="ឧ. ដារា">
        @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-6 mb-3">
        <label class="form-label">Last name <small class="text-muted">(នាមត្រកូល)</small> <span class="text-danger">*</span></label>
        <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
               value="{{ old('last_name', $student->last_name ?? '') }}" placeholder="ឧ. សុខ">
        @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label d-block">ភេទ <span class="text-danger">*</span></label>
    @php($gender = old('gender', $student->gender ?? ''))
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="male" value="male" @checked($gender === 'male')>
        <label class="form-check-label" for="male">ប្រុស</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="female" value="female" @checked($gender === 'female')>
        <label class="form-check-label" for="female">ស្រី</label>
    </div>
    @error('gender') <div class="text-danger small">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">ទូរស័ព្ទ</label>
    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
           value="{{ old('phone', $student->phone ?? '') }}">
    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
