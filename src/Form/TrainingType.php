<?php

namespace App\Form;

use App\Entity\Training;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class TrainingType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre de la formation',
                'constraints' => [
                    new Assert\NotBlank(message: 'Le titre est obligatoire.'),
                    new Assert\Length(
                        min: 3,
                        max: 255,
                        minMessage: 'Le titre doit contenir au moins {{ limit }} caractères.',
                        maxMessage: 'Le titre ne peut pas contenir plus de {{ limit }} caractères.',
                    ),
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => [
                    'rows' => 5,
                ],
            ])
            ->add('durationHours', NumberType::class, [
                'label' => 'Durée (heures)',
                'constraints' => [
                    new Assert\NotBlank(message: 'La durée est obligatoire.'),
                    new Assert\Positive(message: 'La durée doit être un nombre positif.'),
                    new Assert\GreaterThan(
                        value: 0,
                        message: 'La durée doit être supérieure à 0.',
                    ),
                ],
            ])
            ->add('trainerName', TextType::class, [
                'label' => 'Nom du formateur',
                'required' => false,
            ])
            ->add('startDate', DateTimeType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text',
                'constraints' => [
                    new Assert\NotBlank(message: 'La date de début est obligatoire.'),
                ],
            ])
            ->add('status', TextType::class, [
                'label' => 'Statut',
                'required' => false,
                'attr' => [
                    'readonly' => true,
                ],
                'data' => 'draft',
            ])
            ->add('employees', EntityType::class, [
                'label' => 'Employés à inscrire',
                'class' => User::class,
                'choice_label' => function ($user) {
                    return $user->getName() ?? $user->getEmail();
                },
                'multiple' => true,
                'expanded' => true,
                'required' => false,
                'mapped' => false,
                'attr' => [
                    'class' => 'employees-checkboxes',
                ],
                'help' => 'Sélectionnez un ou plusieurs employés à inscrire automatiquement à cette formation.',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Training::class,
        ]);
    }
}

