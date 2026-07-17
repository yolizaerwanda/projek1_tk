<nav class="navbar bg-white rounded-4 shadow-sm px-3 px-md-4 py-3 mb-4 flex-nowrap">

    <div class="d-flex align-items-center gap-2 min-w-0">

        <button type="button" class="navbar-toggle-btn d-lg-none" id="sidebarToggle" aria-label="Buka menu">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5Zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5Zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5Z"/>
            </svg>
        </button>

        <h4 class="mb-0 fw-bold text-truncate">
            @yield('page-title', 'Sistem Retur')
        </h4>

    </div>

    <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">

        <div class="user-chip d-none d-sm-flex align-items-center gap-2">
            <span class="user-avatar">
                {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
            </span>
            <span class="user-name text-truncate">
                {{ Auth::user()->username }}
            </span>
        </div>

        <form
            action="{{ route('logout') }}"
            method="POST"
            class="d-inline"
            id="logoutForm">

            @csrf

            <button type="submit" class="btn btn-logout btn-sm d-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2Z"/>
                    <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3Z"/>
                </svg>
                <span class="d-none d-md-inline">Logout</span>
            </button>
        </form>

    </div>

</nav>

<style>

.navbar-toggle-btn{
    background:none;
    border:none;
    color:#5A4E63;
    cursor:pointer;
    padding:4px 6px;
    border-radius:8px;
}

.navbar-toggle-btn:hover{
    background:#F3ECF7;
}

.user-chip{
    background:#F9F5FB;
    padding:6px 12px 6px 6px;
    border-radius:999px;
    max-width:180px;
}

.user-avatar{
    width:28px;
    height:28px;
    border-radius:50%;
    background:#D8BFE6;
    color:#5A4E63;
    font-weight:700;
    font-size:.8rem;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.user-name{
    color:#5A4E63;
    font-size:.9rem;
    font-weight:500;
}

.btn-logout{
    background:#F3E4E4;
    color:#9C5A5A;
    border:none;
    font-weight:600;
    border-radius:10px;
    padding:.4rem .75rem;
    transition:.2s;
}

.btn-logout:hover{
    background:#EAC9C9;
    color:#7A3E3E;
}

</style>

<script>
    document.getElementById('logoutForm').addEventListener('submit', function(e){
        if(!confirm('Yakin ingin logout?')){
            e.preventDefault();
        }
    });
</script>