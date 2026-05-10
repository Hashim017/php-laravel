<!DOCTYPE html>
<html>

<head>
    <title>Registration</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            height: 100vh;
        }

        .card {
            border-radius: 15px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #4e73df;
        }

        .btn-primary {
            background-color: #4e73df;
            border: none;
        }

        .btn-primary:hover {
            background-color: #2e59d9;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand fw-bold text-warning" href="{{ url('/') }}">
                ⚡ Hashflicks
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/customers') }}">Register</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/customers/view') }}">Customers</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>
    <div class="d-flex align-items-center justify-content-center">

        <form action="{{ $url }}" method="post" class="w-100" style="max-width: 800px;">
            @csrf

            <div class="card shadow-lg p-4 mt-5">
                <h2 class="text-center mb-4">✨ {{ $title }}</h2>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" value="{{ $customer->name ?? old('name') }}" class="form-control">
                        <small class="text-danger d-block">@error('name') {{ $message }} @enderror</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ $customer->email ?? old('email') }}" class="form-control">
                        <small class="text-danger d-block">@error('email') {{ $message }} @enderror</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ $customer->phone ?? old('phone') }}" class="form-control">
                        <small class="text-danger d-block">@error('phone') {{ $message }} @enderror</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" value="{{ $customer->city ?? old('city') }}" class="form-control">
                        <small class="text-danger d-block">@error('city') {{ $message }} @enderror</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">State</label>
                        <input type="text" name="state" value="{{ $customer->state ?? old('state') }}" class="form-control">
                        <small class="text-danger d-block">@error('state') {{ $message }} @enderror</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control">
                        <small class="text-danger d-block">@error('password') {{ $message }} @enderror</small>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" value="{{ $customer->address ?? old('address') }}" class="form-control">
                        <small class="text-danger d-block">@error('address') {{ $message }} @enderror</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-control">
                            {{ $selectedGender = $customer->gender ?? old('gender') }}
                            <option value="">Select Gender</option>
                            <option value="M" {{ $selectedGender == 'M' ? 'selected' : '' }}>Male</option>
                            <option value="F" {{ $selectedGender == 'F' ? 'selected' : '' }}>Female</option>
                            <option value="O" {{ $selectedGender == 'O' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Birth Date</label>
                        <input type="date" name="birth_date" value="{{ $customer->birth_date ?? old('birth_date') }}" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-2">
                    🚀 {{ $button }}
                </button>
            </div>
        </form>
    </div>
</body>

</html>