<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Extend users table
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->string('profile_photo')->nullable();
            $table->boolean('reminder_enabled')->default(false);
            $table->time('reminder_time')->nullable();
            $table->text('notification_preferences')->nullable();
        });

        // Symptoms table
        Schema::create('symptoms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->dateTime('recorded_at');
            $table->enum('type', ['cleaning', 'indecision', 'collecting', 'checking', 'counting', 'ordering', 'rumination', 'other']);
            $table->integer('anxiety_level')->between(1, 10);
            $table->text('feelings');
            $table->text('triggers')->nullable();
            $table->text('coping_strategies')->nullable();
            $table->timestamps();
        });

        // Exercises table
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->enum('type', ['breathing', 'mindfulness', 'erp', 'journaling', 'other']);
            $table->text('steps');
            $table->integer('duration_minutes')->nullable();
            $table->string('audio_guide')->nullable();
            $table->text('recommended_for')->nullable(); // Mood/condition recommendations
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Exercise completions table
        Schema::create('exercise_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('exercise_id')->constrained()->onDelete('cascade');
            $table->dateTime('completed_at');
            $table->integer('duration_minutes')->nullable();
            $table->text('reflection')->nullable();
            $table->integer('mood_before')->between(1, 10)->nullable();
            $table->integer('mood_after')->between(1, 10)->nullable();
            $table->timestamps();
        });

        // Journal entries table
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('entry_date');
            $table->text('gratitude_entries');
            $table->text('positive_experiences');
            $table->text('achievements');
            $table->timestamps();
        });

        // Educational articles table
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('summary');
            $table->longText('content');
            $table->enum('category', ['ocd_info', 'anxiety_management', 'motivational', 'treatment_options', 'personal_stories']);
            $table->string('featured_image')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        // Forum topics table
        Schema::create('forum_topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('content');
            $table->boolean('is_sticky')->default(false);
            $table->timestamps();
        });

        // Forum replies table
        Schema::create('forum_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('forum_topic_id')->constrained()->onDelete('cascade');
            $table->text('content');
            $table->timestamps();
        });

        // Motivational quotes table
        Schema::create('motivational_quotes', function (Blueprint $table) {
            $table->id();
            $table->text('quote');
            $table->string('author')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('forum_replies');
        Schema::dropIfExists('forum_topics');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('exercise_completions');
        Schema::dropIfExists('exercises');
        Schema::dropIfExists('symptoms');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('motivational_quotes');
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'profile_photo', 'reminder_enabled', 'reminder_time', 'notification_preferences']);
        });
    }
};