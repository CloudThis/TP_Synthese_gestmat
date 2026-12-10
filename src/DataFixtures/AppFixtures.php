<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Materiel;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Entity\Pret;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // Catégories
        $categories = [];
        foreach (['Ordinateurs portables', 'Vidéoprojecteurs', 'Caméras', 'Kits Arduino'] as $nom) {
            $categorie = new Categorie();
            $categorie->setNom($nom);
            $manager->persist($categorie);
            $categories[$nom] = $categorie;
        }

        // Matériels : [nom, catégorie, description, date d'achat]
        $materiels = [
            ['Ordinateur portable Dell Latitude', 'Ordinateurs portables', 'Écran 14 pouces, 16 Go de RAM.', '2023-09-01'],
            ['Ordinateur portable HP ProBook', 'Ordinateurs portables', null, '2022-03-15'],
            ['Ordinateur portable Lenovo ThinkPad', 'Ordinateurs portables', 'Livré avec sa sacoche.', null],
            ['Vidéoprojecteur Epson EB-W06', 'Vidéoprojecteurs', 'Câble HDMI fourni.', '2021-11-20'],
            ['Vidéoprojecteur BenQ MW560', 'Vidéoprojecteurs', null, null],
            ['Caméra Sony HDR-CX405', 'Caméras', 'Avec trépied et carte SD 64 Go.', '2024-01-10'],
            ['Caméra GoPro Hero 11', 'Caméras', null, '2024-05-22'],
            ['Kit Arduino Uno Starter', 'Kits Arduino', 'Carte Uno, breadboard, LED et capteurs.', '2023-02-08'],
            ['Kit Arduino Mega', 'Kits Arduino', null, null],
            ['Kit Arduino capteurs IoT', 'Kits Arduino', 'Capteurs de température, humidité et mouvement.', '2025-10-03'],
        ];

        foreach ($materiels as $i => [$nom, $nomCategorie, $description, $dateAchat]) {
            $materiel = new Materiel();
            $materiel->setNom($nom);
            $materiel->setReference(sprintf('MAT-%04d', $i + 1)); // MAT-0001, MAT-0002…
            $materiel->setDescription($description);
            $materiel->setDateAchat($dateAchat ? new \DateTimeImmutable($dateAchat) : null);
            $materiel->setCategorie($categories[$nomCategorie]);
            $manager->persist($materiel);
            $listeMateriels[] = $materiel;
        }
        
        // Utilisateurs (mot de passe : motdepasse)
        $comptes = [
            'admin@gestmat.fr' => ['ROLE_ADMIN'],
            'gestion@gestmat.fr' => ['ROLE_GESTIONNAIRE'],
            'eleve@gestmat.fr' => [],
            'eleve2@gestmat.fr' => [],
        ];

        foreach ($comptes as $email => $roles) {
            $user = new User();
            $user->setEmail($email);
            $user->setRoles($roles);
            $user->setPassword($this->passwordHasher->hashPassword($user, 'motdepasse'));
            $manager->persist($user);
            $utilisateurs[$email] = $user;
        }

        // Prêts : [matériel, emprunteur, début, retour prévu, retour]
        $prets = [
            [$listeMateriels[0], 'eleve@gestmat.fr', '-20 days', '-10 days', '-12 days'], // rendu
            [$listeMateriels[5], 'eleve@gestmat.fr', '-3 days', '+7 days', null],        // en cours
            [$listeMateriels[7], 'eleve2@gestmat.fr', '-15 days', '-5 days', null],      // en retard
        ];

        foreach ($prets as [$materiel, $email, $debut, $prevue, $retour]) {
            $pret = new Pret();
            $pret->setMateriel($materiel);
            $pret->setEmprunteur($utilisateurs[$email]);
            $pret->setDateDebut(new \DateTimeImmutable($debut));
            $pret->setDateRetourPrevue(new \DateTimeImmutable($prevue));
            $pret->setDateRetour($retour ? new \DateTimeImmutable($retour) : null);
            $manager->persist($pret);
        }

        $manager->flush();
    }
}