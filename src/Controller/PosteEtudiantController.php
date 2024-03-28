<?php

namespace App\Controller;

use App\Entity\PosteEtudiant;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class PosteEtudiantController extends AbstractController
{
    public function __invoke(PosteEtudiant $postEtud): Response
    {
        return new Response(
            stream_get_contents($postEtud->getCv(), -1, 0),
            Response::HTTP_OK,
            ['Content-Type' => 'image/png']
        );
    }
}
