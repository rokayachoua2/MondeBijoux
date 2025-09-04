<?php
namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/categories')]
class CategoryController extends AbstractController
{
    #[Route('/', name: 'app_category_list')]
    public function index(CategoryRepository $categoryRepository, Request $request): Response
    {
        $page = max(1, (int) $request->query->get('page', 1));
        $limit = 6;

        $query = $categoryRepository->createQueryBuilder('c')
            ->where('c.deletedAt IS NULL')
            ->orderBy('c.id', 'DESC')
            ->getQuery();

        $paginator = new Paginator($query);
        $totalItems = count($paginator);
        $totalPages = ceil($totalItems / $limit);

        $categories = $query
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getResult();

        return $this->render('categories/categories.html.twig', [
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'title' => 'Liste des Catégories',
        ]);
    }

    #[Route('/new', name: 'app_category_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $category = new Category();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $category->setCreatedAt(new \DateTime());
            $em->persist($category);
            $em->flush();
            return $this->redirectToRoute('app_category_list');
        }

        return $this->render('categories/new.html.twig', [
            'form' => $form->createView(),
            'title' => 'Nouvelle Catégorie',
        ]);
    }

    #[Route('/{id}/edit', name: 'app_category_edit')]
    public function edit(Request $request, Category $category, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $category->setModifiedAt(new \DateTime());
            $em->flush();
            return $this->redirectToRoute('app_category_list');
        }

        return $this->render('categories/edit.html.twig', [
            'form' => $form->createView(),
            'title' => 'Modifier Catégorie',
        ]);
    }

    #[Route('/{id}/delete', name: 'app_category_delete')]
    public function delete(Category $category, EntityManagerInterface $em): Response
    {
        $em->remove($category);
        $em->flush();
        return $this->redirectToRoute('app_category_list');
    }
}
