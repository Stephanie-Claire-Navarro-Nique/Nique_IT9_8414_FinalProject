<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder {
    public function run(): void {

        // ── 1. Statuses ───────────────────────────────────────────────────
        DB::table('status')->insert([
            ['name' => 'Waiting'],
            ['name' => 'In Progress'],
            ['name' => 'Served'],
            ['name' => 'Cancelled'],
        ]);

        // ── 2. Departments ────────────────────────────────────────────────
        DB::table('department')->insert([
            ['code' => 'ER',    'label' => 'Emergency Room'],
            ['code' => 'OPD',   'label' => 'Out-Patient Department'],
            ['code' => 'Pedia', 'label' => 'Pediatrics'],
        ]);

        // ── 3. Admin ──────────────────────────────────────────────────────
        DB::table('admin')->insert([
            'fname'      => 'Admin',
            'mname'      => null,
            'lname'      => 'User',
            'email'      => 'admin@tenderushq.com',
            'password'   => Hash::make('password'),
            'created_at' => now(),
        ]);

        // ── 4. Queue counters + QR tokens per department ──────────────────
        $deptRows = DB::table('department')->get();

        foreach ($deptRows as $d) {
            DB::table('queue_counter')->insert([
                'dept_id'    => $d->id,
                'counter'    => 0,
                'last_reset' => now()->toDateString(),
            ]);
            DB::table('dept_qr_token')->insert([
                'dept_id' => $d->id,
                'token'   => hash('sha256', $d->code . Str::random(32) . time()),
            ]);
        }

        // ── 5. Staff — 3 per department ───────────────────────────────────
        $staffByDept = [
            'ER' => [
                ['fname' => 'Ana',    'mname' => 'Garcia',     'lname' => 'Mendoza',  'email' => 'ana.mendoza@tenderushq.com',    'gender' => 'Female'],
                ['fname' => 'Jose',   'mname' => 'Cruz',       'lname' => 'Dela Cruz','email' => 'jose.delacruz@tenderushq.com',  'gender' => 'Male'],
                ['fname' => 'Maria',  'mname' => 'Santos',     'lname' => 'Reyes',    'email' => 'maria.reyes@tenderushq.com',    'gender' => 'Female'],
            ],
            'OPD' => [
                ['fname' => 'Ramon',  'mname' => 'Flores',     'lname' => 'Aquino',   'email' => 'ramon.aquino@tenderushq.com',   'gender' => 'Male'],
                ['fname' => 'Carlos', 'mname' => 'Ramos',      'lname' => 'Bautista', 'email' => 'carlos.bautista@tenderushq.com','gender' => 'Male'],
                ['fname' => 'Liza',   'mname' => 'Torres',     'lname' => 'Castillo', 'email' => 'liza.castillo@tenderushq.com',  'gender' => 'Female'],
            ],
            'Pedia' => [
                ['fname' => 'Rosa',   'mname' => 'Navarro',    'lname' => 'Espinosa', 'email' => 'rosa.espinosa@tenderushq.com',  'gender' => 'Female'],
                ['fname' => 'Miguel', 'mname' => 'Hernandez',  'lname' => 'Salazar',  'email' => 'miguel.salazar@tenderushq.com', 'gender' => 'Male'],
                ['fname' => 'Grace',  'mname' => 'Villanueva', 'lname' => 'Soriano',  'email' => 'grace.soriano@tenderushq.com',  'gender' => 'Female'],
            ],
        ];

        foreach ($deptRows as $d) {
            foreach (($staffByDept[$d->code] ?? []) as $s) {
                DB::table('staff')->insert([
                    'dept_id'    => $d->id,
                    'fname'      => $s['fname'],
                    'mname'      => $s['mname'],
                    'lname'      => $s['lname'],
                    'email'      => $s['email'],
                    'gender'     => $s['gender'],
                    'password'   => Hash::make('password123'),
                    'created_at' => now(),
                ]);
            }
        }

        // ── 6. Patients — 10 per dept, ALL Waiting ────────────────────────
        $patientsByDept = [
            'ER' => [
                ['Juan',     null,      'Dela Torre', 'Male'],
                ['Luz',      'Marie',   'Pascual',    'Female'],
                ['Pedro',    'Jose',    'Alvarez',    'Male'],
                ['Carla',    null,      'Morales',    'Female'],
                ['Eduardo',  'Pablo',   'Santiago',   'Male'],
                ['Nena',     null,      'Tomas',      'Female'],
                ['Ronnie',   'Andres',  'Castro',     'Male'],
                ['Marites',  null,      'Domingo',    'Female'],
                ['Felix',    'Rey',     'Lim',        'Male'],
                ['Shirley',  'Anne',    'Ocampo',     'Female'],
            ],
            'OPD' => [
                ['Antonio',  null,      'Fernandez',   'Male'],
                ['Nenita',   'Cruz',    'Villafuerte', 'Female'],
                ['Danilo',   'Santos',  'Padilla',     'Male'],
                ['Rowena',   null,      'Guerrero',    'Female'],
                ['Arnel',    'Jay',     'Perez',       'Male'],
                ['Gloria',   'Rose',    'Macaraeg',    'Female'],
                ['Romulo',   null,      'Estrada',     'Male'],
                ['Cheryl',   'Ann',     'Navarro',     'Female'],
                ['Bernardo', null,      'Ilustre',     'Male'],
                ['Josephine','Mae',     'Delos Reyes', 'Female'],
            ],
            'Pedia' => [
                ['Marco',    null,      'Bondoc',      'Male'],
                ['Sophia',   'Claire',  'Enriquez',    'Female'],
                ['Javier',   'Miguel',  'Dizon',       'Male'],
                ['Patricia', null,      'Abad',        'Female'],
                ['Nathan',   'Paolo',   'Bañaga',      'Male'],
                ['Isabella', 'Rose',    'Candelaria',  'Female'],
                ['Daniel',   null,      'Faustino',    'Male'],
                ['Camille',  'Joy',     'Guzman',      'Female'],
                ['Elijah',   null,      'Hernandez',   'Male'],
                ['Beatrice', 'Marie',   'Infante',     'Female'],
            ],
        ];

        foreach ($deptRows as $d) {
            $queueCounter = DB::table('queue_counter')->where('dept_id', $d->id)->first();
            $patients     = $patientsByDept[$d->code] ?? [];
            $counter      = 1;

            foreach ($patients as $p) {
                [$fname, $mname, $lname, $gender] = $p;
                $queueNo = strtoupper($d->code) . '-' . str_pad($counter, 3, '0', STR_PAD_LEFT);

                DB::table('patient')->insert([
                    'dept_id'        => $d->id,
                    'status_id'      => 1,
                    'queue_count_id' => $queueCounter->id,
                    'queue_no'       => $queueNo,
                    'fname'          => $fname,
                    'mname'          => $mname,
                    'lname'          => $lname,
                    'gender'         => $gender,
                    'created_at'     => now()->subMinutes((count($patients) - $counter) * 3),
                    'updated_at'     => now()->subMinutes((count($patients) - $counter) * 2),
                ]);

                $counter++;
            }

            DB::table('queue_counter')
                ->where('dept_id', $d->id)
                ->update(['counter' => count($patients), 'last_reset' => now()->toDateString()]);
        }
    }
}