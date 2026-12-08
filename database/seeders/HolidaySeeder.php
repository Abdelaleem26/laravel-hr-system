<?php

namespace Database\Seeders;

use App\Models\Holiday;
use Illuminate\Database\Seeder;

class HolidaySeeder extends Seeder
{
    public function run(): void
    {
        // العطلات الرسمية في مصر لسنة 2026 — التواريخ دي بتتأكد كل سنة من مجلس الوزراء،
        // ولو اتغيرت تتعدل من هنا أو من جدول holidays.
        $holidays = [
            ['name' => 'عيد الميلاد المجيد', 'date' => '2026-01-07'],
            ['name' => 'ثورة 25 يناير', 'date' => '2026-01-25'],
            ['name' => 'شم النسيم', 'date' => '2026-04-20'],
            ['name' => 'عيد العمال', 'date' => '2026-05-01'],
            ['name' => 'رأس السنة الهجرية', 'date' => '2026-06-26'],
            ['name' => 'عطلة رسمية', 'date' => '2026-09-21', 'description' => 'عطلة رسمية معلنة من مجلس الوزراء.'],
        ];

        foreach ($holidays as $holiday) {
            Holiday::firstOrCreate(['date' => $holiday['date']], $holiday);
        }
    }
}
