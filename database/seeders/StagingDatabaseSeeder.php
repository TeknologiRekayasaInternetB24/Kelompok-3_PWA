<?php

namespace Database\Seeders;

use App\Support\PublicCatalogCache;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StagingDatabaseSeeder extends Seeder
{
    private const SOURCE_TABLES = ['users', 'categories', 'products', 'tags'];

    public function run(): void
    {
        $this->assertSeparateDatabases();

        $source = DB::connection('staging_source');
        $target = DB::connection();

        foreach (self::SOURCE_TABLES as $table) {
            if (!$source->getSchemaBuilder()->hasTable($table)) {
                throw new RuntimeException("Tabel sumber '{$table}' tidak ditemukan. Periksa STAGING_SOURCE_DB_*.");
            }
            if (!$target->getSchemaBuilder()->hasTable($table)) {
                throw new RuntimeException("Tabel target '{$table}' belum tersedia. Jalankan migrasi pada database staging terlebih dahulu.");
            }
        }

        // Preserve IDs so product/category/user relationships remain identical to the source.
        foreach (self::SOURCE_TABLES as $table) {
            $this->copyTable($table, $source, $target);
        }
        $this->synchronizePostgresSequences($target);

        $products = $target->table('products')->get();
        if ($products->isEmpty()) {
            throw new RuntimeException('Katalog sumber tidak memiliki produk untuk dipakai sebagai item pesanan staging.');
        }

        $this->seedOperationalData($target, $products);
        PublicCatalogCache::forgetCatalog();
        PublicCatalogCache::forgetAnnouncements();
    }

    private function assertSeparateDatabases(): void
    {
        $source = config('database.connections.staging_source');
        $target = config('database.connections.'.config('database.default'));

        if (($source['driver'] ?? null) !== ($target['driver'] ?? null)) {
            return;
        }

        if (($target['driver'] ?? null) === 'sqlite') {
            $sourcePath = $this->normalizedPath($source['database'] ?? '');
            $targetPath = $this->normalizedPath($target['database'] ?? '');
            if ($sourcePath === $targetPath) {
                throw new RuntimeException('Database sumber dan target sama. Atur DB_DATABASE ke database staging yang terpisah sebelum menjalankan seeder.');
            }

            return;
        }

        $sameServer = strtolower((string) ($source['host'] ?? '')) === strtolower((string) ($target['host'] ?? ''))
            && (string) ($source['port'] ?? '') === (string) ($target['port'] ?? '');
        $sameDatabase = (string) ($source['database'] ?? '') === (string) ($target['database'] ?? '');

        if ($sameServer && $sameDatabase) {
            throw new RuntimeException('Database PostgreSQL sumber dan target sama. Arahkan DB_DATABASE ke database staging yang terpisah.');
        }
    }

    private function normalizedPath(string $path): string
    {
        $absolute = str_starts_with($path, '/') || preg_match('/^[A-Za-z]:[\\\\\/]/', $path)
            ? $path
            : base_path($path);

        return strtolower(str_replace('\\', '/', rtrim($absolute, '\\/')));
    }

    private function copyTable(string $table, $source, $target): void
    {
        $sourceColumns = $source->getSchemaBuilder()->getColumnListing($table);
        $targetColumns = $target->getSchemaBuilder()->getColumnListing($table);
        $columns = array_values(array_intersect($sourceColumns, $targetColumns));

        $source->table($table)->orderBy('id')->chunk(200, function ($rows) use ($target, $table, $columns) {
            foreach ($rows as $row) {
                $values = array_intersect_key((array) $row, array_flip($columns));
                $target->table($table)->updateOrInsert(['id' => $values['id']], $values);
            }
        });
    }

    private function synchronizePostgresSequences($target): void
    {
        if ($target->getDriverName() !== 'pgsql') {
            return;
        }

        foreach (self::SOURCE_TABLES as $table) {
            if (!in_array('id', $target->getSchemaBuilder()->getColumnListing($table), true)) {
                continue;
            }

            $target->statement(
                "SELECT setval(pg_get_serial_sequence(?, 'id'), GREATEST(COALESCE((SELECT MAX(id) FROM \"{$table}\"), 1), 1), EXISTS (SELECT 1 FROM \"{$table}\"))",
                [$table]
            );
        }
    }

    private function seedOperationalData($db, $products): void
    {
        $this->removePreviousSampleData($db);
        $this->seedMaterialOptions($db);
        $this->seedMaterials($db);
        $this->seedPromos($db, $products);
        $this->seedOrdersAndCash($db, $products);
        $this->seedAnnouncements($db);
    }

    private function removePreviousSampleData($db): void
    {
        $oldOrders = $db->table('orders')->where('order_number', 'like', 'STG-%')->pluck('id');
        if ($oldOrders->isNotEmpty()) {
            $db->table('cash_transactions')->whereIn('order_id', $oldOrders)->delete();
            $db->table('order_items')->whereIn('order_id', $oldOrders)->delete();
            $db->table('orders')->whereIn('id', $oldOrders)->delete();
        }

        $db->table('cash_transactions')->where('reference_number', 'like', 'STG-%')->delete();
        $db->table('promos')->where('code', 'like', 'STG-%')->delete();
        $db->table('stock_movements')->where('notes', 'like', 'STG movement %')->delete();
        $db->table('materials')->where('name', 'like', '%(simulasi)%')->delete();
        $db->table('announcements')->where('title', 'like', '%Staging%')->delete();
        $db->table('announcements')->whereIn('title', ['Pesanan Sedang Diproses', 'Promo Minggu Ini'])->delete();
    }

    private function seedMaterialOptions($db): void
    {
        foreach (['Pita & Kain', 'Kertas Cellophane', 'Bunga Artificial', 'Aksesoris & Kerangka', 'Snack & Cokelat'] as $name) {
            $db->table('material_categories')->updateOrInsert(['name' => $name], ['updated_at' => now(), 'created_at' => now()]);
        }

        foreach (['Roll', 'Lembar', 'Tangkai', 'Pcs', 'Dus'] as $name) {
            $db->table('material_units')->updateOrInsert(['name' => $name], ['updated_at' => now(), 'created_at' => now()]);
        }
    }

    private function seedMaterials($db): void
    {
        $materials = [
            ['name' => 'Pita Satin Merah', 'category' => 'Pita & Kain', 'unit' => 'Roll', 'stock' => 2, 'minimum' => 5, 'cost' => 18000],
            ['name' => 'Kertas Wrapping Ivory', 'category' => 'Kertas Cellophane', 'unit' => 'Lembar', 'stock' => 24, 'minimum' => 10, 'cost' => 2500],
            ['name' => 'Mawar Artificial Pink', 'category' => 'Bunga Artificial', 'unit' => 'Tangkai', 'stock' => 38, 'minimum' => 12, 'cost' => 7000],
            ['name' => 'Kupu-Kupu Dekorasi', 'category' => 'Aksesoris & Kerangka', 'unit' => 'Pcs', 'stock' => 3, 'minimum' => 8, 'cost' => 4000],
            ['name' => 'Cokelat Assorted', 'category' => 'Snack & Cokelat', 'unit' => 'Dus', 'stock' => 9, 'minimum' => 3, 'cost' => 65000],
        ];

        foreach ($materials as $index => $item) {
            $now = now();
            $db->table('materials')->updateOrInsert(
                ['name' => $item['name']],
                [
                    'category' => $item['category'],
                    'unit' => $item['unit'],
                    'current_stock' => $item['stock'],
                    'minimum_stock' => $item['minimum'],
                    'cost_per_unit' => $item['cost'],
                    'supplier' => 'Pemasok Bahan Pati',
                    'notes' => 'Persediaan bahan untuk kebutuhan buket.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $materialId = $db->table('materials')->where('name', $item['name'])->value('id');
            $note = 'Pencatatan stok awal bahan '.$item['name'];
            $db->table('stock_movements')->updateOrInsert(
                ['material_id' => $materialId, 'notes' => $note],
                ['type' => $index % 2 === 0 ? 'in' : 'out', 'quantity' => $index + 1, 'created_by' => 'Seeder staging', 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }

    private function seedPromos($db, $products): void
    {
        $product = $products->first();
        $categoryId = $db->table('categories')->orderBy('id')->value('id');
        $today = now()->toDateString();

        $promos = [
            ['code' => 'HEMAT10', 'title' => 'Diskon Hemat 10%', 'type' => 'percent', 'amount' => 10, 'category_id' => null, 'product_id' => $product->id],
            ['code' => 'AKHIRPEKAN', 'title' => 'Promo Akhir Pekan', 'type' => 'fixed', 'amount' => 15000, 'category_id' => $categoryId, 'product_id' => null],
            ['code' => 'FLASH20', 'title' => 'Flash Sale 20%', 'type' => 'percent', 'amount' => 20, 'category_id' => null, 'product_id' => null],
        ];

        foreach ($promos as $promo) {
            $now = now();
            $db->table('promos')->updateOrInsert(
                ['code' => $promo['code']],
                array_merge($promo, [
                    'duration_days' => 7,
                    'min_purchase' => 50000,
                    'start_date' => $today,
                    'end_date' => now()->addDays(14)->toDateString(),
                    'quota' => 50,
                    'used_count' => 4,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }

    private function seedOrdersAndCash($db, $products): void
    {
        $names = ['Aulia Rahma', 'Bagas Pratama', 'Citra Lestari', 'Dimas Saputra', 'Nabila Putri', 'Raka Firmansyah', 'Salsabila Zahra', 'Fajar Nugroho', 'Intan Permata', 'Rizky Ramadhan', 'Putri Maharani', 'Aditya Wibowo', 'Luthfi Hakim', 'Dewi Anggraini', 'Rendi Kurniawan', 'Nadia Safitri', 'Arif Hidayat', 'Tiara Aprilia', 'Bima Setiawan', 'Zahra Amelia', 'Farhan Maulana', 'Annisa Fitri', 'Yoga Prasetyo', 'Rina Oktaviani'];
        $statuses = ['menunggu_pembayaran', 'diproses', 'siap_diambil', 'selesai', 'dibatalkan'];
        $paymentStatuses = ['belum_lunas', 'dp', 'lunas'];
        $methods = ['pickup', 'delivery'];
        $products = $products->values();
        $floristId = $db->table('users')->whereIn('role', ['karyawan', 'employee', 'florist'])->value('id');

        for ($i = 1; $i <= 24; $i++) {
            $chosen = $products->slice(($i - 1) % $products->count(), min(2, $products->count()))->values();
            if ($chosen->isEmpty()) {
                $chosen = $products->take(1);
            }

            $itemRows = [];
            $total = 0;
            foreach ($chosen as $j => $product) {
                $quantity = 1 + (($i + $j) % 2);
                $price = (int) $product->price;
                $subtotal = $price * $quantity;
                $itemRows[] = ['product' => $product, 'quantity' => $quantity, 'price' => $price, 'subtotal' => $subtotal];
                $total += $subtotal;
            }

            $status = $statuses[($i - 1) % count($statuses)];
            $paymentStatus = $paymentStatuses[($i - 1) % count($paymentStatuses)];
            $dpAmount = match ($paymentStatus) {
                'lunas' => $total,
                'dp' => (int) round($total * 0.3),
                default => 0,
            };
            $orderDate = now()->subDays(($i * 6) % 150)->startOfDay();
            $number = 'AYE-'.now()->format('ym').'-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT);
            $now = now();

            $db->table('orders')->updateOrInsert(
                ['order_number' => $number],
                [
                    'customer_name' => $names[($i - 1) % count($names)],
                    'customer_phone' => '0812345000'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                    'customer_address' => 'Jl. Raya Pati No. '.(10 + $i).', Kabupaten Pati.',
                    'delivery_method' => $methods[$i % count($methods)],
                    'order_date' => $orderDate->toDateString(),
                    'pickup_or_delivery_date' => $orderDate->copy()->addDays(2 + ($i % 4))->toDateString(),
                    'pickup_time' => $i % 2 === 0 ? '14:00' : null,
                    'greeting_card' => 'Semoga harimu menyenangkan dan penuh kebahagiaan!',
                    'notes' => 'Mohon siapkan pesanan dengan pita warna pilihan.',
                    'status' => $status,
                    'payment_status' => $paymentStatus,
                    'total_amount' => $total,
                    'dp_amount' => $dpAmount,
                    'payment_method' => $i % 2 === 0 ? 'bca' : 'qris',
                    'bank_name' => $i % 2 === 0 ? 'Bank BCA' : null,
                    'transfer_proof' => null,
                    'assigned_florist_id' => $floristId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $orderId = $db->table('orders')->where('order_number', $number)->value('id');
            $db->table('order_items')->where('order_id', $orderId)->delete();
            foreach ($itemRows as $row) {
                $db->table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $row['product']->id,
                    'product_name' => $row['product']->name,
                    'price' => $row['price'],
                    'quantity' => $row['quantity'],
                    'subtotal' => $row['subtotal'],
                    'variation_notes' => 'Warna wrapping menyesuaikan pilihan pelanggan.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            if ($paymentStatus !== 'belum_lunas' && $status !== 'dibatalkan') {
                $db->table('cash_transactions')->updateOrInsert(
                    ['reference_number' => 'AYE-TRX-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT)],
                    [
                        'transaction_date' => $orderDate->toDateString(),
                        'type' => 'in',
                        'category' => $paymentStatus === 'lunas' ? 'Pelunasan Buket' : 'DP Pesanan',
                        'amount' => $dpAmount,
                        'payment_channel' => $i % 2 === 0 ? 'transfer_bank' : 'qris',
                        'bank_name' => $i % 2 === 0 ? 'Bank BCA' : null,
                        'transfer_proof' => null,
                        'description' => 'Pembayaran untuk pesanan '.$number.'.',
                        'order_id' => $orderId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }

        $now = now();
        $db->table('cash_transactions')->updateOrInsert(
            ['reference_number' => 'AYE-TRX-BELI-001'],
            ['transaction_date' => now()->subDays(3)->toDateString(), 'type' => 'out', 'category' => 'Bahan Baku', 'amount' => 275000, 'payment_channel' => 'transfer_bank', 'bank_name' => 'Bank BCA', 'transfer_proof' => null, 'description' => 'Pembelian bahan untuk persediaan buket.', 'order_id' => null, 'created_at' => $now, 'updated_at' => $now]
        );
    }

    private function seedAnnouncements($db): void
    {
        $nextNewYear = now()->copy()->startOfYear()->addYear();
        $newYearReturn = $nextNewYear->copy()->addDays(2);
        $mothersDay = now()->copy()->setMonth(12)->setDay(22)->startOfDay();
        if ($mothersDay->isPast()) {
            $mothersDay->addYear();
        }
        $orderCutoff = $mothersDay->copy()->subDays(4);

        $announcements = [
            [
                'title' => 'Informasi Libur Tahun Baru',
                'content' => 'Toko tutup pada 1–2 '.$nextNewYear->locale('id')->translatedFormat('F Y').'. Layanan toko kembali buka pada '.$newYearReturn->locale('id')->translatedFormat('j F Y').'.',
                'type' => 'libur',
                'is_active' => true,
            ],
            [
                'title' => 'Batas Pemesanan Buket Hari Ibu',
                'content' => 'Pemesanan buket untuk Hari Ibu, '.$mothersDay->locale('id')->translatedFormat('j F Y').', diterima paling lambat '.$orderCutoff->locale('id')->translatedFormat('j F Y').'.',
                'type' => 'info',
                'is_active' => true,
            ],
        ];

        foreach ($announcements as $announcement) {
            $now = now();
            $db->table('announcements')->updateOrInsert(
                ['title' => $announcement['title']],
                array_merge($announcement, ['created_at' => $now, 'updated_at' => $now])
            );
        }
    }
}
