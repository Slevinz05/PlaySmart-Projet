<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Game;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GameType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', null, [
                'label' => 'Titre du jeu'
            ])
            ->add('description', null, [
                'label' => 'Description détaillée'
            ])
            ->add('nb_players_min', null, [
                'label' => 'Nombre de joueurs min.'
            ])
            ->add('nb_players_max', null, [
                'label' => 'Nombre de joueurs max.'
            ])
            ->add('duration', null, [
                'label' => 'Durée (en minutes)'
            ])
            ->add('age_min', null, [
                'label' => 'Âge minimum'
            ])
            ->add('category', null, [
                'label' => 'Catégorie de jeu'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Game::class,
        ]);
    }
}
