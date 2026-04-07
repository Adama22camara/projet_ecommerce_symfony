<?php

namespace App\DataFixtures;

use App\Entity\SubCategory;
use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class SubCategoryFixtures extends Fixture implements DependentFixtureInterface
{
    public const SUB_CATEGORY_REFERENCE = 'sub_category_';
    public const NB_SUB_CATEGORIES = 13; // total des sous-catégories

    public function load(ObjectManager $manager): void
    {
        $subCategories = [
            'Ordinateurs' => ['PC portable', 'PC fixe', 'MacBook'],
            'Périphériques' => ['Clavier', 'Souris', 'Écran'],
            'Stockage' => ['SSD', 'Disque dur', 'Clé USB'],
            'Réseau' => ['Routeur', 'Switch', 'Câble RJ45'],
            'Accessoires' => ['Casque', 'Sacoche', 'Webcam']
        ];

        $categoryNames = [
            'Ordinateurs',
            'Périphériques',
            'Stockage',
            'Réseau',
            'Accessoires'
        ];

        $i = 0;
        foreach ($subCategories as $categoryName => $subs) {
            $categoryIndex = array_search($categoryName, $categoryNames);

            /** @var Category $category */
            $category = $this->getReference(CategoryFixtures::CATEGORY_REFERENCE.$categoryIndex, Category::class);

            foreach ($subs as $subName) {
                $subCategory = new SubCategory();
                $subCategory->setNom($subName);
                $subCategory->setCategory($category);

                $manager->persist($subCategory);
                $this->addReference(self::SUB_CATEGORY_REFERENCE.$i, $subCategory);

                $i++;
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
        ];
    }
}