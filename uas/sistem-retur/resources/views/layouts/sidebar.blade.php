@php
    $role = auth()->user()->role;
@endphp

<div class="sidebar" id="appSidebar">

    <div class="logo d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Sistem Retur</h4>

        <button type="button" class="sidebar-close d-lg-none" id="sidebarClose" aria-label="Tutup menu">
            &times;
        </button>
    </div>

    <ul class="menu">

        @if($role == 'admin')

            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L8.354 1.146Z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.retur') }}"
                   class="{{ request()->routeIs('admin.retur*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0ZM0 1.5A.5.5 0 0 1 .5 1h1a.5.5 0 0 1 .485.379L2.89 6H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 15H4a.5.5 0 0 1-.491-.408L1.61 3H.5a.5.5 0 0 1-.5-.5v-1Z"/>
                    </svg>
                    <span>Data Retur</span>
                </a>
            </li>

        @elseif($role == 'sales')

            <li>
                <a href="{{ route('sales.dashboard') }}"
                   class="{{ request()->routeIs('sales.dashboard') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L8.354 1.146Z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('sales.retur') }}"
                   class="{{ request()->routeIs('sales.retur*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0ZM0 1.5A.5.5 0 0 1 .5 1h1a.5.5 0 0 1 .485.379L2.89 6H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 15H4a.5.5 0 0 1-.491-.408L1.61 3H.5a.5.5 0 0 1-.5-.5v-1Z"/>
                    </svg>
                    <span>Data Retur</span>
                </a>
            </li>

        @endif

    </ul>

</div>

<style>

.sidebar{

    width:240px;
    background:#E8D9F0;
    min-height:100vh;
    padding:25px;
    border-right:1px solid #ddd;
    flex-shrink:0;

}

.logo{

    text-align:center;
    margin-bottom:40px;

}

.logo h4{

    font-weight:bold;
    color:#5A4E63;

}

.sidebar-close{
    background:none;
    border:none;
    font-size:1.5rem;
    line-height:1;
    color:#5A4E63;
    cursor:pointer;
}

.menu{

    list-style:none;
    padding:0;

}

.menu li{

    margin-bottom:12px;

}

.menu a{

    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 15px;
    text-decoration:none;
    color:#5A4E63;
    border-radius:10px;
    border-left:4px solid transparent;
    transition:.3s;

}

.menu a:hover{

    background:#D8BFE6;

}

.menu .active{

    background:#D8BFE6;
    font-weight:600;
    border-left:4px solid #5A4E63;

}

/* ==== Responsive: off-canvas sidebar untuk mobile/tablet ==== */
@media (max-width:991.98px){

    .sidebar{
        position:fixed;
        top:0;
        left:0;
        height:100vh;
        z-index:1040;
        transform:translateX(-100%);
        transition:transform .3s ease;
        box-shadow:4px 0 15px rgba(0,0,0,.1);
    }

    .sidebar.show{
        transform:translateX(0);
    }

}

@media (min-width:992px){

    .sidebar-close{
        display:none;
    }

}

</style>