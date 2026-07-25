<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Scholarship;
use App\Models\FeeStructure;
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
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 8 semesters, matching the "Class_id" values 1-8 hardcoded in the enrollment form
        for ($classId = 1; $classId <= 8; $classId++) {
            SchoolClass::create([
                'Class_id' => $classId,
                'Class_name' => $classId . getOrdinalSuffix($classId) . ' Semester',
            ]);

            // 2 sections per class, matching the JS formula in the enrollment form:
            // sectionA = ((classId - 1) * 2) + 1, sectionB = classId * 2
            Section::create([
                'Section_id' => (($classId - 1) * 2) + 1,
                'Section_name' => 'Section A',
                'Class_id' => $classId,
            ]);
            Section::create([
                'Section_id' => $classId * 2,
                'Section_name' => 'Section B',
                'Class_id' => $classId,
            ]);

            // One fee structure per class so enrollment can calculate a bill
            FeeStructure::create([
                'Tuition_fee' => 25000,
                'Exam_fee' => 2000,
                'Transport_fee' => 1500,
                'Late_fine' => 100, // charged per day overdue
                'Due_date' => now()->addDays(30)->toDateString(),
                'Class_id' => $classId,
            ]);
        }

        // 4 scholarship tiers, matching "Scholarship_id" values 1-4 in the enrollment form
        Scholarship::create(['Scholarship_id' => 1, 'Scholarship_name' => 'Merit Scholarship', 'Discount_percentage' => 50]);
        Scholarship::create(['Scholarship_id' => 2, 'Scholarship_name' => 'Need-Based Grant', 'Discount_percentage' => 30]);
        Scholarship::create(['Scholarship_id' => 3, 'Scholarship_name' => 'Sports Scholarship', 'Discount_percentage' => 25]);
        Scholarship::create(['Scholarship_id' => 4, 'Scholarship_name' => 'Full Scholarship', 'Discount_percentage' => 100]);
    }
}

function getOrdinalSuffix(int $n): string
{
    if (in_array($n % 100, [11, 12, 13])) {
        return 'th';
    }
    return match ($n % 10) {
        1 => 'st',
        2 => 'nd',
        3 => 'rd',
        default => 'th',
    };
}