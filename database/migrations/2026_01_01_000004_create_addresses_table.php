<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('recipient_name');
            $table->string('phone');
            $table->string('address_label')->default('Alamat Utama'); // Rumah, Kantor, Toko
            $table->text('full_address');
            $table->string('province')->default('Jawa Barat');
            $table->string('city')->default('Bandung');
            $table->string('district')->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->boolean('is_primary')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
