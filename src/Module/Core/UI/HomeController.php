<?php

declare(strict_types=1);

namespace App\Module\Core\UI;

use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;

final readonly class HomeController
{
    public function __construct(private Environment $twig)
    {
    }

    public function __invoke(): Response
    {
        return new Response($this->twig->render('core/home.html.twig'));
    }
}
