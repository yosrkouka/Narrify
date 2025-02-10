<?php

namespace App\Form;

use App\Entity\Chapter;
use App\Entity\Story;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use FOS\CKEditorBundle\Form\Type\CKEditorType;

class ChapterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('tag')
        ->add('content', CKEditorType::class, [
            'config' => [
                'toolbar' => 'full', // You can use 'basic' if you need fewer options
                'enterMode' => 'CKEDITOR.ENTER_BR',  // Avoid <p> tags, use <br>
                'shiftEnterMode' => 'CKEDITOR.ENTER_P', // Shift+Enter uses <p>
                'forcePasteAsPlainText' => true, // Remove unnecessary styles
                'removePlugins' => 'elementspath', // Hide element path at bottom
                'allowedContent' => true, // Allows only necessary HTML tags
                'extraAllowedContent' => 'strong em u; a[!href]', // Allow specific formatting
                'removeFormatAttributes' => true, // Avoid unwanted attributes
                'extraPlugins' => 'autogrow', // Makes editor auto-adjust height
                'autoGrow_minHeight' => 300, // Minimum height
            ],
        ])
        ->add('choices', EntityType::class, [
            'class' => Chapter::class,
            'choice_label' => 'tag',
            'multiple' => true,
            'expanded' => true,
        ])
        ->add('story', EntityType::class, [
            'class' => Story::class,
            'choice_label' => 'id',
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Chapter::class,
        ]);
    }
}
