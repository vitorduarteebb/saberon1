<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('resellers')) {
            Schema::create('resellers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->unsignedInteger('cota_maxima')->default(0);
                $table->string('status')->default('active');
                $table->timestamps();
            });
        }

        // users.reseller_id
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'reseller_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('reseller_id')->nullable()->after('id');
                $table->index('reseller_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'reseller_id')) {
            Schema::table('users', function (Blueprint $table) {
                try { $table->dropIndex(['reseller_id']); } catch (\Throwable $e) {}
                $table->dropColumn('reseller_id');
            });
        }
        Schema::dropIfExists('resellers');
    }
};


