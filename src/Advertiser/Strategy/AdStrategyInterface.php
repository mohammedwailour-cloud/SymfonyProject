<?php

namespace App\Advertiser\Strategy;

use App\DTO\AdMessage;

interface AdStrategyInterface
{
    public function advertise(AdMessage $message):void;

}
