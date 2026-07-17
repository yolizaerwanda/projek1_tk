@extends('layouts.app')

@section('title','Data Retur')

@section('page-title','Data Retur')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold">
            Data Retur
        </h3>

        <small class="text-muted">
            Kelola seluruh data retur barang
        </small>

    </div>

    <button
        class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#modalTambahRetur">

        <i class="bi bi-plus-circle"></i>

        Tambah Data

    </button>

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

                @include('admin.partials.retur-table')

            </div>

        </div>

    </div>

</div>

<!-- Modal Tambah -->

<div class="modal fade"
     id="modalTambahRetur"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content rounded-4 border-0">

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="bi bi-plus-circle me-2"></i>

                    Tambah Data Retur

                </h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <form
            action="{{ route('admin.retur.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Nomor Retur

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                placeholder="Contoh : 1234"
                                name="nomor_retur">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Nama Sales

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="nama_sales">

                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Nama Toko

                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="nama_toko">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Alamat Toko

                        </label>

                        <textarea
                            class="form-control"
                            rows="2"
                            name="alamat_toko">
                        </textarea>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Total Retur

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="total_retur"
                                placeholder="Rp 0"
                                name="total_retur">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Foto Nota

                            </label>

                            <input
                                type="file"
                                class="form-control"
                                accept=".jpg,.jpeg,.png"
                                name="foto_nota">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Tanggal Retur

                            </label>

                            <input
                                type="date"
                                class="form-control"
                                name="tanggal_retur">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Tanggal Terima

                            </label>

                            <input
                                type="date"
                                class="form-control"
                                name="tanggal_terima">

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                        type="button">

                        Batal

                    </button>

                    <button
                        class="btn btn-primary"
                        type="submit">

                        <i class="bi bi-floppy"></i>

                        Simpan

                    </button>

                </div>
            </form>

        </div>

    </div>

</div>

<!-- Modal Edit -->

<div class="modal fade"
     id="modalEditRetur"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content rounded-4 border-0">

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="bi bi-pencil-square me-2"></i>

                    Edit Data Retur

                </h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <form
                id="formEditRetur"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Nomor Retur

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="edit_nomor_retur"
                                name="nomor_retur">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Nama Sales

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="edit_nama_sales"
                                name="nama_sales">

                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Nama Toko

                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="edit_nama_toko"
                            name="nama_toko">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Alamat Toko

                        </label>

                        <textarea
                            class="form-control"
                            rows="2"
                            id="edit_alamat_toko"
                            name="alamat_toko"></textarea>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Total Retur

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="edit_total_retur"
                                name="total_retur">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Foto Nota
                                <small class="text-muted">
                                    (Kosongkan jika tidak diganti)
                                </small>

                            </label>

                            <input
                                type="file"
                                class="form-control"
                                id="edit_foto_nota"
                                name="foto_nota"
                                accept=".jpg,.jpeg,.png">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Tanggal Retur

                            </label>

                            <input
                                type="date"
                                class="form-control"
                                id="edit_tanggal_retur"
                                name="tanggal_retur">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Tanggal Terima

                            </label>

                            <input
                                type="date"
                                class="form-control"
                                id="edit_tanggal_terima"
                                name="tanggal_terima">

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="btn btn-warning">

                        <i class="bi bi-check-circle"></i>

                        Update

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- Modal Selesai -->

<div class="modal fade"
     id="modalSelesaiRetur"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content rounded-4 border-0">

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="bi bi-check-circle-fill text-success me-2"></i>

                    Konfirmasi

                </h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                Apakah Anda yakin retur ini sudah dipotong?

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Batal

                </button>

                <form
                    id="formSelesaiRetur"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <button
                        type="submit"
                        class="btn btn-success">

                        Ya, Selesai

                    </button>

                </form>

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

        fetch("{{ route('admin.retur.search') }}?search=" + encodeURIComponent(this.value))
        .then(response => response.text())
        .then(html => {

            document.getElementById('returTable').innerHTML = html;

        });

    },300);

});

function editRetur(id)
{
    fetch('/admin/retur/' + id + '/edit')
    .then(response => response.json())
    .then(data => {

        document.getElementById('edit_nomor_retur').value = data.nomor_retur;
        document.getElementById('edit_nama_sales').value = data.nama_sales;
        document.getElementById('edit_nama_toko').value = data.nama_toko;
        document.getElementById('edit_alamat_toko').value = data.alamat_toko;
        document.getElementById('edit_total_retur').value = data.total_retur;
        document.getElementById('edit_tanggal_retur').value = data.tanggal_retur;
        document.getElementById('edit_tanggal_terima').value = data.tanggal_terima;

        document.getElementById('formEditRetur').action =
            '/admin/retur/' + id;
    })
    .catch(error => console.error(error));
}

function setReturSelesai(id)
{
    document.getElementById('formSelesaiRetur').action =
        "{{ url('/admin/retur') }}/" + id + "/selesai";
}

</script>

@endsection