<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('otp_verifications', function (Blueprint $table) {
            $table->string('otp', 255)->change();
            $table->unsignedTinyInteger('attempts')->default(0)->after('otp');
            $table->timestamp('updated_at')->nullable()->after('created_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('aws_face_id')->nullable()->unique()->change();
        });
    }

    public function down()
    {
        Schema::table('otp_verifications', function (Blueprint $table) {
            $table->string('otp', 6)->change();
            $table->dropColumn('attempts');
            $table->dropColumn('updated_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['aws_face_id']);
        });
    }
};
