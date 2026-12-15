<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Gadai-In — Rute Frontend Sementara (Versi Outlet Sederhana)
|--------------------------------------------------------------------------
| Publik : Company Profile + Contact Us (/)
| Admin  : Login, Dashboard, Pelanggan, Transaksi, Pembayaran, Laporan
| Semua data di bawah masih berupa dummy data agar tim backend mudah
| menyambungkan ke Model, Controller, dan Database sesuai PRD-Gadai-In.md.
*/

Route::view('/', 'public.home')->name('home');
Route::redirect('/login', '/admin/login')->name('login');
Route::view('/admin/login', 'admin.auth.login')->name('admin.login');

$today = now()->startOfDay();

$emasPerhiasan = (object) [
    'id' => 1,
    'name' => 'Emas Perhiasan',
    'type' => 'gold',
    'ltv_percent' => 90,
];

$logamMulia = (object) [
    'id' => 2,
    'name' => 'Logam Mulia',
    'type' => 'gold',
    'ltv_percent' => 92,
];

$elektronik = (object) [
    'id' => 3,
    'name' => 'Elektronik',
    'type' => 'general',
    'ltv_percent' => 70,
];

$kendaraan = (object) [
    'id' => 4,
    'name' => 'Kendaraan',
    'type' => 'general',
    'ltv_percent' => 75,
];

$categories = collect([$emasPerhiasan, $logamMulia, $elektronik, $kendaraan]);

$makePayment = function (
    int $id,
    int $transactionId,
    string $code,
    string $paidAt,
    int $amount,
    string $method = 'transfer',
    ?string $note = null,
    int $lateFee = 0
) {
    return (object) [
        'id' => $id,
        'code' => $code,
        'transaction_id' => $transactionId,
        'paid_at' => $paidAt,
        'amount' => $amount,
        'late_fee' => $lateFee,
        'method' => $method,
        'note' => $note,
        'recorded_by' => 1,
        'created_at' => $paidAt.' 10:00:00',
    ];
};

$photoPath = 'images/items/logam-mulia-10g.jpg';

$adminCustomers = collect([
    (object) [
        'id' => 1,
        'name' => 'Ana Nasabah',
        'nik' => '3273012501010002',
        'email' => 'ana@example.test',
        'phone' => '081234567890',
        'address' => 'Jl. Cihampelas, Kecamatan Coblong, Bandung',
        'is_active' => true,
        'is_blacklisted' => false,
        'created_at' => $today->copy()->subMonths(10)->toDateTimeString(),
    ],
    (object) [
        'id' => 2,
        'name' => 'Budi Santoso',
        'nik' => '3273011508920003',
        'email' => 'budi@example.test',
        'phone' => '081298765432',
        'address' => 'Jl. Sukajadi No. 21, Bandung',
        'is_active' => true,
        'is_blacklisted' => false,
        'created_at' => $today->copy()->subMonths(8)->toDateTimeString(),
    ],
    (object) [
        'id' => 3,
        'name' => 'Citra Lestari',
        'nik' => '3273010203950004',
        'email' => 'citra@example.test',
        'phone' => '082112345678',
        'address' => 'Jl. Buah Batu No. 88, Bandung',
        'is_active' => true,
        'is_blacklisted' => false,
        'created_at' => $today->copy()->subMonths(6)->toDateTimeString(),
    ],
    (object) [
        'id' => 4,
        'name' => 'Dedi Pratama',
        'nik' => '3273011110900005',
        'email' => 'dedi@example.test',
        'phone' => '085223344556',
        'address' => 'Jl. Kiaracondong No. 12, Bandung',
        'is_active' => true,
        'is_blacklisted' => false,
        'created_at' => $today->copy()->subMonths(5)->toDateTimeString(),
    ],
    (object) [
        'id' => 5,
        'name' => 'Eka Putri',
        'nik' => '3273011807970006',
        'email' => 'eka@example.test',
        'phone' => '081377889900',
        'address' => 'Jl. Dago Atas No. 45, Bandung',
        'is_active' => true,
        'is_blacklisted' => true,
        'created_at' => $today->copy()->subMonths(4)->toDateTimeString(),
    ],
    (object) [
        'id' => 6,
        'name' => 'Fajar Nugraha',
        'nik' => '3273012406920007',
        'email' => 'fajar@example.test',
        'phone' => '081911223344',
        'address' => 'Jl. Pasteur No. 7, Bandung',
        'is_active' => true,
        'is_blacklisted' => false,
        'created_at' => $today->copy()->subMonths(7)->toDateTimeString(),
    ],
]);

