<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('computers', function (Blueprint $table) {
        $table->id();
        $table->string('pc_name');
        $table->enum('type', ['Regular', 'VIP'])->default('Regular');
        $table->enum('status', ['Available', 'In-Use', 'Maintenance'])->default('Available');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('computers');
    }
};
