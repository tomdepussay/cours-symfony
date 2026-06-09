<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin', name: 'app_admin_')]
class AdminController extends AbstractController
{
    #[Route('', name: 'dashboard')]
    public function dashboard(): Response
    {
        $stats = [
            [
                'label'  => 'Utilisateurs',
                'value'  => '2 847',
                'change' => '+12 %',
                'trend'  => 'up',
                'icon'   => 'users',
                'color'  => 'blue',
            ],
            [
                'label'  => 'Logements actifs',
                'value'  => '1 234',
                'change' => '+5 %',
                'trend'  => 'up',
                'icon'   => 'home',
                'color'  => 'green',
            ],
            [
                'label'  => 'Réservations ce mois',
                'value'  => '456',
                'change' => '+8 %',
                'trend'  => 'up',
                'icon'   => 'calendar',
                'color'  => 'purple',
            ],
            [
                'label'  => 'Revenus ce mois',
                'value'  => '48 320 €',
                'change' => '+23 %',
                'trend'  => 'up',
                'icon'   => 'currency',
                'color'  => 'rose',
            ],
        ];

        $recentBookings = [
            [
                'id'       => '#R-0891',
                'guest'    => 'Alice Martin',
                'property' => 'Villa Azur — Nice',
                'dates'    => '12 - 17 juin',
                'amount'   => '780 €',
                'status'   => 'confirmed',
            ],
            [
                'id'       => '#R-0890',
                'guest'    => 'Thomas Dupont',
                'property' => 'Chalet Alpin — Chamonix',
                'dates'    => '10 - 15 juin',
                'amount'   => '1 050 €',
                'status'   => 'pending',
            ],
            [
                'id'       => '#R-0889',
                'guest'    => 'Sophie Bernard',
                'property' => 'Mas du Lubéron — Avignon',
                'dates'    => '8 - 12 juin',
                'amount'   => '528 €',
                'status'   => 'completed',
            ],
            [
                'id'       => '#R-0888',
                'guest'    => 'Julien Moreau',
                'property' => 'Surf House — Biarritz',
                'dates'    => '5 - 9 juin',
                'amount'   => '580 €',
                'status'   => 'cancelled',
            ],
            [
                'id'       => '#R-0887',
                'guest'    => 'Camille Petit',
                'property' => 'Bastide Provençale — Aix',
                'dates'    => '1 - 6 juin',
                'amount'   => '835 €',
                'status'   => 'confirmed',
            ],
        ];

        $recentUsers = [
            [
                'name'    => 'Marie Curie',
                'email'   => 'marie.curie@example.com',
                'role'    => 'Hôte',
                'date'    => '08 juin 2026',
                'status'  => 'active',
                'initials'=> 'MC',
            ],
            [
                'name'    => 'Jean Valjean',
                'email'   => 'jean.valjean@example.com',
                'role'    => 'Voyageur',
                'date'    => '07 juin 2026',
                'status'  => 'active',
                'initials'=> 'JV',
            ],
            [
                'name'    => 'Emma Watson',
                'email'   => 'emma.watson@example.com',
                'role'    => 'Hôte',
                'date'    => '06 juin 2026',
                'status'  => 'suspended',
                'initials'=> 'EW',
            ],
            [
                'name'    => 'Pierre Durand',
                'email'   => 'pierre.durand@example.com',
                'role'    => 'Voyageur',
                'date'    => '05 juin 2026',
                'status'  => 'active',
                'initials'=> 'PD',
            ],
            [
                'name'    => 'Lucie Fontaine',
                'email'   => 'lucie.fontaine@example.com',
                'role'    => 'Hôte',
                'date'    => '04 juin 2026',
                'status'  => 'active',
                'initials'=> 'LF',
            ],
        ];

        return $this->render('admin/dashboard/index.html.twig', [
            'stats'          => $stats,
            'recentBookings' => $recentBookings,
            'recentUsers'    => $recentUsers,
        ]);
    }
}
