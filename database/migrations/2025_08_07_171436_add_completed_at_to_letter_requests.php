<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('letter_requests', function (Blueprint $table) {
            $table->timestamp('completed_at')->nullable()->after('admin_notes');
        });
    }

    public function down()
    {
        Schema::table('letter_requests', function (Blueprint $table) {
            $table->dropColumn('completed_at');
        });
    }
};
