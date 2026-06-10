<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260610200000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add pseudo to user, add is_public/note_password/author_id to note, add linked notes table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user ADD pseudo VARCHAR(50) NOT NULL DEFAULT \'user\'');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D64986CC499D ON user (pseudo)');

        $this->addSql('ALTER TABLE note ADD is_public TINYINT(1) NOT NULL DEFAULT 1, ADD note_password VARCHAR(4) DEFAULT NULL, ADD author_id INT NOT NULL DEFAULT 0');
        $this->addSql('ALTER TABLE note DROP COLUMN user');
        $this->addSql('ALTER TABLE note ALTER COLUMN author_id DROP DEFAULT');
        $this->addSql('ALTER TABLE note ADD CONSTRAINT FK_CFBDFA14F675F31B FOREIGN KEY (author_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_CFBDFA14F675F31B ON note (author_id)');

        $this->addSql('CREATE TABLE note_linked_notes (note_source INT NOT NULL, note_target INT NOT NULL, INDEX IDX_2CEB8743475828A7 (note_source), INDEX IDX_2CEB87435EBD7828 (note_target), PRIMARY KEY (note_source, note_target)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE note_linked_notes ADD CONSTRAINT FK_2CEB8743475828A7 FOREIGN KEY (note_source) REFERENCES note (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE note_linked_notes ADD CONSTRAINT FK_2CEB87435EBD7828 FOREIGN KEY (note_target) REFERENCES note (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE note_linked_notes DROP FOREIGN KEY FK_2CEB8743475828A7');
        $this->addSql('ALTER TABLE note_linked_notes DROP FOREIGN KEY FK_2CEB87435EBD7828');
        $this->addSql('DROP TABLE note_linked_notes');
        $this->addSql('ALTER TABLE note DROP FOREIGN KEY FK_CFBDFA14F675F31B');
        $this->addSql('DROP INDEX IDX_CFBDFA14F675F31B ON note');
        $this->addSql('ALTER TABLE note DROP COLUMN is_public, DROP COLUMN note_password, DROP COLUMN author_id');
        $this->addSql('ALTER TABLE note ADD user VARCHAR(255) NOT NULL');
        $this->addSql('DROP INDEX UNIQ_8D93D64986CC499D ON user');
        $this->addSql('ALTER TABLE user DROP COLUMN pseudo');
    }
}
