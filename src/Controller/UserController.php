<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\User;
use App\Repository\TaskRepository;
use App\Repository\UserRepository;
use App\Repository\CatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Encoder\DecoderInterface;

final class UserController extends AbstractController
{
    #[Route('/user', name: 'app_user', methods:'GET')]
    public function index(UserRepository $userRepository): Response
    {
        $user = $userRepository->findAll();
        $json = json_encode($user);
        dd($json);
        /*return $this->json([
            'message' => 'Welcome to your new controller!',
            'path' => 'src/Controller/UserController.php',
        ]);*/
    }

    #[Route('/user2', name: 'app_user2', methods:'GET')]
    public function index2(UserRepository $userRepository): Response
    {
        $user = $userRepository->findAll();
        var_dump($user);
        return new Response();
        /*return $this->json([
            'message' => 'Welcome to your new controller!',
            'path' => 'src/Controller/UserController.php',
        ]);*/
    }

    #[Route('/user', name: 'app_task_create', methods : 'POST')]
    public function create_task(Request $request, UserRepository $userRepository, SerializerInterface $serializer, EntityManagerInterface $em):Response{
        $user_recup = $request->getContent();
        //décodage du json récupéré
        $data = $serializer->deserialize($user_recup, User::class, 'json');
        // //création du nouvel user
        $user=new User();
        $user->setNameUser($data->getNameUser());
        $user->setFirstNameUser($data->getFirstnameUser());
        $user->setLoginUser($data->getLoginUser());
        $user->setMdpUser($data->getMdpUser());
        //persist et flush
        $em->persist($user);
        $em->flush();
        //dd($task);
        return $this->json($user,200,[]);
    }
}
