<?php

use App\Chimera\Chimera;
Chimera::backend();

if (!app()->runningInConsole()) {
    Chimera::frontend();
}
