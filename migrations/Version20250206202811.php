<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250206202811 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE chapter_choices (chapter_source INT NOT NULL, chapter_target INT NOT NULL, INDEX IDX_7FFF92764D498F8 (chapter_source), INDEX IDX_7FFF92761D31C877 (chapter_target), PRIMARY KEY(chapter_source, chapter_target)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE chapter_choices ADD CONSTRAINT FK_7FFF92764D498F8 FOREIGN KEY (chapter_source) REFERENCES chapter (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE chapter_choices ADD CONSTRAINT FK_7FFF92761D31C877 FOREIGN KEY (chapter_target) REFERENCES chapter (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE chapter DROP FOREIGN KEY FK_F981B52E3256915B');
        $this->addSql('DROP INDEX IDX_F981B52E3256915B ON chapter');
        $this->addSql('ALTER TABLE chapter DROP relation_id, DROP id_chapter, DROP choices');
        $this->addSql('ALTER TABLE chapter ADD CONSTRAINT FK_F981B52EAA5D4036 FOREIGN KEY (story_id) REFERENCES story (id)');
        $this->addSql('CREATE INDEX IDX_F981B52EAA5D4036 ON chapter (story_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE chapter_choices DROP FOREIGN KEY FK_7FFF92764D498F8');
        $this->addSql('ALTER TABLE chapter_choices DROP FOREIGN KEY FK_7FFF92761D31C877');
        $this->addSql('DROP TABLE chapter_choices');
        $this->addSql('ALTER TABLE chapter DROP FOREIGN KEY FK_F981B52EAA5D4036');
        $this->addSql('DROP INDEX IDX_F981B52EAA5D4036 ON chapter');
        $this->addSql('ALTER TABLE chapter ADD relation_id INT NOT NULL, ADD id_chapter INT NOT NULL, ADD choices LONGTEXT NOT NULL COMMENT \'(DC2Type:array)\'');
        $this->addSql('ALTER TABLE chapter ADD CONSTRAINT FK_F981B52E3256915B FOREIGN KEY (relation_id) REFERENCES story (id)');
        $this->addSql('CREATE INDEX IDX_F981B52E3256915B ON chapter (relation_id)');
    }
}
