<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sesi 3 - Rute GET sementara Portal Nasabah (dummy data)
|--------------------------------------------------------------------------
| Semua data di bawah mengikuti skema PRD bagian 7 agar mudah disambungkan
| ke controller dan database pada sesi backend. Tidak ada penulisan data.
*/

Route::view('/', 'public.home')->name('home');
Route::view('/simulasi', 'public.simulation')->name('simulation');
Route::view('/login', 'auth.login')->name('login.form');
Route::view('/register', 'auth.register')->name('register.form');

$today = now()->startOfDay();

$user = (object) [
    'id' => 1,
    'name' => 'Ana Nasabah',
    'nik' => '3273012501010002',
    'email' => 'ana@example.test',
    'phone' => '081234567890',
    'address' => 'Jl. Cihampelas, Kecamatan Coblong, Bandung',
    'role' => 'customer',
    'is_active' => true,
    'created_at' => $today->copy()->subMonths(10)->toDateTimeString(),
    'updated_at' => $today->copy()->subDay()->toDateTimeString(),
];

$emasPerhiasan = (object) [
    'id' => 1,
    'name' => 'Emas Perhiasan',
    'type' => 'gold',
    'ltv_percent' => 90,
    'is_active' => true,
];

$logamMulia = (object) [
    'id' => 2,
    'name' => 'Logam Mulia',
    'type' => 'gold',
    'ltv_percent' => 92,
    'is_active' => true,
];

$elektronik = (object) [
    'id' => 3,
    'name' => 'Elektronik',
    'type' => 'general',
    'ltv_percent' => 70,
    'is_active' => true,
];

$kendaraan = (object) [
    'id' => 4,
    'name' => 'Kendaraan',
    'type' => 'general',
    'ltv_percent' => 75,
    'is_active' => true,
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
        'recorded_by' => 2,
        'created_at' => $paidAt.' 10:00:00',
    ];
};

$photoPath = 'images/items/logam-mulia-10g.jpg';

