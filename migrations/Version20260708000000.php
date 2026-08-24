<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260708000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add EmployeeProfile and Training modules';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE employee_profile (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, phone VARCHAR(20) DEFAULT NULL, address VARCHAR(255) DEFAULT NULL, hire_date DATE DEFAULT NULL, department VARCHAR(100) DEFAULT NULL, position VARCHAR(100) DEFAULT NULL, contract_type VARCHAR(50) DEFAULT NULL, documents JSON DEFAULT NULL, UNIQUE INDEX UNIQ_3F51911CA76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE training (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, duration_hours INT NOT NULL, trainer_name VARCHAR(255) DEFAULT NULL, start_date DATE NOT NULL, status VARCHAR(50) NOT NULL, created_at DATETIME NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE training_enrollment (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, training_id INT NOT NULL, enrollment_date DATETIME NOT NULL, status VARCHAR(50) NOT NULL, certification_obtained TINYINT(1) NOT NULL, created_at DATETIME NOT NULL, INDEX IDX_634347F9A76ED395 (user_id), INDEX IDX_634347F93E3C558D (training_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE employee_profile ADD CONSTRAINT FK_3F51911CA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE training_enrollment ADD CONSTRAINT FK_634347F9A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE training_enrollment ADD CONSTRAINT FK_634347F93E3C558D FOREIGN KEY (training_id) REFERENCES training (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee_profile DROP FOREIGN KEY FK_3F51911CA76ED395');
        $this->addSql('ALTER TABLE training_enrollment DROP FOREIGN KEY FK_634347F9A76ED395');
        $this->addSql('ALTER TABLE training_enrollment DROP FOREIGN KEY FK_634347F93E3C558D');
        $this->addSql('DROP TABLE employee_profile');
        $this->addSql('DROP TABLE training');
        $this->addSql('DROP TABLE training_enrollment');
    }
}
