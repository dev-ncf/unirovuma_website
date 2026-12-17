<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('quick_links', function (Blueprint $table) {
            if (!Schema::hasColumn('quick_links', 'tipo_destino')) {
                $table->string('tipo_destino')->default('url')->after('icone');
            }
            if (!Schema::hasColumn('quick_links', 'arquivo')) {
                $table->string('arquivo')->nullable()->after('url');
            }
            $table->string('url')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('quick_links', function (Blueprint $table) {
            if (Schema::hasColumn('quick_links', 'tipo_destino')) {
                $table->dropColumn('tipo_destino');
            }
            if (Schema::hasColumn('quick_links', 'arquivo')) {
                $table->dropColumn('arquivo');
            }
            $table->string('url')->nullable(false)->change();
        });
    }
};