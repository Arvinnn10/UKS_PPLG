<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Keluhan</th>
            <th>Obat</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kunjungan as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->tanggal_kunjungan }}</td>
                <td>{{ $item->siswa->nama }}</td>
                <td>{{ $item->siswa->kelas }}</td>
                <td>{{ $item->keluhan }}</td>
                <td>{{ $item->obat ? $item->obat->nama_obat : '-' }}</td>
                <td>{{ $item->obat ? $item->jumlah_obat . ' ' . $item->obat->satuan : '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
