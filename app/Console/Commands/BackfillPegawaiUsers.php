<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class BackfillPegawaiUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pegawai:backfill-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate user accounts for existing pegawai who do not have one.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $pegawais = Pegawai::whereNull('user_id')->get();
        $count = 0;

        foreach ($pegawais as $pegawai) {
            // Check if user already exists with this NIP as username
            $user = User::where('username', $pegawai->nip)->first();

            if (!$user) {
                $user = User::create([
                    'username' => $pegawai->nip,
                    'password' => Hash::make($pegawai->nip), // Default password is NIP
                    'role' => 'Pegawai',
                ]);
            }

            $pegawai->update(['user_id' => $user->id]);
            $count++;
        }

        $this->info("Successfully generated and linked {$count} user accounts for Pegawai. (Default password: NIP)");
    }
}
