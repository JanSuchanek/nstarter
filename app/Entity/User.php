<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Traits\IdentifiableTrait;
use App\Entity\Traits\TimestampableTrait;
use Doctrine\ORM\Mapping as ORM;
use NAdminAuth\Entity\AdminUserInterface;
use NAdminAuth\Entity\AdminRoleInterface;

#[ORM\Entity]
#[ORM\Table(name: 'user')]
#[ORM\HasLifecycleCallbacks]
class User implements AdminUserInterface
{
	use IdentifiableTrait;
	use TimestampableTrait;

	#[ORM\Column(type: 'string', length: 255, unique: true)]
	private string $email = '';

	#[ORM\Column(type: 'string', length: 255)]
	private string $passwordHash = '';

	#[ORM\Column(type: 'string', length: 128)]
	private string $firstName = '';

	#[ORM\Column(type: 'string', length: 128)]
	private string $lastName = '';

	#[ORM\ManyToOne(targetEntity: Role::class)]
	#[ORM\JoinColumn(name: 'role_id', nullable: false)]
	private ?Role $role = null;

	#[ORM\Column(type: 'boolean', options: ['default' => true])]
	private bool $active = true;

	#[ORM\Column(type: 'string', length: 8, options: ['default' => 'cs'])]
	private string $locale = 'cs';


	public function getEmail(): string { return $this->email; }
	public function setEmail(string $e): void { $this->email = $e; }
	public function getPasswordHash(): string { return $this->passwordHash; }
	public function setPasswordHash(string $h): void { $this->passwordHash = $h; }
	public function getFirstName(): string { return $this->firstName; }
	public function setFirstName(string $n): void { $this->firstName = $n; }
	public function getLastName(): string { return $this->lastName; }
	public function setLastName(string $n): void { $this->lastName = $n; }
	public function getFullName(): string { return trim($this->firstName . ' ' . $this->lastName); }
	public function isActive(): bool { return $this->active; }
	public function setActive(bool $a): void { $this->active = $a; }
	public function getLocale(): string { return $this->locale; }
	public function setLocale(string $l): void { $this->locale = $l; }
	public function getRole(): ?AdminRoleInterface { return $this->role; }
	public function setRole(?Role $r): void { $this->role = $r; }
}
