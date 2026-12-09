<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Entity\Materiel;
use App\Form\MaterielType;
use App\Repository\MaterielRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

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

    #[Route('/nouveau', name: 'app_materiel_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $materiel = new Materiel();
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($materiel);
            $entityManager->flush();

            $this->addFlash('success', 'Le matériel a bien été ajouté.');

            return $this->redirectToRoute('app_materiel_show', ['id' => $materiel->getId()]);
        }

        return $this->render('materiel/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_materiel_show', requirements: ['id' => '\d+'])]
    public function show(Materiel $materiel): Response
    {
        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }

    #[Route('/{id}/modifier', name: 'app_materiel_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function edit(Materiel $materiel, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le matériel a bien été modifié.');

            return $this->redirectToRoute('app_materiel_show', ['id' => $materiel->getId()]);
        }

        return $this->render('materiel/edit.html.twig', [
            'materiel' => $materiel,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_materiel_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function delete(Materiel $materiel, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('supprimer' . $materiel->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($materiel);
            $entityManager->flush();

            $this->addFlash('success', 'Le matériel a bien été supprimé.');
        }

        return $this->redirectToRoute('app_materiel_index');
    }

    #[Route('/categorie/{id}', name: 'app_materiel_categorie', requirements: ['id' => '\d+'])]
    public function categorie(Categorie $categorie): Response
    {
        return $this->render('materiel/categorie.html.twig', [
            'categorie' => $categorie,
        ]);
    }
}