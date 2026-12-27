<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('tracking:simulate')
    ->everyMinute()
    ->withoutOverlapping(10)
    ->onOneServer();
