<?php

namespace App\Form;

use App\Entity\TrainingEnrollment;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TrainingEnrollmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('status', ChoiceType::class, [
                'label' => 'Statut de l\'inscription',
                'choices' => [
                    'En attente' => 'pending',
                    'Approuvé' => 'approved',
                    'Refusé' => 'rejected',
                    'Terminé' => 'completed',
                ],
            ])
            ->add('certificationObtained', ChoiceType::class, [
                'label' => 'Certification obtenue',
                'choices' => [
                    'Oui' => true,
                    'Non' => false,
                ],
                'expanded' => true,
                'multiple' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TrainingEnrollment::class,
        ]);
    }
}
