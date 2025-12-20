<?php

if (!defined('FREEPBX_IS_AUTH'))
{
	die('No direct script access allowed');
}

$phonebook = \FreePBX::create()->Phonebook;
echo $phonebook->showPage("main");
