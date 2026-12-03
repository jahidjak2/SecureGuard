<?php
use Illuminate\Support\Facades\Schedule;
Schedule::command('secureguard:scan')->hourly();
