<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('equipment', function (Blueprint $t) {
            $t->id();
            $t->string('name_id');
            $t->string('name_en')->nullable();
            $t->string('type')->nullable();
            $t->text('description_id')->nullable();
            $t->text('description_en')->nullable();
            $t->json('specs')->nullable();
            $t->string('image')->nullable();
            $t->boolean('available')->default(true);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('equipment'); }
};
