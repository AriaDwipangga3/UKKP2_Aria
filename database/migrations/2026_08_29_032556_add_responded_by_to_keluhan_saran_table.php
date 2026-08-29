<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('keluhan_saran', function (Blueprint $table) {
            $table->foreignId('responded_by')->nullable()->after('respon_admin')->constrained('users')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('keluhan_saran', function (Blueprint $table) {
            $table->dropForeign(['responded_by']);
            $table->dropColumn('responded_by');
        });
    }
};