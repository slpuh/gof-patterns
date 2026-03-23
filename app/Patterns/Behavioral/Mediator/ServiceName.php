<?php

namespace App\Patterns\Behavioral\Mediator;

enum ServiceName: string
{
    case Flowers = 'доставка квітів';
    case Taxi = 'таксі';
    case Handyman = 'майстер на годину';
}