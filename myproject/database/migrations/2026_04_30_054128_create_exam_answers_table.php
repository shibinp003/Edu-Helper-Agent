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
        Schema::create('exam_answer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('exam_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('attempt_id')->nullable()->constrained('exam_attempt')->cascadeOnDelete();
            $table->foreignId('question_id')->nullable()->constrained('question_bank')->cascadeOnDelete();
            $table->unsignedTinyInteger('answer_status')->nullable()->comment('0=unanswered, 1=correct, 2=wrong');
            $table->longText('answer_correct')->nullable();
            $table->longText('answer_submitted')->nullable();
            $table->boolean('marked_for_review')->default(false);
            $table->time('time_taken')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_answer');
    }
};
