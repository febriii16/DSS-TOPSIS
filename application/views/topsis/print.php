<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Keputusan SPK TOPSIS - CV Ziyad Aircond Indonesia</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/dist/css/adminlte.min.css'); ?>">
    <style>
        body {
            background-color: #fff;
            color: #000;
            font-family: 'Arial', sans-serif;
            font-size: 14px;
        }
        .header-logo {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px double #000;
            padding-bottom: 15px;
        }
        .header-logo h2 {
            margin: 0;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .header-logo p {
            margin: 5px 0 0 0;
            font-size: 14px;
            color: #555;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #000 !important;
        }
        .signature-block {
            margin-top: 50px;
            float: right;
            text-align: center;
            width: 250px;
        }
        .signature-space {
            height: 85px;
        }
    </style>
</head>
<body>
<div class="container-fluid mt-4">
    <!-- Official Header -->
    <div class="header-logo">
        <h2>CV ZIYAD AIRCOND INDONESIA</h2>
        <p>Jasa Perbaikan, Perawatan, Penjualan, dan Pengadaan Unit AC Bekas Berkualitas</p>
        <p class="font-weight-bold">LAPORAN HASIL KEPUTUSAN PENENTUAN KELAYAKAN UNIT AC BEKAS</p>
    </div>

    <!-- Period details -->
    <div class="row mb-3">
        <div class="col-6">
            <table>
                <tr>
                    <td style="width: 130px;"><strong>Periode Penilaian</strong></td>
                    <td>: <?php echo html_escape($periode->nama_periode); ?></td>
                </tr>
                <tr>
                    <td><strong>Tanggal Mulai</strong></td>
                    <td>: <?php echo html_escape(date('d-m-Y', strtotime($periode->tanggal_mulai))); ?></td>
                </tr>
                <tr>
                    <td><strong>Tanggal Selesai</strong></td>
                    <td>: <?php echo html_escape(date('d-m-Y', strtotime($periode->tanggal_selesai))); ?></td>
                </tr>
            </table>
        </div>
        <div class="col-6 text-right">
            <table>
                <tr>
                    <td><strong>Tanggal Cetak</strong></td>
                    <td>: <?php echo date('d-m-Y H:i'); ?></td>
                </tr>
                <tr>
                    <td><strong>Metode Analisa</strong></td>
                    <td>: SPK - TOPSIS</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Main Results Table -->
    <table class="table table-bordered table-sm text-center">
        <thead class="bg-light">
        <tr>
            <th style="width: 50px;">No</th>
            <th>Kode Unit</th>
            <th>Merk / Brand</th>
            <th>Ukuran PK</th>
            <th>Tipe AC</th>
            <th>Penjual / Supplier</th>
            <th>Harga Penawaran</th>
            <th>Est. Perbaikan</th>
            <th>Preferensi ($V$)</th>
            <th>Rekomendasi Tindakan</th>
        </tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach ($ranking as $row): ?>
            <tr style="<?php echo $row->ranking == 1 ? 'background-color: #f2f2f2; font-weight: bold;' : ''; ?>">
                <td><?php echo $no++; ?></td>
                <td><code><?php echo html_escape($row->kode_unit); ?></code></td>
                <td><?php echo html_escape($row->merk); ?></td>
                <td><?php echo html_escape($row->pk); ?> PK</td>
                <td><?php echo html_escape($row->tipe_ac); ?></td>
                <td><?php echo html_escape($row->nama_penjual); ?></td>
                <td>Rp <?php echo number_format($row->harga_penawaran, 0, ',', '.'); ?></td>
                <td>Rp <?php echo number_format($row->estimasi_service, 0, ',', '.'); ?></td>
                <td class="font-weight-bold text-primary"><?php echo number_format($row->nilai_preferensi, 5); ?></td>
                <td>
                    <?php if ($row->ranking <= 2): ?>
                        Sangat Direkomendasikan
                    <?php elseif ($row->ranking <= 4): ?>
                        Layak Dibeli
                    <?php else: ?>
                        Kurang Direkomendasikan
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Recommendation Summary -->
    <?php if (!empty($ranking)): ?>
        <?php $top = $ranking[0]; ?>
        <div class="card card-outline card-dark border p-3 mt-4 bg-light">
            <strong>Kesimpulan Rekomendasi:</strong><br>
            Berdasarkan hasil analisa pendukung keputusan dengan metode TOPSIS, unit AC bekas paling layak dibeli adalah unit **<?php echo html_escape($top->kode_unit); ?>** merk **<?php echo html_escape($top->merk); ?>** dari penjual **<?php echo html_escape($top->nama_penjual); ?>** dengan nilai preferensi tertinggi yaitu **<?php echo number_format($top->nilai_preferensi, 5); ?>**.
        </div>
    <?php endif; ?>

    <!-- Signature Block -->
    <div class="signature-block">
        <p>Jakarta, <?php echo date('d-m-Y'); ?></p>
        <p>Mengetahui,</p>
        <p class="font-weight-bold">Owner CV Ziyad Aircond Indonesia</p>
        <div class="signature-space"></div>
        <p class="border-bottom d-inline-block px-4 font-weight-bold">Febri (Owner)</p>
    </div>
</div>

<!-- Autostart printing -->
<script>
    window.addEventListener('DOMContentLoaded', (event) => {
        window.print();
    });
</script>
</body>
</html>
