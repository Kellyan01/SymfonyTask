<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Task;
use App\Entity\User;
use App\Entity\Cat;
use App\Repository\TaskRepository;
use App\Repository\UserRepository;
use App\Repository\CatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\Encoder\DecoderInterface;

final class TaskController extends AbstractController
{
    #[Route('/task', name: 'app_task', methods : 'GET')]
    public function index(TaskRepository $taskRepository, NormalizerInterface $normalizer): Response
    {
        //Récupération de toutes les tâches
        $tasks = $taskRepository->findAll();
        //Strockage des tasks dans la méthode normalize
        $tasksNormalize = $normalizer->normalize($tasks);
        return $this->json($tasksNormalize,200,[]);
    }

    #[Route('/task', name: 'app_task_create', methods : 'POST')]
    public function create_task(Request $request, UserRepository $userRepository, CatRepository $catRepository, DecoderInterface $serializer, EntityManagerInterface $em):Response{
        $task_recup = $request->getContent();
        //décodage du json récupéré
        $data = $serializer->decode($task_recup, 'json');
        //récupération du user et de cat par leur id
        $user = $userRepository->find($data['id_user']['id']);
        $cat = $catRepository->find($data['id_cat']['id']);
        // //création de la nouvelle tâche
        $task=new Task();
        $task->setNameTask($data['name_task']);
        $task->setContentTask($data['content_task']);
        $task->setDateTask(new \DateTime());
        $task->setIdUser($user);
        $task->setIdCat($cat);
        // // //persist et flush
        // $em->persist($task);
        // $em->flush();
        //dd($task);
        return $this->json($task,200,[]);
    }
}
