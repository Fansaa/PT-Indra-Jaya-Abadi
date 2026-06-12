<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('experiences', function (Blueprint $t) {
            $t->id();
            $t->text('description_id');
            $t->text('description_en')->nullable();
            $t->string('contract_no')->nullable();
            $t->string('period')->nullable();
            $t->string('owner')->nullable();
            $t->string('client')->nullable();
            $t->unsignedBigInteger('contract_amount')->nullable();
            $t->integer('sort_order')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('experiences'); }
};
