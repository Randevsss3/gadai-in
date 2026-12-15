<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Gadai {{ $transaction->code }} — Gadai-In</title>
    <style>
        @page { margin: 28px 36px; }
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
        .vault-badge {
            display: inline-block;
            margin-top: 6px;
            padding: 3px 10px;
            border-radius: 10px;
            background: #F4F6FF;
            border: 1px solid #10375C;
            color: #10375C;
            font-family: "DejaVu Sans Mono", monospace;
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
        .terms {
            margin-top: 16px;
            padding: 10px 12px;
            border: 1px solid #DDE3F0;
            background: #F4F6FF;
            font-size: 9px;
            color: #596A80;
        }
        .terms ol { margin: 4px 0 0 16px; padding: 0; }
        .terms li { margin-bottom: 2px; }
        .signature { margin-top: 26px; width: 100%; }
        .signature td { width: 50%; font-size: 10px; color: #596A80; vertical-align: top; }
        .signature .line { margin-top: 38px; border-top: 1px solid #0B192C; width: 170px; padding-top: 3px; color: #0B192C; }
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #DDE3F0;
            font-size: 9px;
            color: #596A80;
        }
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
        $netDisbursed = max($transaction->loan_amount - $transaction->admin_fee, 0);
    @endphp

    <div class="brand">
        <table class="brand-table">
            <tr>
                <td>
                    <span class="brand-logo">G</span>
                    <span class="brand-name">Gadai-In</span>
                    <div class="brand-sub">Layanan Gadai Outlet Cepat, Aman, dan Terpercaya</div>
                </td>
                <td class="doc-title">
                    <h1>Surat Bukti Gadai</h1>
                    <p>Nomor: <span style="font-family: 'DejaVu Sans Mono', monospace;">{{ $transaction->code }}</span></p>
                    <p>Tanggal Cair: {{ $formatDate($transaction->disbursed_at ?? $transaction->created_at) }}</p>
                    @if (! empty($transaction->vault_code))
                        <span class="vault-badge">BRANKAS: {{ $transaction->vault_code }}</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <table class="cards">
        <tr>
            <td>
                <div class="caption">Data Nasabah</div>
                <p class="line"><strong>{{ $customer->name }}</strong></p>
                <p class="line mono">NIK: {{ $customer->nik ?? '—' }}</p>
                <p class="line mono">HP: {{ $customer->phone }}</p>
                <p class="line">{{ $customer->address ?? '—' }}</p>
            </td>
            <td>
                <div class="caption">Barang Jaminan</div>
                <p class="line"><strong>{{ $transaction->item_name }}</strong></p>
                <p class="line">Kategori: {{ $transaction->category->name }}</p>
                @if ($transaction->weight_gram)
                    <p class="line mono">Berat/Kadar: {{ $transaction->weight_gram }} gr / {{ $transaction->karat }}K</p>
                @endif
                <p class="line">Jatuh Tempo: <span class="mono"><strong>{{ $formatDate($transaction->due_date) }}</strong></span></p>
            </td>
        </tr>
    </table>

    <div class="amount-box">
        <div class="label">Dana Cair Diterima Nasabah (Pokok dikurangi biaya admin)</div>
        <div class="value">{{ $formatRp($netDisbursed) }}</div>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>Rincian Pinjaman</th>
                <th style="text-align: right;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Nilai taksiran final barang jaminan</td>
                <td class="num">{{ $formatRp($transaction->appraisal_value) }}</td>
            </tr>
            <tr>
                <td>Pokok pinjaman disetujui (Tenor {{ $transaction->tenor_months }} bulan)</td>
                <td class="num">{{ $formatRp($transaction->loan_amount) }}</td>
            </tr>
            <tr>
                <td>Biaya administrasi (dipotong saat pencairan)</td>
                <td class="num">{{ $formatRp($transaction->admin_fee) }}</td>
            </tr>
            <tr>
                <td>Bunga flat ({{ number_format((float) $transaction->interest_rate, 1, ',', '.') }}% / bulan &times; {{ $transaction->tenor_months }} bulan)</td>
                <td class="num">{{ $formatRp($transaction->interest_amount) }}</td>
            </tr>
            <tr class="total">
                <td>Total yang harus dilunasi sebelum jatuh tempo</td>
                <td class="num">{{ $formatRp($transaction->total_due) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="terms">
        <strong>Ketentuan Singkat:</strong>
        <ol>
            <li>Surat Gadai ini wajib dibawa saat melakukan pelunasan dan pengambilan barang jaminan di outlet.</li>
            <li>Keterlambatan pembayaran melewati jatuh tempo dikenakan denda harian {{ number_format((float) $transaction->late_fee_daily, 1, ',', '.') }}% dari total tagihan.</li>
            <li>Apabila pinjaman tidak dilunasi melewati masa tenggang, barang jaminan dapat masuk proses lelang sesuai ketentuan outlet.</li>
        </ol>
    </div>

    <table class="signature">
        <tr>
            <td>
                Nasabah,<br>
                &nbsp;
                <div class="line">{{ $customer->name }}</div>
            </td>
            <td>
                Bandung, {{ $formatDate($transaction->disbursed_at ?? $transaction->created_at) }}<br>
                Petugas Gadai-In,
                <div class="line">Admin Operasional</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Gadai-In &bull; Jl. Asia Afrika No. 1, Bandung &bull; cs@gadai-in.id &bull; 0812-3456-7890
    </div>
</body>
</html>
