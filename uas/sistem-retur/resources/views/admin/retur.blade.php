@extends('layouts.app')

@section('title','Data Retur')

@section('page-title','Daftar Data Retur')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

    <div>

        <h3 class="fw-bold mb-0">
            Data Retur
        </h3>

        <small class="text-muted">
            Kelola seluruh data retur barang
        </small>

    </div>

    <button
        class="btn btn-theme-primary"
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

                <div class="input-group search-group">

                    <span class="input-group-text">
                        <i class="bi bi-search search-icon"></i>
                        <span class="spinner-border spinner-border-sm search-spinner" role="status" aria-hidden="true"></span>
                    </span>

                    <input
                        id="search"
                        type="text"
                        class="form-control"
                        placeholder="Cari nomor retur, sales atau toko">

                    <button type="button" id="clearSearch" class="input-group-text btn-clear-search" title="Bersihkan pencarian">
                        <i class="bi bi-x-lg"></i>
                    </button>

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

            <div class="modal-header modal-header-theme">

                <h5 class="modal-title">

                    Tambah Data Retur

                </h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <form
            id="formTambahRetur"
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
                                id="total_retur"
                                placeholder="Rp 0"
                                name="total_retur"
                                inputmode="numeric">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Foto Nota

                            </label>

                            <input
                                type="file"
                                class="form-control"
                                id="foto_nota"
                                accept=".jpg,.jpeg,.png"
                                name="foto_nota">

                            <img id="previewFotoNota" class="img-preview mt-2" style="display:none;">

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
                        class="btn btn-theme-secondary"
                        data-bs-dismiss="modal"
                        type="button">

                        Batal

                    </button>

                    <button
                        class="btn btn-theme-primary"
                        type="submit">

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

            <div class="modal-header modal-header-theme">

                <h5 class="modal-title">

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
                                name="total_retur"
                                inputmode="numeric">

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

                            <img id="previewEditFotoNota" class="img-preview mt-2" style="display:none;">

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
                        class="btn btn-theme-secondary"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="btn btn-theme-warning">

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

            <div class="modal-header modal-header-theme">

                <h5 class="modal-title">

                    <i class="bi bi-check-circle-fill me-2" style="color:#3F8A4C;"></i>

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
                    class="btn btn-theme-secondary"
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
                        class="btn btn-theme-success">

                        Iya

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<style>

.btn-theme-primary{
    background:#C9A6DC;
    border:none;
    color:#3D2F45;
    font-weight:600;
}
.btn-theme-primary:hover{
    background:#B58FCB;
    color:#3D2F45;
}

.btn-theme-secondary{
    background:#F3ECF7;
    border:none;
    color:#5A4E63;
    font-weight:600;
}
.btn-theme-secondary:hover{
    background:#E7DCEC;
    color:#5A4E63;
}

.btn-theme-warning{
    background:#F5D98B;
    border:none;
    color:#5A4419;
    font-weight:600;
}
.btn-theme-warning:hover{
    background:#EFC968;
    color:#5A4419;
}

.btn-theme-success{
    background:#A6D9B3;
    border:none;
    color:#1E4C29;
    font-weight:600;
}
.btn-theme-success:hover{
    background:#8FCC9F;
    color:#1E4C29;
}

.modal-header-theme{
    background:#F9F5FB;
    border-bottom:1px solid #E7DCEC;
}

.search-group .input-group-text{
    background:#fff;
    position:relative;
}

.search-spinner{
    display:none;
    color:#B58FCB;
}

.search-group.is-loading .search-icon{
    display:none;
}

.search-group.is-loading .search-spinner{
    display:inline-block;
}

.btn-clear-search{
    background:#fff;
    cursor:pointer;
    color:#9C8CA6;
    border-left:none;
}

.btn-clear-search:hover{
    color:#5A4E63;
}

.img-preview{
    max-width:120px;
    max-height:120px;
    border-radius:10px;
    border:1px solid #E7DCEC;
    object-fit:cover;
}

</style>

<script>

let timer;

const search = document.getElementById('search');
const searchGroup = document.querySelector('.search-group');
const clearSearchBtn = document.getElementById('clearSearch');

function runSearch(value){

    searchGroup.classList.add('is-loading');

    fetch("{{ route('admin.retur.search') }}?search=" + encodeURIComponent(value))
    .then(response => response.text())
    .then(html => {

        document.getElementById('returTable').innerHTML = html;

    })
    .finally(() => {

        searchGroup.classList.remove('is-loading');

    });

}

search.addEventListener('input', function(){

    clearTimeout(timer);

    timer = setTimeout(() => {
        runSearch(this.value);
    },300);

});

clearSearchBtn.addEventListener('click', function(){
    search.value = '';
    runSearch('');
});

function formatRupiahInput(el){
    el.addEventListener('input', function(){
        let raw = this.value.replace(/\D/g,'');
        this.value = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
    });
}

formatRupiahInput(document.getElementById('total_retur'));
formatRupiahInput(document.getElementById('edit_total_retur'));

function stripFormattingBeforeSubmit(formId, inputId){
    document.getElementById(formId).addEventListener('submit', function(){
        let input = document.getElementById(inputId);
        input.value = input.value.replace(/\D/g,'');
    });
}

stripFormattingBeforeSubmit('formTambahRetur', 'total_retur');
stripFormattingBeforeSubmit('formEditRetur', 'edit_total_retur');

function previewImage(inputId, previewId){
    document.getElementById(inputId).addEventListener('change', function(){
        let preview = document.getElementById(previewId);
        if(this.files && this.files[0]){
            let reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(this.files[0]);
        } else {
            preview.style.display = 'none';
        }
    });
}

previewImage('foto_nota', 'previewFotoNota');
previewImage('edit_foto_nota', 'previewEditFotoNota');

function editRetur(id)
{
    fetch('/admin/retur/' + id + '/edit')
    .then(response => response.json())
    .then(data => {

        document.getElementById('edit_nomor_retur').value = data.nomor_retur;
        document.getElementById('edit_nama_sales').value = data.nama_sales;
        document.getElementById('edit_nama_toko').value = data.nama_toko;
        document.getElementById('edit_alamat_toko').value = data.alamat_toko;

        let totalInput = document.getElementById('edit_total_retur');
        totalInput.value = data.total_retur ? new Intl.NumberFormat('id-ID').format(data.total_retur) : '';

        document.getElementById('edit_tanggal_retur').value = data.tanggal_retur;
        document.getElementById('edit_tanggal_terima').value = data.tanggal_terima;

        document.getElementById('previewEditFotoNota').style.display = 'none';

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