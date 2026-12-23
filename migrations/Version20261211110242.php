<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261211110242 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE access (
            id INT AUTO_INCREMENT NOT NULL,
            status VARCHAR(255) NOT NULL,
            caregiver_id INT NOT NULL,
            patient_id INT NOT NULL,
            INDEX IDX_6692B5441946261 (caregiver_id),
            INDEX IDX_6692B546B899279 (patient_id),
            PRIMARY KEY (id)
        ) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE caregiver (
            id INT AUTO_INCREMENT NOT NULL,
            email VARCHAR(180) NOT NULL,
            roles JSON NOT NULL,
            password VARCHAR(255) NOT NULL,
            firstname VARCHAR(255) NOT NULL,
            lastname VARCHAR(255) NOT NULL,
            speciality VARCHAR(255) NOT NULL,
            workplace VARCHAR(255) NOT NULL,
            UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email),
            PRIMARY KEY (id)
        ) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE contact (
            id INT AUTO_INCREMENT NOT NULL,
            lastname VARCHAR(255) NOT NULL,
            speciality VARCHAR(255) NOT NULL,
            email VARCHAR(255) DEFAULT NULL,
            phone VARCHAR(255) DEFAULT NULL,
            patient_id INT NOT NULL,
            INDEX IDX_4C62E6386B899279 (patient_id),
            PRIMARY KEY (id)
        ) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE mood (
            id INT AUTO_INCREMENT NOT NULL,
            day DATE NOT NULL,
            value SMALLINT NOT NULL,
            comment VARCHAR(80) DEFAULT NULL,
            patient_id INT NOT NULL,
            UNIQUE INDEX unique_patient_day (patient_id, day),
            INDEX IDX_339AEF66B899279 (patient_id),
            PRIMARY KEY (id)
        ) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE patient (
            id INT AUTO_INCREMENT NOT NULL,
            email VARCHAR(180) NOT NULL,
            roles JSON NOT NULL,
            password VARCHAR(255) NOT NULL,
            firstname VARCHAR(255) NOT NULL,
            lastname VARCHAR(255) NOT NULL,
            UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email),
            PRIMARY KEY (id)
        ) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE treatment (
            id INT AUTO_INCREMENT NOT NULL,
            start_date DATE NOT NULL,
            medication VARCHAR(255) NOT NULL,
            intake_time VARCHAR(255) NOT NULL,
            comment VARCHAR(255) DEFAULT NULL,
            patient_id INT NOT NULL,
            INDEX IDX_98013C316B899279 (patient_id),
            PRIMARY KEY (id)
        ) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE messenger_messages (
            id BIGINT AUTO_INCREMENT NOT NULL,
            body LONGTEXT NOT NULL,
            headers LONGTEXT NOT NULL,
            queue_name VARCHAR(190) NOT NULL,
            created_at DATETIME NOT NULL,
            available_at DATETIME NOT NULL,
            delivered_at DATETIME DEFAULT NULL,
            INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id),
            PRIMARY KEY (id)
        )');

        // clés étrangères
        $this->addSql('ALTER TABLE access ADD CONSTRAINT FK_6692B5441946261
            FOREIGN KEY (caregiver_id) REFERENCES caregiver (id)');
        $this->addSql('ALTER TABLE access ADD CONSTRAINT FK_6692B546B899279
            FOREIGN KEY (patient_id) REFERENCES patient (id)');
        $this->addSql('ALTER TABLE contact ADD CONSTRAINT FK_4C62E6386B899279
            FOREIGN KEY (patient_id) REFERENCES patient (id)');
        $this->addSql('ALTER TABLE mood ADD CONSTRAINT FK_339AEF66B899279
            FOREIGN KEY (patient_id) REFERENCES patient (id)');
        $this->addSql('ALTER TABLE treatment ADD CONSTRAINT FK_98013C316B899279
            FOREIGN KEY (patient_id) REFERENCES patient (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE access DROP FOREIGN KEY FK_6692B5441946261');
        $this->addSql('ALTER TABLE access DROP FOREIGN KEY FK_6692B546B899279');
        $this->addSql('ALTER TABLE contact DROP FOREIGN KEY FK_4C62E6386B899279');
        $this->addSql('ALTER TABLE mood DROP FOREIGN KEY FK_339AEF66B899279');
        $this->addSql('ALTER TABLE treatment DROP FOREIGN KEY FK_98013C316B899279');
        $this->addSql('DROP TABLE access');
        $this->addSql('DROP TABLE caregiver');
        $this->addSql('DROP TABLE contact');
        $this->addSql('DROP TABLE mood');
        $this->addSql('DROP TABLE patient');
        $this->addSql('DROP TABLE treatment');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
