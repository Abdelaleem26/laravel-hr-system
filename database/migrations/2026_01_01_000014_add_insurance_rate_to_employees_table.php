<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // نسبة اشتراك الموظف في التأمينات من الراتب الأساسي (الافتراضي 11%).
            // لو فاضية بنعتبرها 11% في الحساب، عشان الموظفين القدامى.
            $table->decimal('insurance_rate', 5, 2)->nullable()->default(11.00)->after('salary');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('insurance_rate');
        });
    }
};
