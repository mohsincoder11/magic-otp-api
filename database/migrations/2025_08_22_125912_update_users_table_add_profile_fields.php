<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
            Schema::table('users', function (Blueprint $table) {
                 $table->dropColumn(['name']);
            // keep Laravel's existing email unique index
            $table->string('first_name')->nullable()->after('id');
            $table->string('last_name')->nullable()->after('first_name');
            $table->date('dob')->nullable()->after('email_verified_at');
            $table->string('contact_number')->nullable()->after('dob');
            $table->boolean('registration_complete')->default(false)->after('contact_number');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
        $table->string('name')->nullable();

            $table->dropColumn(['first_name','last_name','dob','contact_number','registration_complete']);
        });
    }
};
