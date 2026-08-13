<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            // If status doesn't exist or is a simple string, let's make it robust
            // Standard enum or string check for workflow control
            if (!Schema::hasColumn('cases', 'status')) {
                $table->string('status')->default('PENDING'); // PENDING, APPROVED, REJECTED
            }
            
            // Add categorical track fields for the statistics cards
            $table->string('case_type')->default('Civil'); // Criminal, Civil, Commercial
            $table->date('filing_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->dropColumn(['status', 'case_type', 'filing_date']);
        });
    }
};