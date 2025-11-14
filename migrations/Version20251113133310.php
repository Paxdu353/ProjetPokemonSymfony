<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251113133310 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE battle (id INT AUTO_INCREMENT NOT NULL, player1_equipe_id INT NOT NULL, player2_equipe_id INT NOT NULL, winner_equipe_id INT DEFAULT NULL, status VARCHAR(50) NOT NULL, battle_data JSON NOT NULL COMMENT \'(DC2Type:json)\', created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', finished_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_139917347D1D8397 (player1_equipe_id), INDEX IDX_13991734E4FFE596 (player2_equipe_id), INDEX IDX_139917349C147C3A (winner_equipe_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE battle ADD CONSTRAINT FK_139917347D1D8397 FOREIGN KEY (player1_equipe_id) REFERENCES equipe (id)');
        $this->addSql('ALTER TABLE battle ADD CONSTRAINT FK_13991734E4FFE596 FOREIGN KEY (player2_equipe_id) REFERENCES equipe (id)');
        $this->addSql('ALTER TABLE battle ADD CONSTRAINT FK_139917349C147C3A FOREIGN KEY (winner_equipe_id) REFERENCES equipe (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE battle DROP FOREIGN KEY FK_139917347D1D8397');
        $this->addSql('ALTER TABLE battle DROP FOREIGN KEY FK_13991734E4FFE596');
        $this->addSql('ALTER TABLE battle DROP FOREIGN KEY FK_139917349C147C3A');
        $this->addSql('DROP TABLE battle');
    }
}
