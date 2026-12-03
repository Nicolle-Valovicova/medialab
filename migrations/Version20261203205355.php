<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261203205355 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE loan_item (loan_id INT UNSIGNED NOT NULL, item_id INT UNSIGNED NOT NULL, INDEX IDX_CEB65F6ACE73868F (loan_id), INDEX IDX_CEB65F6A126F525E (item_id), PRIMARY KEY (loan_id, item_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE loan_user (loan_id INT UNSIGNED NOT NULL, user_id INT UNSIGNED NOT NULL, INDEX IDX_5C3EAC3DCE73868F (loan_id), INDEX IDX_5C3EAC3DA76ED395 (user_id), PRIMARY KEY (loan_id, user_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE loan_item ADD CONSTRAINT FK_CEB65F6ACE73868F FOREIGN KEY (loan_id) REFERENCES `loans` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE loan_item ADD CONSTRAINT FK_CEB65F6A126F525E FOREIGN KEY (item_id) REFERENCES `items` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE loan_user ADD CONSTRAINT FK_5C3EAC3DCE73868F FOREIGN KEY (loan_id) REFERENCES `loans` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE loan_user ADD CONSTRAINT FK_5C3EAC3DA76ED395 FOREIGN KEY (user_id) REFERENCES `users` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE items DROP FOREIGN KEY `fk_items_category`');
        $this->addSql('DROP INDEX fk_items_category ON items');
        $this->addSql('DROP INDEX uq_items_asset_code ON items');
        $this->addSql('ALTER TABLE items DROP asset_code, DROP name, DROP category_id, DROP description, DROP item_condition, DROP max_days');
        $this->addSql('ALTER TABLE loans DROP FOREIGN KEY `fk_loans_item`');
        $this->addSql('ALTER TABLE loans DROP FOREIGN KEY `fk_loans_user`');
        $this->addSql('DROP INDEX fk_loans_item ON loans');
        $this->addSql('DROP INDEX fk_loans_user ON loans');
        $this->addSql('ALTER TABLE loans DROP item_id, DROP user_id, CHANGE returned_condition returned_condition LONGTEXT DEFAULT NULL');
        $this->addSql('DROP INDEX uq_users_email ON users');
        $this->addSql('DROP INDEX uq_users_student_number ON users');
        $this->addSql('ALTER TABLE users CHANGE student_number student_number INT DEFAULT NULL, CHANGE role role LONGTEXT NOT NULL, CHANGE active active TINYINT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE loan_item DROP FOREIGN KEY FK_CEB65F6ACE73868F');
        $this->addSql('ALTER TABLE loan_item DROP FOREIGN KEY FK_CEB65F6A126F525E');
        $this->addSql('ALTER TABLE loan_user DROP FOREIGN KEY FK_5C3EAC3DCE73868F');
        $this->addSql('ALTER TABLE loan_user DROP FOREIGN KEY FK_5C3EAC3DA76ED395');
        $this->addSql('DROP TABLE loan_item');
        $this->addSql('DROP TABLE loan_user');
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('ALTER TABLE `items` ADD asset_code VARCHAR(12) NOT NULL, ADD name VARCHAR(100) NOT NULL, ADD category_id INT UNSIGNED NOT NULL, ADD description VARCHAR(255) DEFAULT NULL, ADD item_condition ENUM(\'goed\', \'beschadigd\', \'defect\') DEFAULT \'goed\' NOT NULL, ADD max_days TINYINT NOT NULL');
        $this->addSql('ALTER TABLE `items` ADD CONSTRAINT `fk_items_category` FOREIGN KEY (category_id) REFERENCES categories (id)');
        $this->addSql('CREATE INDEX fk_items_category ON `items` (category_id)');
        $this->addSql('CREATE UNIQUE INDEX uq_items_asset_code ON `items` (asset_code)');
        $this->addSql('ALTER TABLE `loans` ADD item_id INT UNSIGNED NOT NULL, ADD user_id INT UNSIGNED NOT NULL, CHANGE returned_condition returned_condition ENUM(\'goed\', \'beschadigd\', \'defect\') DEFAULT NULL');
        $this->addSql('ALTER TABLE `loans` ADD CONSTRAINT `fk_loans_item` FOREIGN KEY (item_id) REFERENCES items (id)');
        $this->addSql('ALTER TABLE `loans` ADD CONSTRAINT `fk_loans_user` FOREIGN KEY (user_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX fk_loans_item ON `loans` (item_id)');
        $this->addSql('CREATE INDEX fk_loans_user ON `loans` (user_id)');
        $this->addSql('ALTER TABLE `users` CHANGE student_number student_number CHAR(7) DEFAULT NULL, CHANGE role role ENUM(\'student\', \'beheerder\') DEFAULT \'student\' NOT NULL, CHANGE active active TINYINT DEFAULT 1 NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX uq_users_email ON `users` (email)');
        $this->addSql('CREATE UNIQUE INDEX uq_users_student_number ON `users` (student_number)');
    }
}
