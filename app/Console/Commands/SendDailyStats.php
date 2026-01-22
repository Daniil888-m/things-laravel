<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Models\Thing;
use App\Models\Place;
use App\Models\Using;
use App\Models\User;
use App\Mail\DailyStatsMail;

class SendDailyStats extends Command
{
    protected $signature = 'stats:daily';
    protected $description = 'Send daily usage statistics to moderators';

    public function handle(): int
    {
        $from = now()->startOfDay();
		$to   = now();

        $thingsCreated = Thing::whereBetween('created_at', [$from, $to])->count();
        $placesCreated = Place::whereBetween('created_at', [$from, $to])->count();
        $usingsCreated = Using::whereBetween('created_at', [$from, $to])->count();

        // кто больше всего делал передач (по usings, где он владелец вещи)
        $topGivers = User::select('users.id', 'users.name')
            ->join('things', 'things.master', '=', 'users.id')
            ->join('usings', 'usings.thing_id', '=', 'things.id')
            ->whereBetween('usings.created_at', [$from, $to])
            ->groupBy('users.id', 'users.name')
            ->selectRaw('COUNT(usings.id) as cnt')
            ->orderByDesc('cnt')
            ->limit(3)
            ->get();

        // кто больше всего получал
        $topReceivers = User::select('users.id', 'users.name')
            ->join('usings', 'usings.user_id', '=', 'users.id')
            ->whereBetween('usings.created_at', [$from, $to])
            ->groupBy('users.id', 'users.name')
            ->selectRaw('COUNT(usings.id) as cnt')
            ->orderByDesc('cnt')
            ->limit(3)
            ->get();

        $emails = collect(explode(',', (string) config('stats.moderator_emails')))
            ->map(fn ($e) => trim($e))
            ->filter()
            ->values()
            ->all();

        if (empty($emails)) {
            $this->warn('No moderator emails set. Set MODERATOR_EMAILS in .env');
            return self::SUCCESS;
        }

        Mail::to($emails)->send(new DailyStatsMail(
            date: $from->toDateString(),
            thingsCreated: $thingsCreated,
            placesCreated: $placesCreated,
            usingsCreated: $usingsCreated,
            topGivers: $topGivers,
            topReceivers: $topReceivers
        ));

        $this->info('Daily stats sent.');
        return self::SUCCESS;
    }
}
