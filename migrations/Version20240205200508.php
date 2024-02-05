<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240205200508 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE poste_etudiant (id INT AUTO_INCREMENT NOT NULL, students_id INT NOT NULL, postes_id INT NOT NULL, cv LONGBLOB NOT NULL, statut VARCHAR(10) DEFAULT NULL, INDEX IDX_81010B851AD8D010 (students_id), INDEX IDX_81010B85E30A0B60 (postes_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE poste_etudiant ADD CONSTRAINT FK_81010B851AD8D010 FOREIGN KEY (students_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE poste_etudiant ADD CONSTRAINT FK_81010B85E30A0B60 FOREIGN KEY (postes_id) REFERENCES poste (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE poste_etudiant DROP FOREIGN KEY FK_81010B851AD8D010');
        $this->addSql('ALTER TABLE poste_etudiant DROP FOREIGN KEY FK_81010B85E30A0B60');
        $this->addSql('DROP TABLE poste_etudiant');
    }
}
