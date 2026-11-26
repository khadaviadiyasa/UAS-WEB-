
<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(
    Illuminate\Contracts\Console\Kernel::class
);

$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$sqlite = DB::connection('sqlite');
$mysql = DB::connection('mysql');

try {

    echo "=== PEMERIKSAAN DATABASE ===\n";

    // Pastikan akun MySQL yang sekarang tetap ada.
    if (
        $mysql->table('users')->count() !== 1 ||
        !$mysql->table('users')
            ->where('email', 'alfariz@gmail.com')
            ->exists()
    ) {
        throw new Exception(
            'Kondisi tabel users MySQL berubah. Migrasi dibatalkan.'
        );
    }

    // Audit log lama harus tetap ada.
    if ($mysql->table('audit_logs')->count() !== 3) {
        throw new Exception(
            'Jumlah audit_logs MySQL bukan 3. Migrasi dibatalkan.'
        );
    }

    // Tabel-tabel ini harus masih kosong.
    $emptyTables = [
        'carriers',
        'locations',
        'shipments',
        'shipment_items',
        'tracking_events',
        'shipment_exceptions',
        'notifications',
    ];

    foreach ($emptyTables as $table) {
        if ($mysql->table($table)->count() !== 0) {
            throw new Exception(
                "Tabel {$table} sudah memiliki data. Migrasi dibatalkan."
            );
        }
    }

    // Pastikan email pengguna lama tidak berbenturan.
    $oldEmails = $sqlite->table('users')
        ->pluck('email')
        ->all();

    if (
        $mysql->table('users')
            ->whereIn('email', $oldEmails)
            ->exists()
    ) {
        throw new Exception(
            'Ada email pengguna SQLite yang sudah ada di MySQL.'
        );
    }

    echo "Pemeriksaan berhasil.\n";

    $mysql->transaction(function () use ($sqlite, $mysql) {

        /*
         * 1. PINDAHKAN USERS
         * ID baru dibuat otomatis oleh MySQL.
         * Simpan hubungan ID SQLite dan ID MySQL.
         */

        echo "Memindahkan users...\n";

        $userIdMap = [];

        $users = $sqlite->table('users')
            ->orderBy('id')
            ->get();

        foreach ($users as $user) {

            $data = (array) $user;
            $oldId = (int) $data['id'];

            unset($data['id']);

            $newId = $mysql->table('users')
                ->insertGetId($data);

            $userIdMap[$oldId] = $newId;
        }

        // Fungsi untuk menyesuaikan ID pengguna.
        $mapUser = function ($id) use (&$userIdMap) {

            if ($id === null) {
                return null;
            }

            $oldId = (int) $id;

            if (!array_key_exists($oldId, $userIdMap)) {
                throw new Exception(
                    "User ID SQLite {$oldId} tidak ditemukan."
                );
            }

            return $userIdMap[$oldId];
        };

        /*
         * 2. PINDAHKAN CARRIERS DAN LOCATIONS
         */

        echo "Memindahkan carriers...\n";

        foreach (
            $sqlite->table('carriers')->orderBy('id')->get()
            as $row
        ) {
            $mysql->table('carriers')->insert((array) $row);
        }

        echo "Memindahkan locations...\n";

        foreach (
            $sqlite->table('locations')->orderBy('id')->get()
            as $row
        ) {
            $mysql->table('locations')->insert((array) $row);
        }

        /*
         * 3. PINDAHKAN SHIPMENTS
         * customer_id harus mengikuti ID user baru.
         */

        echo "Memindahkan shipments...\n";

        foreach (
            $sqlite->table('shipments')->orderBy('id')->get()
            as $row
        ) {

            $data = (array) $row;

            $data['customer_id'] = $mapUser(
                $data['customer_id']
            );

            $mysql->table('shipments')->insert($data);
        }

        /*
         * 4. PINDAHKAN SHIPMENT ITEMS
         */

        echo "Memindahkan shipment_items...\n";

        foreach (
            $sqlite->table('shipment_items')->orderBy('id')->get()
            as $row
        ) {
            $mysql->table('shipment_items')->insert((array) $row);
        }

        /*
         * 5. PINDAHKAN TRACKING EVENTS
         */

        echo "Memindahkan tracking_events...\n";

        foreach (
            $sqlite->table('tracking_events')->orderBy('id')->get()
            as $row
        ) {

            $data = (array) $row;

            $data['created_by'] = $mapUser(
                $data['created_by']
            );

            $mysql->table('tracking_events')->insert($data);
        }

        /*
         * 6. PINDAHKAN SHIPMENT EXCEPTIONS
         */

        echo "Memindahkan shipment_exceptions...\n";

        foreach (
            $sqlite->table('shipment_exceptions')->orderBy('id')->get()
            as $row
        ) {

            $data = (array) $row;

            $data['reported_by'] = $mapUser(
                $data['reported_by']
            );

            $data['resolved_by'] = $mapUser(
                $data['resolved_by']
            );

            $mysql->table('shipment_exceptions')->insert($data);
        }

        /*
         * 7. PINDAHKAN NOTIFICATIONS
         */

        echo "Memindahkan notifications...\n";

        foreach (
            $sqlite->table('notifications')->orderBy('id')->get()
            as $row
        ) {

            $data = (array) $row;

            $data['user_id'] = $mapUser(
                $data['user_id']
            );

            $mysql->table('notifications')->insert($data);
        }

        /*
         * 8. PINDAHKAN AUDIT LOGS
         * ID tidak disalin karena MySQL sudah memiliki ID 1-3.
         */

        echo "Memindahkan audit_logs...\n";

        foreach (
            $sqlite->table('audit_logs')->orderBy('id')->get()
            as $row
        ) {

            $data = (array) $row;

            $oldEntityId = $data['entity_id'];

            $data['user_id'] = $mapUser(
                $data['user_id']
            );

            // Sesuaikan entity_id jika entitasnya adalah User.
            if (
                $data['entity_type'] === 'User' &&
                $oldEntityId !== null
            ) {
                $data['entity_id'] = $mapUser($oldEntityId);
            }

            unset($data['id']);

            $mysql->table('audit_logs')->insert($data);
        }

    });

    echo "\n=== MIGRASI BERHASIL ===\n";

    $tables = [
        'users',
        'carriers',
        'locations',
        'shipments',
        'shipment_items',
        'tracking_events',
        'shipment_exceptions',
        'notifications',
        'audit_logs',
    ];

    foreach ($tables as $table) {
        echo $table . ': '
            . $mysql->table($table)->count()
            . " data\n";
    }

} catch (\Throwable $e) {

    echo "\n=== MIGRASI GAGAL ===\n";
    echo $e->getMessage() . "\n";
    echo "Transaksi MySQL dibatalkan jika belum berhasil commit.\n";

    exit(1);
}
