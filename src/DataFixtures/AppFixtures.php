<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Materiel;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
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
        }

        $manager->flush();
    }
}