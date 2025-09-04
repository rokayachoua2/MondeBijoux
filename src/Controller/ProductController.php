<?php
namespace App\Controller;

use App\Entity\Product;
use App\Entity\Category;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Knp\Component\Pager\PaginatorInterface;

#[Route('/product')]
class ProductController extends AbstractController
{
    #[Route('', name: 'app_product_list')]
    public function list(Request $request, EntityManagerInterface $em, PaginatorInterface $paginator): Response
    {
        $query = $em->getRepository(Product::class)->createQueryBuilder('p')->getQuery();

        $products = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            5
        );

        return $this->render('products/list.html.twig', ['products' => $products]);
    }

    #[Route('/new', name: 'app_product_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $categories = $em->getRepository(Category::class)->findAll();
        $errors = [];
        $data = ['name'=>'', 'price'=>'', 'quantity'=>'', 'category'=>'', 'status'=>true, 'description'=>''];

        if ($request->isMethod('POST')) {
            $data['name'] = trim($request->request->get('name'));
            $data['price'] = trim($request->request->get('price'));
            $data['quantity'] = trim($request->request->get('quantity'));
            $data['category'] = $request->request->get('category');
            $data['status'] = $request->request->get('status') ? true : false;
            $data['description'] = trim($request->request->get('description'));

            // Validation
            if (!$data['name']) $errors['name'] = "Le nom ne doit pas être vide.";
            elseif (strlen($data['name']) < 3) $errors['name'] = "Le nom doit contenir au moins 3 caractères.";

            if (!$data['price']) $errors['price'] = "Le prix est obligatoire.";
            elseif (!is_numeric($data['price']) || $data['price'] <= 0) $errors['price'] = "Le prix doit être un nombre positif.";

            if (!$data['quantity']) $errors['quantity'] = "La quantité est obligatoire.";
            elseif (!ctype_digit($data['quantity'])) $errors['quantity'] = "La quantité doit être un entier.";

            if (!$data['category']) $errors['category'] = "Veuillez sélectionner une catégorie.";

            if (!is_bool($data['status'])) $errors['status'] = "Le statut doit être vrai ou faux.";

            if (empty($errors)) {
                $product = new Product();
                $product->setName($data['name']);
                $product->setPrice((float)$data['price']);
                $product->setQuantity((int)$data['quantity']);
                $product->setCategory($em->getRepository(Category::class)->find($data['category']));
                $product->setStatus($data['status']);
                $product->setDescription($data['description']);
                $product->setCreatedAt(new \DateTime());

                $em->persist($product);
                $em->flush();

                return $this->redirectToRoute('app_product_list');
            }
        }

        return $this->render('products/new.html.twig', [
            'categories' => $categories,
            'errors' => $errors,
            'data' => $data,
        ]);
    }

    #[Route('/edit/{id}', name: 'app_product_edit')]
    public function edit(Request $request, EntityManagerInterface $em, int $id): Response
    {
        $product = $em->getRepository(Product::class)->find($id);
        if (!$product) throw $this->createNotFoundException('Produit non trouvé');

        $categories = $em->getRepository(Category::class)->findAll();
        $errors = [];
        $data = [
            'name' => $product->getName(),
            'price' => $product->getPrice(),
            'quantity' => $product->getQuantity(),
            'category' => $product->getCategory()?->getId(),
            'status' => $product->isStatus(),
            'description' => $product->getDescription(),
        ];

        if ($request->isMethod('POST')) {
            $data['name'] = trim($request->request->get('name'));
            $data['price'] = trim($request->request->get('price'));
            $data['quantity'] = trim($request->request->get('quantity'));
            $data['category'] = $request->request->get('category');
            $data['status'] = $request->request->get('status') ? true : false;
            $data['description'] = trim($request->request->get('description'));

            // Validation
            if (!$data['name']) $errors['name'] = "Le nom ne doit pas être vide.";
            elseif (strlen($data['name']) < 3) $errors['name'] = "Le nom doit contenir au moins 3 caractères.";

            if (!$data['price']) $errors['price'] = "Le prix est obligatoire.";
            elseif (!is_numeric($data['price']) || $data['price'] <= 0) $errors['price'] = "Le prix doit être un nombre positif.";

            if (!$data['quantity']) $errors['quantity'] = "La quantité est obligatoire.";
            elseif (!ctype_digit($data['quantity'])) $errors['quantity'] = "La quantité doit être un entier.";

            if (!$data['category']) $errors['category'] = "Veuillez sélectionner une catégorie.";

            if (!is_bool($data['status'])) $errors['status'] = "Le statut doit être vrai ou faux.";

            if (empty($errors)) {
                $product->setName($data['name']);
                $product->setPrice((float)$data['price']);
                $product->setQuantity((int)$data['quantity']);
                $product->setCategory($em->getRepository(Category::class)->find($data['category']));
                $product->setStatus($data['status']);
                $product->setDescription($data['description']);
                $product->setModifiedAt(new \DateTime());

                $em->flush();
                return $this->redirectToRoute('app_product_list');
            }
        }

        return $this->render('products/edit.html.twig', [
            'categories' => $categories,
            'errors' => $errors,
            'data' => $data,
        ]);
    }

    #[Route('/delete/{id}', name: 'app_product_delete')]
    public function delete(EntityManagerInterface $em, int $id): Response
    {
        $product = $em->getRepository(Product::class)->find($id);
        if ($product) {
            $em->remove($product);
            $em->flush();
        }

        return $this->redirectToRoute('app_product_list');
    }
}
