<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261205222824 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE items DROP FOREIGN KEY `FK_E11EE94D9777D11E`');
        $this->addSql('DROP INDEX IDX_E11EE94D9777D11E ON items');
        $this->addSql('ALTER TABLE items CHANGE category_id_id category_id INT UNSIGNED DEFAULT NULL');
        $this->addSql('ALTER TABLE items ADD CONSTRAINT FK_E11EE94D12469DE2 FOREIGN KEY (category_id) REFERENCES `categories` (id)');
        $this->addSql('CREATE INDEX IDX_E11EE94D12469DE2 ON items (category_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `items` DROP FOREIGN KEY FK_E11EE94D12469DE2');
        $this->addSql('DROP INDEX IDX_E11EE94D12469DE2 ON `items`');
        $this->addSql('ALTER TABLE `items` CHANGE category_id category_id_id INT UNSIGNED DEFAULT NULL');
        $this->addSql('ALTER TABLE `items` ADD CONSTRAINT `FK_E11EE94D9777D11E` FOREIGN KEY (category_id_id) REFERENCES categories (id)');
        $this->addSql('CREATE INDEX IDX_E11EE94D9777D11E ON `items` (category_id_id)');
    }
}
