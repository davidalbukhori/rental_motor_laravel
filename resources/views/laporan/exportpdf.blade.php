<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    
    <style>
        /* Tambahkan CSS sedikit agar font dan jarak mirip dengan foto */
        body { font-family: 'Arial', sans-serif; padding: 20px; }
        h1 { font-weight: bold; margin-bottom: 20px; }
        .table thead th { border-top: none; border-bottom: 2px solid #dee2e6; color: #495057; }
        .table td { vertical-align: middle; color: #6c757d; }
    </style>
</head>

<body>
    <h1>Laporan Transaksi</h1>
    
    <table class="table table-borderless table-striped">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">No Polisi</th>
                <th scope="col">Nama Pemesan</th>
                <th scope="col">Alamat</th>
                <th scope="col">Lama</th>
                <th scope="col">Tgl Pesan</th>
                <th scope="col">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $data)
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <th scope="row"><b>{{ $loop->iteration }}</b></th>
                    <td>{{ $data->motor->nopolisi }}</td>
                    <td>{{ $data->nama }}</td>
                    <td>{{ $data->alamat }}</td>
                    <td>{{ $data->lama }}</td>
                    <td>{{ $data->tgl_pesan }}</td>
                    <td>{{ number_format($data->total, 0, ',', '.') }}</td> </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Data Laporan Transaksi Belum Ada!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>