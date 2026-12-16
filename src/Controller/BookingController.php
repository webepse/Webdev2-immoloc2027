<?php

namespace App\Controller;

use App\Entity\Ad;
use App\Entity\Booking;
use App\Form\BookingType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class BookingController extends AbstractController
{
    #[Route('/ads/{slug}/book', name: 'booking_create')]
    #[IsGranted("ROLE_USER")]
    public function book(Request $request, EntityManagerInterface $manager, #[MapEntity(mapping: ['slug' => 'slug'])] Ad $ad): Response
    {
        $booking = new Booking();
        $form = $this->createForm(BookingType::class, $booking);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid())
        {
            // traitement -> ajouter le user et l'annonce
            $user = $this->getUser();
            $booking->setBooker($user)
                ->setAd($ad);
            if(!$booking->isBookableDates())
            {
                $this->addFlash(
                    'warning',
                    'Les dates que vous avez choisie ne peuvent être réservées: elles sont déjà prises!'
                );
            }else{
        
                $manager->persist($booking);
                $manager->flush();

                return $this->redirectToRoute('booking_show',[
                    'id'=>$booking->getId(),
                    'withAlert' => true
                ]);
            }
        }
        
        return $this->render('booking/book.html.twig', [
            'myForm' => $form->createView(),
            'ad' => $ad
        ]);
    }


     /**
     * Permet d'afficher la page d'une réservation
     *
     * @param Booking $booking
     * @return Response
    */
    #[Route("/booking/{id}", name:"booking_show")]
    #[IsGranted("ROLE_USER")]
    public function show(Booking $booking): Response
    {
        return $this->render("booking/show.html.twig",[
            'booking' => $booking
        ]);
    }
}
