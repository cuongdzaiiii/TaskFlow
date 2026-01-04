<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_code')->unique()->after('id');
            $table->integer('gender')->nullable()->after('name');
            $table->date('date_of_birth')->nullable()->after('gender');

            $table->string('phone')->nullable()->after('date_of_birth');
            $table->string('address')->nullable()->after('password'); // đặt đâu cũng được


            $table->string('degree')->nullable()->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('users', function (Blueprint $table) {

            // Drop columns
            $table->dropColumn([
                'employee_code',
                'gender',
                'date_of_birth',
                'phone',
                'address',
                'degree',
            ]);
        });
    }
};
