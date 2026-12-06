<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\StockMovement;
use App\Entity\Supplier;
use App\Entity\User;
use App\Enum\MovementType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // Utilisateurs
        $admin = (new User())->setEmail('admin@monstock.local')->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        $user = (new User())->setEmail('user@monstock.local')->setRoles(['ROLE_USER']);
        $user->setPassword($this->hasher->hashPassword($user, 'user123'));
        $manager->persist($user);

        // Catégories
        $categories = [];
        foreach ([
            ['Informatique', 'Ordinateurs et accessoires'],
            ['Bureau', 'Fournitures de bureau'],
            ['Mobilier', 'Chaises, bureaux, rangements'],
        ] as [$name, $desc]) {
            $c = (new Category())->setName($name)->setDescription($desc);
            $manager->persist($c);
            $categories[$name] = $c;
        }

        // Fournisseurs
        $suppliers = [];
        foreach ([
            ['TechDistrib', 'contact@techdistrib.fr', '0102030405', '12 rue de Paris, 75001 Paris'],
            ['BureauPlus', 'ventes@bureauplus.fr', '0198765432', '5 avenue de Lyon, 69001 Lyon'],
            ['MeubleExpress', 'info@meubleexpress.fr', '0145678901', '8 rue Victor Hugo, 77000 Melun'],
        ] as [$name, $email, $phone, $address]) {
            $s = (new Supplier())->setName($name)->setEmail($email)->setPhone($phone)->setAddress($address);
            $manager->persist($s);
            $suppliers[$name] = $s;
        }

        // Produits
        $products = [];
        foreach ([
            ['Clavier sans fil', 'CLV-001', '29.90', 25, 5, 'Informatique', 'TechDistrib'],
            ['Souris ergonomique', 'SOU-001', '24.50', 3, 5, 'Informatique', 'TechDistrib'],
            ['Écran 24 pouces', 'ECR-001', '139.00', 12, 4, 'Informatique', 'TechDistrib'],
            ['Stylos (boîte de 50)', 'STY-001', '9.90', 80, 20, 'Bureau', 'BureauPlus'],
            ['Cahiers A4', 'CAH-001', '1.50', 2, 15, 'Bureau', 'BureauPlus'],
            ['Chaise de bureau', 'CHA-001', '89.00', 7, 3, 'Mobilier', 'MeubleExpress'],
            ['Bureau 120 cm', 'BUR-001', '119.00', 0, 2, 'Mobilier', 'MeubleExpress'],
        ] as [$name, $sku, $price, $qty, $min, $cat, $sup]) {
            $p = (new Product())
                ->setName($name)
                ->setDescription('Produit de test : ' . $name)
                ->setSku($sku)
                ->setPrice($price)
                ->setQuantity($qty)
                ->setMinQuantity($min)
                ->setCategory($categories[$cat])
                ->setSupplier($suppliers[$sup]);
            $manager->persist($p);
            $products[$sku] = $p;
        }

        // Mouvements de stock (historique de test)
        foreach ([
            ['CLV-001', MovementType::IN, 30, 'Réception commande fournisseur'],
            ['CLV-001', MovementType::OUT, 5, 'Vente'],
            ['SOU-001', MovementType::IN, 10, 'Réception commande fournisseur'],
            ['SOU-001', MovementType::OUT, 7, 'Vente'],
            ['CAH-001', MovementType::OUT, 18, 'Distribution interne'],
            ['BUR-001', MovementType::IN, 4, 'Réception commande fournisseur'],
            ['BUR-001', MovementType::OUT, 4, 'Vente'],
        ] as [$sku, $type, $qty, $reason]) {
            $m = (new StockMovement())
                ->setProduct($products[$sku])
                ->setType($type)
                ->setQuantity($qty)
                ->setReason($reason)
                ->setUser($admin);
            $manager->persist($m);
        }

        $manager->flush();
    }
}