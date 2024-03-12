<?php

namespace App\Controller\Admin;

use App\Entity\Entreprise;
use App\Entity\Poste;
use App\Entity\PosteEtudiant;
use App\Entity\Tag;
use App\Entity\TagPoste;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractDashboardController
{
    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {
        return $this->render('admin/index.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Sae4 01 Api');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkToCrud('Entreprise', 'fas fa-list', Entreprise::class);
        yield MenuItem::linkToCrud('Poste', 'fas fa-list', Poste::class);
        yield MenuItem::linkToCrud('PosteEtudiant', 'fas fa-list', PosteEtudiant::class);
        yield MenuItem::linkToCrud('Tag', 'fas fa-list', Tag::class);
        yield MenuItem::linkToCrud('TagPoste', 'fas fa-list', TagPoste::class);
        yield MenuItem::linkToCrud('User', 'fas fa-list', User::class);
    }

    public function configureAssets(): Assets
    {
        return Assets::new()->addCssFile('https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined');
    }
}
