<?php

namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\SubCategory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class ProductFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        $products = [
            'PC portable' => ['Dell XPS 13', 'HP Spectre x360', 'Lenovo ThinkPad X1'],
            'PC fixe' => ['Dell Inspiron', 'HP Pavilion', 'Asus ROG'],
            'MacBook' => ['MacBook Air', 'MacBook Pro 14"', 'MacBook Pro 16"'],

            'Clavier' => ['Logitech MX Keys', 'Corsair K70', 'Razer BlackWidow'],
            'Souris' => ['Logitech G502', 'Razer DeathAdder', 'SteelSeries Rival 3'],
            'Écran' => ['Dell UltraSharp', 'Asus ProArt', 'Samsung Odyssey'],

            'SSD' => ['Samsung 970 Evo 1TB', 'Crucial MX500 500GB'],
            'Disque dur' => ['Seagate Barracuda 2TB', 'WD Blue 1TB'],
            'Clé USB' => ['SanDisk Ultra 128GB', 'Kingston DataTraveler 64GB'],

            'Routeur' => ['TP-Link Archer', 'Asus RT-AX88U'],
            'Switch' => ['Netgear GS108', 'TP-Link TL-SG105'],
            'Câble RJ45' => ['Câble Cat6 1m', 'Câble Cat6 5m'],

            'Casque' => ['HyperX Cloud II', 'Logitech G432'],
            'Sacoche' => ['Targus 15"', 'Amazon Basics 13"'],
            'Webcam' => ['Logitech C920', 'Microsoft LifeCam HD-3000']
        ];

        // Pré-charger les sub-catégories pour éviter la boucle
        $subCategoryMap = [];
        for ($i = 0; $i < SubCategoryFixtures::NB_SUB_CATEGORIES; $i++) {
            $subCategory = $this->getReference(SubCategoryFixtures::SUB_CATEGORY_REFERENCE.$i, SubCategory::class);
            $subCategoryMap[$subCategory->getNom()] = $subCategory;
        }

        foreach ($products as $subName => $productNames) {
            if (!isset($subCategoryMap[$subName])) continue;

            $subCategory = $subCategoryMap[$subName];

            foreach ($productNames as $name) {
                $product = new Product();
                $product->setNom($name);
                $product->setDescription($faker->text(150));
                $product->setPrix($faker->numberBetween(5000, 200000));
                $product->setStock(mt_rand(1, 100)); // par exemple
                $product->addSubCategory($subCategory);

                $manager->persist($product);
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            SubCategoryFixtures::class,
        ];
    }
}