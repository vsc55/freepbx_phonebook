<?php
namespace FreePBX\modules;
use BMO;
class Phonebook implements BMO
{
	protected $FreePBX;
	protected $astman;
	protected $db;
	protected $conf;

	public function __construct($freepbx = null)
	{
		if (!$freepbx)
		{
			throw new \Exception("Not given a FreePBX Object");
		}
		$this->FreePBX = $freepbx;
		$this->astman  = $freepbx->astman;
		$this->db      = $freepbx->Database;
		$this->conf    = $freepbx->Config;
	}

	public function install()				{}
	public function uninstall()				{}
	public function backup()				{}
	public function restore($backup)		{}
	public function getRightNav($request)	{}
	public function getActionBar($request)	{}
	public function doConfigPageInit($page)	{}

	public function showPage($page, $params = array())
	{
		$data = array(
			"pb"		=> $this,
			'request'	=> $_REQUEST,
			'page' 		=> $page,
		);
		$data = array_merge($data, $params);
		switch ($page)
		{
			case "main":
				$data['dataurl'] = "ajax.php?module=phonebook&command=getGrid";
				$data_return = load_view(__DIR__.'/views/page.main.php', $data);
				break;

			case "modal_addedit":
				$data_return = load_view(__DIR__.'/views/viewe.modal.addedit.php', $data);
				break;
			
			case "modal_import":
				$data_return = load_view(__DIR__.'/views/viewe.modal.import.php', $data);
				break;

			default:
				$data_return = sprintf(_("Page Not Found (%s)!!!!"), $page);
		}
		return $data_return;
	}

	public function ajaxRequest($req, &$setting)
	{
		// ** Allow remote consultation with Postman **
		// ********************************************
		// $setting['authenticate'] = false;
		// $setting['allowremote'] = true;
		// ********************************************
		$allow_commands = array(
			'getGrid',
			'add',
			'edit',
			'delete',
			'empty',
			'export',
			'import'
		);
		return in_array($req, $allow_commands);
	}

