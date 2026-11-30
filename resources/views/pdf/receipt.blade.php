<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Pembayaran {{ $payment->code }} — Gadai-In</title>
    <style>
        @page { margin: 30px 36px; }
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
            margin-bottom: 18px;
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
        .paid-badge {
            display: inline-block;
            margin-top: 6px;
            padding: 3px 10px;
            border-radius: 10px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            font-size: 9px;
            font-weight: bold;
        }
        .cards { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .cards td {
            width: 50%;
            vertical-align: top;
            padding: 12px 14px;
            border: 1px solid #DDE3F0;
        }
        .cards .caption {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #596A80;
            margin-bottom: 6px;
        }
        .cards .line { font-size: 11px; margin: 2px 0; }
        .cards .line strong { color: #0B192C; }
        .cards .mono { font-family: "DejaVu Sans Mono", monospace; }
        .amount-box {
            border: 1px solid #10375C;
            background: #F4F6FF;
            padding: 12px 16px;
            margin-bottom: 16px;
        }
        .amount-box .label { font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; color: #596A80; }
        .amount-box .value {
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 22px;
            font-weight: bold;
            color: #10375C;
            margin-top: 3px;
        }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th {
            background: #F4F6FF;
            color: #596A80;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            text-align: left;
            padding: 7px 8px;
            border-bottom: 1px solid #DDE3F0;
        }
        table.data td {
            padding: 7px 8px;
            border-bottom: 1px solid #DDE3F0;
            font-size: 10px;
        }
        table.data td.num { text-align: right; font-family: "DejaVu Sans Mono", monospace; white-space: nowrap; }
        table.data tr.total td {
            background: #F4F6FF;
            font-weight: bold;
            border-top: 2px solid #10375C;
            border-bottom: none;
        }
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
        $paidBefore = max($transaction->paid_total - $payment->amount, 0);
        $remainingAfter = max($transaction->remaining ?? ($transaction->total_due - $transaction->paid_total), 0);
        $methodLabel = $payment->method === 'cash' ? 'Tunai' : 'Transfer';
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
                    <h1>Bukti Pembayaran Angsuran</h1>
                    <p>Kode: <span style="font-family: 'DejaVu Sans Mono', monospace;">{{ $payment->code }}</span></p>
                    <p>Tanggal: {{ $formatDate($payment->paid_at) }}</p>
                    <span class="paid-badge">PEMBAYARAN DITERIMA</span>
                </td>
            </tr>
        </table>
    </div>

    <table class="cards">
        <tr>
            <td>
                <div class="caption">Data Nasabah</div>
                <p class="line"><strong>{{ $customer->name }}</strong></p>
                <p class="line mono">{{ $customer->nik ?? '—' }}</p>
                <p class="line mono">{{ $customer->phone }}</p>
                <p class="line">{{ $customer->address ?? '—' }}</p>
            </td>
            <td>
                <div class="caption">Transaksi Gadai</div>
                <p class="line">Kode: <span class="mono"><strong>{{ $transaction->code }}</strong></span></p>
                <p class="line">Barang: <strong>{{ $transaction->item_name }}</strong></p>
                <p class="line">Jatuh tempo: <span class="mono">{{ $formatDate($transaction->due_date) }}</span></p>
                <p class="line">Metode: <strong>{{ $methodLabel }}</strong></p>
            </td>
        </tr>
    </table>

    <div class="amount-box">
        <div class="label">Nominal pembayaran</div>
        <div class="value">{{ $formatRp($payment->amount) }}</div>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>Rincian</th>
                <th style="text-align: right;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total tagihan (pinjaman + bunga)</td>
                <td class="num">{{ $formatRp($transaction->total_due) }}</td>
            </tr>
            <tr>
                <td>Denda keterlambatan tercakup</td>
                <td class="num">{{ $formatRp($payment->late_fee) }}</td>
            </tr>
            <tr>
                <td>Total dibayar sebelum pembayaran ini</td>
                <td class="num">{{ $formatRp($paidBefore) }}</td>
            </tr>
            <tr>
                <td>Pembayaran ini</td>
                <td class="num">{{ $formatRp($payment->amount) }}</td>
            </tr>
            <tr class="total">
                <td>Sisa tagihan setelah pembayaran</td>
                <td class="num">{{ $formatRp($remainingAfter) }}</td>
            </tr>
        </tbody>
    </table>

    @if ($payment->note)
        <div style="margin-top: 12px; font-size: 10px; color: #596A80;">
            Catatan: {{ $payment->note }}
        </div>
    @endif

    <table class="signature">
        <tr>
            <td style="width: 60%;">&nbsp;</td>
            <td>
                Bandung, {{ $formatDate($payment->paid_at) }}<br>
                Petugas Gadai-In
                <div class="line">Petugas Operasional</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        <p class="note">Denda harian {{ number_format((float) $settings->late_fee_daily, 1, ',', '.') }}% dari sisa pokok tagihan, maksimal 30 hari keterlambatan.</p>
        <p class="note">Simpan bukti ini sebagai tanda pembayaran yang sah. Dokumen dihasilkan otomatis oleh sistem Gadai-In.</p>
        <p class="note">Gadai-In &bull; Jl. Asia Afrika No. 1, Bandung &bull; cs@gadai-in.id &bull; 0812-3456-7890</p>
    </div>
</body>
</html>
