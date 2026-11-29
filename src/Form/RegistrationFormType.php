<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Validator\Constraints\NotCompromisedPassword;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'empty_data' => '',
                'attr' => ['class' => 'form-control', 'maxlength' => 100],
                'label_attr' => ['class' => 'fw-bold'],
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir votre nom.'),
                    new Length(
                        min: 2,
                        max: 100,
                        minMessage: 'Le nom doit contenir au moins {{ limit }} caractères.',
                        maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.',
                    ),
                    new Regex(
                        pattern: "/^[\p{L}\s'\-]+$/u",
                        message: 'Le nom ne peut contenir que des lettres, espaces, tirets et apostrophes.',
                    ),
                ],
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'empty_data' => '',
                'attr' => ['class' => 'form-control', 'maxlength' => 100],
                'label_attr' => ['class' => 'fw-bold'],
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir votre prénom.'),
                    new Length(
                        min: 2,
                        max: 100,
                        minMessage: 'Le prénom doit contenir au moins {{ limit }} caractères.',
                        maxMessage: 'Le prénom ne peut pas dépasser {{ limit }} caractères.',
                    ),
                    new Regex(
                        pattern: "/^[\p{L}\s'\-]+$/u",
                        message: 'Le prénom ne peut contenir que des lettres, espaces, tirets et apostrophes.',
                    ),
                ],
            ])
            ->add('adresse', TextType::class, [
                'label' => 'Adresse',
                'empty_data' => '',
                'attr' => ['class' => 'form-control', 'maxlength' => 255],
                'label_attr' => ['class' => 'fw-bold'],
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir votre adresse.'),
                    new Length(
                        min: 5,
                        max: 255,
                        minMessage: "L'adresse doit contenir au moins {{ limit }} caractères.",
                        maxMessage: "L'adresse ne peut pas dépasser {{ limit }} caractères.",
                    ),
                ],
            ])
            ->add('ville', TextType::class, [
                'label' => 'Ville',
                'empty_data' => '',
                'attr' => ['class' => 'form-control', 'maxlength' => 100],
                'label_attr' => ['class' => 'fw-bold'],
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir votre ville.'),
                    new Length(
                        max: 100,
                        maxMessage: 'La ville ne peut pas dépasser {{ limit }} caractères.',
                    ),
                    new Regex(
                        pattern: "/^[\p{L}\s'\-]+$/u",
                        message: 'La ville ne peut contenir que des lettres, espaces, tirets et apostrophes.',
                    ),
                ],
            ])
            ->add('codePostal', TextType::class, [
                'label' => 'Code postal',
                'empty_data' => '',
                'attr' => ['class' => 'form-control', 'maxlength' => 5, 'inputmode' => 'numeric'],
                'label_attr' => ['class' => 'fw-bold'],
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir votre code postal.'),
                    new Regex(
                        pattern: '/^\d{5}$/',
                        message: 'Le code postal doit contenir exactement 5 chiffres.',
                    ),
                ],
            ])
            ->add('email', EmailType::class, [
                'attr' => ['class' => 'form-control'],
                'label_attr' => ['class' => 'fw-bold'],
            ])






            ->add('plainPassword', PasswordType::class, [
                // instead of being set onto the object directly,
                // this is read and encoded in the controller
                'mapped' => false,
                'label_attr' => ['class' => 'fw-bold'],
                'attr' => ['autocomplete' => 'new-password', 'class' => 'form-control'],
                'constraints' => [
                    new NotBlank(message: 'Please enter a password'),
                    new Length(
                        min: 6,
                        minMessage: 'Your password should be at least {{ limit }} characters',
                        // max length allowed by Symfony for security reasons
                        max: 4096,
                    ),
                ],
            ])



            ->add('plainPassword', PasswordType::class, [
                // instead of being set onto the object directly,
                // this is read and encoded in the controller
                'mapped' => false,
                'label' => 'Mot de passe',
                'help' => '12 caractères minimum, avec une minuscule, une majuscule, un chiffre et un caractère spécial.',
                'label_attr' => ['class' => 'fw-bold'],
                'attr' => ['autocomplete' => 'new-password', 'class' => 'form-control'],
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir un mot de passe.'),
                    new Length(
                        min: 12,
                        minMessage: 'Votre mot de passe doit contenir au moins {{ limit }} caractères.',
                        // max length allowed by Symfony for security reasons
                        max: 4096,
                    ),
                    new Regex(
                        pattern: '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z\d]).+$/',
                        message: 'Il faut au moins une minuscule, une majuscule, un chiffre et un caractère spécial.',
                    ),
                    new NotCompromisedPassword(
                        message: 'Ce mot de passe a déjà fuité dans une fuite de données, choisissez-en un autre.',
                        skipOnError: true,
                    ),
                ],
            ])



            ->add('agreeTerms', CheckboxType::class, [
                'mapped' => false,
                'data' => false,
                'constraints' => [
                    new IsTrue(message: 'You should agree to our terms.'),
                ],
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