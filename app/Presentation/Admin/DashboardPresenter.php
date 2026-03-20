<?php

declare(strict_types=1);

namespace App\Presentation\Admin;

final class DashboardPresenter extends BasePresenter
{
	public function renderDefault(): void
	{
		$this->template->title = 'Dashboard';
	}
}
