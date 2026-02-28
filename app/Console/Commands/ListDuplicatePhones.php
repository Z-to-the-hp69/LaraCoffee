<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ListDuplicatePhones extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:duplicate-phones {--details : Show affected users for each duplicate phone}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List duplicate phone numbers in users table';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $duplicates = User::query()
            ->select('phone', DB::raw('COUNT(*) as total'))
            ->groupBy('phone')
            ->havingRaw('COUNT(*) > 1')
            ->orderByDesc('total')
            ->orderBy('phone')
            ->get();

        if ($duplicates->isEmpty()) {
            $this->info('No duplicate phone numbers found.');
            return Command::SUCCESS;
        }

        $rows = [];
        foreach ($duplicates as $duplicate) {
            $rows[] = [
                'phone' => $duplicate->phone,
                'total' => (int) $duplicate->total,
                'user_ids' => User::query()
                    ->where('phone', $duplicate->phone)
                    ->orderBy('id')
                    ->pluck('id')
                    ->implode(','),
            ];
        }

        $this->warn(sprintf('Found %d duplicate phone value(s).', $duplicates->count()));
        $this->table(['phone', 'total', 'user_ids'], $rows);

        if ($this->option('details')) {
            foreach ($duplicates as $duplicate) {
                $this->line('');
                $this->info("Phone: {$duplicate->phone}");

                $users = User::query()
                    ->select('id', 'fullname', 'username', 'email', 'created_at')
                    ->where('phone', $duplicate->phone)
                    ->orderBy('id')
                    ->get()
                    ->map(function ($user) {
                        return [
                            'id' => $user->id,
                            'fullname' => $user->fullname,
                            'username' => $user->username,
                            'email' => $user->email,
                            'created_at' => optional($user->created_at)->toDateTimeString(),
                        ];
                    })
                    ->toArray();

                $this->table(['id', 'fullname', 'username', 'email', 'created_at'], $users);
            }
        }

        $this->line('');
        $this->line('Clean duplicates first, then run: php artisan migrate');

        return Command::SUCCESS;
    }
}

