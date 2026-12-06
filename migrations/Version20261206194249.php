<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261206194249 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE loans ADD CONSTRAINT FK_82C24DBC126F525E FOREIGN KEY (item_id) REFERENCES `items` (id)');
        $this->addSql('ALTER TABLE loans ADD CONSTRAINT FK_82C24DBCA76ED395 FOREIGN KEY (user_id) REFERENCES `users` (id)');
        $this->addSql('CREATE INDEX IDX_82C24DBC126F525E ON loans (item_id)');
        $this->addSql('CREATE INDEX IDX_82C24DBCA76ED395 ON loans (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `loans` DROP FOREIGN KEY FK_82C24DBC126F525E');
        $this->addSql('ALTER TABLE `loans` DROP FOREIGN KEY FK_82C24DBCA76ED395');
        $this->addSql('DROP INDEX IDX_82C24DBC126F525E ON `loans`');
        $this->addSql('DROP INDEX IDX_82C24DBCA76ED395 ON `loans`');
        $this->addSql('ALTER TABLE `loans` ADD item_id_id INT UNSIGNED NOT NULL, ADD user_id_id INT UNSIGNED DEFAULT NULL');
    }
}
