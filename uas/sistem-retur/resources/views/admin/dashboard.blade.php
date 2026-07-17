@extends('layouts.app')

@section('title','Dashboard Admin')

@section('page-title','Dashboard Admin')

@section('content')

<h3 class="mb-4">

    Selamat Datang, Admin 👋

</h3>

<div class="row g-4">

    <div class="col-md-4">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-body">

                <h6>Total Retur</h6>

                <h2>{{ $totalRetur }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-body">

                <h6>Belum Dipotong</h6>

                <h2>{{ $belumDipotong }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-body">

                <h6>Sudah Dipotong</h6>

                <h2>{{ $sudahDipotong }}</h2>

            </div>

        </div>

    </div>

</div>

<div class="card mt-5 shadow-sm border-0 rounded-4">

    <div class="card-header bg-white fw-bold">

        Daftar Data Retur

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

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

                            <span class="badge bg-warning text-dark">

                                Belum Dipotong

                            </span>

                        @else

                            <span class="badge bg-success">

                                Sudah Dipotong

                            </span>

                        @endif

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center">

                        Belum ada data.

                    </td>

                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection