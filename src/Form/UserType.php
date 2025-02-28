<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\LessThan;
use Symfony\Component\Validator\Constraints\Date;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
           
        ->add('nom', null, [
            'attr' => ['placeholder' => 'Entrez votre nom'],
            'label' => 'Nom',
        ])
        ->add('prenom', null, [
            'attr' => ['placeholder' => 'Entrez votre prénom'],
            'label' => 'Prénom',
        ])
        ->add('e_mail', EmailType::class, [
            'attr' => ['placeholder' => 'exemple@domaine.com'],
            'label' => 'Email',
        ])
            ->add('mdp', PasswordType::class, [ 
                'label' => 'Password',
                'attr' => ['placeholder' => 'Enter your password'],
                'required' => false, 
                'empty_data' => '', // 👈 Prevent null issues


            ])
            ->add('num_tel', TelType::class, [
                'attr' => ['placeholder' => 'Entrez votre numéro de téléphone'],
                'label' => 'Numéro de téléphone',
            ])
            ->add('adresse')
            ->add('photo_profil')
            ->add('roles', HiddenType::class, [ // Ajout du champ rôle caché
                'mapped' => false,
                'attr' => ['id' => 'roleInput']
            ]);
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}