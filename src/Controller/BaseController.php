<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\AncienMotDePasse;
use App\Entity\User;
use App\Form\ChangerMotDePasseType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class BaseController extends AbstractController
{
    #[Route('/', name: 'app_accueil')]
    public function index(): Response
    {
        return $this->render('base/index.html.twig', [
        ]);
    }

    #[Route('/login', name: 'app_login')]
    public function contact(): Response
    {
        return $this->render('base/login.html.twig', [
        ]);
    }


    
    #[Route('/private-changer-mot-de-passe', name: 'app_changer_mot_de_passe')]
    public function changerMotDePasse(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $em): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $form = $this->createForm(ChangerMotDePasseType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $nouveau = $form->get('nouveauMotDePasse')->getData();

            // Le nouveau mot de passe est-il le mot de passe actuel ou un ancien ?
            $dejaUtilise = password_verify($nouveau, $user->getPassword());
            foreach ($user->getAncienMotDePasses() as $ancien) {
                if (password_verify($nouveau, $ancien->getHash())) {
                    $dejaUtilise = true;
                    break;
                }
            }

            if ($dejaUtilise) {
                $form->get('nouveauMotDePasse')->addError(
                    new FormError('Vous avez déjà utilisé ce mot de passe, choisissez-en un autre.')
                );
            } else {
                // On archive le hash actuel avant de le remplacer
                $ancien = new AncienMotDePasse();
                $ancien->setHash($user->getPassword());
                $ancien->setDateChangement(new \DateTime());
                $ancien->setUser($user);
                $em->persist($ancien);

                $user->setPassword($userPasswordHasher->hashPassword($user, $nouveau));
                $em->flush();

                $this->addFlash('notice', 'Mot de passe modifié.');
                return $this->redirectToRoute('app_accueil');
            }
        }

        return $this->render('base/changer-mot-de-passe.html.twig', [
            'form' => $form,
        ]);
    }


}
