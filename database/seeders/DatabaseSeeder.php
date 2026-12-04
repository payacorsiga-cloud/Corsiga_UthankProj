<?php

namespace Database\Seeders;

use App\Models\Debtor;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User']
        );

        $debtors = [
            ['Vicente', 'Navarro', 'Navarro Vicente', 'monthly', 73500, 12],
            ['Cecilia', 'Pascual', 'Pascual, Cecilia', 'monthly', 28500, 20],
            ['Rio', 'Dela Cruz', 'Dela Cruz, Rio', 'monthly', 34200, 18],
            ['Grace', 'Reyes', 'Reyes, Grace', 'monthly', 55500, 17],
            ['Isabel', 'Aquino', 'Aquino, Isabel', 'monthly', 0, 18],
            ['Mina', 'Flores', 'Flores, Mina', 'monthly', 42000, 12],
        ];

        foreach ($debtors as $index => [$fname, $lname, $reference, $type, $principal, $terms]) {
            $debtor = Debtor::query()->firstOrCreate(
                ['email' => strtolower($fname.'.'.$lname).'@example.com'],
                [
                    'fname' => $fname,
                    'lname' => $lname,
                    'barangay' => 'Barangay '.$index,
                    'town' => 'Sample City',
                    'province' => 'Metro Manila',
                    'cell_n' => '0917000000'.$index,
                    'reference' => $reference,
                    'reference_no' => 'REF'.$index,
                    'occupation' => 'Employee',
                    'credit_limit' => 100000,
                ]
            );

            Loan::query()->firstOrCreate(
                ['debtor_id' => $debtor->id, 'principal' => $principal],
                [
                    'type' => $type,
                    'terms' => $terms,
                    'interest_rate' => 5,
                    'start_date' => '2026-01-01',
                    'end_date' => '2026-12-31',
                    'status' => 'active',
                    'release_date' => '2026-01-01',
                    'remarks' => '',
                ]
            );
        }

        $firstNames = [
            'Aarón', 'Adrian', 'Alberto', 'Alex', 'Angel', 'Ben', 'Carlos', 'Cesar',
            'Daniel', 'David', 'Diego', 'Edgar', 'Eduardo', 'Elijah', 'Emmanuel',
            'Fernando', 'Gabriel', 'Henry', 'Isaac', 'Ivan', 'Jacob', 'Javier',
            'Jose', 'Juan', 'Leo', 'Luis', 'Marco', 'Mario', 'Miguel', 'Nathan',
            'Noah', 'Oscar', 'Patrick', 'Pedro', 'Rafael', 'Ramon', 'Ricardo',
            'Roberto', 'Samuel', 'Victor', 'Adela', 'Andrea', 'Angela', 'Beatriz',
            'Camille', 'Carla', 'Carolina', 'Cristina', 'Diana', 'Elena', 'Ellen',
            'Erika', 'Fatima', 'Frances', 'Gabriela', 'Gloria', 'Helen', 'Irene',
            'Jenny', 'Jessica', 'Joy', 'Karen', 'Laura', 'Linda', 'Lorena',
            'Maria', 'Maricel', 'Marissa', 'Michelle', 'Nina', 'Olivia', 'Patricia',
            'Rachel', 'Rosa', 'Sarah', 'Sofia', 'Teresa', 'Vanessa', 'Yolanda',
        ];

        $lastNames = [
            'Abad', 'Aquino', 'Bautista', 'Bernardo', 'Cabrera', 'Castro', 'Cruz',
            'De Leon', 'Del Rosario', 'Diaz', 'Domingo', 'Enriquez', 'Espiritu',
            'Fernandez', 'Flores', 'Garcia', 'Gomez', 'Gonzales', 'Gutierrez',
            'Herrera', 'Ibarra', 'Lim', 'Lopez', 'Luna', 'Mendoza', 'Mercado',
            'Morales', 'Navarro', 'Nunez', 'Perez', 'Ramirez', 'Reyes', 'Rivera',
            'Rodriguez', 'Romero', 'Rosario', 'Santos', 'Silva', 'Sison', 'Soriano',
            'Torres', 'Valdez', 'Villanueva', 'Yap',
        ];

        $towns = ['Quezon City', 'Manila', 'Cebu City', 'Davao City', 'Makati', 'Pasig', 'Taguig', 'Iloilo City'];
        $occupations = ['Teacher', 'Nurse', 'Engineer', 'Office Staff', 'Small Business Owner', 'Driver', 'Sales Clerk', 'Accountant'];
        $loanTypes = ['monthly', 'weekly', 'semi-monthly'];

        $debtorRows = [];
        $loanRows = [];
        $now = now();
        $nextDebtorId = (int) (Debtor::max('id') ?? 0) + 1;

        for ($index = 1; $index <= 2500; $index++) {
            $firstName = $firstNames[($index * 7) % count($firstNames)];
            $lastName = $lastNames[($index * 11) % count($lastNames)];
            $debtorId = $nextDebtorId + $index - 1;
            $email = strtolower('debtor'.$index.'.'.$firstName.'.'.$lastName).'@example.com';
            $email = str_replace([' ', 'á', 'é', 'í', 'ó', 'ú', 'ñ'], ['', 'a', 'e', 'i', 'o', 'u', 'n'], $email);

            $debtorRows[] = [
                'id' => $debtorId,
                'fname' => $firstName,
                'lname' => $lastName,
                'barangay' => 'Barangay '.(($index % 25) + 1),
                'town' => $towns[$index % count($towns)],
                'province' => 'Philippines',
                'email' => $email,
                'cell_n' => '09'.str_pad((string) (10000000 + $index), 9, '0', STR_PAD_LEFT),
                'reference' => $firstName.' '.$lastName,
                'reference_no' => 'REF'.str_pad((string) $index, 4, '0', STR_PAD_LEFT),
                'occupation' => $occupations[$index % count($occupations)],
                'credit_limit' => (string) (50000 + (($index * 1250) % 300000)),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $principal = 15000 + (($index * 3750) % 485000);
            $terms = [6, 12, 18, 24, 36][$index % 5];
            $releaseDate = now()->subMonths($index % 18)->startOfMonth()->toDateString();

            $loanRows[] = [
                'debtor_id' => $debtorId,
                'type' => $loanTypes[$index % count($loanTypes)],
                'principal' => $principal,
                'terms' => $terms,
                'interest_rate' => 5 + ($index % 8),
                'start_date' => $releaseDate,
                'end_date' => now()->addMonths($terms)->toDateString(),
                'status' => $index % 10 === 0 ? 'completed' : 'active',
                'release_date' => $releaseDate,
                'remarks' => '',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($debtorRows, 500) as $chunk) {
            Debtor::query()->insertOrIgnore($chunk);
        }

        foreach (array_chunk($loanRows, 500) as $chunk) {
            Loan::query()->insertOrIgnore($chunk);
        }
    }
}
