<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261217130329 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE advertisement_like (advertisement_id INT NOT NULL, user_id INT NOT NULL, PRIMARY KEY (advertisement_id, user_id))');
        $this->addSql('CREATE INDEX IDX_4FE15BFBA1FBF71B ON advertisement_like (advertisement_id)');
        $this->addSql('CREATE INDEX IDX_4FE15BFBA76ED395 ON advertisement_like (user_id)');
        $this->addSql('ALTER TABLE advertisement_like ADD CONSTRAINT FK_4FE15BFBA1FBF71B FOREIGN KEY (advertisement_id) REFERENCES advertisement (id) ON DELETE CASCADE NOT DEFERRABLE');
        $this->addSql('ALTER TABLE advertisement_like ADD CONSTRAINT FK_4FE15BFBA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE advertisement_like DROP CONSTRAINT FK_4FE15BFBA1FBF71B');
        $this->addSql('ALTER TABLE advertisement_like DROP CONSTRAINT FK_4FE15BFBA76ED395');
        $this->addSql('DROP TABLE advertisement_like');
    }
}
