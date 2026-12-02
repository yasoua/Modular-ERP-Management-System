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
            $table->string('first_name');
            $table->string('father_name')->nullable();
            $table->string('sure_name')->nullable();
            $table->boolean('gender');
            $table->date('birth_date');
            $table->string('address');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->tinyInteger('marital_status');
            $table->foreignIdFor(\App\Models\Career_title::class, 'career_title_id');
            $table->foreignIdFor(\App\Models\Specialist::class, 'specialist_id');

            $table->string('educational_certificate');
            $table->date('first_employment_date');
            $table->date('current_school_employment_date');
            $table->foreignIdFor(\App\Models\School::class, 'last_school_employment_id');
            $table->foreignIdFor(\App\Models\School::class, 'school_id');
            $table->foreignIdFor(\App\Models\School::class, 'last_last_school_id')->nullable();

            $table->string('school_working_days');

            $table->foreignIdFor(\App\Models\School::class, 'nisab_school_complement_id');
            $table->string('nisab_school_working_days');

            $table->foreignIdFor(\App\Models\Status::class, 'status_id');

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
