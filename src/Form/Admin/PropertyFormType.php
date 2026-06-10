<?php

declare(strict_types=1);

namespace App\Form\Admin;

use App\Entity\CancellationPolicy;
use App\Entity\Property;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Positive;
use Symfony\Component\Validator\Constraints\PositiveOrZero;

class PropertyFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre',
                'constraints' => [new NotBlank()],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => ['rows' => 4],
            ])
            ->add('propertyType', ChoiceType::class, [
                'label' => 'Type de logement',
                'choices' => [
                    'Appartement' => 'apartment',
                    'Maison'      => 'house',
                    'Villa'       => 'villa',
                    'Studio'      => 'studio',
                    'Loft'        => 'loft',
                    'Chalet'      => 'cabin',
                    'Cottage'     => 'cottage',
                    'Autre'       => 'other',
                ],
                'constraints' => [new NotBlank()],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Brouillon' => 'draft',
                    'Publié'    => 'published',
                    'Archivé'   => 'archived',
                ],
                'constraints' => [new NotBlank()],
            ])
            ->add('host', EntityType::class, [
                'label' => 'Hôte',
                'class' => User::class,
                'choice_label' => 'userIdentifier',
                'constraints' => [new NotBlank()],
            ])
            ->add('cancellationPolicy', EntityType::class, [
                'label' => "Politique d'annulation",
                'class' => CancellationPolicy::class,
                'choice_label' => 'label',
                'constraints' => [new NotBlank()],
            ])
            ->add('maxGuests', IntegerType::class, [
                'label' => 'Voyageurs max.',
                'attr' => ['min' => 1],
                'constraints' => [new NotBlank(), new Positive()],
            ])
            ->add('bedrooms', IntegerType::class, [
                'label' => 'Chambres',
                'attr' => ['min' => 0],
                'constraints' => [new NotBlank(), new PositiveOrZero()],
            ])
            ->add('beds', IntegerType::class, [
                'label' => 'Lits',
                'attr' => ['min' => 1],
                'constraints' => [new NotBlank(), new Positive()],
            ])
            ->add('bathrooms', IntegerType::class, [
                'label' => 'Salles de bain',
                'attr' => ['min' => 0],
                'constraints' => [new NotBlank(), new PositiveOrZero()],
            ])
            ->add('pricePerNight', TextType::class, [
                'label' => 'Prix / nuit (€)',
                'attr' => ['type' => 'number', 'step' => '0.01', 'min' => '0'],
                'constraints' => [new NotBlank(), new Positive()],
            ])
            ->add('cleaningFee', TextType::class, [
                'label' => 'Frais de ménage (€)',
                'required' => false,
                'attr' => ['type' => 'number', 'step' => '0.01', 'min' => '0'],
            ])
            ->add('securityDeposit', TextType::class, [
                'label' => 'Dépôt de garantie (€)',
                'required' => false,
                'attr' => ['type' => 'number', 'step' => '0.01', 'min' => '0'],
            ])
            ->add('checkinTime', TimeType::class, [
                'label' => "Heure d'arrivée",
                'required' => false,
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('checkoutTime', TimeType::class, [
                'label' => 'Heure de départ',
                'required' => false,
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('instantBooking', CheckboxType::class, [
                'label' => 'Réservation instantanée',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Property::class,
        ]);
    }
}
