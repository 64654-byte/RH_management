<?php

namespace App\Form;

use App\Entity\EmployeeProfile;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class EmployeeProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('phone', TextType::class, [
                'label' => 'Téléphone',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Ex: 06 12 34 56 78',
                ],
            ])
            ->add('address', TextareaType::class, [
                'label' => 'Adresse',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Adresse complète',
                ],
            ])
            ->add('hireDate', null, [
                'label' => 'Date d\'embauche',
                'required' => false,
                'widget' => 'single_text',
            ])
            ->add('department', TextType::class, [
                'label' => 'Département',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Ex: Ressources Humaines',
                ],
            ])
            ->add('position', TextType::class, [
                'label' => 'Poste',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Ex: Chef de projet',
                ],
            ])
            ->add('contractType', ChoiceType::class, [
                'label' => 'Type de contrat',
                'required' => false,
                'choices' => [
                    'CDI' => 'CDI',
                    'CDD' => 'CDD',
                    'CIVP' => 'CIVP',
                    'Stage' => 'stage',
                    'Alternance' => 'alternance',
                ],
            ])
            ->add('documents', TextType::class, [
                'label' => 'Chemin des documents (séparés par des virgules)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Chemin des fichiers séparés par des virgules',
                ],
                'help' => 'Entrez les chemins des documents séparés par des virgules (ex: /docs/cin.pdf,/docs/diplome.pdf)',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EmployeeProfile::class,
        ]);
    }
}
