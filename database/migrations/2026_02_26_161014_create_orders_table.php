<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Cliente registrado (nullable porque puede ser invitado)
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();

            // Tipo de checkout
            $table->string('customer_type', 20)->default('guest')->index();
            // registered | guest

            // Snapshot del cliente al momento del pedido
            $table->string('customer_name', 140);
            $table->string('customer_phone', 30);
            $table->string('customer_email', 160)->nullable();
            $table->string('document_type', 20)->nullable();
            $table->string('document_number', 50)->nullable();

            // Entrega
            $table->string('delivery_type', 30)->default('delivery')->index();
            // delivery | pickup

            $table->string('delivery_city', 120)->nullable();
            $table->string('delivery_state', 120)->nullable();
            $table->string('delivery_neighborhood', 120)->nullable();
            $table->string('delivery_address', 255)->nullable();
            $table->string('delivery_reference', 255)->nullable();

            $table->decimal('delivery_latitude', 10, 7)->nullable();
            $table->decimal('delivery_longitude', 10, 7)->nullable();

            // Estado del pedido
            $table->string('status', 30)->default('pending')->index();
            // pending | confirmed | preparing | ready | on_the_way | delivered | cancelled

            // Estado de pago
            $table->string('payment_status', 30)->default('pending')->index();
            // pending | paid | failed | refunded | partially_refunded

            // Método de pago en texto simple por ahora
            $table->string('payment_method', 50)->nullable();
            // cash | card | transfer | nequi | daviplata | pse

            // Montos
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_total', 12, 2)->default(0);
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('tax_total', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);

            // Observaciones
            $table->text('notes')->nullable();

            // Tiempos del proceso
            $table->timestamp('placed_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('preparing_at')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('on_the_way_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps();

            $table->index(['customer_id', 'created_at'], 'orders_customer_created_index');
            $table->index(['customer_phone', 'created_at'], 'orders_customer_phone_created_index');
            $table->index('document_number', 'orders_document_number_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};