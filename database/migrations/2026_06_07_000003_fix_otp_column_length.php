<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE otp_verifications MODIFY otp VARCHAR(255) NOT NULL');

        if (!Schema::hasColumn('otp_verifications', 'attempts')) {
            Schema::table('otp_verifications', function ($table) {
                $table->unsignedTinyInteger('attempts')->default(0)->after('otp');
                $table->timestamp('updated_at')->nullable()->after('created_at');
            });
        }
    }

    public function down()
    {
        DB::statement('ALTER TABLE otp_verifications MODIFY otp VARCHAR(6) NOT NULL');

        Schema::table('otp_verifications', function ($table) {
            $table->dropColumn(['attempts', 'updated_at']);
        });
    }
};
