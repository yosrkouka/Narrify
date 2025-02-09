<?php
namespace App\Form;

use App\Entity\Donation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class DonationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de la donation',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
            ])
            ->add('type_don', ChoiceType::class, [
                'label' => 'Type de don',
                'choices' => [
                    'Soutien écrivain' => 'soutien_écrivain',
                    'Aide personnes en difficulté' => 'aide_personnes_difficulté',
                ],
            ])
            ->add('objectif_montant', NumberType::class, [
                'label' => 'Objectif de montant',
            ])
            ->add('montant_actuel', NumberType::class, [
                'label' => 'Montant actuel',
            ])
            ->add('date_debut', DateTimeType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text',
            ])
            ->add('date_fin', DateTimeType::class, [
                'label' => 'Date de fin',
                'widget' => 'single_text',
            ])
            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'En cours' => 'en_cours',
                    'Terminé' => 'terminé',
                    'Annulé' => 'annulé',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Donation::class,
        ]);
    }
}