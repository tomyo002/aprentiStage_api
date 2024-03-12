<?php

namespace App\Controller\Admin;

use App\Entity\TagPoste;
use App\Repository\PosteRepository;
use App\Repository\TagRepository;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class TagPosteCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return TagPoste::class;
    }


    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id'),
            AssociationField::new('tag')->setFormTypeOptions(
                [
                    'choice_label' => 'name',
                    'query_builder' => function (TagRepository $tagRepository) {
                        return $tagRepository->createQueryBuilder('t')
                            ->orderBy('t.name', 'ASC');
                    },
                ]
            )->formatValue(function ($value) {
                return $value?->getName();
            }),
            AssociationField::new('poste')->setFormTypeOptions(
                [
                    'choice_label' => 'label',
                    'query_builder' => function (PosteRepository $posteRepository) {
                        return $posteRepository->createQueryBuilder('p')
                            ->orderBy('p.label', 'ASC');
                    },
                ]
            )->formatValue(function ($value) {
                return $value?->getLabel();
            }),
        ];
    }

}
