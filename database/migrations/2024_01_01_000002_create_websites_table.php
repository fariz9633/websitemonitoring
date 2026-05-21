<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWebsitesTable extends Migration
{
    public function up(): void
    {
        Schema::create('websites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('url');
            $table->timestamps();

            // A client cannot add the same URL twice
            $table->unique(['client_id', 'url']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('websites');
    }
}
