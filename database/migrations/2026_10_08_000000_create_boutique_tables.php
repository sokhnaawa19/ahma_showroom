<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->default('colis');
            $table->string('tint')->default('p1');
            $table->string('tagline')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('brand')->nullable();
            $table->string('summary', 500)->nullable();
            $table->json('specs')->nullable();
            $table->unsignedInteger('price_cash');
            $table->boolean('credit_available')->default(true);
            $table->unsignedInteger('woyofal_month')->nullable();
            $table->unsignedSmallInteger('warranty_months')->default(12);
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('featured')->default(false);
            $table->boolean('active')->default(true);
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('phone', 20)->index();
            $table->string('zone');
            $table->string('address', 500)->nullable();
            $table->string('mode');                      // comptant, epargne, credit
            $table->string('payment_method');
            $table->unsignedInteger('subtotal');         // somme des prix comptant
            $table->unsignedInteger('credit_fee')->default(0);
            $table->unsignedInteger('delivery_fee')->default(0);
            $table->unsignedInteger('total');            // coût total, tout compris
            $table->unsignedInteger('due_now');          // à payer pour démarrer
            $table->unsignedTinyInteger('deposit_pct')->nullable();
            $table->unsignedTinyInteger('duration')->nullable();
            $table->string('rhythm')->nullable();
            $table->unsignedInteger('installment')->nullable();
            $table->unsignedSmallInteger('installments_count')->nullable();
            $table->unsignedInteger('amount_paid')->default(0);
            $table->string('status')->default('nouvelle')->index();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->unsignedInteger('unit_price');
            $table->unsignedSmallInteger('quantity');
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('reference')->unique();
            $table->string('provider');                  // wave, paytech
            $table->string('provider_id')->nullable();   // identifiant donné par le prestataire
            $table->unsignedInteger('amount');
            $table->string('status')->default('en_attente'); // en_attente, paye, echoue
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment');
            $table->boolean('approved')->default(false);
            $table->timestamps();
            $table->unique(['product_id', 'user_id']);
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 20);
            $table->text('message');
            $table->boolean('handled')->default(false);
            $table->timestamps();
        });

        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('role')->default('Livreur');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sellers');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
