<table class="table table-hover align-middle theme-table">

<thead>
    <tr>
        <th>No</th>
        <th class="resizable">No Retur<span class="col-resizer"></span></th>
        <th class="resizable">Sales<span class="col-resizer"></span></th>
        <th class="resizable">Toko<span class="col-resizer"></span></th>
        <th class="resizable">Alamat<span class="col-resizer"></span></th>
        <th class="resizable">Total Retur<span class="col-resizer"></span></th>
        <th>Foto Nota</th>
        <th class="resizable">Tgl Retur<span class="col-resizer"></span></th>
        <th class="resizable">Tgl Terima<span class="col-resizer"></span></th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
</thead>

<tbody>

@forelse($returs as $index => $retur)

<tr>

    <td>{{ $returs->firstItem() + $index }}</td>

    <td>{{ $retur->nomor_retur }}</td>

    <td>{{ $retur->nama_sales }}</td>

    <td>{{ $retur->nama_toko }}</td>

    <td>{{ $retur->alamat_toko }}</td>

    <td>

        Rp {{ number_format($retur->total_retur,0,',','.') }}

    </td>

    <td class="text-center">
        <a href="{{ asset('storage/'.$retur->foto_nota) }}"
        target="_blank"
        class="btn btn-sm btn-theme-outline">
            <i class="bi bi-image"></i>
            Lihat
        </a>
    </td>

    <td>

        {{ \Carbon\Carbon::parse($retur->tanggal_retur)->format('d/m/Y') }}

    </td>

    <td>

        {{ \Carbon\Carbon::parse($retur->tanggal_terima)->format('d/m/Y') }}

    </td>

    <td>

        @if($retur->status == 'Belum Dipotong')

            <span class="badge badge-pending">
                Belum Dipotong
            </span>

        @else

            <span class="badge badge-done">
                Sudah Dipotong
            </span>

        @endif

    </td>

    <td>
        @if($retur->status == 'Belum Dipotong')

            <div class="d-flex gap-2 action-btns">

                <button
                    class="btn btn-theme-warning btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEditRetur"
                    onclick="editRetur('{{ $retur->_id }}')"
                    title="Edit">
                    <i class="bi bi-pencil-square"></i>
                    <span class="d-none d-xl-inline">Edit</span>
                </button>

                <button
                    class="btn btn-theme-success btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#modalSelesaiRetur"
                    onclick="setReturSelesai('{{ $retur->_id }}')"
                    title="Selesai">
                    <i class="bi bi-check-circle"></i>
                    <span class="d-none d-xl-inline">Selesai</span>
                </button>

            </div>

        @else
            <span class="text-muted">-</span>
        @endif
    </td>

</tr>

@empty

<tr>

    <td colspan="11" class="text-center py-5">

        <div class="text-muted">
            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
            Belum ada data.
        </div>

    </td>

</tr>

@endforelse

</tbody>

</table>

<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

    <div class="text-muted small">
        Menampilkan
        {{ $returs->firstItem() ?? 0 }}
        -
        {{ $returs->lastItem() ?? 0 }}
        dari
        {{ $returs->total() }}
        data
    </div>

    {{ $returs->links('vendor.pagination.theme') }}

</div>

<style>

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

.btn-theme-outline{
    background:#fff;
    border:1px solid #D8BFE6;
    color:#8A5AA8;
    font-weight:600;
}

.btn-theme-outline:hover{
    background:#F3ECF7;
    color:#5A4E63;
}

.theme-table thead{
    background:#F9F5FB;
}

.theme-table thead th{
    color:#5A4E63;
    font-weight:600;
    border-color:#E7DCEC;
}

.foto-nota-thumb{
    width:48px;
    height:48px;
    object-fit:cover;
    border-radius:8px;
    border:1px solid #E7DCEC;
    transition:.15s ease;
}

.foto-nota-link:hover .foto-nota-thumb{
    transform:scale(1.1);
    border-color:#C9A6DC;
}

.action-btns .btn{
    min-width:38px;
    padding:.4rem .65rem;
    white-space:nowrap;
}

.theme-pagination .page-link{
    color:#8A5AA8;
    border-color:#E7DCEC;
}

.theme-pagination .page-item.active .page-link{
    background:#C9A6DC;
    border-color:#C9A6DC;
    color:#3D2F45;
}

.theme-pagination .page-link:hover{
    background:#F3ECF7;
    color:#5A4E63;
}

.theme-pagination .page-item.disabled .page-link{
    color:#C9BEC9;
    background:#fff;
    border-color:#E7DCEC;
}

.theme-table th{
    position:relative;
    white-space:nowrap;
    overflow:hidden;
}

.theme-table td{
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.col-resizer{
    position:absolute;
    top:0;
    right:0;
    width:6px;
    height:100%;
    cursor:col-resize;
    user-select:none;
    background:transparent;
}

.col-resizer:hover,
.col-resizer.resizing{
    background:#C9A6DC;
}

</style>