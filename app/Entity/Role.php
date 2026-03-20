<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Traits\IdentifiableTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use NAdminAuth\Entity\AdminRoleInterface;
use NAdminAuth\Entity\AdminPermissionInterface;

#[ORM\Entity]
#[ORM\Table(name: 'role')]
class Role implements AdminRoleInterface
{
	use IdentifiableTrait;

	#[ORM\Column(type: 'string', length: 64, unique: true)]
	private string $name = '';

	#[ORM\Column(type: 'string', length: 64, unique: true)]
	private string $slug = '';

	#[ORM\Column(type: 'text', nullable: true)]
	private ?string $description = null;

	/** @var Collection<int, RolePermission> */
	#[ORM\OneToMany(targetEntity: RolePermission::class, mappedBy: 'role', cascade: ['persist', 'remove'], orphanRemoval: true)]
	private Collection $permissions;


	public function __construct()
	{
		$this->permissions = new ArrayCollection();
	}

	public function getName(): string { return $this->name; }
	public function setName(string $n): void { $this->name = $n; }
	public function getSlug(): string { return $this->slug; }
	public function setSlug(string $s): void { $this->slug = $s; }
	public function getDescription(): ?string { return $this->description; }
	public function setDescription(?string $d): void { $this->description = $d; }

	public function isSuperAdmin(): bool
	{
		return $this->slug === 'superadmin';
	}

	/** @return Collection<int, AdminPermissionInterface> */
	public function getPermissions(): Collection
	{
		return $this->permissions;
	}

	public function hasPermission(string $resource, string $privilege): bool
	{
		foreach ($this->permissions as $p) {
			if ($p->getResource() === $resource && $p->getPrivilege() === $privilege) {
				return true;
			}
		}
		return false;
	}
}
