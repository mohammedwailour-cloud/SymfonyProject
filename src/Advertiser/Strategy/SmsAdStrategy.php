<?php
namespace App\Advertiser\Strategy;
use App\DTO\AdMessage;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias]
final class SmsAdStrategy implements AdStrategyINterface
{
    public function advertise(AdMessage $message) : void
    {
        // send the ad to the end user

    }

}
