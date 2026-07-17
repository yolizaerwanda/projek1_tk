<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Retur</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        body{
            background:#F9F5FB;
        }

        .login-card{
            border:none;
            border-radius:20px;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }

        .btn-login{
            background:#E8D9F0;
            border:none;
            color:#5A4E63;
            font-weight:600;
        }

        .btn-login:hover{
            background:#D8BFE6;
        }

        .form-control:focus{
            border-color:#D8BFE6;
            box-shadow:0 0 0 .2rem rgba(216,191,230,.25);
        }

        .toggle-password{
            cursor:pointer;
        }
    </style>
</head>
<body>

<div class="container vh-100 d-flex justify-content-center align-items-center">

    <div class="card login-card p-4" style="width:420px;">

        <h2 class="text-center fw-bold mb-1">
            Sistem Retur
        </h2>

        <p class="text-center text-secondary mb-4">
            Silakan login
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">
                    Username
                </label>

                <input
                    type="text"
                    class="form-control"
                    name="username"
                    value="{{ old('username') }}"
                    required
                >
            </div>

            <div class="mb-4">

                <label class="form-label">
                    Password
                </label>

                <div class="input-group">

                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        required
                    >

                    <span class="input-group-text toggle-password" onclick="togglePassword()">
                        👁
                    </span>

                </div>

            </div>

            <button class="btn btn-login w-100">
                Login
            </button>

        </form>

    </div>

</div>

<script>
function togglePassword(){

    let password=document.getElementById("password");

    if(password.type==="password"){
        password.type="text";
    }else{
        password.type="password";
    }

}
</script>

</body>
</html>