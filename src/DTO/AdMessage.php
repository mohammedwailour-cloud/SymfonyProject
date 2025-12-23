<?php

namespace App\DTO;

class AdMessage
{
    public function __construct(public string $to, public string $message)
    {
        
    }

}
