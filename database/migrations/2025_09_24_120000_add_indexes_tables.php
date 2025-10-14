<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('vitrine_produtos')) {
            Schema::table('vitrine_produtos', function (Blueprint $table) {
                try { $table->index('vitrine_id'); } catch (\Throwable $e) {}
                try { $table->index('status'); } catch (\Throwable $e) {}
            });
        }

        if (Schema::hasTable('vitrines')) {
            Schema::table('vitrines', function (Blueprint $table) {
                try { $table->index('status'); } catch (\Throwable $e) {}
            });
        }

        if (Schema::hasTable('user_favorites')) {
            Schema::table('user_favorites', function (Blueprint $table) {
                try { $table->index('user_id'); } catch (\Throwable $e) {}
                try { $table->index('produto_id'); } catch (\Throwable $e) {}
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('vitrine_produtos')) {
            Schema::table('vitrine_produtos', function (Blueprint $table) {
                try { $table->dropIndex(['vitrine_id']); } catch (\Throwable $e) {}
                try { $table->dropIndex(['status']); } catch (\Throwable $e) {}
            });
        }
        if (Schema::hasTable('vitrines')) {
            Schema::table('vitrines', function (Blueprint $table) {
                try { $table->dropIndex(['status']); } catch (\Throwable $e) {}
            });
        }
        if (Schema::hasTable('user_favorites')) {
            Schema::table('user_favorites', function (Blueprint $table) {
                try { $table->dropIndex(['user_id']); } catch (\Throwable $e) {}
                try { $table->dropIndex(['produto_id']); } catch (\Throwable $e) {}
            });
        }
    }

    // Removido uso de Doctrine para compatibilidade sem DBAL
};


