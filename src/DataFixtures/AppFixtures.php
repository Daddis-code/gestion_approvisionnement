<?php

namespace App\DataFixtures;

use App\Entity\Fournisseur;
use App\Entity\Approvisionnement;
use App\Entity\Article;
use App\Entity\LigneApprovisionnement;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Fournisseurs
        $f1 = new Fournisseur();
        $f1->setNom('Textiles Dakar SARL');

        $f2 = new Fournisseur();
        $f2->setNom('Mercerie Centrale');

        $manager->persist($f1);
        $manager->persist($f2);

        // Articles
        $articles = [];
        foreach (['Tissu coton', 'Fil polyester', 'Boutons', 'Fermeture éclair'] as $nom) {
            $article = new Article();
            $article->setNom($nom);
            $manager->persist($article);
            $articles[] = $article;
        }

        // Approvisionnement
        $app = new Approvisionnement();
        $app->setReference('APP-2023-001');
        $app->setDate(new \DateTime('2023-04-15'));
        $app->setStatut('Reçu');
        $app->setMontantTotal(750000);
        $app->setFournisseur($f1);

        $manager->persist($app);

        // Lignes d'approvisionnement
        foreach (array_slice($articles, 0, 3) as $article) {
            $ligne = new LigneApprovisionnement();
            $ligne->setArticle($article);
            $ligne->setQuantite(rand(5, 20));
            $ligne->setApprovisionnement($app);

            $manager->persist($ligne);
        }

        $manager->flush();
    }
}
