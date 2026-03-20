<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Traits\IdentifiableTrait;
use Doctrine\ORM\Mapping as ORM;
use NAdminAuth\Entity\AdminPermissionInterface;

#[ORM\Entity]
#[ORM\Table(name: 'role_permission')]
class RolePermission implements AdminPermissionInterface
{
	use IdentifiableTrait;

	#[ORM\ManyToOne(targetEntity: Role::class, inversedBy: 'permissions')]
	#[ORM\JoinColumn(name: 'role_id', nullable: false, onDelete: 'CASCADE')]
	private ?Role $role = null;

	#[ORM\Column(type: 'string', length: 64)]
	private string $resource = '';

	#[ORM\Column(type: 'string', length: 64)]
	private string $privilege = '';


	public function getRole(): ?Role { return $this->role; }
	public function setRole(?Role $r): void { $this->role = $r; }
	public function getResource(): string { return $this->resource; }
	public function setResource(string $r): void { $this->resource = $r; }
	public function getPrivilege(): string { return $this->privilege; }
	public function setPrivilege(string $p): void { $this->privilege = $p; }
}