	public function ajaxHandler()
	{
		$request = $_REQUEST;
		$command = isset($request['command']) ? trim($request['command']) : '';
		
		switch ($command)
		{
			case 'getGrid':
				$ret = array();
				foreach ($this->getAll() as $key => $value)
				{
					$ret[] = array(
						'number' => $key,
						'name'	 => isset($value['name']) ? $value['name'] : $key,
						'dial'	 => isset($value['speeddial']) ? $value['speeddial'] : ""
					);
				}
				$return_data = $ret;
				break;

			case 'add':
				$number = isset($request['number']) ? trim($request['number']) : '';
				$name = isset($request['name']) ? trim($request['name']) : '';
				$speeddial = isset($request['speeddial']) ? trim($request['speeddial']) : '';
				$gensd = isset($request['gensd']) ? trim($request['gensd']) : 'no';

				$return_data = array(
					"status" => false,
					"message" => _("Failed to add phonebook entry.")
				);
				if (empty($number))
				{
					$return_data['message'] = _("Number cannot be empty.");
				}
				elseif (empty($name))
				{
					$return_data['message'] = _("Name cannot be empty.");
				}
				elseif (empty($speeddial) && $gensd != 'yes')
				{
					$return_data['message'] = _("Speeddial cannot be empty unless 'Generate Speeddial' is selected.");
				}
				else
				{
					if ($this->add($number, $name, $speeddial, $gensd))
					{
						$return_data = array(
							"status" => true,
							"message" => _("Phonebook entry added successfully.")
						);
					}
				}
				break;
			
			case 'edit':
				$editnumber = isset($request['editnumber']) ? trim($request['editnumber']) : '';
				$editspeeddial = isset($request['editspeeddial']) ? trim($request['editspeeddial']) : '';
				$number = isset($request['number']) ? trim($request['number']) : '';
				$name = isset($request['name']) ? trim($request['name']) : '';
				$speeddial = isset($request['speeddial']) ? trim($request['speeddial']) : '';
				$gensd = isset($request['gensd']) ? trim($request['gensd']) : 'no';

				$return_data = array(
					"status" => false,
					"message" => _("Failed to edit phonebook entry.")
				);

				if (empty($number))
				{
					$return_data['message'] = _("Number cannot be empty.");
				}
				elseif (empty($editnumber))
				{
					$return_data['message'] = _("Original number cannot be empty.");
				}
				elseif (empty($name))
				{
					$return_data['message'] = _("Name cannot be empty.");
				}
				elseif (empty($editspeeddial))
				{
					$return_data['message'] = _("Original speeddial cannot be empty.");
				}
				elseif (empty($speeddial) && $gensd != 'yes')
				{
					$return_data['message'] = _("Speeddial cannot be empty unless 'Generate Speeddial' is selected.");
				}
				else
				{
					// Delete old entry
					if (! $this->del($editnumber, $editspeeddial))
					{
						$return_data['message'] = _("Failed to delete original phonebook entry.");
					}
					else
					{
						// Add new entry
						if ($this->add($number, $name, $speeddial, $gensd))
						{
							$return_data = array("status" => true, "message" => _("Phonebook entry edited successfully."));
						}
					}
				}
				break;

			case 'delete':
				$number = isset($request['number']) ? trim($request['number']) : '';
				$speeddial = isset($request['speeddial']) ? trim($request['speeddial']) : '';

				$return_data = array(
					"status" => false,
					"message" => _("Failed to delete phonebook entry.")
				);
				if (empty($number))
				{
					$return_data['message'] = _("Number cannot be empty.");
				}
				else
				{
					if ($this->del($number, $speeddial))
					{
						$return_data = array(
							"status" => true,
							"message" => _("Phonebook entry deleted successfully.")
						);
					}
				}
				break;
			
			case 'empty':
				if ($this->empty())
				{
					$return_data = array(
						"status" => true,
						"message" => _("Phonebook emptied successfully.")
					);
				}
				else
				{
					$return_data = array(
						"status" => false,
						"message" => _("Failed to empty phonebook.")
					);
				}
				break;

			case 'export':
				$format_export = isset($request['format_export']) ? strtolower(trim($request['format_export'])) : 'csv';
				$data_export   = $this->export($format_export);

				$this->sendDownload($data_export['header'], $data_export['filename']);
				echo $data_export['data'];
				exit;
				break;

			case 'import':
				$action = isset($request['action']) ? strtolower(trim($request['action'])) : 'importfile';
				$format = isset($request['format']) ? strtolower(trim($request['format'])) : 'csv';
				switch ($action)
				{
					case 'importfile':
						$data_import = $this->import($format, 'newdata');
						$i = $data_import['imported'];
						$n = $data_import['total'];

						$return_data = array(
							"status" => true,
							"message" => sprintf(_("Imported %d of %d phonebook entries."), $i, $n)
						);
						break;
					
					case 'importtext':
						$newdata_tmp = isset($request['newdata']) ? trim($request['newdata']) : '';
						if (empty($newdata_tmp))
						{
							$return_data = array(
								"status" => false,
								"message" => _("Failed to import phonebook entries from text.")
							);
							break;
						}
						
						$return_data = array(
							"status" => false,
							"message" => _("Import from text not yet implemented.")
						);
						break;
					
					default:
						$return_data = array(
							"status" => false,
							"message" => _("Invalid import action.")
						);
				}
				break;

			default:
				$return_data = array(
					"status" => false,
					"message" => _("Command not found!"),
					"command" => $command
				);
		}
		return $return_data;
	}


	private function buildSpeedDialList(bool $padKeys = false, bool $nullWhenEmpty = false)
	{
		if (!$this->astman->connected())
		{
			return $nullWhenEmpty ? null : [];
		}

		$list = $this->astman->database_show();
		$numbers = [];

		foreach ($list as $k => $v)
		{
			if ($v === null || empty($k))
			{
				continue;
			}

			// /cidname/<num> => <name>
			if (substr($k, 1, 7) === 'cidname')
			{
				$ext = substr($k, 9);
				if (!isset($numbers[$ext]))
				{
					$numbers[$ext] = [];
				}
				$numbers[$ext]['name'] = $v;
			}

			// /sysspeeddials/<speeddial> => <num>
			if (substr($k, 1, 13) === 'sysspeeddials')
			{
				$ext = (string)$v;              // in astdb: value = extension
				$speed = substr($k, 15);        // key contains the speeddial
				if (!isset($numbers[$ext]))
				{
					$numbers[$ext] = [];
				}
				$numbers[$ext]['speeddial'] = $speed;
			}
		}

		if (empty($numbers))
		{
			return $nullWhenEmpty ? null : [];
		}

		// Sort by name without reindexing keys
		uasort($numbers, function ($a, $b)
		{
			return strcasecmp($a['name'] ?? '', $b['name'] ?? '');
		});

		// Apply the key format that differs between getAll() and list()
		$ret = [];
		foreach ($numbers as $ext => $data)
		{
			$key = $padKeys ? (' ' . $ext . ' ') : $ext;
			$ret[$key] = $data;
		}
		return $ret;
	}

