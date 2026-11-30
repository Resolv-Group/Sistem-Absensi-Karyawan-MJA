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
        Schema::create('pekerja_registration_links', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('pekerja_id')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });

        Schema::table('pekerja', function (Blueprint $table) {
            $table->boolean('is_self_registered')->default(false)->after('status_aktif');
            $table->date('tgl_bergabung')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pekerja', function (Blueprint $table) {
            $table->dropColumn('is_self_registered');
            $table->date('tgl_bergabung')->nullable(false)->change();
        });

        Schema::dropIfExists('pekerja_registration_links');
    }
};
