<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250207203316 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE enigme (id INT AUTO_INCREMENT NOT NULL, description VARCHAR(255) NOT NULL, reponse_c VARCHAR(255) NOT NULL, difficulte INT NOT NULL, points INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE recompense (id INT AUTO_INCREMENT NOT NULL, enigme_id INT DEFAULT NULL, type_recompense VARCHAR(255) NOT NULL, date_expiration DATETIME NOT NULL, INDEX IDX_1E9BC0DECA19FCF7 (enigme_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE recompense ADD CONSTRAINT FK_1E9BC0DECA19FCF7 FOREIGN KEY (enigme_id) REFERENCES enigme (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE recompense DROP FOREIGN KEY FK_1E9BC0DECA19FCF7');
        $this->addSql('DROP TABLE enigme');
        $this->addSql('DROP TABLE recompense');
    }
}
