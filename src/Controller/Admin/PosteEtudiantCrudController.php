<?php

namespace App\Controller\Admin;

use App\Entity\PosteEtudiant;
use App\Repository\PosteRepository;
use App\Repository\UserRepository;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class PosteEtudiantCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return PosteEtudiant::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('statut'),
            AssociationField::new('students')->setFormTypeOptions(
                [
                    'choice_label' => 'login',
                    'query_builder' => function (UserRepository $userRepository) {
                        return $userRepository->createQueryBuilder('e')
                            ->orderBy('e.login', 'ASC');
                    },
                ]
            )->formatValue(function ($value) {
                return $value?->getLogin();
            }),
            AssociationField::new('postes')->setFormTypeOptions(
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
