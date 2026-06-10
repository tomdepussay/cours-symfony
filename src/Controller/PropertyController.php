<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\PropertyRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Uid\Uuid;

class PropertyController extends AbstractController
{
    #[Route('/annonce/{id}', name: 'app_property_show')]
    public function show(string $id, PropertyRepository $repository): Response
    {
        if (!Uuid::isValid($id)) {
            throw $this->createNotFoundException();
        }

        $property = $repository->findOneForShow(Uuid::fromString($id));

        if ($property === null || $property->getStatus() !== 'published') {
            throw $this->createNotFoundException('Annonce introuvable.');
        }

        return $this->render('property/show.html.twig', [
            'property' => $property,
        ]);
    }
}
