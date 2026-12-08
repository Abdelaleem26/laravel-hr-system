<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            // خصم التأمينات المحسوب من الراتب الأساسي، ويتخصم من الصافي.
            $table->decimal('insurance_deduction', 12, 2)->default(0)->after('deductions');
        });
    }

    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn('insurance_deduction');
        });
    }
};
