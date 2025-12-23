<?php

declare(strict_types=1);

namespace App\Controller;

use App\Advertiser\AdAdvertiser;
use App\Advertiser\Strategy\SmsAdStrategy;
use App\DTO\AdMessage;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdController extends AbstractController
{
    public function __construct(private AdAdvertiser $advertiser)
    {

    }

    #[Route('/ad')]
    public function index(): Response
    {
        $ad = new AdMessage("Hello@gmail.com", "Hello wordl ! ");
        $this->advertiser->sendAd($ad);
        return $this->render('ad/index.html.twig');
    }
}