	public function getAll()
	{
		return $this->buildSpeedDialList(false, false); // Key normals, [] if empty
	}

	public function add($number, $name, $speeddial = "", $gensd = "no")
	{
		if ($this->astman->connected())
		{
			if ('yes' == $gensd)
			{
				if (empty($speeddial))
				{
					for ($nbr = 99; $nbr > 0; --$nbr)
					{
						if (false === $this->astman->database_get('sysspeeddials', sprintf('%02d', $nbr)))
						{
							$speeddial = sprintf('%02d', $nbr);
							break;
						}
					}
				}
			}
			$this->astman->database_put('cidname', $number, $name);
			if ('' != $speeddial)
			{
				$this->astman->database_put('sysspeeddials', $speeddial, $number);
			}
			return true;
		}
		return false;
	}

	public function del($number, $speeddial)
	{
		if ($this->astman->connected())
		{
			$this->astman->database_del("cidname", trim($number));
			if ($speeddial != '')
			{
				$this->astman->database_del("sysspeeddials", trim($speeddial));
			}
			return true;
		}
		return false;
	}

	public function empty()
	{
		if ($this->astman->connected())
		{
			$this->astman->database_deltree("cidname");
			$this->astman->database_deltree("sysspeeddials");
			return true;
		}
		return false;
	}



	// ** Import phonebook entries from CSV, XML, or JSON **
	public function import($format = 'csv', $field_name = 'csv')
	{
		$allowed_formats = array('csv', 'xml', 'json');
		if (!in_array(strtolower($format), $allowed_formats))
		{
			$format = 'csv';
		}

		$format = strtolower($format);
		$rows = [];

		$this->assertUploadOk($field_name); // o 'file', el nombre que uses en el form
		$tmp = $_FILES[$field_name]['tmp_name'];

		switch ($format)
		{
			case 'json':
				$rows = $this->parseJsonFile($tmp);
				break;

			case 'xml':
				$rows = $this->parseXmlFile($tmp);
				break;

			case 'csv':
			default:
				$rows = $this->parseCsvFile($tmp);
				break;
		}

		// Apply changes
		$imported = 0;
		$total = count($rows);

		foreach ($rows as $r)
		{
			// Sanitize inputs
			$name 	   = $this->cleanName($r['name'] ?? '');
			$number    = $this->cleanNumber($r['number'] ?? '');
			$speeddial = $this->cleanSpeedDial($r['speeddial'] ?? '');

			if ($number === '' || $speeddial === '')
			{
				continue;
			}

			// If you want to "replace", delete by speeddial or by number according to your real logic
			// Note: Here you must decide what the unique key is in your module.
			$this->del($number, $speeddial);
			$this->add($number, $name, $speeddial);

			$imported++;
		}
		return ['total' => $total, 'imported' => $imported];
	}

	private function parseCsvFile($tmp)
	{
		$rows = [];
		$fh = fopen($tmp, 'rb');
		if (!$fh) return $rows;
		while (($fields = fgetcsv($fh, 0, ';', '"')) !== false)
		{
			// Skip empty lines
			if (!$fields || count($fields) < 3) continue;

			// Remove BOM only from first field
        	$fields[0] = preg_replace('/^\xEF\xBB\xBF/', '', $fields[0]);

			$rows[] = [
				'name'      => trim((string)$fields[0], " \t\n\r\0\x0B\""),
            	'number'    => trim((string)$fields[1], " \t\n\r\0\x0B\""),
            	'speeddial' => trim((string)$fields[2], " \t\n\r\0\x0B\""),
			];
		}
		fclose($fh);
		return $rows;
	}

	private function parseJsonFile($tmp)
	{
		$raw = file_get_contents($tmp);
		$data = json_decode($raw, true);
		if (!is_array($data)) return [];

		// waiting: [{name, number, speeddial}, ...]
		$rows = [];
		foreach ($data as $r)
		{
			if (!is_array($r)) continue;
			$rows[] = [
				'name'      => trim((string)($r['name'] ?? '')),
				'number'    => trim((string)($r['number'] ?? '')),
				'speeddial' => trim((string)($r['speeddial'] ?? '')),
			];
		}
		return $rows;
	}

