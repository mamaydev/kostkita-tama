<?php

namespace App\Console\Commands;

use App\Services\JwtService;
use Illuminate\Console\Command;

class PruneJwtTokens extends Command
{
    protected $signature = 'jwt:prune';

    protected $description = 'Delete expired JWT refresh tokens and login challenges';

    public function handle(JwtService $jwt): int
    {
        $jwt->prune();

        $this->info('Expired JWT refresh tokens and login challenges pruned.');

        return self::SUCCESS;
    }
}
