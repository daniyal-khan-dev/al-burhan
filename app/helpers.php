<?php

use App\Models\Admin\LogHistroy;

function logHistory($username, $ipAddress, $action)
{
    LogHistroy::create([
        'username' => $username,
        'ip_address' => $ipAddress,
        'action' => $action
    ]);
}