$adminCustomerById = $adminCustomers->keyBy('id');

$makeItemPhoto = function (int $id, int $transactionId) use ($photoPath) {
    return (object) [
        'id' => $id,
        'transaction_id' => $transactionId,
        'path' => $photoPath,
    ];
};

$makeAdminTransaction = function (array $data) use ($adminCustomerById) {
    $created = Carbon::parse($data['created_at']);
    $status = $data['status'];
    $isPending = $status === 'pending';
    $loan = (int) $data['loan_amount'];
    $tenor = (int) $data['tenor_months'];
    $interest = (int) round($loan * 0.012 * $tenor);

    return (object) [
        'id' => $data['id'],
        'code' => $data['code'],
        'customer_id' => $data['customer_id'],
        'item_category_id' => $data['category']->id,
        'item_name' => $data['item_name'],
        'item_description' => $data['item_description'],
        'weight_gram' => $data['weight_gram'] ?? null,
        'karat' => $data['karat'] ?? null,
        'market_value' => $data['market_value'] ?? null,
        'appraisal_value' => (int) $data['appraisal_value'],
        'loan_amount' => $loan,
        'tenor_months' => $tenor,
        'interest_rate' => 1.20,
        'interest_amount' => $interest,
        'admin_fee' => 50000,
        'late_fee_daily' => 0.100,
        'total_due' => $loan + $interest,
        'vault_code' => $data['vault_code'] ?? null,
        'disbursed_at' => $data['disbursed_at'] ?? null,
        'due_date' => $data['due_date'] ?? null,
        'status' => $status,
        'officer_note' => $data['officer_note'] ?? null,
        'rejection_reason' => $data['rejection_reason'] ?? null,
        'verified_by' => $isPending ? null : 1,
        'verified_at' => $isPending ? null : Carbon::parse($data['verified_at'] ?? $created)->toDateTimeString(),
        'created_at' => $created->toDateTimeString(),
        'updated_at' => Carbon::parse($data['updated_at'] ?? $data['verified_at'] ?? $data['created_at'])->toDateTimeString(),
        'category' => $data['category'],
        'user' => $adminCustomerById[$data['customer_id']],
        'photos' => collect($data['photos'] ?? []),
        'payments' => collect($data['payments'] ?? []),
    ];
};

