<?php

namespace Modules\Main\Console;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\Main\Models\Role;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class MakeAdministratorUser extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'make:superadmin';

    /**
     * The console command description.
     */
    protected $description = 'Command description.';

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $data['name'] = $this->ask('What is your full name?', 'Sina Zangiband');
        $data['username'] = $this->ask('choose a username?', 'szb09126037279');
        $data['nickname'] = $this->ask('choose a nickname to show?', $data['name']);
        $data['phone'] = $this->ask('What is your phone number?', '09126037279');
        $data['email'] = $this->ask('What is your email?', 'sina.zangiband@gmail.com');
        $password = $this->secret('choose a strong password (the password is hidden for safety purpose)?');

        $pass = $password ?? 'sina.zangiband@gmail.com' ?? Str::password(16);

        $data['password'] = Hash::make($pass);
        $user =User::query()->forceCreate($data);
        $user->markEmailAsVerified();

        if (is_null($password)) $this->warn("you didn't choose a password so we made you a one. your password is: $pass");

        $administratorRole=Role::query()->firstWhere('title','administrator');

        if($administratorRole->exists()) $user->roles()->attach($administratorRole->id);
        $this->info('superadmin is created');

    }

    /**
     * Get the console command arguments.
     */
    protected function getArguments(): array
    {
        return [
            ['example', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }

    /**
     * Get the console command options.
     */
    protected function getOptions(): array
    {
        return [
            ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }
}
