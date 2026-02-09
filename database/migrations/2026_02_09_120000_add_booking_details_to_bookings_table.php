<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->text('purpose')->nullable()->after('status');
            $table->string('speakers_host')->nullable()->after('purpose');
            $table->text('venue_notes')->nullable()->after('speakers_host');
            $table->string('payment_method')->default('credit_card')->after('venue_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['purpose', 'speakers_host', 'venue_notes', 'payment_method']);
        });
    }
};
