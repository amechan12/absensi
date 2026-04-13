<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Laporan Absensi dan Log - {{ $user->name }} ({{ date('d-m-Y') }})</title>
        <style>
             body {
                font-family: 'Arial', sans-serif;
                margin: 0;
                padding: 20px;
                color: #333;
                background-color: #fff;
            }
            .container {
                max-width: 800px;
                margin: 0 auto;
                border: 1px solid #ddd;
                padding: 20px;
                box-shadow: 0 0 5px rgba(0,0,0,0.1);
            }
            header {
                text-align: center;
                margin-bottom: 20px;
            }
            .header-text {
                overflow: hidden;
            }
            header h1 {
                font-size: 24px;
                margin: 0;
                padding: 0;
            }
            #head {
                margin-top:30px;
                font-size: 14px;
            }
            #head th {
                text-align: left;
            }
            #data{
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
                font-size: 12px;
            }
            #data, #data th, #data td {
                border: 1px solid #aaa;
            }
            #data th,#data td {
                padding: 8px;
            }
            #data th{
                background-color: #f2f2f2;
            }
        </style>
    </head>
    <body>
            <header>
                <img src="{{ public_path('images/enumatech2.png') }}" alt="Logo" style="position: absolute; z-index: -1; top: 20px; left: 30px; max-width: 150px;">
                <div class="header-text">
                    <h1>Laporan Absensi</h1>  
                </div>
            </header>
            <table id='head'>
                <tr>
                    <th width="50px">Nama</th>
                    <td>:</td>
                    <td width="300px">{{ $user->name }}</td>
                    <th width="110px">Tanggal Cetak</th>
                    <td>:</td>
                    <td width="170px">{{ date('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Grup</th>
                    <td>:</td>
                    <td>{{ $user->group ?? 'PKL SMKN 5 Surakarta' }}</td>
                    <th>Periode</th>
                    <td>:</td>
                    <td>{{ $periode }}</td>
                </tr>
            </table>
            <table id="data">
                <thead>
                    <tr>
                        <th width="15%">Tanggal</th>
                        <th width="20%">Waktu</th>
                        <th width="15%">Status</th>
                        <th width="50%">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($log->date)->format('Y-m-d') }}</td>
                        <td>
                            @if($log->check_in)
                                {{ \Carbon\Carbon::parse($log->check_in)->format('H:i:s') }}
                            @else
                                {{ \Carbon\Carbon::parse($log->created_at)->format('H:i:s') }}
                            @endif
                        </td>
                        <td>
                            @if($log->status == 'hadir')
                                Hadir
                            @elseif($log->status == 'hadir_online')
                                Hadir (Online)
                            @elseif($log->status == 'izin')
                                Izin
                            @elseif($log->status == 'sakit')
                                Sakit
                            @else
                                {{ ucfirst($log->status) }}
                            @endif
                        </td>
                        <td>{{ $log->notes ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan='4' style="text-align: center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
    </body>
</html>