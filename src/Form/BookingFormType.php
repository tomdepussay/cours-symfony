<?php

declare(strict_types=1);

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Range;

class BookingFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $today = new \DateTimeImmutable('today');

        $builder
            ->add('checkinDate', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'html5' => true,
                'constraints' => [
                    new NotBlank(message: 'Veuillez choisir une date d\'arrivée.'),
                    new GreaterThanOrEqual(value: $today, message: 'La date d\'arrivée ne peut pas être dans le passé.'),
                ],
                'attr' => ['min' => $today->format('Y-m-d')],
            ])
            ->add('checkoutDate', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'html5' => true,
                'constraints' => [
                    new NotBlank(message: 'Veuillez choisir une date de départ.'),
                ],
                'attr' => ['min' => $today->modify('+1 day')->format('Y-m-d')],
            ])
            ->add('guestsCount', IntegerType::class, [
                'constraints' => [
                    new NotBlank(message: 'Veuillez indiquer le nombre de voyageurs.'),
                    new Range(
                        min: 1,
                        max: $options['max_guests'],
                        notInRangeMessage: 'Le nombre de voyageurs doit être compris entre 1 et {{ max }}.',
                    ),
                ],
                'attr' => [
                    'min' => 1,
                    'max' => $options['max_guests'],
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => null]);
        $resolver->setRequired('max_guests');
        $resolver->setAllowedTypes('max_guests', 'int');
    }
}
