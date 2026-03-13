<?php

declare(strict_types=1);

namespace App\Presentation\Hash;

use Nette\Application\UI\Form;
use Nette\Security\Passwords;

class HashPresenter extends \App\Presentation\BasePresenter {

	/** @var Passwords @inject */
	public $passwords;

	public function createComponentHashForm(): Form {
		$form = new Form;
		$form->addProtection('Please submit the form again (security token has expired).');
		$form->addText('input', 'Input')
			->setRequired('Please enter a value to hash.');
		$form->addSubmit('submit', 'Hash');
		$form->onSuccess[] = [$this, 'hashFormSucceeded'];
		return $form;
	}

	public function hashFormSucceeded(Form $form, \stdClass $values): void {
		$input = $values->input;
		$hashedValue = $this->passwords->hash($input);
		$this->template->input = $input;
		$this->template->hashedValue = $hashedValue;
	}

}
