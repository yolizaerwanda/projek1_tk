@extends('layouts.app')

@section('title','Data Retur')

@section('page-title','Daftar Data Retur')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold">
            Data Retur
        </h3>

        <small class="text-muted">
            Lihat seluruh data retur barang
        </small>

    </div>

</div>

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-body">

        <div class="row mb-3">

            <div class="col-md-5">

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input
                        id="search"
                        type="text"
                        class="form-control"
                        placeholder="Cari nomor retur, sales atau toko">

                </div>

            </div>

        </div>

        <div class="table-responsive">

            <div id="returTable">

                @include('sales.partials.retur-table')

            </div>

        </div>

    </div>

</div>

<script>

let timer;

const search = document.getElementById('search');

search.addEventListener('input', function(){

    clearTimeout(timer);

    timer = setTimeout(() => {

        fetch("{{ route('sales.retur.search') }}?search=" + encodeURIComponent(this.value))
        .then(response => response.text())
        .then(html => {

            document.getElementById('returTable').innerHTML = html;

        });

    },300);

});

</script>

@endsection