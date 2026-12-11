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
    Schema::table('rooms', function (Blueprint $table) {
        $table->string('room_name')->nullable()->after('room_number');
        $table->decimal('price_per_night', 10, 2)->nullable()->after('base_price');
        $table->integer('quantity')->default(1)->after('room_type_id');
        $table->decimal('room_size', 8, 2)->nullable()->after('price_per_night');
        $table->text('description')->nullable();
        $table->text('amenities')->nullable();
    });
}

public function down()
{
    Schema::table('rooms', function (Blueprint $table) {
        $table->dropColumn(['room_name', 'price_per_night', 'quantity', 'room_size', 'description', 'amenities']);
    });
}
};
