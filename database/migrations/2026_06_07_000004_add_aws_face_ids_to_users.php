<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Drop unique index on aws_face_id
        try {
            DB::statement('ALTER TABLE users DROP INDEX users_aws_face_id_unique');
        } catch (\Exception $e) {
            // Index may not exist
        }

        // Add aws_face_ids JSON column
        if (!Schema::hasColumn('users', 'aws_face_ids')) {
            Schema::table('users', function (Blueprint $table) {
                $table->json('aws_face_ids')->nullable()->after('aws_face_id');
            });
        }

        // Copy existing aws_face_id values into aws_face_ids
        DB::statement("UPDATE users SET aws_face_ids = JSON_ARRAY(aws_face_id) WHERE aws_face_id IS NOT NULL AND aws_face_id != ''");
        DB::statement("UPDATE users SET aws_face_ids = JSON_ARRAY() WHERE (aws_face_id IS NULL OR aws_face_id = '') AND aws_face_ids IS NULL");
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('aws_face_ids');
        });

        try {
            DB::statement('ALTER TABLE users ADD UNIQUE INDEX users_aws_face_id_unique (aws_face_id(255))');
        } catch (\Exception $e) {
            // May already exist
        }
    }
};
