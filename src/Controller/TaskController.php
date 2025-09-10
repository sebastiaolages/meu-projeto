<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Task;
use Symfony\Component\HttpFoundation\Request;
use App\Form\TaskType;

final class TaskController extends AbstractController
{
    #[Route('/', name: 'homepage')]
    public function home(): Response
    {
        // Redireciona a raiz para /task
        return $this->redirectToRoute('app_task');
    }

    #[Route('/task', name: 'app_task')]
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {
        $order = $request->query->get('order', 'desc');       // ordenação
        $searchTitle = $request->query->get('search', null);  // pesquisa

        $repo = $entityManager->getRepository(Task::class);

        // Pesquisa
        if ($searchTitle) {
            $tasks = $repo->createQueryBuilder('t')
                ->where('t.title LIKE :title')
                ->setParameter('title', '%' . $searchTitle . '%')
                ->orderBy('t.createdAt', $order === 'asc' ? 'ASC' : 'DESC')
                ->getQuery()
                ->getResult();
        } else {
            // Buscar todas ordenadas
            $tasks = $repo->findBy([], ['createdAt' => $order === 'asc' ? 'ASC' : 'DESC']);
        }

        return $this->render('task/index.html.twig', [
            'tasks' => $tasks,
            'current_order' => $order,
            'search_title' => $searchTitle,
        ]);
    }

    #[Route('/new', name: 'app_task_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $task = new Task();
        $task->setCreatedAt(new \DateTime());

        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($task->isCompleted() === null) {
                $task->setIsCompleted(false);
            }

            $entityManager->persist($task);
            $entityManager->flush();


            $this->addFlash('success', 'Tarefa criada com sucesso!');
            return $this->redirectToRoute('app_task');
        }

        return $this->render('task/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/edit/{id}', name: 'app_task_edit')]
    public function edit(Request $request, EntityManagerInterface $entityManager, int $id): Response
    {
        $task = $entityManager->getRepository(Task::class)->find($id);

        if (!$task) {
            throw $this->createNotFoundException('Tarefa não encontrada');
        }

        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('app_task');
        }

        return $this->render('task/edit.html.twig', [
            'form' => $form->createView(),
            'task' => $task
        ]);
    }

    #[Route('/delete/{task}', name: 'app_task_delete')]
    public function delete(Task $task, EntityManagerInterface $em): Response
    {
        $em->remove($task);
        $em->flush();

        $this->addFlash('success', 'Tarefa eliminada!');
        return $this->redirectToRoute('app_task');
    }
}
