<?php

declare(strict_types=1);

namespace App\Presentation\Admin;

use Contributte\Translation\Translator;
use NAdminLayout\AdminLayoutConfig;
use Nette\Application\UI\Presenter;
use Nette\DI\Attributes\Inject;
use NNotify\ToastControl;
use NNotify\ToastControlFactory;

abstract class BasePresenter extends Presenter
{
	#[Inject]
	public Translator $translator;

	#[Inject]
	public ToastControlFactory $toastFactory;

	#[Inject]
	public AdminLayoutConfig $adminLayoutConfig;


	protected function startup(): void
	{
		parent::startup();

		if (!$this->getUser()->isLoggedIn()) {
			$this->redirect(':Admin:Sign:in', ['backlink' => $this->storeRequest()]);
		}
	}


	protected function beforeRender(): void
	{
		parent::beforeRender();
		$identity = $this->getUser()->getIdentity();
		$this->template->loggedUser = $identity;
		$this->template->currentLocale = $identity?->locale ?? 'cs';
		$this->template->userPermissions = $identity?->permissions ?? [];
		$this->template->isSuperAdmin = in_array('superadmin', $this->getUser()->getRoles(), true);
		$this->template->adminConfig = $this->adminLayoutConfig;
	}


	protected function createComponentToasts(): ToastControl
	{
		return $this->toastFactory->create();
	}
}
