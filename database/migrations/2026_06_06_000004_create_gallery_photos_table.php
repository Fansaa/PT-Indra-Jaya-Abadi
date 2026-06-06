<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('gallery_photos', function (Blueprint $t) {
            $t->id();
            $t->string('title')->nullable();
            $t->string('caption')->nullable();
            $t->string('category')->nullable();
            $t->string('image');
            $t->integer('order')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('gallery_photos'); }
};
