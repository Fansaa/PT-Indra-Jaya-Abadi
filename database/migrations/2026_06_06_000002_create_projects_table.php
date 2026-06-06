<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->string('title_id');
            $t->string('title_en')->nullable();
            $t->string('slug')->unique();
            $t->string('client')->nullable();
            $t->enum('category', ['civil', 'construction', 'equipment'])->default('civil');
            $t->text('description_id')->nullable();
            $t->text('description_en')->nullable();
            $t->string('location')->nullable();
            $t->date('start_date')->nullable();
            $t->date('end_date')->nullable();
            $t->boolean('featured')->default(false);
            $t->json('images')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('projects'); }
};
