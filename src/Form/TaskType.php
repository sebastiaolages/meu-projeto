<?php

namespace App\Form;

use App\Entity\Task;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

class TaskType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
{
    $builder
        ->add('title', TextType::class, [
            'label' => 'Título',
            'attr' => [
                'placeholder' => 'Ex: Comprar leite',
                'class' => 'form-control'
            ]
        ])
        ->add('description', TextareaType::class, [
            'label' => 'Descrição',
            'required' => false,
            'attr' => [
                'rows' => 4,
                'class' => 'form-control'
            ]
        ])
        ->add('category', ChoiceType::class, [
            'label' => 'Categoria',
            'choices' => [
                'Pessoal' => 'pessoal',
                'Trabalho' => 'trabalho', 
                'Estudos' => 'estudos'
            ],
            'placeholder' => 'Seleciona uma categoria',
            'attr' => ['class' => 'form-select']
        ])
        ->add('dueDate', DateType::class, [
            'label' => 'Prazo',
            'required' => false,
            'widget' => 'single_text',
            'html5' => true,
            'attr' => ['class' => 'form-control']
        ])
        ->add('isCompleted', CheckboxType::class, [
            'label' => 'Concluída',
            'required' => false,
            'attr' => ['class' => 'form-check-input']
        ]);
}
}
