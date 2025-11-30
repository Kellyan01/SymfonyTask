<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Cat;
use App\Repository\CatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\Encoder\DecoderInterface;

final class CatController extends AbstractController
{
    #[Route('/cat', name: 'app_cat', methods:'GET')]
    public function index(CatRepository $catRepository): JsonResponse
    {
        $cat = $catRepository->findAll();
        dd($cat);
        // return $this->json([
        //     'message' => 'Welcome to your new controller!',
        //     'path' => 'src/Controller/CatController.php',
        // ]);
    }

    #[Route('/cat', name: 'app_cat_create', methods : 'POST')]
    public function create_cat(Request $request, DecoderInterface $serializer, EntityManagerInterface $em):Response{
        $cat_recup = $request->getContent();
        //décodage du json récupéré
        $data = $serializer->decode($cat_recup, 'json');
        // //création de la nouvelle tâche
        $cat=new Cat();
        $cat->setNameCat($data['name_cat']);
        //persist et flush
        $em->persist($cat);
        $em->flush();
        //dd($task);
        return $this->json($cat,200,[]);
    }
}
