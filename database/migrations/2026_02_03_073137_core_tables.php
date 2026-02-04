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
        Schema::create("food_categories", function (Blueprint $table) {
            $table->id();
            $table->string('category_name');
            $table->string('category_code');
            $table->text('category_description')->nullable();
            $table->timestamps();
            $table->boolean('is_active')->default(false);
        });

        

        // Schema::create('food_items', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('food_label');
        //     $table->string('food_code');
        //     $table->foreignId("category_id")->nullable()->constrained("food_categories")->onDelete("set null");
        //     $table->foreignId("tax_rate_id")->nullable()->constrained("tax_rates")->onDelete("set null");
        //     $table->timestamps();
        // });

        // Schema::create("bills", function (Blueprint $table) {
        //     $table->id();
        //     $table->string("bill_number")->unique(); 
        //     $table->decimal("total_tax_amount", 10, 2)->default(0);
        //     $table->decimal("grand_total", 10, 2)->default(0);
        //     $table->timestamps();
        // });

        // Schema::create("bill_items", function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId("bill_id")->constrained("bills")->onDelete("cascade");
        //     $table->foreignId("food_item_id")->constrained("food_items");
        //     $table->integer("quantity");
        //     $table->decimal("unit_price_at_sale", 10, 2); 
        //     $table->decimal("tax_amt", 10, 2);
        //     $table->decimal("line_total", 10, 2);
        //     $table->timestamps();
        // });

    }

    /**
     * Reverse the migrations.
     */

    public function down(): void
    {
        Schema::dropIfExists("bill_items");
        Schema::dropIfExists("bills");
        Schema::dropIfExists("food_items");
        Schema::dropIfExists("tax_rates");
        Schema::dropIfExists("food_categories");

    }
};
