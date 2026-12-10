<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Entity\Pret;
use App\Form\PretType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Repository\PretRepository;

final class PretController extends AbstractController
{
    #[Route('/materiels/{id}/preter', name: 'app_pret_new', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function new(Materiel $materiel, Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$materiel->estDisponible()) {
            $this->addFlash('danger', 'Ce matériel est déjà emprunté.');

            return $this->redirectToRoute('app_materiel_show', ['id' => $materiel->getId()]);
        }

        $pret = new Pret();
        $pret->setMateriel($materiel);
        $pret->setDateDebut(new \DateTimeImmutable('today'));

        $form = $this->createForm(PretType::class, $pret);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($pret);
            $entityManager->flush();

            $this->addFlash('success', 'Le prêt a bien été enregistré.');

            return $this->redirectToRoute('app_materiel_show', ['id' => $materiel->getId()]);
        }

        return $this->render('pret/new.html.twig', [
            'materiel' => $materiel,
            'form' => $form,
        ]);
    }

    #[Route('/prets/{id}/retour', name: 'app_pret_retour', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function retour(Pret $pret, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('retour' . $pret->getId(), $request->getPayload()->getString('_token'))) {
            $pret->setDateRetour(new \DateTimeImmutable('today'));
            $entityManager->flush();

            $this->addFlash('success', 'Le retour a bien été enregistré.');
        }

        return $this->redirectToRoute('app_materiel_show', ['id' => $pret->getMateriel()->getId()]);
    }

    #[Route('/mes-prets', name: 'app_pret_mes_prets')]
    #[IsGranted('ROLE_USER')]
    public function mesPrets(PretRepository $pretRepository): Response
    {
        return $this->render('pret/mes_prets.html.twig', [
            'prets' => $pretRepository->findBy(
                ['emprunteur' => $this->getUser()],
                ['dateDebut' => 'DESC', 'id' => 'DESC']
            ),
        ]);
    }

    #[Route('/prets/retards', name: 'app_pret_retards')]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function retards(PretRepository $pretRepository): Response
    {
        return $this->render('pret/retards.html.twig', [
            'prets' => $pretRepository->findEnRetard(),
        ]);
    }
}