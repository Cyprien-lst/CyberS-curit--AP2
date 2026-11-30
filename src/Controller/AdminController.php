<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ModifierUtilisateurType;
use App\Form\RegistrationFormType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class AdminController extends AbstractController
{
    #[Route('/admin-liste-utilisateurs', name: 'app_liste_utilisateurs')]
    public function listeUtilisateurs(UserRepository $userRepository): Response
    {
        $users = $userRepository->findBy([], ['dateInscription' => 'DESC']);

        return $this->render('admin/liste-utilisateurs.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/admin-historique-connexions/{id}', name: 'app_historique_connexions')]
    public function historiqueConnexions(User $user): Response
    {
        return $this->render('admin/historique-connexions.html.twig', [
            'user' => $user,
        ]);
    }
    
    #[Route('/admin-modifier-utilisateur/{id}', name: 'app_modifier_utilisateur')]
    public function modifierUtilisateur(Request $request, User $user, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ModifierUtilisateurType::class, $user);

        if ($request->isMethod('POST')) {
            $form->handleRequest($request);
            if ($form->isSubmitted() && $form->isValid()) {
                $em->persist($user);
                $em->flush();
                $this->addFlash('notice', 'Utilisateur modifié');

                return $this->redirectToRoute('app_liste_utilisateurs');
            }
        }

        return $this->render('admin/modifier-utilisateur.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin-supprimer-utilisateur/{id}', name: 'app_supprimer_utilisateur')]
    public function supprimerUtilisateur(Request $request, User $user, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('supprimer' . $user->getId(), $request->query->get('token'))
            && $user !== $this->getUser()) {
            $em->remove($user);
            $em->flush();
            $this->addFlash('notice', 'Utilisateur supprimé');
        }

        return $this->redirectToRoute('app_liste_utilisateurs');
    }

    #[Route('/admin-ajouter-utilisateur', name: 'app_ajouter_utilisateur')]
    public function ajouterUtilisateur(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $em): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword($userPasswordHasher->hashPassword($user, $form->get('plainPassword')->getData()));
            $user->setDateInscription(new \DateTime());
            $em->persist($user);
            $em->flush();
            $this->addFlash('notice', 'Utilisateur ajouté');

            return $this->redirectToRoute('app_liste_utilisateurs');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}