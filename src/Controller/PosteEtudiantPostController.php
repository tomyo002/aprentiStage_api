<?php

namespace App\Controller;

use App\Entity\Poste;
use App\Entity\PosteEtudiant;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class PosteEtudiantPostController extends AbstractController
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $uploadedFile = $request->files->get('file')?->getRealPath();
        $posteId = $request->attributes->get('posteId');
        $etudiantId = $request->attributes->get('etudiantId');

        if (!$uploadedFile) {
            throw new BadRequestHttpException("'file' is required");
        }

        $mediaObject = new PosteEtudiant();
        $fileContent = file_get_contents($uploadedFile);
        $poste = $this->entityManager->getRepository(Poste::class)->findOneBy(['id' => (int) $posteId]);
        $student = $this->entityManager->getRepository(User::class)->findOneBy(['id' => (int) $etudiantId]);

        $mediaObject->setStatut('0');
        $mediaObject->setStudents($student);
        $mediaObject->setPostes($poste);
        $mediaObject->setCv($fileContent);
        $this->entityManager->persist($mediaObject);
        $this->entityManager->flush();

        return new JsonResponse($mediaObject, 201);
    }
}
