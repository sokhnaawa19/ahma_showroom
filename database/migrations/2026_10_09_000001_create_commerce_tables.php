<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Promotions, photos supplémentaires, codes promo, liste d'envies,
 * alertes de retour en stock, paniers enregistrés et e-mail des commandes.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('promo_price')->nullable();
            $table->date('promo_ends_at')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('email')->nullable();
            $table->unsignedInteger('discount')->default(0);
            $table->string('coupon_code')->nullable();
            $table->timestamp('reminded_at')->nullable();
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('type');                       // pourcentage ou montant
            $table->unsignedInteger('value');
            $table->unsignedInteger('min_amount')->default(0);
            $table->date('ends_at')->nullable();
            $table->unsignedInteger('max_uses')->nullable();
            $table->unsignedInteger('used')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'product_id']);
        });

        Schema::create('stock_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('phone', 20);
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();
            $table->unique(['product_id', 'phone']);
        });

        Schema::create('saved_carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->json('items');
            $table->timestamp('reminded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_carts');
        Schema::dropIfExists('stock_alerts');
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('product_images');
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['email', 'discount', 'coupon_code', 'reminded_at']));
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn(['promo_price', 'promo_ends_at']));
    }
};
