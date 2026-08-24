<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260709000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add training_assigned_users ManyToMany relationship table';
    }

    public function up(Schema $schema): void
    {
        // Create the join table for training assigned users
        $this->addSql('CREATE TABLE training_assigned_users (
            training_id INT NOT NULL,
            user_id INT NOT NULL,
            PRIMARY KEY (training_id, user_id),
            INDEX IDX_FD3CBDE93E3C558D (training_id),
            INDEX IDX_FD3CBDE9A76ED395 (user_id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        // Add foreign key constraints
        $this->addSql('ALTER TABLE training_assigned_users ADD CONSTRAINT FK_FD3CBDE93E3C558D FOREIGN KEY (training_id) REFERENCES training (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE training_assigned_users ADD CONSTRAINT FK_FD3CBDE9A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // Drop the join table
        $this->addSql('ALTER TABLE training_assigned_users DROP FOREIGN KEY FK_FD3CBDE93E3C558D');
        $this->addSql('ALTER TABLE training_assigned_users DROP FOREIGN KEY FK_FD3CBDE9A76ED395');
        $this->addSql('DROP TABLE training_assigned_users');
    }
}
