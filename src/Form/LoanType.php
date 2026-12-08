<?php

namespace App\Form;

use App\Entity\Item;
use App\Entity\Loan;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LoanType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('loanedAt', null, [
                'widget' => 'single_text',
                'label' => 'Geleend op',
                
            ])
            ->add('dueAt', null, [
                'widget' => 'single_text',
                'label' => 'Terug brengen op'

            ])
            ->add('returnedAt', null, [
                'widget' => 'single_text',
                'label' => 'Teruggebracht op'

            ])
        
            ->add('user', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'name',
                'label' => 'Student'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Loan::class,
        ]);
    }
}
