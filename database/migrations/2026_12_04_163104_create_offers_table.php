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
        Schema::create('offers', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->string("articleName", 100);
            $table->decimal("listedPrice", 8, 2);
            $table->decimal("offeredPrice", 8, 2);
            $table->foreignId("article_id")->constrained("articles")->onDelete("cascade");
            $table->foreignId("offerer_id")->constrained("users")->onDelete("cascade");
            $table->foreignId("receiver_id")->constrained("users")->onDelete("cascade");
            $table->dateTime("created_at");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
