<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Retur PT.Glorienta Panca Henna</title>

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

        /* Warna dasar sama, tapi sedikit lebih pekat biar kontras lebih jelas */
        .btn-login{
            background:#C9A6DC;
            border:none;
            color:#3D2F45;
            font-weight:600;
            transition:background .2s ease, transform .1s ease;
        }

        .btn-login:hover{
            background:#B58FCB;
        }

        .btn-login:active{
            transform:scale(0.98);
        }

        .btn-login:disabled{
            background:#D8BFE6;
            color:#7A6C82;
            opacity:1;
        }

        .form-control:focus{
            border-color:#D8BFE6;
            box-shadow:0 0 0 .2rem rgba(216,191,230,.25);
        }

        .toggle-password{
            cursor:pointer;
            background:#fff;
            border-left:none;
        }

        .toggle-password:hover{
            background:#f3ecf7;
        }

        .toggle-password svg{
            width:18px;
            height:18px;
            color:#5A4E63;
        }

        .form-label{
            font-weight:500;
            color:#3D2F45;
        }

        a.forgot-link{
            color:#8A6BA8;
            text-decoration:none;
            font-size:.875rem;
        }

        a.forgot-link:hover{
            text-decoration:underline;
        }

        .spinner-border-sm{
            display:none;
        }

        .btn-login.is-loading .btn-text{
            visibility:hidden;
        }

        .btn-login.is-loading .spinner-border-sm{
            display:inline-block;
            position:absolute;
            left:50%;
            top:50%;
            transform:translate(-50%,-50%);
        }

        .btn-login{
            position:relative;
        }
    </style>
</head>
<body>

<div class="container vh-100 d-flex justify-content-center align-items-center">

    <div class="card login-card p-4" style="width:100%; max-width:420px;">

        <h3 class="text-center fw-bold mb-1">
            Sistem Retur
        </h3>

        <h3 class="text-center fw-bold mb-1">
            PT.Glorienta Panca Henna
        </h3>

        <p class="text-center text-secondary mb-4">
            Silakan masuk untuk melanjutkan
        </p>

        @if($errors->any())
            <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" class="flex-shrink-0 mt-1">
                    <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566ZM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5Zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2Z"/>
                </svg>
                <div>
                    @if($errors->count() > 1)
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @else
                        {{ $errors->first() }}
                    @endif
                </div>
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" id="loginForm">

            @csrf

            <div class="mb-3">
                <label class="form-label" for="username">
                    Username
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    autofocus
                    required
                >
            </div>

            <div class="mb-3">

                <label class="form-label" for="password">
                    Password
                </label>

                <div class="input-group">

                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        required
                    >

                    <span
                        class="input-group-text toggle-password"
                        id="togglePassword"
                        onclick="togglePassword()"
                        role="button"
                        tabindex="0"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                    >
                        <svg id="iconEyeOpen" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM1.173 8a13.134 13.134 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8Z"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Z"/>
                        </svg>
                        <svg id="iconEyeClosed" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" style="display:none;">
                            <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 2.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486l.708.709Z"/>
                            <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829l.822.822Zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829Z"/>
                            <path d="M3.35 5.47c-.18.16-.353.322-.518.487A13.134 13.134 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7.029 7.029 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709Zm10.296 8.884-12-12 .708-.708 12 12-.708.708Z"/>
                        </svg>
                    </span>

                </div>

            </div>

            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember" style="font-size:.875rem;">
                        Ingat saya
                    </label>
                </div>

                <a href="#" class="forgot-link">Lupa password?</a>
            </div>

            <button type="submit" class="btn btn-login w-100" id="submitBtn">
                <span class="btn-text">Login</span>
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            </button>

        </form>

    </div>

</div>

<script>
function togglePassword(){
    let password = document.getElementById("password");
    let toggleBtn = document.getElementById("togglePassword");
    let iconOpen = document.getElementById("iconEyeOpen");
    let iconClosed = document.getElementById("iconEyeClosed");

    if(password.type === "password"){
        password.type = "text";
        iconOpen.style.display = "none";
        iconClosed.style.display = "inline-block";
        toggleBtn.setAttribute("aria-label", "Sembunyikan password");
        toggleBtn.setAttribute("aria-pressed", "true");
    } else {
        password.type = "password";
        iconOpen.style.display = "inline-block";
        iconClosed.style.display = "none";
        toggleBtn.setAttribute("aria-label", "Tampilkan password");
        toggleBtn.setAttribute("aria-pressed", "false");
    }
}

document.getElementById("togglePassword").addEventListener("keydown", function(e){
    if(e.key === "Enter" || e.key === " "){
        e.preventDefault();
        togglePassword();
    }
});

document.getElementById("loginForm").addEventListener("submit", function(){
    let btn = document.getElementById("submitBtn");
    btn.classList.add("is-loading");
    btn.disabled = true;
});
</script>

</body>
</html>