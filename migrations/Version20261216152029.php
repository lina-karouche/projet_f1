<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261216152029 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE infraction (id INT AUTO_INCREMENT NOT NULL, nom_course VARCHAR(150) NOT NULL, description VARCHAR(500) NOT NULL, date DATE NOT NULL, montant_amende INT DEFAULT NULL, points_penalite INT DEFAULT NULL, pilote_id INT DEFAULT NULL, ecurie_id INT DEFAULT NULL, INDEX IDX_C1A458F5F510AAE9 (pilote_id), INDEX IDX_C1A458F557F92A74 (ecurie_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE infraction ADD CONSTRAINT FK_C1A458F5F510AAE9 FOREIGN KEY (pilote_id) REFERENCES pilote (id)');
        $this->addSql('ALTER TABLE infraction ADD CONSTRAINT FK_C1A458F557F92A74 FOREIGN KEY (ecurie_id) REFERENCES ecurie (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE infraction DROP FOREIGN KEY FK_C1A458F5F510AAE9');
        $this->addSql('ALTER TABLE infraction DROP FOREIGN KEY FK_C1A458F557F92A74');
        $this->addSql('DROP TABLE infraction');
    }
}
