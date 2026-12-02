<?php

namespace App\Controller;

use App\Entity\User;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    #[Route('/user/{slug}', name: 'user_show')]
    public function index(#[MapEntity(mapping: ['slug' => 'slug'])] User $user): Response
    {
        return $this->render('user/index.html.twig', [
            'user' => $user
        ]);
    }

    #[Route("/account", name: "account_index")]
    public function myAccount(): Response
    {
         return $this->render('user/index.html.twig', [
            'user' => $this->getUser()
        ]);
    }
}
