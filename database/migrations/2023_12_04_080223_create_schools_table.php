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
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
           /* $table->foreignIdFor(\App\Models\School_Type::class, 'school_type_id')
                ->references('id')->on('school__types')
                ->onDelete('set null');*/

            $table->unsignedBigInteger('school_type_id')->nullable();
            $table->foreign('school_type_id')->references('id')->on('school__types')->onDelete('set null')->onUpdate('cascade');
            $table->unsignedBigInteger('cadre_id')->nullable();
            $table->foreign('cadre_id')->references('id')->on('cadres')->onDelete('set null')->onUpdate('cascade');

           /* $table->foreignIdFor(\App\Models\Cadre::class, 'cadre_id')
                ->references('id')->on('cadres')
                ->onDelete('set null');;*/
            $table->string('students_number')->nullable();
            $table->string('rows_category_number')->nullable();
            $table->string('integrated_school')->nullable();
            $table->string('row_student_number')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /*Schema::table('schools', function (Blueprint $table) {
            $table->dropForeign('school_type_id');
        });*/
        /*Schema::table('schools', function (Blueprint $table) {
            $table->dropForeign('cadre_id');
        });*/
        Schema::dropIfExists('schools');
    }
};
