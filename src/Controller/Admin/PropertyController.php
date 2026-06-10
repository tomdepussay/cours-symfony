<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Property;
use App\Form\Admin\PropertyFormType;
use App\Repository\PropertyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

#[Route('/admin/properties')]
#[IsGranted('ROLE_ADMIN')]
class PropertyController extends AbstractController
{
    #[Route('', name: 'app_admin_property_index', methods: ['GET'])]
    public function index(PropertyRepository $repository): Response
    {
        return $this->render('admin/property/index.html.twig', [
            'properties' => $repository->findAllForAdmin(),
        ]);
    }

    #[Route('/new', name: 'app_admin_property_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $property = new Property();
        $form = $this->createForm(PropertyFormType::class, $property);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($property);
            $em->flush();

            $this->addFlash('success', 'Logement créé avec succès.');

            return $this->redirectToRoute('app_admin_property_index');
        }

        return $this->render('admin/property/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_property_edit', methods: ['GET', 'POST'])]
    public function edit(string $id, Request $request, PropertyRepository $repository, EntityManagerInterface $em): Response
    {
        if (!Uuid::isValid($id)) {
            throw $this->createNotFoundException();
        }

        $property = $repository->find(Uuid::fromString($id));

        if ($property === null) {
            throw $this->createNotFoundException('Logement introuvable.');
        }

        $form = $this->createForm(PropertyFormType::class, $property);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $property->setUpdatedAt(new \DateTimeImmutable());
            $em->flush();

            $this->addFlash('success', 'Logement mis à jour.');

            return $this->redirectToRoute('app_admin_property_index');
        }

        return $this->render('admin/property/edit.html.twig', [
            'property' => $property,
            'form'     => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_property_delete', methods: ['POST'])]
    public function delete(string $id, Request $request, PropertyRepository $repository, EntityManagerInterface $em): Response
    {
        if (!Uuid::isValid($id)) {
            throw $this->createNotFoundException();
        }

        $property = $repository->find(Uuid::fromString($id));

        if ($property === null) {
            throw $this->createNotFoundException('Logement introuvable.');
        }

        if (!$this->isCsrfTokenValid('delete_property_' . $id, (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invalide.');

            return $this->redirectToRoute('app_admin_property_index');
        }

        $em->remove($property);
        $em->flush();

        $this->addFlash('success', 'Logement supprimé.');

        return $this->redirectToRoute('app_admin_property_index');
    }
}
