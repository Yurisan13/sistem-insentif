<?php

namespace Database\Seeders;

use App\Models\{User, Karyawan};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Owner
        $owner = User::create([
            'name'     => 'MAMAT',
            'email'    => 'owner@perusahaan.com',
            'password' => Hash::make('password'),
            'role'     => 'owner',
        ]);

        // Accounting User (Siska)
        $accountingUser = User::create([
            'name'     => 'Siska',
            'email'    => 'accounting@perusahaan.com',
            'password' => Hash::make('password'),
            'role'     => 'accounting',
        ]);

        $employees = [
            ['nip' => 'KS-1', 'nama' => 'Kepala Kasir', 'jabatan' => 'Kepala Kasir', 'departemen' => 'Front Office'],
        ];

        for ($i = 1; $i <= 5; $i++) {
            $employees[] = ['nip' => 'CH-' . $i, 'nama' => 'Kasir ' . $i, 'jabatan' => 'Kasir', 'departemen' => 'Front Office'];
        }
        for ($i = 1; $i <= 2; $i++) {
            $employees[] = ['nip' => 'CS-' . $i, 'nama' => 'Customer Service ' . $i, 'jabatan' => 'Customer Service', 'departemen' => 'Front Office'];
        }

        $employees[] = ['nip' => 'KD-S', 'nama' => 'Kepala Divisi Sanitary', 'jabatan' => 'Kepala Divisi', 'departemen' => 'Sanitary'];
        $employees[] = ['nip' => 'KD-E', 'nama' => 'Kepala Divisi Electrical', 'jabatan' => 'Kepala Divisi', 'departemen' => 'Electrical'];
        $employees[] = ['nip' => 'KD-F', 'nama' => 'Kepala Divisi Flooring', 'jabatan' => 'Kepala Divisi', 'departemen' => 'Flooring'];
        $employees[] = ['nip' => 'KD-C', 'nama' => 'Kepala Divisi Cat', 'jabatan' => 'Kepala Divisi', 'departemen' => 'Cat'];

        $employees[] = ['nip' => 'GM', 'nama' => 'General Manager', 'jabatan' => 'General Manager', 'departemen' => 'Management'];

        for ($i = 1; $i <= 2; $i++) {
            $employees[] = ['nip' => 'KO-' . $i, 'nama' => 'Kepala Operasional ' . $i, 'jabatan' => 'Kepala Operasional', 'departemen' => 'Operasional'];
        }
        for ($i = 1; $i <= 3; $i++) {
            $employees[] = ['nip' => 'SP-' . $i, 'nama' => 'Sales Project ' . $i, 'jabatan' => 'Sales Project', 'departemen' => 'Sales'];
        }
        for ($i = 1; $i <= 7; $i++) {
            $employees[] = ['nip' => 'SL-' . $i, 'nama' => 'Sales ' . $i, 'jabatan' => 'Sales', 'departemen' => 'Sales'];
        }
        for ($i = 1; $i <= 2; $i++) {
            $employees[] = ['nip' => 'KW-' . $i, 'nama' => 'Kepala Gudang ' . $i, 'jabatan' => 'Kepala Gudang', 'departemen' => 'Gudang'];
        }
        for ($i = 1; $i <= 4; $i++) {
            $employees[] = ['nip' => 'WH-' . $i, 'nama' => 'Staff Gudang ' . $i, 'jabatan' => 'Staff Gudang', 'departemen' => 'Gudang'];
        }
        for ($i = 1; $i <= 2; $i++) {
            $employees[] = ['nip' => 'AG-' . $i, 'nama' => 'Admin Gudang ' . $i, 'jabatan' => 'Admin Gudang', 'departemen' => 'Gudang'];
        }
        for ($i = 1; $i <= 6; $i++) {
            $employees[] = ['nip' => 'DV-' . $i, 'nama' => 'Supir ' . $i, 'jabatan' => 'Supir', 'departemen' => 'Logistik'];
        }
        for ($i = 1; $i <= 6; $i++) {
            $employees[] = ['nip' => 'CO-DV-' . $i, 'nama' => 'Kenek ' . $i, 'jabatan' => 'Kenek', 'departemen' => 'Logistik'];
        }

        $employees[] = ['nip' => 'AC-1', 'nama' => 'Siska', 'jabatan' => 'Accounting', 'departemen' => 'Finance & Accounting', 'user_id' => $accountingUser->id];

        for ($i = 1; $i <= 2; $i++) {
            $employees[] = ['nip' => 'PR-' . $i, 'nama' => 'Purchasing ' . $i, 'jabatan' => 'Purchasing', 'departemen' => 'Purchasing'];
        }

        $employees[] = ['nip' => 'SC-1', 'nama' => 'Security', 'jabatan' => 'Security', 'departemen' => 'Umum'];
        $employees[] = ['nip' => 'FN-1', 'nama' => 'Finance', 'jabatan' => 'Finance', 'departemen' => 'Finance & Accounting'];

        foreach ($employees as $emp) {
            $userId = null;
            
            // Generate random 10 digit bank account number
            $noRekening = '';
            for ($j = 0; $j < 10; $j++) {
                $noRekening .= rand(0, 9);
            }

            if (isset($emp['user_id'])) {
                $userId = $emp['user_id'];
            } else {
                $email = strtolower($emp['nip']) . '@perusahaan.com';
                $user = User::create([
                    'name'     => $emp['nama'],
                    'email'    => $email,
                    'password' => Hash::make('password'),
                    'role'     => 'karyawan',
                ]);
                $userId = $user->id;
            }

            Karyawan::create([
                'user_id'       => $userId,
                'nip'           => $emp['nip'],
                'jabatan'       => $emp['jabatan'],
                'departemen'    => $emp['departemen'],
                'nama_bank'     => 'BCA',
                'no_rekening'   => $noRekening,
                'tanggal_masuk' => now()->subMonths(rand(6, 48)),
                'status'        => 'aktif',
            ]);
        }

        $this->command->info('Demo data berhasil dibuat!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Owner',      'owner@perusahaan.com',      'password'],
                ['Accounting', 'accounting@perusahaan.com', 'password'],
                ['Karyawan',   'ks-1@perusahaan.com',       'password'],
            ]
        );
    }
}
