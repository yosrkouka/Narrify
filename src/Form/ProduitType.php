<?php

namespace App\Form;

use App\Entity\Produit;
use App\Entity\Commande;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;





class ProduitType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('description')
            ->add('prix')
            ->add('categories', ChoiceType::class, [
                'choices' => [
                    'Vêtements' => 'vetements',
                    'accessoires' => 'accessoires',
                    'livre' => 'livre'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le type du club est obligatoire.',
                    ]),
                ],
            ])
            ->add('quantite')
            ->add('image', FileType::class, [
                'label' => 'Image (JPG, JPEG, PNG file)',
                'mapped' => false, // This field is not mapped to an entity property
                'required' => false, // It's not required, so user can submit without selecting an image
            
                ],

            )
            ->add('Commande', EntityType::class, [
                'class' => Commande::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Produit::class,
        ]);
    }
}
