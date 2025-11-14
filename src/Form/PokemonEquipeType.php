<?php

namespace App\Form;

use App\Entity\PokemonEquipe;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PokemonEquipeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('pokemonApiId', IntegerType::class, [
                'label' => 'ID Pokédex (1-1025)',
            ])
            ->add('surnom', TextType::class, [
                'label' => 'Surnom',
                'required' => false,
            ])
        ;
        // PAS de champ equipe, createdAt, id ici !
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PokemonEquipe::class,
        ]);
    }
}

