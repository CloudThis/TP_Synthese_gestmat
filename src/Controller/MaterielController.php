<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Entity\Materiel;
use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materiels')]
final class MaterielController extends AbstractController
{
    #[Route('', name: 'app_materiel_index')]
    public function index(Request $request, MaterielRepository $materielRepository): Response
    {
        $q = trim($request->query->getString('q'));

        return $this->render('materiel/index.html.twig', [
            'materiels' => $materielRepository->findAvecCategorie($q),
            'q' => $q,
        ]);
    }

    #[Route('/{id}', name: 'app_materiel_show', requirements: ['id' => '\d+'])]
    public function show(Materiel $materiel): Response
    {
        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }

    #[Route('/categorie/{id}', name: 'app_materiel_categorie', requirements: ['id' => '\d+'])]
    public function categorie(Categorie $categorie): Response
    {
        return $this->render('materiel/categorie.html.twig', [
            'categorie' => $categorie,
        ]);
    }
}