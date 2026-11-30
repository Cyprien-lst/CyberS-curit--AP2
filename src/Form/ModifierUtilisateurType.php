<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class ModifierUtilisateurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'attr' => ['class' => 'form-control'],
                'label_attr' => ['class' => 'fw-bold'],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez saisir un email']),
                    new Email(['message' => 'Email invalide']),
                ],
            ])
            ->add('nom', TextType::class, [
                'attr' => ['class' => 'form-control'],
                'label_attr' => ['class' => 'fw-bold'],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez saisir un nom']),
                    new Length(['min' => 2, 'max' => 100]),
                    new Regex(['pattern' => "/^[\p{L}' -]+$/u", 'message' => 'Caractères non autorisés']),
                ],
            ])
            ->add('prenom', TextType::class, [
                'attr' => ['class' => 'form-control'],
                'label_attr' => ['class' => 'fw-bold'],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez saisir un prénom']),
                    new Length(['min' => 2, 'max' => 100]),
                    new Regex(['pattern' => "/^[\p{L}' -]+$/u", 'message' => 'Caractères non autorisés']),
                ],
            ])
            ->add('adresse', TextType::class, [
                'attr' => ['class' => 'form-control'],
                'label_attr' => ['class' => 'fw-bold'],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez saisir une adresse']),
                    new Length(['max' => 255]),
                ],
            ])
            ->add('ville', TextType::class, [
                'attr' => ['class' => 'form-control'],
                'label_attr' => ['class' => 'fw-bold'],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez saisir une ville']),
                    new Length(['min' => 2, 'max' => 100]),
                    new Regex(['pattern' => "/^[\p{L}' -]+$/u", 'message' => 'Caractères non autorisés']),
                ],
            ])
            ->add('codePostal', TextType::class, [
                'attr' => ['class' => 'form-control'],
                'label_attr' => ['class' => 'fw-bold'],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez saisir un code postal']),
                    new Regex(['pattern' => '/^\d{5}$/', 'message' => 'Le code postal doit contenir 5 chiffres']),
                ],
            ])
            ->add('roles', ChoiceType::class, [
                'choices' => [
                    'Utilisateur' => 'ROLE_USER',
                    'Modérateur' => 'ROLE_MOD',
                    'Administrateur' => 'ROLE_ADMIN',
                ],
                'multiple' => true,
                'expanded' => true,
                'label_attr' => ['class' => 'fw-bold mt-2'],
            ])
            ->add('suspendu', CheckboxType::class, [
                'required' => false,
                'label' => 'Compte suspendu',
                'label_attr' => ['class' => 'fw-bold'],
            ])
            ->add('enregistrer', SubmitType::class, [
                'attr' => ['class' => 'btn btn-primary mt-3'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}