@php
    $role = auth()->user()->role;
@endphp

<div class="sidebar">

    <div class="logo">
        <h4>Sistem Retur</h4>
    </div>

    <ul class="menu">

        @if($role == 'admin')

            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('admin.retur') }}"
                   class="{{ request()->routeIs('admin.retur*') ? 'active' : '' }}">
                    Data Retur
                </a>
            </li>

        @elseif($role == 'sales')

            <li>
                <a href="{{ route('sales.dashboard') }}"
                   class="{{ request()->routeIs('sales.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('sales.retur') }}"
                   class="{{ request()->routeIs('sales.retur*') ? 'active' : '' }}">
                    Data Retur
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

}

.logo{

    text-align:center;
    margin-bottom:40px;

}

.logo h4{

    font-weight:bold;
    color:#5A4E63;

}

.menu{

    list-style:none;
    padding:0;

}

.menu li{

    margin-bottom:12px;

}

.menu a{

    display:block;
    padding:12px 15px;
    text-decoration:none;
    color:#5A4E63;
    border-radius:10px;
    transition:.3s;

}

.menu a:hover{

    background:#D8BFE6;

}

.menu .active{

    background:#D8BFE6;
    font-weight:600;

}

</style>