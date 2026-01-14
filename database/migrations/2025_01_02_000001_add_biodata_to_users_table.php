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
        Schema::table('users', function (Blueprint $table) {
            // Personal Information
            $table->date('date_of_birth')->nullable()->after('name');
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('date_of_birth');
            $table->string('phone', 20)->nullable()->after('email');
            
            // Address Information
            $table->text('address')->nullable()->after('phone');
            $table->string('city', 100)->nullable()->after('address');
            $table->string('province', 100)->nullable()->after('city');
            $table->string('postal_code', 10)->nullable()->after('province');
            $table->string('country', 100)->nullable()->default('Indonesia')->after('postal_code');
            
            // Educational Background
            $table->string('place_of_birth', 100)->nullable()->after('country');
            $table->string('mother_name', 150)->nullable()->after('place_of_birth');
            $table->string('religion', 50)->nullable()->after('mother_name');
            $table->string('nationality', 100)->nullable()->default('Indonesia')->after('religion');
            
            // Professional/Academic Status
            $table->string('blood_type', 2)->nullable()->after('nationality');
            $table->timestamp('profile_completed_at')->nullable()->after('blood_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_birth',
                'gender',
                'phone',
                'address',
                'city',
                'province',
                'postal_code',
                'country',
                'place_of_birth',
                'mother_name',
                'religion',
                'nationality',
                'blood_type',
                'profile_completed_at',
            ]);
        });
    }
};
