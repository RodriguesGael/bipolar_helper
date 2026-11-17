<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261117100540 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }
    //Rajout d'une contrainte de date pour le calendrier d'humeur, 
    //évite qu'un patient ait deux humeur pour une meme date
    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE UNIQUE INDEX unique_patient_day ON mood (patient_id, day)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX unique_patient_day ON mood');
    }
}
