<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\User;
use App\Entity\UserProfile;
use App\Form\Admin\UserFormType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

#[Route('/admin/users')]
#[IsGranted('ROLE_ADMIN')]
class UserController extends AbstractController
{
    #[Route('', name: 'app_admin_user_index', methods: ['GET'])]
    public function index(UserRepository $repository): Response
    {
        return $this->render('admin/user/index.html.twig', [
            'users' => $repository->findAllForAdmin(),
        ]);
    }

    #[Route('/new', name: 'app_admin_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $user = new User();
        $form = $this->createForm(UserFormType::class, $user, ['is_new' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPasswordHash($hasher->hashPassword($user, $form->get('plainPassword')->getData()));

            $profile = new UserProfile();
            $profile->setFirstName($form->get('firstName')->getData());
            $profile->setLastName($form->get('lastName')->getData());
            $profile->setBio($form->get('bio')->getData());
            $user->setProfile($profile);

            $em->persist($user);
            $em->persist($profile);
            $em->flush();

            $this->addFlash('success', 'Utilisateur créé avec succès.');

            return $this->redirectToRoute('app_admin_user_index');
        }

        return $this->render('admin/user/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_user_edit', methods: ['GET', 'POST'])]
    public function edit(string $id, Request $request, UserRepository $repository, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        if (!Uuid::isValid($id)) {
            throw $this->createNotFoundException();
        }

        $user = $repository->find(Uuid::fromString($id));

        if ($user === null) {
            throw $this->createNotFoundException('Utilisateur introuvable.');
        }

        $profile = $user->getProfile();

        $form = $this->createForm(UserFormType::class, $user, [
            'is_new' => false,
        ]);

        if ($profile !== null) {
            $form->get('firstName')->setData($profile->getFirstName());
            $form->get('lastName')->setData($profile->getLastName());
            $form->get('bio')->setData($profile->getBio());
        }

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            if ($plainPassword !== null && $plainPassword !== '') {
                $user->setPasswordHash($hasher->hashPassword($user, $plainPassword));
            }

            if ($profile !== null) {
                $profile->setFirstName($form->get('firstName')->getData());
                $profile->setLastName($form->get('lastName')->getData());
                $profile->setBio($form->get('bio')->getData());
            }

            $user->setUpdatedAt(new \DateTimeImmutable());
            $em->flush();

            $this->addFlash('success', 'Utilisateur mis à jour.');

            return $this->redirectToRoute('app_admin_user_index');
        }

        return $this->render('admin/user/edit.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_user_delete', methods: ['POST'])]
    public function delete(string $id, Request $request, UserRepository $repository, EntityManagerInterface $em): Response
    {
        if (!Uuid::isValid($id)) {
            throw $this->createNotFoundException();
        }

        $user = $repository->find(Uuid::fromString($id));

        if ($user === null) {
            throw $this->createNotFoundException('Utilisateur introuvable.');
        }

        if (!$this->isCsrfTokenValid('delete_user_' . $id, (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invalide.');

            return $this->redirectToRoute('app_admin_user_index');
        }

        $em->remove($user);
        $em->flush();

        $this->addFlash('success', 'Utilisateur supprimé.');

        return $this->redirectToRoute('app_admin_user_index');
    }
}
