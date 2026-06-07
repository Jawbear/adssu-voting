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

        try {
            DB::statement('ALTER TABLE users ADD UNIQUE INDEX users_aws_face_id_unique (aws_face_id(255))');
        } catch (\Exception $e) {
            // Index may already exist
        }
    }

    public function down()
    {
        DB::statement('ALTER TABLE otp_verifications MODIFY otp VARCHAR(6) NOT NULL');

        Schema::table('otp_verifications', function ($table) {
            $table->dropColumn(['attempts', 'updated_at']);
        });

        try {
            DB::statement('ALTER TABLE users DROP INDEX users_aws_face_id_unique');
        } catch (\Exception $e) {
            // Index may not exist
        }
    }
};
