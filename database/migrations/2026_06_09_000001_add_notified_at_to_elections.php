<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('elections', function (Blueprint $table) {
            $table->timestamp('activated_notified_at')->nullable()->after('status');
            $table->timestamp('results_notified_at')->nullable()->after('activated_notified_at');
        });
    }

    public function down()
    {
        Schema::table('elections', function (Blueprint $table) {
            $table->dropColumn(['activated_notified_at', 'results_notified_at']);
        });
    }
};
