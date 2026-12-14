<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261212171237 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE referral_reward DROP INDEX IDX_DDB0432FCFE2A98, ADD UNIQUE INDEX UNIQ_REFERRAL_REWARD_REFERRED (referred_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE referral_reward DROP INDEX UNIQ_REFERRAL_REWARD_REFERRED, ADD INDEX IDX_DDB0432FCFE2A98 (referred_id)');
    }
}
