<?php

namespace Database\Seeders;

use App\Http\Services\EmployeeServices;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use App\Models\{Employee, EmployeeMeta, User, Region, Department, Position, Shift, Bank};
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        // Fetch random IDs from related tables
        $regionIds = Region::pluck('id')->toArray();
        $departmentIds = Department::pluck('id')->toArray();
        $positionIds = Position::pluck('id')->toArray();
        $shiftIds = Shift::pluck('id')->toArray();
        $bankIds = Bank::pluck('id')->toArray();

        // Ensure necessary tables are populated
        if (empty($regionIds) || empty($departmentIds) || empty($positionIds) || empty($shiftIds) || empty($bankIds)) {
            $this->command->error("Error: Related tables (Regions, Departments, Positions, Shifts, Banks) must be seeded first.");
            return;
        }

        // Ensure 'Employee' role exists
        $employeeRole = Role::firstOrCreate(['name' => 'Employee']);

        $employees = [];
        $metaData = [];
        $users = [];

        for ($i = 1; $i <= 20; $i++) {
            $employeeId = (string) Str::uuid();
            $employmentId = strtoupper($faker->unique()->bothify('EMP-####'));
            $firstName = $faker->firstName;
            $lastName = $faker->lastName;

            $regionId = $faker->randomElement($regionIds);
            $departmentId = $faker->randomElement($departmentIds);
            $positionId = $faker->randomElement($positionIds);
            $shiftId = $faker->randomElement($shiftIds);
            $bankId = $faker->randomElement($bankIds);

            // Salary calculations
            $basicSalary = $faker->numberBetween(5000, 20000);
            $transportAllowance = $faker->numberBetween(1000, 5000);
            $housingAllowance = $faker->numberBetween(1000, 5000);
            $grossSalary = $basicSalary + $transportAllowance + $housingAllowance;

            // Create Employee
            $employee = [
                'id' => $employeeId,
                'employment_id' => $employmentId,
                'first_name' => $firstName,
                'middle_name' => $faker->optional()->firstName,
                'last_name' => $lastName,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $employees[] = $employee;

            // Generate metadata
            $metaFields = [
                'email' => $faker->unique()->safeEmail,
                'company_email' => 'company_' . $faker->unique()->safeEmail,
                'phone' => $faker->phoneNumber,
                'region_id' => $regionId,
                'department_id' => $departmentId,
                'position_id' => $positionId,
                'shift_id' => $shiftId,
                'bank_id' => $bankId,
                'date_of_birth' => $faker->date,
                'gender' => $faker->randomElement(['Male', 'Female']),
                'marital_status' => $faker->randomElement(['Single', 'Married', 'Divorced']),
                'basic_salary' => $basicSalary,
                'transport_allowance' => $transportAllowance,
                'housing_allowance' => $housingAllowance,
                'gross_salary' => $grossSalary,
                'joining_date' => $faker->date,
            ];

            foreach ($metaFields as $key => $value) {
                $metaData[] = [
                    'employee_id' => $employeeId,
                    'meta_key' => $key,
                    'meta_value' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Create linked User
            $users[] = [
                'uuid' => $employeeId,
                'name' => "$firstName $lastName",
                'email' => $metaFields['email'],
                'password' => Hash::make('password123'),
                'employee_id' => $employeeId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Bulk insert data
        Employee::insert($employees);
        EmployeeMeta::insert($metaData);
        User::insert($users);

        // Assign Employee role to users
        $users = User::whereIn('email', array_column($metaData, 'meta_value'))->get();
        foreach ($users as $user) {
            $user->assignRole('Employee');
        }

        $this->command->info('Employee records successfully seeded.');
    }
}