$adminTransactions = collect([
    $makeAdminTransaction([
        'id' => 101,
        'code' => 'GDI-'.$today->copy()->format('Ymd').'-0101',
        'customer_id' => 1,
        'category' => $emasPerhiasan,
        'item_name' => 'Gelang Emas 22K',
        'item_description' => 'Gelang emas 22 karat model rantai, kondisi mulus, kelengkapan surat pembelian. Sedang diperiksa di meja taksiran.',
        'weight_gram' => 5.00,
        'karat' => 22,
        'appraisal_value' => 5500000,
        'loan_amount' => 4500000,
        'tenor_months' => 3,
        'status' => 'pending',
        'created_at' => $today->copy()->toDateTimeString(),
        'photos' => [
            $makeItemPhoto(1001, 101),
            $makeItemPhoto(1002, 101),
        ],
    ]),
    $makeAdminTransaction([
        'id' => 102,
        'code' => 'GDI-'.$today->copy()->subDay()->format('Ymd').'-0102',
        'customer_id' => 2,
        'category' => $elektronik,
        'item_name' => 'Laptop ThinkPad T14',
        'item_description' => 'Laptop Lenovo ThinkPad T14 Gen 3, RAM 16 GB, SSD 512 GB, kondisi normal, charger dan tas original tersedia.',
        'market_value' => 7500000,
        'appraisal_value' => 5250000,
        'loan_amount' => 3500000,
        'tenor_months' => 2,
        'status' => 'pending',
        'created_at' => $today->copy()->subDay()->toDateTimeString(),
    ]),
    $makeAdminTransaction([
        'id' => 106,
        'code' => 'GDI-'.$today->copy()->subDays(20)->format('Ymd').'-0106',
        'customer_id' => 6,
        'category' => $emasPerhiasan,
        'item_name' => 'Kalung Emas 22K',
        'item_description' => 'Kalung emas 22 karat model rantai singapur, kondisi baik tanpa kerusakan.',
        'weight_gram' => 8.00,
        'karat' => 22,
        'appraisal_value' => 8800000,
        'loan_amount' => 7000000,
        'tenor_months' => 3,
        'vault_code' => 'BRK-A01',
        'status' => 'active',
        'created_at' => $today->copy()->subDays(20)->toDateTimeString(),
        'disbursed_at' => $today->copy()->subDays(20)->toDateString(),
        'due_date' => $today->copy()->addDays(70)->toDateString(),
        'verified_at' => $today->copy()->subDays(20)->toDateTimeString(),
        'officer_note' => 'Surat gadai telah ditandatangani, barang disimpan di brankas BRK-A01.',
        'photos' => [$makeItemPhoto(1005, 106)],
        'payments' => [
            $makePayment(101, 106, 'PAY-'.$today->copy()->subDays(10)->format('Ymd').'-0101', $today->copy()->subDays(10)->toDateString(), 1500000, 'cash', 'Angsuran pertama.'),
        ],
    ]),
    $makeAdminTransaction([
        'id' => 107,
        'code' => 'GDI-'.$today->copy()->subDays(55)->format('Ymd').'-0107',
        'customer_id' => 1,
        'category' => $logamMulia,
        'item_name' => 'Logam Mulia Antam 10 gram',
        'item_description' => 'Emas batangan Antam 10 gram bersertifikat, disimpan dalam brankas outlet.',
        'weight_gram' => 10.00,
        'karat' => 24,
        'appraisal_value' => 12000000,
        'loan_amount' => 8000000,
        'tenor_months' => 2,
        'vault_code' => 'BRK-A02',
        'status' => 'active',
        'created_at' => $today->copy()->subDays(55)->toDateTimeString(),
        'disbursed_at' => $today->copy()->subDays(55)->toDateString(),
        'due_date' => $today->copy()->addDays(5)->toDateString(),
        'verified_at' => $today->copy()->subDays(55)->toDateTimeString(),
        'officer_note' => 'Taksiran disetujui, dana dicairkan tunai.',
        'payments' => [
            $makePayment(102, 107, 'PAY-'.$today->copy()->subDays(30)->format('Ymd').'-0102', $today->copy()->subDays(30)->toDateString(), 2000000, 'transfer', 'Angsuran pertama.'),
            $makePayment(103, 107, 'PAY-'.$today->copy()->subDays(5)->format('Ymd').'-0103', $today->copy()->subDays(5)->toDateString(), 500000, 'cash', 'Angsuran kedua.'),
        ],
    ]),
    $makeAdminTransaction([
        'id' => 109,
        'code' => 'GDI-'.$today->copy()->subDays(71)->format('Ymd').'-0109',
        'customer_id' => 3,
        'category' => $kendaraan,
        'item_name' => 'Motor Yamaha NMAX 155',
        'item_description' => 'Yamaha NMAX 155 tahun 2022, kondisi mesin normal, STNK dan BPKB lengkap.',
        'market_value' => 20000000,
        'appraisal_value' => 14000000,
        'loan_amount' => 9000000,
        'tenor_months' => 2,
        'vault_code' => 'GRG-B01',
        'status' => 'overdue',
        'created_at' => $today->copy()->subDays(71)->toDateTimeString(),
        'disbursed_at' => $today->copy()->subDays(71)->toDateString(),
        'due_date' => $today->copy()->subDays(11)->toDateString(),
        'verified_at' => $today->copy()->subDays(71)->toDateTimeString(),
        'officer_note' => 'Nasabah sudah dihubungi terkait keterlambatan jatuh tempo.',
        'payments' => [
            $makePayment(105, 109, 'PAY-'.$today->copy()->subDays(15)->format('Ymd').'-0105', $today->copy()->subDays(15)->toDateString(), 1000000, 'transfer', 'Pembayaran sebagian.', 25000),
        ],
    ]),
    $makeAdminTransaction([
        'id' => 110,
        'code' => 'GDI-'.$today->copy()->subDays(110)->format('Ymd').'-0110',
        'customer_id' => 4,
        'category' => $emasPerhiasan,
        'item_name' => 'Cincin Emas 24K',
        'item_description' => 'Cincin emas 24 karat seberat 10 gram, sudah dilunasi dan dikembalikan.',
        'weight_gram' => 10.00,
        'karat' => 24,
        'appraisal_value' => 11000000,
        'loan_amount' => 8000000,
        'tenor_months' => 3,
        'vault_code' => 'BRK-A05',
        'status' => 'completed',
        'created_at' => $today->copy()->subDays(110)->toDateTimeString(),
        'disbursed_at' => $today->copy()->subDays(110)->toDateString(),
        'due_date' => $today->copy()->subDays(20)->toDateString(),
        'verified_at' => $today->copy()->subDays(110)->toDateTimeString(),
        'officer_note' => 'Pinjaman lunas, barang dikeluarkan dari brankas dan dikembalikan ke nasabah.',
        'payments' => [
            $makePayment(106, 110, 'PAY-'.$today->copy()->subDays(20)->format('Ymd').'-0106', $today->copy()->subDays(20)->toDateString(), 8288000, 'transfer', 'Pelunasan penuh.'),
        ],
    ]),
    $makeAdminTransaction([
        'id' => 111,
        'code' => 'GDI-'.$today->copy()->subDays(50)->format('Ymd').'-0111',
        'customer_id' => 5,
        'category' => $elektronik,
        'item_name' => 'Laptop Asus Vivobook',
        'item_description' => 'Laptop Asus Vivobook 14, RAM 8 GB, SSD 256 GB.',
        'market_value' => 4000000,
        'appraisal_value' => 2800000,
        'loan_amount' => 2500000,
        'tenor_months' => 2,
        'status' => 'rejected',
        'created_at' => $today->copy()->subDays(50)->toDateTimeString(),
        'verified_at' => $today->copy()->subDays(50)->toDateTimeString(),
        'rejection_reason' => 'Nasabah tidak menyetujui nilai taksiran maksimal yang ditawarkan outlet.',
    ]),
    $makeAdminTransaction([
        'id' => 112,
        'code' => 'GDI-'.$today->copy()->subDays(120)->format('Ymd').'-0112',
        'customer_id' => 5,
        'category' => $elektronik,
        'item_name' => 'Kamera Canon EOS 700D',
        'item_description' => 'Kamera DSLR Canon EOS 700D dengan lensa kit 18-55mm. Melewati masa tenggang pelunasan.',
        'market_value' => 5000000,
        'appraisal_value' => 3500000,
        'loan_amount' => 2200000,
        'tenor_months' => 2,
        'vault_code' => 'BRK-C02',
        'status' => 'auction',
        'created_at' => $today->copy()->subDays(120)->toDateTimeString(),
        'disbursed_at' => $today->copy()->subDays(120)->toDateString(),
        'due_date' => $today->copy()->subDays(60)->toDateString(),
        'verified_at' => $today->copy()->subDays(120)->toDateTimeString(),
        'officer_note' => 'Tidak dilunasi melewati masa tenggang. Barang masuk daftar siap lelang dan nasabah ditandai blacklist.',
    ]),
]);

