<?php

// src/DataFixtures/CategoryFixtures.php
namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;

class CategoryFixtures extends Fixture
{
    public const CATEGORY_REFERENCE = 'category-';

    public function load(ObjectManager $manager): void
    {
        $categories = ['Smartphone', 'Chargeur', 'Coque', 'Écouteur'];

        foreach ($categories as $i => $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);

            $this->addReference(self::CATEGORY_REFERENCE . $i, $category);
        }

        $manager->flush();
    }
}