$transactions = collect([
    (object) [
        'id' => 1,
        'code' => 'GDI-'.$today->copy()->subDays(86)->format('Ymd').'-0001',
        'user_id' => 1,
        'item_category_id' => 2,
        'item_name' => 'Logam Mulia Antam 10 gram',
        'item_description' => 'Emas batangan Antam 10 gram dengan sertifikat dan kemasan masih lengkap. Kondisi mulus, belum pernah dipakai, disimpan dalam safe deposit box.',
        'weight_gram' => 10.00,
        'karat' => 24,
        'market_value' => null,
        'appraisal_value' => 12000000,
        'loan_amount' => 10000000,
        'tenor_months' => 3,
        'interest_rate' => 1.20,
        'interest_amount' => 360000,
        'admin_fee' => 50000,
        'late_fee_daily' => 0.100,
        'total_due' => 10360000,
        'disbursed_at' => $today->copy()->subDays(85)->toDateString(),
        'due_date' => $today->copy()->addDays(5)->toDateString(),
        'status' => 'active',
        'officer_note' => 'Barang diterima di kantor pusat dan sudah diverifikasi fisiknya oleh petugas.',
        'rejection_reason' => null,
        'verified_by' => 2,
        'verified_at' => $today->copy()->subDays(85)->toDateTimeString(),
        'created_at' => $today->copy()->subDays(86)->toDateTimeString(),
        'updated_at' => $today->copy()->subDays(30)->toDateTimeString(),
        'category' => $logamMulia,
        'photos' => collect([
            (object) ['id' => 1, 'transaction_id' => 1, 'path' => $photoPath],
            (object) ['id' => 2, 'transaction_id' => 1, 'path' => $photoPath],
            (object) ['id' => 3, 'transaction_id' => 1, 'path' => $photoPath],
        ]),
        'payments' => collect([
            $makePayment(1, 1, 'PAY-'.$today->copy()->subDays(25)->format('Ymd').'-0001', $today->copy()->subDays(25)->toDateString(), 1500000, 'transfer', 'Angsuran pertama.'),
            $makePayment(2, 1, 'PAY-'.$today->copy()->subDays(10)->format('Ymd').'-0002', $today->copy()->subDays(10)->toDateString(), 500000, 'cash', 'Angsuran kedua.'),
        ]),
    ],
    (object) [
        'id' => 2,
        'code' => 'GDI-'.$today->copy()->subDays(58)->format('Ymd').'-0002',
        'user_id' => 1,
        'item_category_id' => 1,
        'item_name' => 'Kalung Emas 22K',
        'item_description' => 'Kalung emas 22 karat model rantai singapur, kondisi baik, tanpa kerusakan. Surat pembelian tersedia.',
        'weight_gram' => 5.50,
        'karat' => 22,
        'market_value' => null,
        'appraisal_value' => 6050000,
        'loan_amount' => 5000000,
        'tenor_months' => 3,
        'interest_rate' => 1.20,
        'interest_amount' => 180000,
        'admin_fee' => 50000,
        'late_fee_daily' => 0.100,
        'total_due' => 5180000,
        'disbursed_at' => $today->copy()->subDays(56)->toDateString(),
        'due_date' => $today->copy()->addDays(34)->toDateString(),
        'status' => 'active',
        'officer_note' => null,
        'rejection_reason' => null,
        'verified_by' => 2,
        'verified_at' => $today->copy()->subDays(56)->toDateTimeString(),
        'created_at' => $today->copy()->subDays(58)->toDateTimeString(),
        'updated_at' => $today->copy()->subDays(56)->toDateTimeString(),
        'category' => $emasPerhiasan,
        'photos' => collect([]),
        'payments' => collect([]),
    ],
    (object) [
        'id' => 3,
        'code' => 'GDI-'.$today->copy()->subDays(121)->format('Ymd').'-0003',
        'user_id' => 1,
        'item_category_id' => 3,
        'item_name' => 'Laptop Lenovo ThinkPad T14',
        'item_description' => 'Laptop Lenovo ThinkPad T14 Gen 3, RAM 16 GB, SSD 512 GB. Kondisi normal, charger dan tas original tersedia.',
        'weight_gram' => null,
        'karat' => null,
        'market_value' => 6500000,
        'appraisal_value' => 4550000,
        'loan_amount' => 3000000,
        'tenor_months' => 2,
        'interest_rate' => 1.20,
        'interest_amount' => 72000,
        'admin_fee' => 50000,
        'late_fee_daily' => 0.100,
        'total_due' => 3072000,
        'disbursed_at' => $today->copy()->subDays(120)->toDateString(),
        'due_date' => $today->copy()->subDays(45)->toDateString(),
        'status' => 'completed',
        'officer_note' => 'Pinjaman sudah dilunasi, barang telah diambil nasabah.',
        'rejection_reason' => null,
        'verified_by' => 2,
        'verified_at' => $today->copy()->subDays(120)->toDateTimeString(),
        'created_at' => $today->copy()->subDays(121)->toDateTimeString(),
        'updated_at' => $today->copy()->subDays(38)->toDateTimeString(),
        'category' => $elektronik,
        'photos' => collect([]),
        'payments' => collect([
            $makePayment(3, 3, 'PAY-'.$today->copy()->subDays(38)->format('Ymd').'-0003', $today->copy()->subDays(38)->toDateString(), 3072000, 'transfer', 'Pelunasan penuh.'),
        ]),
    ],
    (object) [
        'id' => 4,
        'code' => 'GDI-'.$today->copy()->subDay()->format('Ymd').'-0004',
        'user_id' => 1,
        'item_category_id' => 3,
        'item_name' => 'Jam Tangan Seiko 5',
        'item_description' => 'Jam tangan Seiko 5 Sports automatic, kondisi 90%, kelengkapan box dan kartu garansi.',
        'weight_gram' => null,
        'karat' => null,
        'market_value' => 2800000,
        'appraisal_value' => 1960000,
        'loan_amount' => 1500000,
        'tenor_months' => 2,
        'interest_rate' => 1.20,
        'interest_amount' => 36000,
        'admin_fee' => 50000,
        'late_fee_daily' => 0.100,
        'total_due' => 1536000,
        'disbursed_at' => null,
        'due_date' => null,
        'status' => 'pending',
        'officer_note' => null,
        'rejection_reason' => null,
        'verified_by' => null,
        'verified_at' => null,
        'created_at' => $today->copy()->subDay()->toDateTimeString(),
        'updated_at' => $today->copy()->subDay()->toDateTimeString(),
        'category' => $elektronik,
        'photos' => collect([]),
        'payments' => collect([]),
    ],
    (object) [
        'id' => 5,
        'code' => 'GDI-'.$today->copy()->subDays(11)->format('Ymd').'-0005',
        'user_id' => 1,
        'item_category_id' => 3,
        'item_name' => 'Kamera Canon EOS 700D',
        'item_description' => 'Kamera DSLR Canon EOS 700D dengan lensa kit 18-55mm. Kondisi baik, shutter count rendah.',
        'weight_gram' => null,
        'karat' => null,
        'market_value' => 3200000,
        'appraisal_value' => 2240000,
        'loan_amount' => 1800000,
        'tenor_months' => 3,
        'interest_rate' => 1.20,
        'interest_amount' => 64800,
        'admin_fee' => 50000,
        'late_fee_daily' => 0.100,
        'total_due' => 1864800,
        'disbursed_at' => null,
        'due_date' => null,
        'status' => 'rejected',
        'officer_note' => null,
        'rejection_reason' => 'Nilai taksiran di bawah nominal pinjaman yang diminta. Silakan ajukan nominal maksimal Rp 1.568.000.',
        'verified_by' => 2,
        'verified_at' => $today->copy()->subDays(10)->toDateTimeString(),
        'created_at' => $today->copy()->subDays(11)->toDateTimeString(),
        'updated_at' => $today->copy()->subDays(10)->toDateTimeString(),
        'category' => $elektronik,
        'photos' => collect([]),
        'payments' => collect([]),
    ],
]);

