<?php

namespace App\Form;

use App\Entity\Commande;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;


class CommandeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('adresse_livraison')
            ->add('mode_paiement', ChoiceType::class, [
                'choices' => [
                    'espéce' => 'ESPECE',
                    'Carte bancaire' => 'CARTE_BANCAIRE'
                ],])
            ->add('date_livraison_estimee', null, [
                'widget' => 'single_text',
            ])
            ->add('date_commande', null, [
                'widget' => 'single_text',
            ])
            ->add('total')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Commande::class,
        ]);
    }
}
