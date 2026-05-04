<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('client_email')->after('client_phone');
            $table->string('tracking_token', 64)->unique()->nullable()->after('status');
            $table->integer('eta_minutes')->nullable()->after('tracking_token');
            $table->timestamp('link_expires_at')->nullable()->after('eta_minutes');
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['client_email', 'tracking_token', 'eta_minutes', 'link_expires_at']);
        });
    }
};
