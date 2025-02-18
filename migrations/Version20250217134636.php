<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
<<<<<<<< HEAD:migrations/Version20250218121416.php
final class Version20250218121416 extends AbstractMigration
========
final class Version20250217134636 extends AbstractMigration
>>>>>>>> master:migrations/Version20250217134636.php
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE chapter (id INT AUTO_INCREMENT NOT NULL, story_id INT NOT NULL, tag VARCHAR(255) NOT NULL, content LONGTEXT NOT NULL, locked TINYINT(1) NOT NULL, INDEX IDX_F981B52EAA5D4036 (story_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE chapter_choices (chapter_source INT NOT NULL, chapter_target INT NOT NULL, INDEX IDX_7FFF92764D498F8 (chapter_source), INDEX IDX_7FFF92761D31C877 (chapter_target), PRIMARY KEY(chapter_source, chapter_target)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE enigme (id INT AUTO_INCREMENT NOT NULL, description TEXT NOT NULL, reponse_c VARCHAR(100) NOT NULL, difficulte INT NOT NULL, points INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
<<<<<<<< HEAD:migrations/Version20250218121416.php
        $this->addSql('CREATE TABLE post (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, content VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', image VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE recompense (id INT AUTO_INCREMENT NOT NULL, enigme_id INT DEFAULT NULL, type_recompense VARCHAR(255) NOT NULL, date_expiration DATETIME NOT NULL, INDEX IDX_1E9BC0DECA19FCF7 (enigme_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE reply (id INT AUTO_INCREMENT NOT NULL, content VARCHAR(255) NOT NULL, create_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE reply_post (reply_id INT NOT NULL, post_id INT NOT NULL, INDEX IDX_A24F9BB8A0E4E7F (reply_id), INDEX IDX_A24F9BB4B89032C (post_id), PRIMARY KEY(reply_id, post_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
========
        $this->addSql('CREATE TABLE recompense (id INT AUTO_INCREMENT NOT NULL, enigme_id INT DEFAULT NULL, type_recompense VARCHAR(255) NOT NULL, date_expiration DATETIME NOT NULL, INDEX IDX_1E9BC0DECA19FCF7 (enigme_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
>>>>>>>> master:migrations/Version20250217134636.php
        $this->addSql('CREATE TABLE story (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, author VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, cover_photo VARCHAR(255) NOT NULL, publish_date DATE NOT NULL, status VARCHAR(255) NOT NULL, genre VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, e_mail VARCHAR(255) NOT NULL, mdp VARCHAR(255) NOT NULL, num_tel VARCHAR(20) NOT NULL, adresse VARCHAR(255) NOT NULL, photo_profil VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE chapter ADD CONSTRAINT FK_F981B52EAA5D4036 FOREIGN KEY (story_id) REFERENCES story (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE chapter_choices ADD CONSTRAINT FK_7FFF92764D498F8 FOREIGN KEY (chapter_source) REFERENCES chapter (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE chapter_choices ADD CONSTRAINT FK_7FFF92761D31C877 FOREIGN KEY (chapter_target) REFERENCES chapter (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE recompense ADD CONSTRAINT FK_1E9BC0DECA19FCF7 FOREIGN KEY (enigme_id) REFERENCES enigme (id)');
<<<<<<<< HEAD:migrations/Version20250218121416.php
        $this->addSql('ALTER TABLE reply_post ADD CONSTRAINT FK_A24F9BB8A0E4E7F FOREIGN KEY (reply_id) REFERENCES reply (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE reply_post ADD CONSTRAINT FK_A24F9BB4B89032C FOREIGN KEY (post_id) REFERENCES post (id) ON DELETE CASCADE');
========
>>>>>>>> master:migrations/Version20250217134636.php
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE chapter DROP FOREIGN KEY FK_F981B52EAA5D4036');
        $this->addSql('ALTER TABLE chapter_choices DROP FOREIGN KEY FK_7FFF92764D498F8');
        $this->addSql('ALTER TABLE chapter_choices DROP FOREIGN KEY FK_7FFF92761D31C877');
        $this->addSql('ALTER TABLE recompense DROP FOREIGN KEY FK_1E9BC0DECA19FCF7');
<<<<<<<< HEAD:migrations/Version20250218121416.php
        $this->addSql('ALTER TABLE reply_post DROP FOREIGN KEY FK_A24F9BB8A0E4E7F');
        $this->addSql('ALTER TABLE reply_post DROP FOREIGN KEY FK_A24F9BB4B89032C');
        $this->addSql('DROP TABLE chapter');
        $this->addSql('DROP TABLE chapter_choices');
        $this->addSql('DROP TABLE enigme');
        $this->addSql('DROP TABLE post');
        $this->addSql('DROP TABLE recompense');
        $this->addSql('DROP TABLE reply');
        $this->addSql('DROP TABLE reply_post');
========
        $this->addSql('DROP TABLE chapter');
        $this->addSql('DROP TABLE chapter_choices');
        $this->addSql('DROP TABLE enigme');
        $this->addSql('DROP TABLE recompense');
>>>>>>>> master:migrations/Version20250217134636.php
        $this->addSql('DROP TABLE story');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