	private function parseXmlFile($tmp)
	{
		libxml_use_internal_errors(true);
		$xml = simplexml_load_file($tmp);
		if (!$xml) return [];

		$rows = [];
		foreach ($xml->entry as $e)
		{
			$rows[] = [
				'name' => (string)($e->name ?? ''),
				'number' => (string)($e->number ?? ''),
				'speeddial' => (string)($e->speeddial ?? ''),
			];
		}
		return $rows;
	}

	private function cleanName($s)
	{
		$s = str_replace("\t", '', $s);
		return trim($s);
	}

	private function cleanNumber($s)
	{
		$s = trim((string)$s);
		$s = preg_replace('/[^\d+]/', '', $s);
		return $s !== null ? $s : '';
	}

	private function cleanSpeedDial($s)
	{
		$s = trim($s);
		return ctype_digit($s) ? $s : '';
	}

	private function assertUploadOk($field)
	{
		if (!isset($_FILES[$field]))
		{
			throw new \Exception(_("No file uploaded"));
		}

		if (!empty($_FILES[$field]['error']))
		{
			throw new \Exception(sprintf(_("Upload error - %s"), $_FILES[$field]['error']));
		}

		if (!is_uploaded_file($_FILES[$field]['tmp_name']))
		{
			throw new \Exception(_("Invalid upload"));
		}

		// (optional) limit size
		if (!empty($_FILES[$field]['size']) && $_FILES[$field]['size'] > 1024 * 1024)
		{
			throw new \Exception(_("File too large (max 1MB)"));
		}
	}




	// ** Export phonebook entries to CSV, XML, or JSON **
	private function export($format = 'csv', $filename = null)
	{
		$formats_allowed = array('csv', 'xml', 'json');

		if (!in_array(strtolower($format), $formats_allowed))
		{
			$format = 'csv';
		}

		if ($filename === null)
		{
			$filename = 'phonebook.' . $format;
		}

		$data_return = array(
			'header' => "",
			'data'   => "",
			"filename"=> $filename,
			"format"  => $format
		);

		$format = strtolower($format);
		$data = $this->getAll(); // ['100' => ['name'=>..., 'speeddial'=>...], ...]

		$rows = [];
		foreach ($data as $ext => $v)
		{
			$rows[] = [
				'name'     => (string)($v['name'] ?? ''),
				'number'   => (string)$ext,                 // text to preserve leading zeros
				'speeddial'=> (string)($v['speeddial'] ?? '')
			];
		}

		switch ($format)
		{
			case 'json':
				$data_return['header'] = 'application/json; charset=UTF-8';
				$data_return['data'] = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
				break;

			case 'xml':
				$data_return['header'] = 'application/xml; charset=UTF-8';
				$data_return['data'] = $this->toXml($rows);
				break;

			case 'csv':
			default:
				$data_return['header'] = 'text/csv; charset=UTF-8';
				$data_return['data'] = "\xEF\xBB\xBF" . $this->toCsv($rows, ';'); // BOM for Excel
				break;
		}
		return $data_return;
	}

	private function sendDownload($contentType, $filename)
	{
		header('Content-Type: ' . $contentType);
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('X-Content-Type-Options: nosniff');
	}

	private function toCsv($rows, $sep = ';')
	{
		$escape = function ($s)
		{
			$s = str_replace('"', '""', $s);
			return '"' . $s . '"';
		};

		$out = '';
		// (optional) header
		$out .= $escape('name') . $sep . $escape('number') . $sep . $escape('speeddial') . "\r\n";

		foreach ($rows as $r)
		{
			$out .= $escape($r['name']) . $sep . $escape($r['number']) . $sep . $escape($r['speeddial']) . "\r\n";
		}
		return $out;
	}

	private function toXml($rows)
	{
		$xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><phonebook/>');

		foreach ($rows as $r)
		{
			$entry = $xml->addChild('entry');
			$entry->addChild('name', htmlspecialchars($r['name'], ENT_XML1 | ENT_COMPAT, 'UTF-8'));
			$entry->addChild('number', htmlspecialchars($r['number'], ENT_XML1 | ENT_COMPAT, 'UTF-8'));
			$entry->addChild('speeddial', htmlspecialchars($r['speeddial'], ENT_XML1 | ENT_COMPAT, 'UTF-8'));
		}

		return $xml->asXML();
	}

}