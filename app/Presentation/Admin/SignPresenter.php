<?php

declare(strict_types=1);

namespace App\Presentation\Admin;

use Nette\Application\UI\Form;
use Nette\Application\UI\Presenter;
use Nette\Security\AuthenticationException;

final class SignPresenter extends Presenter
{
	public function renderIn(): void
	{
		if ($this->getUser()->isLoggedIn()) {
			$this->redirect(':Admin:Dashboard:default');
		}
	}


	protected function createComponentSignInForm(): Form
	{
		$form = new Form();
		$form->addEmail('email', 'E-mail')->setRequired();
		$form->addPassword('password', 'Heslo')->setRequired();
		$form->addSubmit('send', 'Přihlásit se');
		$form->onSuccess[] = [$this, 'processSignIn'];
		return $form;
	}


	public function processSignIn(Form $form, \stdClass $values): void
	{
		try {
			$this->getUser()->login($values->email, $values->password);
			$this->redirect(':Admin:Dashboard:default');
		} catch (AuthenticationException $e) {
			$form->addError($e->getMessage());
		}
	}


	public function actionOut(): void
	{
		$this->getUser()->logout(true);
		$this->redirect(':Admin:Sign:in');
	}
}
