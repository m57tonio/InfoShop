<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * The contact token grants access to the customer's pending-sales statement
     * (a live ledger of their balance). Regenerate the token to revoke a link.
     */
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('public_token', 64)->nullable()->after('whatsapp');
        });

        DB::table('contacts')
            ->whereNull('public_token')
            ->orderBy('id')
            ->chunkById(500, function ($contacts) {
                foreach ($contacts as $contact) {
                    DB::table('contacts')
                        ->where('id', $contact->id)
                        ->update(['public_token' => Str::random(40)]);
                }
            });

        Schema::table('contacts', function (Blueprint $table) {
            $table->unique('public_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropUnique(['public_token']);
            $table->dropColumn('public_token');
        });
    }
};
