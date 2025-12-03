<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\Department;
use App\Models\Employee;



return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('department_id')->nullable()->after('id'); // add temporary nullable column

        });

        // Migrate existing data
        Employee::all()->each(function ($employee) {
            $department = Department::firstOrCreate(
                ['department_name' => $employee->department],
                ['description' => ''] // optional
            );

            $employee->department_id = $department->id;
            $employee->save();
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('department'); // remove old string column

            // Make department_id not nullable and add FK
            $table->unsignedBigInteger('department_id')->change();
            $table->foreign('department_id')
                ->references('id')
                ->on('departments')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            //
        });
    }
};
