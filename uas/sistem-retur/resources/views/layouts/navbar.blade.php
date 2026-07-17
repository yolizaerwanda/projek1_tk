<nav class="navbar bg-white rounded-4 shadow-sm px-4 py-3 mb-4">

    <h4 class="mb-0 fw-bold">
        @yield('page-title')
    </h4>

    <div>

        <span class="me-3">

            {{ Auth::user()->username }}

        </span>

        <form
            action="{{ route('logout') }}"
            method="POST"
            class="d-inline">

            @csrf

            <button class="btn btn-danger btn-sm">

                Logout

            </button>

        </form>

    </div>

</nav>