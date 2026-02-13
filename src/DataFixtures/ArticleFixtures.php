<?php
// src/DataFixtures/ArticleFixtures.php
namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Category;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class ArticleFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $articles = [
            ['iPhone 14', 'Smartphone Apple dernier modèle', 999, 0],
            ['Samsung Galaxy S23', 'Smartphone Samsung performant', 899, 0],
            ['Chargeur USB-C', 'Chargeur rapide pour smartphone', 25, 1],
            ['Coque iPhone 14', 'Coque protectrice en silicone', 30, 2],
            ['Écouteurs Bluetooth', 'Écouteurs sans fil de qualité', 75, 3],
        ];

        foreach ($articles as [$title, $desc, $price, $catIndex]) {
            $article = new Article();
            
            // ✅ Récupérer la catégorie avec la BONNE référence
            $category = $this->getReference(
                CategoryFixtures::CATEGORY_REFERENCE . $catIndex,
                Category::class
            );
            
            // ✅ Définir les propriétés
            $article->setTitle($title)
                    ->setDescription($desc)
                    ->setPrice($price)
                    ->setCategory($category); // ✅ Variable $category
            
            // ✅ IMPORTANT : Ajouter persist()
            $manager->persist($article);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [CategoryFixtures::class];
    }
}