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

/*
|--------------------------------------------------------------------------
| Sesi 4 - Rute GET sementara Panel Admin (dummy data)
|--------------------------------------------------------------------------
| Data dummy mengikuti skema PRD bagian 7. Halaman hanya membaca data dan
| belum menyambung ke controller/database. Area kerja tetap frontend.
*/

$adminCustomers = collect([
    (object) [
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
        'deleted_at' => null,
    ],
    (object) [
        'id' => 2,
        'name' => 'Budi Santoso',
        'nik' => '3273011508920003',
        'email' => 'budi@example.test',
        'phone' => '081298765432',
        'address' => 'Jl. Sukajadi No. 21, Bandung',
        'role' => 'customer',
        'is_active' => true,
        'created_at' => $today->copy()->subMonths(8)->toDateTimeString(),
        'updated_at' => $today->copy()->subDays(4)->toDateTimeString(),
        'deleted_at' => null,
    ],
    (object) [
        'id' => 3,
        'name' => 'Citra Lestari',
        'nik' => '3273010203950004',
        'email' => 'citra@example.test',
        'phone' => '082112345678',
        'address' => 'Jl. Buah Batu No. 88, Bandung',
        'role' => 'customer',
        'is_active' => true,
        'created_at' => $today->copy()->subMonths(6)->toDateTimeString(),
        'updated_at' => $today->copy()->subDays(8)->toDateTimeString(),
        'deleted_at' => null,
    ],
    (object) [
        'id' => 4,
        'name' => 'Dedi Pratama',
        'nik' => '3273011110900005',
        'email' => 'dedi@example.test',
        'phone' => '085223344556',
        'address' => 'Jl. Kiaracondong No. 12, Bandung',
        'role' => 'customer',
        'is_active' => true,
        'created_at' => $today->copy()->subMonths(5)->toDateTimeString(),
        'updated_at' => $today->copy()->subDays(2)->toDateTimeString(),
        'deleted_at' => null,
    ],
    (object) [
        'id' => 5,
        'name' => 'Eka Putri',
        'nik' => '3273011807970006',
        'email' => 'eka@example.test',
        'phone' => '081377889900',
        'address' => 'Jl. Dago Atas No. 45, Bandung',
        'role' => 'customer',
        'is_active' => true,
        'created_at' => $today->copy()->subMonths(4)->toDateTimeString(),
        'updated_at' => $today->copy()->subDays(3)->toDateTimeString(),
        'deleted_at' => null,
    ],
    (object) [
        'id' => 6,
        'name' => 'Fajar Nugraha',
        'nik' => '3273012406920007',
        'email' => 'fajar@example.test',
        'phone' => '081911223344',
        'address' => 'Jl. Pasteur No. 7, Bandung',
        'role' => 'customer',
        'is_active' => true,
        'created_at' => $today->copy()->subMonths(7)->toDateTimeString(),
        'updated_at' => $today->copy()->subDays(12)->toDateTimeString(),
        'deleted_at' => null,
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
        'user_id' => $data['user_id'],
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
        'disbursed_at' => $data['disbursed_at'] ?? null,
        'due_date' => $data['due_date'] ?? null,
        'status' => $status,
        'officer_note' => $data['officer_note'] ?? null,
        'rejection_reason' => $data['rejection_reason'] ?? null,
        'verified_by' => $isPending ? null : 2,
        'verified_at' => $isPending ? null : Carbon::parse($data['verified_at'] ?? $created)->toDateTimeString(),
        'created_at' => $created->toDateTimeString(),
        'updated_at' => Carbon::parse($data['updated_at'] ?? $data['verified_at'] ?? $data['created_at'])->toDateTimeString(),
        'category' => $data['category'],
        'user' => $adminCustomerById[$data['user_id']],
        'photos' => collect($data['photos'] ?? []),
        'payments' => collect($data['payments'] ?? []),
    ];
};

$adminTransactions = collect([
    $makeAdminTransaction([
        'id' => 101,
        'code' => 'GDI-'.$today->copy()->format('Ymd').'-0101',
        'user_id' => 1,
        'category' => $emasPerhiasan,
        'item_name' => 'Gelang Emas 22K',
        'item_description' => 'Gelang emas 22 karat model rantai, kondisi mulus, kelengkapan surat pembelian. Barang akan diserahkan ke kantor setelah pengajuan disetujui.',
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
            $makeItemPhoto(1003, 101),
        ],
    ]),
    $makeAdminTransaction([
        'id' => 102,
        'code' => 'GDI-'.$today->copy()->subDay()->format('Ymd').'-0102',
        'user_id' => 2,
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
        'id' => 103,
        'code' => 'GDI-'.$today->copy()->subDays(2)->format('Ymd').'-0103',
        'user_id' => 3,
        'category' => $logamMulia,
        'item_name' => 'Logam Mulia Antam 10 gram',
        'item_description' => 'Emas batangan Antam 10 gram dengan sertifikat dan kemasan lengkap. Kondisi mulus, belum pernah dipakai.',
        'weight_gram' => 10.00,
        'karat' => 24,
        'appraisal_value' => 12000000,
        'loan_amount' => 9000000,
        'tenor_months' => 3,
        'status' => 'pending',
        'created_at' => $today->copy()->subDays(2)->toDateTimeString(),
        'photos' => [$makeItemPhoto(1004, 103)],
    ]),
    $makeAdminTransaction([
        'id' => 104,
        'code' => 'GDI-'.$today->copy()->subDays(3)->format('Ymd').'-0104',
        'user_id' => 4,
        'category' => $kendaraan,
        'item_name' => 'Motor Honda Vario 160',
        'item_description' => 'Honda Vario 160 tahun 2023, kondisi terawat, STNK dan BPKB lengkap. Pajak hidup.',
        'market_value' => 18000000,
        'appraisal_value' => 12600000,
        'loan_amount' => 7500000,
        'tenor_months' => 4,
        'status' => 'pending',
        'created_at' => $today->copy()->subDays(3)->toDateTimeString(),
    ]),
    $makeAdminTransaction([
        'id' => 105,
        'code' => 'GDI-'.$today->copy()->subDays(4)->format('Ymd').'-0105',
        'user_id' => 5,
        'category' => $elektronik,
        'item_name' => 'Jam Tangan Seiko 5',
        'item_description' => 'Jam tangan Seiko 5 Sports automatic, kondisi 90%, box dan kartu garansi tersedia.',
        'market_value' => 2800000,
        'appraisal_value' => 1960000,
        'loan_amount' => 1200000,
        'tenor_months' => 2,
        'status' => 'pending',
        'created_at' => $today->copy()->subDays(4)->toDateTimeString(),
    ]),
    $makeAdminTransaction([
        'id' => 106,
        'code' => 'GDI-'.$today->copy()->subDays(20)->format('Ymd').'-0106',
        'user_id' => 6,
        'category' => $emasPerhiasan,
        'item_name' => 'Kalung Emas 22K',
        'item_description' => 'Kalung emas 22 karat model rantai singapur, kondisi baik tanpa kerusakan.',
        'weight_gram' => 8.00,
        'karat' => 22,
        'appraisal_value' => 8800000,
        'loan_amount' => 7000000,
        'tenor_months' => 3,
        'status' => 'active',
        'created_at' => $today->copy()->subDays(20)->toDateTimeString(),
        'disbursed_at' => $today->copy()->subDays(19)->toDateString(),
        'due_date' => $today->copy()->addDays(71)->toDateString(),
        'verified_at' => $today->copy()->subDays(19)->toDateTimeString(),
        'officer_note' => 'Barang sudah diverifikasi fisik dan disimpan di kantor.',
        'photos' => [$makeItemPhoto(1005, 106)],
        'payments' => [
            $makePayment(101, 106, 'PAY-'.$today->copy()->subDays(10)->format('Ymd').'-0101', $today->copy()->subDays(10)->toDateString(), 1500000, 'cash', 'Angsuran pertama.'),
        ],
    ]),
    $makeAdminTransaction([
        'id' => 107,
        'code' => 'GDI-'.$today->copy()->subDays(55)->format('Ymd').'-0107',
        'user_id' => 1,
        'category' => $logamMulia,
        'item_name' => 'Logam Mulia Antam 10 gram',
        'item_description' => 'Emas batangan Antam 10 gram bersertifikat, disimpan dalam safe deposit box.',
        'weight_gram' => 10.00,
        'karat' => 24,
        'appraisal_value' => 12000000,
        'loan_amount' => 8000000,
        'tenor_months' => 2,
        'status' => 'active',
        'created_at' => $today->copy()->subDays(55)->toDateTimeString(),
        'disbursed_at' => $today->copy()->subDays(54)->toDateString(),
        'due_date' => $today->copy()->addDays(6)->toDateString(),
        'verified_at' => $today->copy()->subDays(54)->toDateTimeString(),
        'officer_note' => 'Pengajuan disetujui dengan taksiran final sesuai harga emas hari ini.',
        'payments' => [
            $makePayment(102, 107, 'PAY-'.$today->copy()->subDays(30)->format('Ymd').'-0102', $today->copy()->subDays(30)->toDateString(), 2000000, 'transfer', 'Angsuran pertama.'),
            $makePayment(103, 107, 'PAY-'.$today->copy()->subDays(5)->format('Ymd').'-0103', $today->copy()->subDays(5)->toDateString(), 500000, 'cash', 'Angsuran kedua.'),
        ],
    ]),
    $makeAdminTransaction([
        'id' => 108,
        'code' => 'GDI-'.$today->copy()->subDays(70)->format('Ymd').'-0108',
        'user_id' => 2,
        'category' => $elektronik,
        'item_name' => 'Kamera Canon EOS 700D',
        'item_description' => 'Kamera DSLR Canon EOS 700D dengan lensa kit 18-55mm, kondisi baik, shutter count rendah.',
        'market_value' => 5000000,
        'appraisal_value' => 3500000,
        'loan_amount' => 2000000,
        'tenor_months' => 5,
        'status' => 'active',
        'created_at' => $today->copy()->subDays(70)->toDateTimeString(),
        'disbursed_at' => $today->copy()->subDays(69)->toDateString(),
        'due_date' => $today->copy()->addDays(81)->toDateString(),
        'verified_at' => $today->copy()->subDays(69)->toDateTimeString(),
        'payments' => [
            $makePayment(104, 108, 'PAY-'.$today->copy()->subDays(20)->format('Ymd').'-0104', $today->copy()->subDays(20)->toDateString(), 500000, 'cash', 'Angsuran pertama.'),
        ],
    ]),
    $makeAdminTransaction([
        'id' => 109,
        'code' => 'GDI-'.$today->copy()->subDays(71)->format('Ymd').'-0109',
        'user_id' => 3,
        'category' => $kendaraan,
        'item_name' => 'Motor Yamaha NMAX 155',
        'item_description' => 'Yamaha NMAX 155 tahun 2022, kondisi mesin normal, kelengkapan surat lengkap.',
        'market_value' => 20000000,
        'appraisal_value' => 14000000,
        'loan_amount' => 9000000,
        'tenor_months' => 2,
        'status' => 'overdue',
        'created_at' => $today->copy()->subDays(71)->toDateTimeString(),
        'disbursed_at' => $today->copy()->subDays(70)->toDateString(),
        'due_date' => $today->copy()->subDays(10)->toDateString(),
        'verified_at' => $today->copy()->subDays(70)->toDateTimeString(),
        'officer_note' => 'Nasabah sudah dihubungi terkait jatuh tempo.',
        'payments' => [
            $makePayment(105, 109, 'PAY-'.$today->copy()->subDays(15)->format('Ymd').'-0105', $today->copy()->subDays(15)->toDateString(), 1000000, 'transfer', 'Pembayaran sebagian.', 25000),
        ],
    ]),
    $makeAdminTransaction([
        'id' => 110,
        'code' => 'GDI-'.$today->copy()->subDays(110)->format('Ymd').'-0110',
        'user_id' => 4,
        'category' => $emasPerhiasan,
        'item_name' => 'Cincin Emas 24K',
        'item_description' => 'Cincin emas 24 karat seberat 10 gram, kondisi baik, sudah dilunasi.',
        'weight_gram' => 10.00,
        'karat' => 24,
        'appraisal_value' => 11000000,
        'loan_amount' => 8000000,
        'tenor_months' => 3,
        'status' => 'completed',
        'created_at' => $today->copy()->subDays(110)->toDateTimeString(),
        'disbursed_at' => $today->copy()->subDays(109)->toDateString(),
        'due_date' => $today->copy()->subDays(19)->toDateString(),
        'verified_at' => $today->copy()->subDays(109)->toDateTimeString(),
        'officer_note' => 'Pinjaman sudah dilunasi, barang telah diambil nasabah.',
        'payments' => [
            $makePayment(106, 110, 'PAY-'.$today->copy()->subDays(20)->format('Ymd').'-0106', $today->copy()->subDays(20)->toDateString(), 8288000, 'transfer', 'Pelunasan penuh.'),
        ],
    ]),
    $makeAdminTransaction([
        'id' => 111,
        'code' => 'GDI-'.$today->copy()->subDays(50)->format('Ymd').'-0111',
        'user_id' => 5,
        'category' => $elektronik,
        'item_name' => 'Laptop Asus Vivobook',
        'item_description' => 'Laptop Asus Vivobook 14, RAM 8 GB, SSD 256 GB. Kondisi baik.',
        'market_value' => 4000000,
        'appraisal_value' => 2800000,
        'loan_amount' => 2500000,
        'tenor_months' => 2,
        'status' => 'rejected',
        'created_at' => $today->copy()->subDays(50)->toDateTimeString(),
        'verified_at' => $today->copy()->subDays(49)->toDateTimeString(),
        'rejection_reason' => 'Nilai taksiran di bawah nominal pinjaman yang diminta. Silakan ajukan nominal maksimal Rp 1.960.000.',
    ]),
    $makeAdminTransaction([
        'id' => 112,
        'code' => 'GDI-'.$today->copy()->subDays(150)->format('Ymd').'-0112',
        'user_id' => 6,
        'category' => $logamMulia,
        'item_name' => 'Logam Mulia Antam 5 gram',
        'item_description' => 'Emas batangan Antam 5 gram dengan sertifikat, sudah dilunasi.',
        'weight_gram' => 5.00,
        'karat' => 24,
        'appraisal_value' => 6000000,
        'loan_amount' => 5000000,
        'tenor_months' => 6,
        'status' => 'completed',
        'created_at' => $today->copy()->subDays(150)->toDateTimeString(),
        'disbursed_at' => $today->copy()->subDays(149)->toDateString(),
        'due_date' => $today->copy()->subDays(31)->toDateString(),
        'verified_at' => $today->copy()->subDays(149)->toDateTimeString(),
        'officer_note' => 'Pelunasan diterima, barang sudah diambil.',
        'payments' => [
            $makePayment(107, 112, 'PAY-'.$today->copy()->subDays(32)->format('Ymd').'-0107', $today->copy()->subDays(32)->toDateString(), 5360000, 'transfer', 'Pelunasan penuh.'),
        ],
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

$pendingCount = $adminTransactions->where('status', 'pending')->count();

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

Route::get('/admin/login', function () {
    return view('admin.auth.login');
})->name('admin.login');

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
        ->whereIn('status', ['active', 'overdue', 'completed'])
        ->sum(fn ($transaction) => $transaction->interest_amount + $transaction->admin_fee)
        + $adminPayments->sum('late_fee');

    $recentPending = $adminTransactions
        ->where('status', 'pending')
        ->sortByDesc('created_at')
        ->take(5)
        ->values();

    return view('admin.dashboard', [
        'totalCustomers' => $adminCustomers->count(),
        'totalTransactions' => $adminTransactions->count(),
        'totalRevenue' => $totalRevenue,
        'chartLabels' => $chartLabels,
        'chartCounts' => $chartCounts,
        'recentPending' => $recentPending,
        'active' => 'dashboard',
        'pendingCount' => $pendingCount,
    ]);
})->name('admin.dashboard');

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

/*
|--------------------------------------------------------------------------
| Sesi 5 - Rute GET sementara Admin Lanjutan, Template PDF & Navigasi
|--------------------------------------------------------------------------
| Data dummy mengikuti skema PRD bagian 7. Halaman hanya membaca data dan
| belum menyambung ke controller/database. Area kerja tetap frontend.
*/

$adminOfficers = collect([
    (object) [
        'id' => 2,
        'name' => 'Petugas Gadai',
        'nik' => null,
        'email' => 'petugas@gadai-in.id',
        'phone' => '081200001111',
        'address' => 'Kantor Pusat, Jl. Asia Afrika No. 1, Bandung',
        'role' => 'officer',
        'is_active' => true,
        'created_at' => $today->copy()->subMonths(11)->toDateTimeString(),
        'updated_at' => $today->copy()->subDays(3)->toDateTimeString(),
    ],
    (object) [
        'id' => 3,
        'name' => 'Rina Wulandari',
        'nik' => '3273010101900008',
        'email' => 'rina@gadai-in.id',
        'phone' => '081377665544',
        'address' => 'Kantor Cabang Dago, Bandung',
        'role' => 'officer',
        'is_active' => true,
        'created_at' => $today->copy()->subMonths(7)->toDateTimeString(),
        'updated_at' => $today->copy()->subDays(9)->toDateTimeString(),
    ],
    (object) [
        'id' => 4,
        'name' => 'Hendra Kusuma',
        'nik' => '3273010505880009',
        'email' => 'hendra@gadai-in.id',
        'phone' => '082199887766',
        'address' => 'Kantor Cabang Buah Batu, Bandung',
        'role' => 'officer',
        'is_active' => false,
        'created_at' => $today->copy()->subMonths(9)->toDateTimeString(),
        'updated_at' => $today->copy()->subMonths(2)->toDateTimeString(),
    ],
    (object) [
        'id' => 5,
        'name' => 'Sari Dewi',
        'nik' => '3273010203950010',
        'email' => 'sari@gadai-in.id',
        'phone' => '085211223344',
        'address' => 'Kantor Pusat, Jl. Asia Afrika No. 1, Bandung',
        'role' => 'admin',
        'is_active' => true,
        'created_at' => $today->copy()->subMonths(10)->toDateTimeString(),
        'updated_at' => $today->copy()->subDays(5)->toDateTimeString(),
    ],
]);

$adminSettings = (object) [
    'gold_price_per_gram' => 1200000,
    'interest_rate_monthly' => 1.20,
    'admin_fee' => 50000,
    'late_fee_daily' => 0.100,
];

$reportRows = $adminTransactions
    ->whereIn('status', ['active', 'overdue', 'completed', 'rejected'])
    ->sortByDesc('created_at')
    ->values()
    ->map(function ($transaction) {
        return (object) [
            'date' => $transaction->created_at,
            'code' => $transaction->code,
            'customer' => $transaction->user->name,
            'item' => $transaction->item_name,
            'loan_amount' => $transaction->loan_amount,
            'interest_amount' => $transaction->interest_amount,
            'late_fee' => $transaction->late_fee_running,
            'paid' => $transaction->paid_total,
            'status' => $transaction->status,
        ];
    });

$reportTotals = (object) [
    'loan_amount' => $reportRows->sum('loan_amount'),
    'interest_amount' => $reportRows->sum('interest_amount'),
    'late_fee' => $reportRows->sum('late_fee'),
    'paid' => $reportRows->sum('paid'),
];
$reportPeriod = (object) [
    'from' => $today->copy()->subDays(30)->toDateString(),
    'to' => $today->copy()->toDateString(),
    'printed_at' => now()->toDateTimeString(),
];

$pdfPayment = $adminPayments->first();

Route::get('/admin/pelanggan', function () use ($adminCustomers, $pendingCount) {
    return view('admin.customers.index', [
        'customers' => $adminCustomers,
        'active' => 'customers',
        'pendingCount' => $pendingCount,
    ]);
})->name('admin.customers.index');

Route::get('/admin/laporan', function () use ($reportRows, $reportTotals, $reportPeriod, $pendingCount) {
    return view('admin.reports.index', [
        'rows' => $reportRows,
        'totals' => $reportTotals,
        'period' => $reportPeriod,
        'active' => 'reports',
        'pendingCount' => $pendingCount,
    ]);
})->name('admin.reports.index');

Route::get('/admin/pengaturan', function () use ($adminSettings, $categories, $pendingCount) {
    return view('admin.settings.index', [
        'settings' => $adminSettings,
        'categories' => $categories,
        'active' => 'settings',
        'pendingCount' => $pendingCount,
    ]);
})->name('admin.settings.index');

Route::get('/admin/petugas', function () use ($adminOfficers, $pendingCount) {
    return view('admin.officers.index', [
        'officers' => $adminOfficers,
        'active' => 'officers',
        'pendingCount' => $pendingCount,
    ]);
})->name('admin.officers.index');

Route::get('/dev/pdf/report', function () use ($reportRows, $reportTotals, $reportPeriod) {
    return view('pdf.report', [
        'rows' => $reportRows,
        'totals' => $reportTotals,
        'period' => $reportPeriod,
    ]);
})->name('dev.pdf.report');

Route::get('/dev/pdf/receipt', function () use ($pdfPayment, $adminSettings) {
    return view('pdf.receipt', [
        'payment' => $pdfPayment,
        'transaction' => $pdfPayment->transaction,
        'customer' => $pdfPayment->customer,
        'settings' => $adminSettings,
    ]);
})->name('dev.pdf.receipt');

Route::get('/dev/components', function () {
    return view('dev.components');
})->name('dev.components');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
