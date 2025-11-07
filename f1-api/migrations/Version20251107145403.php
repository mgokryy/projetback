<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251107145403 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE pilote DROP INDEX UNIQ_6A3254DD57F92A74, ADD INDEX IDX_6A3254DD57F92A74 (ecurie_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE pilote DROP INDEX IDX_6A3254DD57F92A74, ADD UNIQUE INDEX UNIQ_6A3254DD57F92A74 (ecurie_id)');
    }
}
