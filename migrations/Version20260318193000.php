<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260318193000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add request_id to user_record';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user_record ADD request_id VARCHAR(32) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_4A1F3D7B32E8EBA9 ON user_record (request_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_4A1F3D7B32E8EBA9');
        $this->addSql('ALTER TABLE user_record DROP request_id');
    }
}

