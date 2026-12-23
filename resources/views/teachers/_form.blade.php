<div class="mb-3">
    <label class="form-label">ឈ្មោះគ្រូ <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $teacher->name ?? '') }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">User name (ប្រើសម្រាប់ Login) <span class="text-danger">*</span></label>
    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
           value="{{ old('username', $teacher->username ?? '') }}" placeholder="ឧ. socheat (អក្សរឡាតាំង លេខ _ -)">
    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">អ៊ីមែល (ប្រើសម្រាប់ Login) <span class="text-danger">*</span></label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $teacher->email ?? '') }}">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">
        ពាក្យសម្ងាត់
        @isset($teacher)
            <small class="text-muted">(ទុកទទេ បើមិនចង់ប្ដូរ)</small>
        @else
            <span class="text-danger">*</span>
        @endisset
    </label>
    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