$adminTransactions->each(function ($transaction) use ($today) {
    $transaction->paid_total = $transaction->payments->sum('amount');
    $daysLate = 0;

    if (in_array($transaction->status, ['active', 'overdue'], true)
        && $transaction->due_date
        && $today->greaterThan(Carbon::parse($transaction->due_date)->startOfDay())) {
        $daysLate = min(30, (int) Carbon::parse($transaction->due_date)->startOfDay()->diffInDays($today));
    }

    $transaction->days_late = $daysLate;
    $transaction->late_fee_running = (int) round($transaction->total_due * ((float) $transaction->late_fee_daily / 100) * $daysLate);
    $transaction->remaining = max($transaction->total_due + $transaction->late_fee_running - $transaction->paid_total, 0);
});

$adminPayments = $adminTransactions
    ->flatMap(fn ($transaction) => $transaction->payments->map(function ($payment) use ($transaction) {
        $payment->transaction = $transaction;
        $payment->customer = $transaction->user;

        return $payment;
    }))
    ->sortByDesc('paid_at')
    ->values();

$pendingCount = $adminTransactions->whereIn('status', ['pending', 'overdue'])->count();

$paymentTransactions = $adminTransactions
    ->whereIn('status', ['active', 'overdue'])
    ->map(fn ($transaction) => [
        'code' => $transaction->code,
        'customer' => $transaction->user->name,
        'item' => $transaction->item_name,
        'total_due' => $transaction->total_due,
        'late_fee' => $transaction->late_fee_running,
        'paid' => $transaction->paid_total,
        'remaining' => $transaction->remaining,
        'status' => $transaction->status,
        'due_date' => $transaction->due_date,
    ])
    ->values()
    ->all();

