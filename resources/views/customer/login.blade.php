{{-- <!DOCTYPE html>
<html>
<head>
    <title>Customer Login</title>
</head>
<body>
    <h2>Customer Login</h2>
    <form method="POST" action="{{ url('/customer/login') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>
    <a href="{{ route('customer.register') }}">Register as Customer</a>
</body>
</html> --}}

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Customer Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body, html { height: 100%; margin: 0; }
    .form-box {
      max-width: 400px;
      width: 100%;
      padding: 30px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 15px #3970c4;
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row g-0 min-vh-100">

        {{-- ✅ Error / Success Messages --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
      
        <!-- Form Section -->
        <div class="d-flex align-items-center justify-content-center bg-light">
            <div class="form-box border border-primary">
            <img src="{{ asset('images/logo.jpg') }}" class="d-block mx-auto mb-3" alt="Logo" style="width:100px;height: 100px;">
            <h4 class="text-primary text-center mb-4">Customer Login</h4>
            
            <form method="POST" action="{{ url('/customer/login') }}">
                @csrf
                <div class="mb-3">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
                </div>
                <div class="mb-3">
                <label>Password</label>
                <div class="input-group">
                    <input type="password" id="custPass" class="form-control" name="password" placeholder="Enter Password" required>
                    <span class="input-group-text" onclick="togglePass('custPass', this)">
                    <i class="bi bi-eye"></i>
                    </span>
                </div>
                </div>
                
                <div class="d-flex justify-content-between mb-3">
                <div><input type="checkbox" id="remember1"> <label for="remember1">Remember Me</label></div>
                <a href="#">Forgot Password?</a>
                </div>
                <p>
                    Don't have account click <a href="{{ route('customer.register') }}">Register as Customer</a>
                </p>
                <p class="text-danger small" style="display:none;">Invalid credentials</p>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            </div>
        </div>
      
    </div>
  </div>

  <script>
    function togglePass(id, el){
      const input = document.getElementById(id),
            icon = el.querySelector('i');
      if(input.type === 'password'){
        input.type = 'text';
        icon.classList.replace('bi-eye','bi-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash','bi-eye');
      }
    }
  </script>
</body>
</html>
