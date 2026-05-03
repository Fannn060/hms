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
    Schema::create('rentals', function (Blueprint $table) {
        $table->id();
        // Foreign Keys
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('computer_id')->constrained('computers')->cascadeOnDelete();
        $table->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete();
        
        $table->timestamp('start_time');
        $table->timestamp('end_time')->nullable();
        $table->decimal('total_price', 10, 2)->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
