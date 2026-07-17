<table class="table table-hover align-middle">

<thead>

    <tr>

        <th>No</th>
        <th>No Retur</th>
        <th>Sales</th>
        <th>Toko</th>
        <th>Alamat</th>
        <th>Total Retur</th>
        <th>Foto Nota</th>
        <th>Tgl Retur</th>
        <th>Tgl Terima</th>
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

    <td>

        <a
            href="{{ asset('storage/'.$retur->foto_nota) }}"
            target="_blank"
            class="btn btn-sm btn-outline-primary">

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

            <span class="badge bg-warning text-dark">

                Belum Dipotong

            </span>

        @else

            <span class="badge bg-success">

                Sudah Dipotong

            </span>

        @endif

    </td>

    <td>

        @if($retur->status == 'Belum Dipotong')

            <button
                class="btn btn-warning btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#modalEditRetur"
                onclick="editRetur('{{ $retur->_id }}')">

                <i class="bi bi-pencil-square"></i>

                Edit

            </button>


            <button
                class="btn btn-success btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#modalSelesaiRetur"
                onclick="setReturSelesai('{{ $retur->_id }}')">

                <i class="bi bi-check-circle"></i>

                Selesai

            </button>

        @else

            -

        @endif

    </td>

</tr>

@empty

<tr>

    <td colspan="11" class="text-center">

        Belum ada data.

    </td>

</tr>

@endforelse

</tbody>

</table>

<div class="d-flex justify-content-between align-items-center mt-3">

    <div class="text-muted">
        Menampilkan
        {{ $returs->firstItem() ?? 0 }}
        -
        {{ $returs->lastItem() ?? 0 }}
        dari
        {{ $returs->total() }}
        data
    </div>

    {{ $returs->links() }}

</div>