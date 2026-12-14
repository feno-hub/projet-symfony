<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261212182014 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE referral_reward (id INT AUTO_INCREMENT NOT NULL, eligible_credits NUMERIC(12, 2) NOT NULL, percentage NUMERIC(5, 2) NOT NULL, reward_credits NUMERIC(12, 2) NOT NULL, source_key VARCHAR(100) NOT NULL, created_at DATETIME NOT NULL, referrer_id INT NOT NULL, referred_id INT NOT NULL, UNIQUE INDEX UNIQ_REFERRAL_REWARD_REFERRED (referred_id), INDEX IDX_DDB0432F798C22DB (referrer_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, username VARCHAR(50) NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, birth_date DATE NOT NULL, country VARCHAR(100) NOT NULL, phone VARCHAR(30) DEFAULT NULL, is_verified TINYINT NOT NULL, is_active TINYINT NOT NULL, two_factor_enabled TINYINT NOT NULL, two_factor_secret VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, last_login_at DATETIME DEFAULT NULL, balance NUMERIC(12, 2) NOT NULL, currency VARCHAR(3) NOT NULL, referral_code VARCHAR(20) NOT NULL, promo_code VARCHAR(50) DEFAULT NULL, accept_terms TINYINT NOT NULL, accept_privacy TINYINT NOT NULL, is_adult TINYINT NOT NULL, marketing_consent TINYINT DEFAULT NULL, avatar VARCHAR(255) DEFAULT NULL, refered_by_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_8D93D649F85E0677 (username), UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), INDEX IDX_8D93D6494238475B (refered_by_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE wallet_transaction (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(255) NOT NULL, amount NUMERIC(12, 2) NOT NULL, balance_before NUMERIC(12, 2) NOT NULL, balance_after NUMERIC(12, 2) NOT NULL, description VARCHAR(255) DEFAULT NULL, reference_key VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, user_id INT NOT NULL, INDEX IDX_7DAF972A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE referral_reward ADD CONSTRAINT FK_DDB0432F798C22DB FOREIGN KEY (referrer_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE referral_reward ADD CONSTRAINT FK_DDB0432FCFE2A98 FOREIGN KEY (referred_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_8D93D6494238475B FOREIGN KEY (refered_by_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE wallet_transaction ADD CONSTRAINT FK_7DAF972A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE referral_reward DROP FOREIGN KEY FK_DDB0432F798C22DB');
        $this->addSql('ALTER TABLE referral_reward DROP FOREIGN KEY FK_DDB0432FCFE2A98');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D6494238475B');
        $this->addSql('ALTER TABLE wallet_transaction DROP FOREIGN KEY FK_7DAF972A76ED395');
        $this->addSql('DROP TABLE referral_reward');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE wallet_transaction');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
