<?php

namespace App\Advertiser;

use App\Advertiser\Strategy\AdStrategyInterface;
use App\Advertiser\Strategy\SmsAdStrategy;
use App\DTO\AdMessage;

class AdAdvertiser
{
    public function __construct(private AdStrategyInterface $strategy)
    {
    }

    public function sendAd(AdMessage $message):void
    {
        $this->strategy->advertise($message);
    }

}
