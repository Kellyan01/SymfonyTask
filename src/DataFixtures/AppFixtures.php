<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Task;
use App\Entity\User;
use App\Entity\Cat;
use Faker;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create("fr_FR");

        // $product = new Product();
        // $manager->persist($product);
        $tasks = [];
        $users=[];
        $cats=[];
        for($i = 0; $i<100; $i++){
            $user = new User();
            $user->setNameUser($faker->name())
                    ->setFirstNameUser($faker->firstName())
                    ->setLoginUser($faker->userName())
                    ->setMdpUser($faker->password());
            $manager->persist($user);
            $users[]=$user;
        }
        for($i = 0; $i<50; $i++){
            $cat = new Cat();
            $cat->setNameCat($faker->word());
            $manager->persist($cat);
            $cats[]=$cat;
        }
        for($i = 0; $i<400; $i++){
            $task = new Task();
            $task->setNameTask($faker->sentence(3))
                    ->setContentTask($faker->paragraph(5))
                    ->setDateTask($faker->dateTimeBetween('-1 years','now'))
                    ->setIdUser($users[array_rand($users)])
                    ->setIdCat($cats[array_rand($cats)]);
            $manager->persist($task);
            $tasks[]=$task;
        }

        $manager->flush();
    }
}
