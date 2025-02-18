<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250218002442 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reply_post ADD CONSTRAINT FK_A24F9BB8A0E4E7F FOREIGN KEY (reply_id) REFERENCES reply (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE reply_post ADD CONSTRAINT FK_A24F9BB4B89032C FOREIGN KEY (post_id) REFERENCES post (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reply_post DROP FOREIGN KEY FK_A24F9BB8A0E4E7F');
        $this->addSql('ALTER TABLE reply_post DROP FOREIGN KEY FK_A24F9BB4B89032C');
    }
}