$defaultSettings = (object) [
    'gold_price_per_gram' => 1200000,
    'interest_rate_monthly' => 1.20,
    'admin_fee' => 50000,
    'late_fee_daily' => 0.100,
];

$reportRows = $adminTransactions
    ->whereIn('status', ['active', 'overdue', 'auction', 'completed', 'rejected'])
    ->sortByDesc('created_at')
    ->values()
    ->map(fn ($transaction) => (object) [
        'date' => $transaction->created_at,
        'code' => $transaction->code,
        'customer' => $transaction->user->name,
        'item' => $transaction->item_name,
        'loan_amount' => $transaction->loan_amount,
        'interest_amount' => $transaction->interest_amount,
        'late_fee' => $transaction->late_fee_running,
        'paid' => $transaction->paid_total,
        'status' => $transaction->status,
    ]);

$reportTotals = (object) [
    'loan_amount' => $reportRows->sum('loan_amount'),
    'interest_amount' => $reportRows->sum('interest_amount'),
    'late_fee' => $reportRows->sum('late_fee'),
    'paid' => $reportRows->sum('paid'),
];

$reportPeriod = (object) [
    'from' => $today->copy()->subDays(120)->toDateString(),
    'to' => $today->copy()->toDateString(),
    'printed_at' => now()->toDateTimeString(),
];

$pdfPayment = $adminPayments->first();
$pdfPawnTransaction = $adminTransactions->firstWhere('status', 'active');

Route::get('/admin/dashboard', function () use ($adminCustomers, $adminTransactions, $adminPayments, $pendingCount) {
    $monthNames = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $chartMonths = collect(range(5, 0))->map(fn ($offset) => now()->startOfMonth()->subMonths($offset));

    $chartLabels = $chartMonths
        ->map(fn ($month) => $monthNames[(int) $month->format('n')].' '.$month->format('Y'))
        ->all();

    $chartCounts = $chartMonths
        ->map(function ($month) use ($adminTransactions) {
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            return $adminTransactions
                ->filter(fn ($transaction) => Carbon::parse($transaction->created_at)->between($start, $end))
                ->count();
        })
        ->all();

    $totalRevenue = $adminTransactions
        ->whereIn('status', ['active', 'overdue', 'auction', 'completed'])
        ->sum(fn ($transaction) => $transaction->interest_amount + $transaction->admin_fee)
        + $adminPayments->sum('late_fee');

    $attentionItems = $adminTransactions
        ->whereIn('status', ['overdue', 'pending'])
        ->sortByDesc('created_at')
        ->take(5)
        ->values();

    return view('admin.dashboard', [
        'totalCustomers' => $adminCustomers->count(),
        'totalTransactions' => $adminTransactions->count(),
        'totalRevenue' => $totalRevenue,
        'chartLabels' => $chartLabels,
        'chartCounts' => $chartCounts,
        'recentPending' => $attentionItems,
        'active' => 'dashboard',
        'pendingCount' => $pendingCount,
    ]);
})->name('admin.dashboard');

