<?php

use App\Redshift\Redshift;
use Illuminate\Support\Facades\App;

if (!App::runningInConsole()) {
    Redshift::backend();
    Redshift::frontend();
}
