@if ($print ?? false)
    <style>
        @page {
            size: landscape;
        }

        * {
            font-size: 10px;
        }

        td {
            padding: 5px;
        }

        table {
            border-collapse: collapse;
        }
    </style>

    <body onload="window.print();">
        <table width="100%" border="1">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NAMA LENGKAP (NIM)</th>
                    <th>TANGGAL LAHIR</th>
                    <th>ALAMAT</th>
                    <th>KOTA</th>
                    <th>NEGARA</th>
                    <th>EMAIL / NO. TELP/WA</th>
                    <th>TAHUN MASUK / LULUS</th>
                    <th>FAKULTAS / PRODI</th>
                    <th>PEKERJAAN (JABATAN)</th>
                    <th>PERUSAHAAN/INSTANSI</th>
                    <th>HOBI</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mahasiswas as $no => $item)
                    <tr>
                        <td>{{ $no + 1 }}</td>
                        <td>{{ $item->nama_lengkap }} <br>({{ $item->nim }})</td>
                        <td>{{ $item->tgl_lahir }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->kota }}</td>
                        <td>{{ $item->negara }}</td>
                        <td>{{ $item->email }}<br>{{ $item->telp }}</td>
                        <td>{{ $item->tahun_masuk }} / {{ $item->tahun_lulus }}</td>
                        <td>{{ $item->fakultas }} / {{ $item->program_studi }}</td>
                        <td>{{ $item->pekerjaan }} ({{ $item->jabatan }})</td>
                        <td>
                            <div>{{ $item->nama_perusahaan }}</div>
                            <div>Telp: {{ $item->telp_perusahaan }}</div>
                            <div>Email: {{ $item->email_perusahaan }}</div>
                            <div>{{ $item->alamat_perusahaan }}</div>
                        </td>
                        <td>{{ $item->hobi }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
@else
    <table>
        <thead>
            <tr>
                <th>NO</th>
                <th>NAMA LENGKAP</th>
                <th>NIM</th>
                <th>TANGGAL LAHIR</th>
                <th>ALAMAT</th>
                <th>KOTA</th>
                <th>NEGARA</th>
                <th>EMAIL</th>
                <th>NO. TELP/WA</th>
                <th>TAHUN MASUK</th>
                <th>TAHUN LULUS</th>
                <th>FAKULTAS</th>
                <th>PRODI</th>
                <th>PEKERJAAN SAAT INI</th>
                <th>JABATAN</th>
                <th>NAMA PERUSAHAAN/INSTANSI</th>
                <th>NO. TELP PERUSAHAAN/INSTANSI</th>
                <th>EMAIL PERUSAHAAN/INSTANSI</th>
                <th>ALAMAT PERUSAHAAN/INSTANSI</th>
                <th>HOBI</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswas as $no => $item)
                <tr>
                    <td>{{ $no + 1 }}</td>
                    <td>{{ $item->nama_lengkap }}</td>
                    <td>{{ $item->nim }}</td>
                    <td>{{ $item->tgl_lahir }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->kota }}</td>
                    <td>{{ $item->negara }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->telp }}</td>
                    <td>{{ $item->tahun_masuk }}</td>
                    <td>{{ $item->tahun_lulus }}</td>
                    <td>{{ $item->fakultas }}</td>
                    <td>{{ $item->program_studi }}</td>
                    <td>{{ $item->pekerjaan }}</td>
                    <td>{{ $item->jabatan }}</td>
                    <td>{{ $item->nama_perusahaan }}</td>
                    <td>{{ $item->telp_perusahaan }}</td>
                    <td>{{ $item->email_perusahaan }}</td>
                    <td>{{ $item->alamat_perusahaan }}</td>
                    <td>{{ $item->hobi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
