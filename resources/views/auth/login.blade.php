<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Attendance Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kantumruy Pro', system-ui, sans-serif; min-height: 100vh;
               background: linear-gradient(135deg, #146c43, #20c997); }
        .login-card { border-radius: 1rem; }
        .logo { width: 88px; height: 88px; border-radius: 50%; background: #fff;
                display: flex; align-items: center; justify-content: center;
                box-shadow: 0 8px 24px rgba(0,0,0,.15); margin: 0 auto; overflow: hidden; }
        .logo img { width: 100%; height: 100%; object-fit: contain; }
        .form-label { font-weight: 600; }
        .btn-eye { border-color: #dee2e6; }
        /* លាក់ប៊ូតុងភ្នែករបស់ Microsoft Edge (ទុកតែប៊ូតុង 👁 របស់យើងមួយ) */
        input::-ms-reveal, input::-ms-clear { display: none; }
    </style>
</head>
<body class="d-flex align-items-center py-5">
    <main class="container" style="max-width: 460px">
        <div class="card login-card shadow-lg border-0">
            <div class="card-body p-4 p-md-5">

                {{-- ឡូហ្គោ៖ ដាក់រូបឡូហ្គោសាលានៅ public/images/logo.png វានឹងបង្ហាញដោយស្វ័យប្រវត្តិ --}}
                <div class="logo mb-3">
                    @if (file_exists(public_path('images/logo.png')))
                        <img src="{{ asset('images/logo.png') }}" alt="ឡូហ្គោសាលា">
                    @else
                        <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="#146c43" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-label="ឡូហ្គោ">
                            <path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/>
                        </svg>
                    @endif
                </div>

                <h1 class="h4 text-center fw-bold mb-1">Attendance Student Management System</h1>
                <p class="text-center text-muted mb-4">ប្រព័ន្ធគ្រប់គ្រងវត្តមានសិស្ស</p>

                @error('username')
                    <div class="alert alert-danger py-2">{{ $message }}</div>
                @enderror

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label" for="username">User name</label>
                        <input type="text" name="username" id="username" value="{{ old('username') }}" autofocus
                               autocomplete="username" placeholder="ឈ្មោះអ្នកប្រើ"
                               class="form-control form-control-lg @error('username') is-invalid @enderror">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               autocomplete="email" placeholder=""
                               class="form-control form-control-lg @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-group input-group-lg">
                            <input type="password" name="password" id="password" autocomplete="current-password"
                                   placeholder="ពាក្យសម្ងាត់"
                                   class="form-control @error('password') is-invalid @enderror">
                            {{-- ប៊ូតុងភ្នែក៖ ចុចដើម្បីបង្ហាញ/លាក់ពាក្យសម្ងាត់ --}}
                            <button type="button" class="btn btn-outline-secondary btn-eye" id="togglePassword"
                                    aria-label="បង្ហាញពាក្យសម្ងាត់" title="បង្ហាញ/លាក់ពាក្យសម្ងាត់">👁</button>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">ចងចាំខ្ញុំ</label>
                    </div>

                    <button class="btn btn-success btn-lg w-100 fw-semibold">Login</button>
                </form>
            </div>
        </div>
        <p class="text-center text-white-50 small mt-3">គណនីគ្រូបង្កើតដោយអ្នកគ្រប់គ្រង (Admin)</p>
    </main>

    <script>
        // បង្ហាញ/លាក់ពាក្យសម្ងាត់ ពេលចុចប៊ូតុងភ្នែក
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('password');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            this.textContent = show ? '' : '👁';
            this.setAttribute('aria-label', show ? 'លាក់ពាក្យសម្ងាត់' : 'បង្ហាញពាក្យសម្ងាត់');
        });
    </script>
</body>
</html>
