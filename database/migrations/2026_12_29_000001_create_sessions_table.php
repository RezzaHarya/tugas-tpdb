<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The initial users migration already creates the sessions table.
        // Keep this migration as a no-op so existing and fresh databases can
        // record it without trying to create the table a second time.
    }

    public function down(): void
    {
        // The sessions table belongs to the initial users migration.
    }
};
