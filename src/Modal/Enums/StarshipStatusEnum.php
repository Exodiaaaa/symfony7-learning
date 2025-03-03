<?php

namespace App\Modal\Enums;

enum StarshipStatusEnum : string
{
    case WAITING = "waiting";
    case IN_PROGRESS = "in progress";
    case COMPLETED = "completed";
}
