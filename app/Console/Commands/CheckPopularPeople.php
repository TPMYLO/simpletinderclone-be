<?php

namespace App\Console\Commands;

use App\Mail\PopularPersonNotification;
use App\Models\Person;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class CheckPopularPeople extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'people:check-popular';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for people with more than 50 likes and send email notification to admin';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for popular people...');

        // Get all people with likes_count > 50
        $popularPeople = Person::where('likes_count', '>', 50)->get();

        if ($popularPeople->isEmpty()) {
            $this->info('No people found with more than 50 likes.');
            return 0;
        }

        $this->info("Found {$popularPeople->count()} popular people.");

        // Send email to admin
        $adminEmail = env('ADMIN_EMAIL', 'admin@tinderclone.com');

        try {
            Mail::to($adminEmail)->send(new PopularPersonNotification($popularPeople));
            $this->info("Email successfully sent to {$adminEmail}");
        } catch (\Exception $e) {
            $this->error("Failed to send email: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
