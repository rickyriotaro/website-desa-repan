<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->json('organization_members')->nullable()->after('organization_description');
        });
    }

    public function down()
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->dropColumn('organization_members');
        });
    }
};
