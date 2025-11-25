<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('department');
            $table->date('join_date');
            $table->string('status')->default('active'); // active | inactive | terminated

            // FK to users.id
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade'); // If user deleted → employee deleted

            //                 📌 EXPLANATIONS (short & clear)
            // ✔ foreignId()->constrained('users')

            // Creates:
            // user_id INT
            // FK to users.id

            // ✔ onDelete('cascade')
            // If a user is removed → delete employee automatically (industry standard).
            // ✔ string('status')->default('active')

            // Because most employees are active by default.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
