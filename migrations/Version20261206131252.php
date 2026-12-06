<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261206131252 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add an optional image filename to products';
    }

    public function up(Schema $schema): void
    {
        // Les produits déjà en base peuvent rester sans image après la migration.
        $this->addSql('ALTER TABLE product ADD image VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product DROP image');
    }
}
