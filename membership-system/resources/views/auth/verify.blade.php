<!-- resources/views/auth/verify.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f7f9fc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .verify-card {
            padding: 30px;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
            width: 400px;
        }
        .btn-primary { width: 100%; }
        .btn-link { text-decoration: none; }
    </style>
</head>
<body>
    <div class="verify-card">
        <h3 class="text-center mb-3">OTP Verification</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('verify.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="code" class="form-label">Enter OTP</label>
                <input type="text" name="code" id="code" class="form-control" placeholder="6-digit OTP" required>
            </div>
            <button type="submit" class="btn btn-primary">Verify Account</button>
        </form>

        <div class="mt-3 text-center">
            Didn't receive OTP? <a href="{{ route('verify.resend') }}" class="btn btn-link">Resend OTP</a>
        </div>

        <div class="mt-2 text-center">
            <a href="{{ route('login') }}">Back to Login</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
