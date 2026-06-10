<?php

namespace App\Form;

use App\Entity\Note;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class NoteFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $currentNote = $options['current_note'];

        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre',
                'attr' => ['placeholder' => 'Titre de la note'],
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Contenu',
                'attr' => ['rows' => 10, 'placeholder' => 'Contenu de la note...'],
            ])
            ->add('isPublic', CheckboxType::class, [
                'label' => 'Note publique',
                'required' => false,
            ])
            ->add('notePassword', TextType::class, [
                'label' => 'Mot de passe (2 lettres + 2 chiffres, ex: AB12)',
                'required' => false,
                'attr' => ['placeholder' => 'AA00', 'maxlength' => 4],
                'constraints' => [
                    new Regex(
                        pattern: '/^[A-Za-z]{2}\d{2}$/',
                        message: 'Le mot de passe doit être composé de 2 lettres et 2 chiffres (ex: AA00)'
                    ),
                ],
            ])
            ->add('linkedNotes', EntityType::class, [
                'class' => Note::class,
                'choice_label' => 'title',
                'multiple' => true,
                'expanded' => false,
                'required' => false,
                'label' => 'Notes liées',
                'query_builder' => function (\App\Repository\NoteRepository $repo) use ($currentNote) {
                    $qb = $repo->createQueryBuilder('n');
                    if ($currentNote !== null) {
                        $qb->andWhere('n.id != :id')->setParameter('id', $currentNote->getId());
                    }
                    return $qb->orderBy('n.title', 'ASC');
                },
                'attr' => ['class' => 'select-multiple'],
            ])
        ;

        $builder->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event) {
            $note = $event->getData();
            if ($note instanceof Note && $note->isPublic()) {
                $note->setNotePassword(null);
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Note::class,
            'current_note' => null,
        ]);
    }
}