Route::get('/dashboard', function () use ($user, $transactions) {
    $activeTransactions = $transactions->whereIn('status', ['active', 'overdue']);
    $nearestDue = $activeTransactions
        ->filter(fn ($transaction) => $transaction->due_date !== null)
        ->sortBy('due_date')
        ->first();

    $daysToDue = $nearestDue
        ? (int) now()->startOfDay()->diffInDays(Carbon::parse($nearestDue->due_date)->startOfDay(), false)
        : null;

    $totalRemaining = $activeTransactions->sum(
        fn ($transaction) => max($transaction->total_due - $transaction->payments->sum('amount'), 0)
    );

    return view('customer.dashboard', [
        'user' => $user,
        'transactions' => $transactions->sortByDesc('created_at')->values(),
        'activeCount' => $activeTransactions->count(),
        'totalRemaining' => $totalRemaining,
        'nearestDue' => $nearestDue,
        'daysToDue' => $daysToDue,
        'active' => 'dashboard',
    ]);
})->name('dashboard');

Route::get('/pengajuan/baru', function () use ($categories, $transactions) {
    return view('customer.applications.create', [
        'categories' => $categories,
        'exampleTransactionCode' => $transactions->first()->code,
        'active' => 'new',
    ]);
})->name('customer.applications.create');

Route::get('/transaksi', function () {
    return redirect('/dashboard#transaksi');
})->name('customer.transactions.index');

Route::get('/transaksi/{code}', function (string $code) use ($transactions) {
    $transaction = $transactions->firstWhere('code', $code);

    abort_unless($transaction, 404);

    $paidTotal = $transaction->payments->sum('amount');

    return view('customer.transactions.show', [
        'transaction' => $transaction,
        'paidTotal' => $paidTotal,
        'remaining' => max($transaction->total_due - $paidTotal, 0),
        'active' => 'transactions',
    ]);
})->name('customer.transactions.show');

Route::get('/profil', function () use ($user) {
    return view('customer.profile', [
        'user' => $user,
        'active' => 'profile',
    ]);
})->name('customer.profile');

Route::get('/dev/components', function () {
    return view('dev.components');
})->name('dev.components');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
