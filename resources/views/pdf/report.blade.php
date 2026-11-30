<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi Gadai-In</title>
    <style>
        @page { margin: 28px 32px; }
        * { box-sizing: border-box; }
        body {
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 11px;
            color: #0B192C;
            margin: 0;
        }
        .brand {
            border-bottom: 3px solid #10375C;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .brand-table { width: 100%; border-collapse: collapse; }
        .brand-logo {
            display: inline-block;
            width: 34px;
            height: 34px;
            border: 2px solid #F3C623;
            border-radius: 50%;
            text-align: center;
            line-height: 30px;
            font-weight: bold;
            font-size: 16px;
            color: #10375C;
        }
        .brand-name { font-size: 20px; font-weight: bold; color: #10375C; letter-spacing: 0.5px; }
        .brand-sub { font-size: 10px; color: #596A80; margin-top: 2px; }
        .doc-title { text-align: right; }
        .doc-title h1 { font-size: 16px; color: #10375C; margin: 0 0 4px; }
        .doc-title p { margin: 1px 0; font-size: 10px; color: #596A80; }
        .meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .meta td { font-size: 10px; padding: 3px 0; vertical-align: top; }
        .meta .label { color: #596A80; width: 90px; }
        .meta .value { color: #0B192C; font-weight: bold; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.data thead th {
            background: #F4F6FF;
            color: #596A80;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            text-align: left;
            padding: 7px 6px;
            border-bottom: 1px solid #DDE3F0;
        }
        table.data tbody td {
            padding: 6px;
            border-bottom: 1px solid #DDE3F0;
            font-size: 10px;
            vertical-align: top;
        }
        table.data td.num, table.data th.num { text-align: right; white-space: nowrap; }
        table.data td.mono { font-family: "DejaVu Sans Mono", monospace; }
        table.data tfoot td {
            background: #F4F6FF;
            padding: 8px 6px;
            font-size: 10px;
            font-weight: bold;
            border-top: 2px solid #10375C;
        }
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 9px;
            font-size: 8px;
            font-weight: bold;
            border: 1px solid #DDE3F0;
        }
        .badge-ok { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
        .badge-warn { background: #fffbeb; color: #92400e; border-color: #fde68a; }
        .badge-danger { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .footer {
            margin-top: 22px;
            padding-top: 10px;
            border-top: 1px solid #DDE3F0;
            font-size: 9px;
            color: #596A80;
        }
        .footer .note { margin: 0 0 3px; }
        .signature { margin-top: 26px; width: 100%; }
        .signature td { font-size: 10px; color: #596A80; }
        .signature .line { margin-top: 34px; border-top: 1px solid #0B192C; width: 160px; padding-top: 3px; color: #0B192C; }
    </style>
</head>
<body>
    @php
        $months = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $formatDate = function ($value) use ($months) {
            if (! $value) {
                return '—';
            }

            $date = \Illuminate\Support\Carbon::parse($value);

            return $date->format('d').' '.$months[(int) $date->format('n')].' '.$date->format('Y');
        };
        $formatRp = fn ($value) => 'Rp '.number_format((int) $value, 0, ',', '.');
        $statusLabels = [
            'active' => 'Aktif',
            'overdue' => 'Jatuh Tempo',
            'completed' => 'Lunas',
            'rejected' => 'Ditolak',
            'pending' => 'Menunggu Verifikasi',
        ];
        $statusClass = function ($status) {
            if (in_array($status, ['active', 'completed'], true)) {
                return 'badge-ok';
            }

            if ($status === 'pending') {
                return 'badge-warn';
            }

            return 'badge-danger';
        };
    @endphp

    <div class="brand">
        <table class="brand-table">
            <tr>
                <td>
                    <span class="brand-logo">G</span>
                    <span class="brand-name">Gadai-In</span>
                    <div class="brand-sub">Platform Gadai Online Cepat, Aman, dan Terpercaya</div>
                </td>
                <td class="doc-title">
                    <h1>Laporan Transaksi</h1>
                    <p>Rekap periode &amp; pendapatan</p>
                    <p>Dicetak: {{ $formatDate($period->printed_at) }}</p>
                </td>
            </tr>
        </table>
    </div>

    <table class="meta">
        <tr>
            <td class="label">Periode laporan</td>
            <td class="value">{{ $formatDate($period->from) }} – {{ $formatDate($period->to) }}</td>
            <td class="label">Jumlah transaksi</td>
            <td class="value">{{ $rows->count() }} transaksi</td>
        </tr>
        <tr>
            <td class="label">Total pinjaman</td>
            <td class="value">{{ $formatRp($totals->loan_amount) }}</td>
            <td class="label">Total dibayar</td>
            <td class="value">{{ $formatRp($totals->paid) }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kode</th>
                <th>Nasabah</th>
                <th>Barang</th>
                <th class="num">Pinjaman</th>
                <th class="num">Bunga</th>
                <th class="num">Denda</th>
                <th class="num">Dibayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td class="mono">{{ $formatDate($row->date) }}</td>
                    <td class="mono">{{ $row->code }}</td>
                    <td>{{ $row->customer }}</td>
                    <td>{{ $row->item }}</td>
                    <td class="num mono">{{ $formatRp($row->loan_amount) }}</td>
                    <td class="num mono">{{ $formatRp($row->interest_amount) }}</td>
                    <td class="num mono">{{ $formatRp($row->late_fee) }}</td>
                    <td class="num mono">{{ $formatRp($row->paid) }}</td>
                    <td><span class="badge {{ $statusClass($row->status) }}">{{ $statusLabels[$row->status] ?? ucfirst($row->status) }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px; color: #596A80;">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Total kumulatif</td>
                <td class="num mono">{{ $formatRp($totals->loan_amount) }}</td>
                <td class="num mono">{{ $formatRp($totals->interest_amount) }}</td>
                <td class="num mono">{{ $formatRp($totals->late_fee) }}</td>
                <td class="num mono">{{ $formatRp($totals->paid) }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <table class="signature">
        <tr>
            <td style="width: 60%;">&nbsp;</td>
            <td>
                Bandung, {{ $formatDate($period->printed_at) }}<br>
                Petugas Gadai-In
                <div class="line">Petugas Operasional</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        <p class="note">Dokumen ini dihasilkan otomatis oleh sistem Gadai-In dan sah tanpa tanda tangan basah.</p>
        <p class="note">Gadai-In &bull; Jl. Asia Afrika No. 1, Bandung &bull; cs@gadai-in.id &bull; 0812-3456-7890</p>
    </div>
</body>
</html>
