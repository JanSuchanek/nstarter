<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Initial migration — creates user, role, and role_permission tables.
 * Seeds a superadmin role and admin user (admin@admin.cz / admin123).
 */
final class Version00000000000001 extends AbstractMigration
{
	public function up(Schema $schema): void
	{
		$this->addSql('CREATE TABLE role (
			id SERIAL PRIMARY KEY,
			name VARCHAR(64) NOT NULL UNIQUE,
			slug VARCHAR(64) NOT NULL UNIQUE,
			description TEXT
		)');

		$this->addSql('CREATE TABLE role_permission (
			id SERIAL PRIMARY KEY,
			role_id INT NOT NULL REFERENCES role(id) ON DELETE CASCADE,
			resource VARCHAR(64) NOT NULL,
			privilege VARCHAR(64) NOT NULL
		)');

		$this->addSql('CREATE TABLE "user" (
			id SERIAL PRIMARY KEY,
			email VARCHAR(255) NOT NULL UNIQUE,
			password_hash VARCHAR(255) NOT NULL,
			first_name VARCHAR(128) NOT NULL DEFAULT \'\',
			last_name VARCHAR(128) NOT NULL DEFAULT \'\',
			role_id INT NOT NULL REFERENCES role(id),
			active BOOLEAN NOT NULL DEFAULT true,
			locale VARCHAR(8) NOT NULL DEFAULT \'cs\',
			created_at TIMESTAMP NOT NULL DEFAULT NOW(),
			updated_at TIMESTAMP NOT NULL DEFAULT NOW()
		)');

		// Seed superadmin role
		$this->addSql("INSERT INTO role (name, slug) VALUES ('Superadmin', 'superadmin')");

		// Seed admin user: admin@admin.cz / admin123
		$hash = password_hash('admin123', PASSWORD_BCRYPT);
		$this->addSql("INSERT INTO \"user\" (email, password_hash, first_name, last_name, role_id)
			VALUES ('admin@admin.cz', '{$hash}', 'Admin', 'User', 1)");
	}


	public function down(Schema $schema): void
	{
		$this->addSql('DROP TABLE IF EXISTS "user"');
		$this->addSql('DROP TABLE IF EXISTS role_permission');
		$this->addSql('DROP TABLE IF EXISTS role');
	}
}
