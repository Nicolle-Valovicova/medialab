<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261205174014 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE item_category DROP FOREIGN KEY `FK_6A41D10A12469DE2`');
        $this->addSql('ALTER TABLE item_category DROP FOREIGN KEY `FK_6A41D10A126F525E`');
        $this->addSql('DROP TABLE item_category');
        $this->addSql('ALTER TABLE items ADD category_id_id INT UNSIGNED DEFAULT NULL');
        $this->addSql('ALTER TABLE items ADD CONSTRAINT FK_E11EE94D9777D11E FOREIGN KEY (category_id_id) REFERENCES `categories` (id)');
        $this->addSql('CREATE INDEX IDX_E11EE94D9777D11E ON items (category_id_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE item_category (item_id INT UNSIGNED NOT NULL, category_id INT UNSIGNED NOT NULL, INDEX IDX_6A41D10A12469DE2 (category_id), INDEX IDX_6A41D10A126F525E (item_id), PRIMARY KEY (item_id, category_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE item_category ADD CONSTRAINT `FK_6A41D10A12469DE2` FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE item_category ADD CONSTRAINT `FK_6A41D10A126F525E` FOREIGN KEY (item_id) REFERENCES items (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE `items` DROP FOREIGN KEY FK_E11EE94D9777D11E');
        $this->addSql('DROP INDEX IDX_E11EE94D9777D11E ON `items`');
        $this->addSql('ALTER TABLE `items` DROP category_id_id');
    }
}
