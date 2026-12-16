<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261216140055 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE ecurie (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, moteur_id INT NOT NULL, UNIQUE INDEX UNIQ_B51A9B7E6BF4B111 (moteur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE moteur (id INT AUTO_INCREMENT NOT NULL, marque VARCHAR(100) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pilote (id INT AUTO_INCREMENT NOT NULL, prenom VARCHAR(50) NOT NULL, nom VARCHAR(150) NOT NULL, points INT NOT NULL, date_debut_f1 DATE NOT NULL, titulaire TINYINT NOT NULL, statut VARCHAR(20) NOT NULL, ecurie_id INT NOT NULL, INDEX IDX_6A3254DD57F92A74 (ecurie_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE ecurie ADD CONSTRAINT FK_B51A9B7E6BF4B111 FOREIGN KEY (moteur_id) REFERENCES moteur (id)');
        $this->addSql('ALTER TABLE pilote ADD CONSTRAINT FK_6A3254DD57F92A74 FOREIGN KEY (ecurie_id) REFERENCES ecurie (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE ecurie DROP FOREIGN KEY FK_B51A9B7E6BF4B111');
        $this->addSql('ALTER TABLE pilote DROP FOREIGN KEY FK_6A3254DD57F92A74');
        $this->addSql('DROP TABLE ecurie');
        $this->addSql('DROP TABLE moteur');
        $this->addSql('DROP TABLE pilote');
    }
}
