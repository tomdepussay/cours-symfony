<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Reservation;
use App\Form\BookingFormType;
use App\Repository\PropertyRepository;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

class BookingController extends AbstractController
{
    #[Route('/bookings', name: 'app_booking_history')]
    #[IsGranted('ROLE_USER')]
    public function history(ReservationRepository $repository): Response
    {
        $bookings = $repository->findByGuest($this->getUser());

        return $this->render('booking/history.html.twig', [
            'bookings' => $bookings,
        ]);
    }

    #[Route('/listing/{id}/book', name: 'app_booking_create')]
    #[IsGranted('ROLE_USER')]
    public function create(
        string $id,
        Request $request,
        PropertyRepository $propertyRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        if (!Uuid::isValid($id)) {
            throw $this->createNotFoundException();
        }

        $property = $propertyRepository->findOneForShow(Uuid::fromString($id));

        if ($property === null || $property->getStatus() !== 'published') {
            throw $this->createNotFoundException('Listing not found.');
        }

        $form = $this->createForm(BookingFormType::class, null, [
            'max_guests' => $property->getMaxGuests(),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();

            /** @var \DateTimeImmutable $checkin */
            $checkin = $data['checkinDate'];
            /** @var \DateTimeImmutable $checkout */
            $checkout = $data['checkoutDate'];

            if ($checkout <= $checkin) {
                $this->addFlash('error', 'La date de départ doit être après la date d\'arrivée.');
                return $this->render('booking/new.html.twig', [
                    'property' => $property,
                    'form' => $form,
                ]);
            }

            $nights = (int) $checkin->diff($checkout)->days;
            $nightsTotal = $nights * (float) $property->getPricePerNight();
            $cleaningFee = $property->getCleaningFee() ? (float) $property->getCleaningFee() : 0.0;
            $serviceFee = round($nightsTotal * 0.12, 2);
            $securityDeposit = $property->getSecurityDeposit() ? (float) $property->getSecurityDeposit() : null;
            $total = $nightsTotal + $cleaningFee + $serviceFee;

            $booking = new Reservation();
            $booking->setProperty($property);
            $booking->setGuest($this->getUser());
            $booking->setCheckinDate($checkin);
            $booking->setCheckoutDate($checkout);
            $booking->setGuestsCount($data['guestsCount']);
            $booking->setStatus('pending');
            $booking->setTotalPrice((string) $total);
            $booking->setCleaningFee($cleaningFee > 0 ? (string) $cleaningFee : null);
            $booking->setServiceFee((string) $serviceFee);
            $booking->setSecurityDeposit($securityDeposit !== null ? (string) $securityDeposit : null);
            $booking->setCurrency('EUR');

            $entityManager->persist($booking);
            $entityManager->flush();

            return $this->redirectToRoute('app_booking_confirmation', [
                'id' => $booking->getId(),
            ]);
        }

        return $this->render('booking/new.html.twig', [
            'property' => $property,
            'form' => $form,
        ]);
    }

    #[Route('/booking/{id}/confirmation', name: 'app_booking_confirmation')]
    #[IsGranted('ROLE_USER')]
    public function confirmation(
        string $id,
        ReservationRepository $repository,
    ): Response {
        if (!Uuid::isValid($id)) {
            throw $this->createNotFoundException();
        }

        $booking = $repository->findOneWithProperty(Uuid::fromString($id));

        if ($booking === null) {
            throw $this->createNotFoundException();
        }

        if ((string) $booking->getGuest()->getId() !== (string) $this->getUser()->getId()) {
            throw $this->createNotFoundException();
        }

        return $this->render('booking/confirmation.html.twig', [
            'booking' => $booking,
        ]);
    }
}