Route::get('/admin/pelanggan', function () use ($adminCustomers, $pendingCount) {
    return view('admin.customers.index', [
        'customers' => $adminCustomers,
        'active' => 'customers',
        'pendingCount' => $pendingCount,
    ]);
})->name('admin.customers.index');

Route::get('/admin/transaksi', function () use ($adminTransactions, $adminCustomers, $categories, $pendingCount) {
    return view('admin.transactions.index', [
        'transactions' => $adminTransactions->sortByDesc('created_at')->values(),
        'customers' => $adminCustomers,
        'categories' => $categories,
        'active' => 'transactions',
        'pendingCount' => $pendingCount,
    ]);
})->name('admin.transactions.index');

Route::get('/admin/transaksi/{code}', function (string $code) use ($adminTransactions, $pendingCount) {
    $transaction = $adminTransactions->firstWhere('code', $code);

    abort_unless($transaction, 404);

    $paidTotal = $transaction->payments->sum('amount');
    $remaining = max($transaction->total_due + $transaction->late_fee_running - $paidTotal, 0);
    $ltvLimit = (int) round($transaction->appraisal_value * ((float) $transaction->category->ltv_percent / 100));

    return view('admin.transactions.show', [
        'transaction' => $transaction,
        'paidTotal' => $paidTotal,
        'remaining' => $remaining,
        'ltvLimit' => $ltvLimit,
        'active' => 'transactions',
        'pendingCount' => $pendingCount,
    ]);
})->name('admin.transactions.show');

Route::get('/admin/pembayaran', function () use ($adminPayments, $paymentTransactions, $pendingCount) {
    return view('admin.payments.index', [
        'payments' => $adminPayments,
        'paymentTransactions' => $paymentTransactions,
        'totalCollected' => $adminPayments->sum('amount'),
        'totalLateFee' => $adminPayments->sum('late_fee'),
        'active' => 'payments',
        'pendingCount' => $pendingCount,
    ]);
})->name('admin.payments.index');

Route::get('/admin/laporan', function () use ($reportRows, $reportTotals, $reportPeriod, $pendingCount) {
    return view('admin.reports.index', [
        'rows' => $reportRows,
        'totals' => $reportTotals,
        'period' => $reportPeriod,
        'active' => 'reports',
        'pendingCount' => $pendingCount,
    ]);
})->name('admin.reports.index');

Route::get('/dev/pdf/pawn-letter', function () use ($pdfPawnTransaction) {
    return view('pdf.pawn-letter', [
        'transaction' => $pdfPawnTransaction,
        'customer' => $pdfPawnTransaction->user,
    ]);
})->name('dev.pdf.pawn-letter');

Route::get('/dev/pdf/receipt', function () use ($pdfPayment, $defaultSettings) {
    return view('pdf.receipt', [
        'payment' => $pdfPayment,
        'transaction' => $pdfPayment->transaction,
        'customer' => $pdfPayment->customer,
        'settings' => $defaultSettings,
    ]);
})->name('dev.pdf.receipt');

Route::get('/dev/pdf/report', function () use ($reportRows, $reportTotals, $reportPeriod) {
    return view('pdf.report', [
        'rows' => $reportRows,
        'totals' => $reportTotals,
        'period' => $reportPeriod,
    ]);
})->name('dev.pdf.report');

Route::get('/dev/components', function () {
    return view('dev.components');
})->name('dev.components');
