@extends('layouts.app')

@section('title','Dashboard Admin')

@section('page-title','Dashboard Admin')

@section('content')

<div class="row g-4">

    <div class="col-md-4">
        <div class="card stat-card stat-total shadow-sm border-0 rounded-4">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v1h14V4a1 1 0 0 0-1-1H2Zm13 3H1v5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V6Z"/>
                    </svg>
                </div>
                <div>
                    <h6 class="mb-1 text-muted">Total Retur</h6>
                    <h2 class="mb-0 fw-bold">{{ $totalRetur }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card stat-pending shadow-sm border-0 rounded-4">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5Z"/>
                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16Zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                    </svg>
                </div>
                <div>
                    <h6 class="mb-1 text-muted">Belum Dipotong</h6>
                    <h2 class="mb-0 fw-bold">{{ $belumDipotong }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card stat-done shadow-sm border-0 rounded-4">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425.02-.022Z"/>
                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16Zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                    </svg>
                </div>
                <div>
                    <h6 class="mb-1 text-muted">Sudah Dipotong</h6>
                    <h2 class="mb-0 fw-bold">{{ $sudahDipotong }}</h2>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="card mt-5 shadow-sm border-0 rounded-4">

    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">

        <span>Daftar 5 Data Terbaru</span>

        <a href="{{ route('admin.retur') }}" class="link-theme">
            Lihat Semua
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708Z"/>
            </svg>
        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered align-middle theme-table">

                <thead>

                <tr>

                    <th>No</th>
                    <th>No Retur</th>
                    <th>Sales</th>
                    <th>Toko</th>
                    <th>Total Retur</th>
                    <th>Status</th>

                </tr>

                </thead>

                <tbody>

                @forelse($returTerbaru as $index => $retur)

                <tr>

                    <td>{{ $index + 1 }}</td>

                    <td>{{ $retur->nomor_retur }}</td>

                    <td>{{ $retur->nama_sales }}</td>

                    <td>{{ $retur->nama_toko }}</td>

                    <td>Rp {{ number_format($retur->total_retur,0,',','.') }}</td>

                    <td>

                        @if($retur->status=='Belum Dipotong')

                            <span class="badge badge-pending">
                                Belum Dipotong
                            </span>

                        @else

                            <span class="badge badge-done">
                                Sudah Dipotong
                            </span>

                        @endif

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center py-4 text-muted">
                        Belum ada data.
                    </td>

                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<style>

.stat-card{
    border-left:4px solid transparent;
    transition:transform .2s ease;
}

.stat-card:hover{
    transform:translateY(-2px);
}

.stat-total{ border-left-color:#B58FCB; }
.stat-pending{ border-left-color:#E8B84B; }
.stat-done{ border-left-color:#6FB57C; }

.stat-icon{
    width:46px;
    height:46px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.stat-total .stat-icon{ background:#F1E5F7; color:#8A5AA8; }
.stat-pending .stat-icon{ background:#FCF1DA; color:#B9821F; }
.stat-done .stat-icon{ background:#E4F3E6; color:#3F8A4C; }

.link-theme{
    color:#8A6BA8;
    text-decoration:none;
    font-size:.875rem;
    font-weight:600;
    display:inline-flex;
    align-items:center;
    gap:4px;
}

.link-theme:hover{
    color:#5A4E63;
    text-decoration:underline;
}

.theme-table thead{
    background:#F9F5FB;
}

.theme-table thead th{
    color:#5A4E63;
    font-weight:600;
    border-color:#E7DCEC;
}

.badge-pending{
    background:#FCF1DA;
    color:#8A6212;
    font-weight:600;
    padding:.4em .7em;
}

.badge-done{
    background:#E4F3E6;
    color:#2F6B3A;
    font-weight:600;
    padding:.4em .7em;
}

</style>

@endsection