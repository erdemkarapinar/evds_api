<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('evds-rates', function () {
    return true;
});
