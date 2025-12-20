<?php
namespace FreePBX\modules\Phonebook;
use FreePBX\modules\Backup as Base;
class Restore Extends Base\RestoreBase
{
	private function modPhoneBook($empty = false)
	{
		$pb = $this->FreePBX->Phonebook;
		if ($empty)
		{
			$pb->empty();
		}
		return $pb;
	}

	public function runRestore()
	{
		$configs = $this->getConfigs();
		$pb = $this->modPhoneBook(true);
		foreach ($configs as $number => $setting)
		{
			$pb->add($number, $setting['name'], $setting['speeddial']);
		}
	}

	public function processLegacy($pdo, $data, $tables, $unknownTables)
	{
		$pb = $this->modPhoneBook(true);
		$astdb = $data['astdb'];
		if(!isset($astdb['sysspeeddials']))
		{
			return $this;
		}
		foreach($astdb['sysspeeddials'] as $speeddial => $number)
		{
			$pb->add($number, $astdb['cidname'][$number], $speeddial);
		}
	}
}