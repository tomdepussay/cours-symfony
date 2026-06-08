<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260608084250 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add country to user entity';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE users ADD country VARCHAR(50) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE users DROP country');
    }
}
