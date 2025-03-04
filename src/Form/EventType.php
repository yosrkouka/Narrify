<?php

namespace App\Form;

use App\Entity\Event;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\Type;

class EventType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre de l\'événement',
                'constraints' => [
                    new NotBlank(['message' => 'Le titre est obligatoire']),
                    new Length([
                        'min' => 3,
                        'max' => 100,
                        'minMessage' => 'Le titre doit contenir au moins {{ limit }} caractères',
                        'maxMessage' => 'Le titre ne peut pas dépasser {{ limit }} caractères'
                    ])
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez le titre de l\'événement',
                    'maxlength' => 100
                ]
            ])
            ->add('typeEvenement', ChoiceType::class, [
                'choices' => [
                    'Caritatif' => 'Caritatif',
                    'Sportif' => 'Sportif',
                    'Culturel' => 'Culturel',
                    'Éducatif' => 'Éducatif',
                    'Autre' => 'Autre'
                ],
                'expanded' => true,
                'multiple' => false,
                'label' => 'Type d\'événement',
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez sélectionner un type d\'événement'])
                ],
                'attr' => [
                    'class' => 'radio-group'
                ]
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'constraints' => [
                    new NotBlank(['message' => 'La description est obligatoire']),
                    new Length([
                        'min' => 10,
                        'minMessage' => 'La description doit contenir au moins {{ limit }} caractères'
                    ])
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Décrivez votre événement en détail...',
                    'rows' => 5,
                    'style' => 'resize: vertical;'
                ]
            ])
            ->add('date', DateTimeType::class, [
                'label' => 'Date et heure',
                'widget' => 'single_text',
                'constraints' => [
                    new NotBlank(['message' => 'La date est obligatoire']),
                    new GreaterThan([
                        'value' => 'today',
                        'message' => 'La date doit être ultérieure à aujourd\'hui'
                    ])
                ],
                'attr' => [
                    'class' => 'form-control',
                    'min' => (new \DateTime())->format('Y-m-d\TH:i')
                ]
            ])
            ->add('lieu', TextType::class, [
                'label' => 'Lieu',
                'constraints' => [
                    new NotBlank(['message' => 'Le lieu est obligatoire']),
                    new Length([
                        'min' => 3,
                        'minMessage' => 'Le lieu doit contenir au moins {{ limit }} caractères'
                    ])
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Adresse ou lieu de l\'événement'
                ]
            ])
            ->add('nbrParticipant', IntegerType::class, [
                'label' => 'Nombre de participants maximum',
                'constraints' => [
                    new NotBlank(['message' => 'Le nombre de participants est obligatoire']),
                    new Type([
                        'type' => 'integer',
                        'message' => 'Le nombre doit être un entier'
                    ]),
                    new GreaterThan([
                        'value' => 0,
                        'message' => 'Le nombre de participants doit être supérieur à 0'
                    ])
                ],
                'attr' => [
                    'class' => 'form-control',
                    'min' => 1,
                    'placeholder' => 'Nombre maximum de participants',
                    'step' => 1
                ]
            ])
            ->add('collectObjectif', NumberType::class, [
                'label' => 'Objectif de collecte (€)',
                'scale' => 2,
                'constraints' => [
                    new NotBlank(['message' => 'L\'objectif de collecte est obligatoire']),
                    new Type([
                        'type' => 'numeric',
                        'message' => 'Le montant doit être un nombre'
                    ]),
                    new GreaterThan([
                        'value' => 0,
                        'message' => 'L\'objectif doit être supérieur à 0'
                    ])
                ],
                'attr' => [
                    'class' => 'form-control',
                    'step' => '0.01',
                    'min' => '0',
                    'placeholder' => 'Montant objectif en euros',
                    'data-currency' => '€'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Event::class,
            'attr' => [
                'novalidate' => 'novalidate', // Désactive la validation HTML5 pour utiliser la validation Symfony
            ],
        ]);
    }
}
