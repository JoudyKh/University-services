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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->text('text');
            $table->unsignedBigInteger('adminstrative_member_id');
            $table->foreign('adminstrative_member_id')
            ->references('id')
            ->on('adminstrative_members')
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->timestamps();
            /** 
             * @NOTE 
             * don't forget the update and delete events .
             * and put the timestamps at the end always . 
            */
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
