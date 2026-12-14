<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261212173044 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE wallet_transaction (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(255) NOT NULL, amount NUMERIC(12, 2) NOT NULL, balance_before NUMERIC(12, 2) NOT NULL, balance_after NUMERIC(12, 2) NOT NULL, description VARCHAR(255) DEFAULT NULL, reference_key VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, user_id INT NOT NULL, INDEX IDX_7DAF972A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE wallet_transaction ADD CONSTRAINT FK_7DAF972A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE wallet_transaction DROP FOREIGN KEY FK_7DAF972A76ED395');
        $this->addSql('DROP TABLE wallet_transaction');
    }
}
