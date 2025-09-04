<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use App\Entity\User;
class LoginController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function login(
        

        #[CurrentUser] ?User $user,

        AuthenticationUtils $authenticationUtils): Response
    {
        
        if ($user) {
            return $this->redirectToRoute('app_dashboard');
        }
        
        $error = $authenticationUtils->getLastAuthenticationError();

        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('Cette méthode peut rester vide — elle est interceptée par le logout key du firewall.');
    }
}
