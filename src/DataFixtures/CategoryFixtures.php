<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public const CATEGORY_REFERENCE = 'category_';

    public function load(ObjectManager $manager): void
    {

    $categories = [
        'Ordinateurs',
        'Périphériques',
        'Stockage',
        'Réseau',
        'Accessoires'
    ];

        foreach ($categories as $i => $name) {
            $category = new Category();
            $category->setNom($name);

            $manager->persist($category);

            $this->addReference(self::CATEGORY_REFERENCE.$i, $category);
        }

        $manager->flush();
    }
}