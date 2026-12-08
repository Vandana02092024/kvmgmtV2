<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('claim_form_links', function (Blueprint $table) {
            $table->longText('encrypted_prefill')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('claim_form_links', function (Blueprint $table) {
            $table->dropColumn('encrypted_prefill');
        });
    }
};
