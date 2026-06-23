<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create users
        $users = User::factory(3)->create();

        // Create tags
        $tags = Tag::factory(10)->create();

        // Create projects with owner
        $users->each(function ($user) use ($tags) {
            Project::factory(2)->create(['user_id' => $user->id])->each(function ($project) use ($tags) {
                Issue::factory(5)->create(['project_id' => $project->id])->each(function ($issue) use ($tags) {
                    // Attach random tags
                    $issue->tags()->attach($tags->random(rand(1, 3))->pluck('id'));

                    // Attach random users (bonus)
                    $issue->users()->attach(User::all()->random(rand(1, 2))->pluck('id'));

                    // Create comments
                    Comment::factory(3)->create(['issue_id' => $issue->id]);
                });
            });
        });
    }
}