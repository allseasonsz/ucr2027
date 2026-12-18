<?php
use Illuminate\Support\Facades\{Artisan,DB,Hash};
Artisan::command('ucr:admin {email}',function(){
    $email=strtolower(trim($this->argument('email')));
    $password=$this->secret('New password (at least 14 characters)');
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password??'')<14||strlen($password)>72) return 1;
    DB::table('staff')->updateOrInsert(compact('email'),['password'=>Hash::make($password)]);
    $this->info('Staff account saved.');
});
