<?php

namespace App\Form;

use App\Entity\Category;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\Game;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

class CategoryType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
$builder
    ->add('name', null, [
        'label' => 'Nom de la Catégorie'
    ])
    ->add('games', EntityType::class, [
        'class' => Game::class,
        'choice_label' => 'title', // On affiche le titre des jeux
        'multiple' => true,        // Permet d'en choisir plusieurs
        'expanded' => true,        // TRUE = cases à cocher, FALSE = liste déroulante
        'by_reference' => false,   // OBLIGATOIRE pour que Symfony utilise addGame/removeGame
        'label' => 'Jeux appartenant à cette catégorie'
    ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Category::class,
        ]);
    }
}
