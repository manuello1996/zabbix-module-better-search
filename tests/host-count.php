<?php declare(strict_types = 1);

// Run with: php tests/host-count.php

class CController {
}

class API {
	public static HostCountApi $host;

	public static function Host(): HostCountApi {
		return self::$host;
	}
}

class HostCountApi {
	public array $calls = [];

	public function __construct(private array $hosts) {
	}

	public function get(array $options): string {
		if (($options['countOutput'] ?? false) !== true || ($options['searchByAny'] ?? false) !== true
				|| isset($options['output'])
				|| isset($options['hostids']) || isset($options['limit'])) {
			throw new RuntimeException('Counting must return a scalar without fetching host IDs.');
		}

		$this->calls[] = $options;
		$count = 0;

		foreach ($this->hosts as $host) {
			if (!$host['visible']) {
				continue;
			}

			// Zabbix searchInventory uses an inner join, including for an empty array.
			if (array_key_exists('searchInventory', $options) && $host['notes'] === null) {
				continue;
			}

			$matches = false;
			foreach ($options['search'] as $field => $pattern) {
				foreach ((array) $host[$field] as $value) {
					$matches = $matches || stripos($value, $pattern) !== false;
				}
			}

			// searchByAny combines host, interface and inventory search predicates with OR.
			if (isset($options['searchInventory']['notes'])) {
				$matches = $matches || stripos($host['notes'], $options['searchInventory']['notes']) !== false;
			}

			$count += (int) $matches;
		}

		return (string) $count;
	}
}

require dirname(__DIR__).'/actions/Search.php';

$hosts = [
	['host' => 'match-no-inventory', 'name' => 'First', 'dns' => [], 'ip' => [], 'notes' => null, 'visible' => true],
	['host' => 'second', 'name' => 'MATCH overlap', 'dns' => [], 'ip' => [], 'notes' => 'match', 'visible' => true],
	['host' => 'third', 'name' => 'Notes only', 'dns' => [], 'ip' => [], 'notes' => 'MATCH', 'visible' => true],
	['host' => 'fourth', 'name' => 'Interfaces', 'dns' => ['match.local', 'match.other'], 'ip' => ['192.0.2.1', '192.0.2.2'], 'notes' => '', 'visible' => true],
	['host' => 'fifth', 'name' => 'Address only', 'dns' => [], 'ip' => ['match'], 'notes' => null, 'visible' => true],
	['host' => 'sixth', 'name' => 'Other', 'dns' => [], 'ip' => [], 'notes' => '', 'visible' => true],
	['host' => 'match-hidden', 'name' => 'MATCH hidden', 'dns' => [], 'ip' => [], 'notes' => 'match', 'visible' => false]
];

$controller = new Modules\BetterSearch\Actions\Search();
$pattern = new ReflectionProperty($controller, 'search');
$count = new ReflectionMethod($controller, 'getHostsCount');

foreach (['match' => 5, 'Notes only' => 1, '192.0.2.' => 1, 'missing' => 0] as $search => $expected) {
	API::$host = new HostCountApi($hosts);
	$pattern->setValue($controller, $search);
	$actual = $count->invoke($controller);

	if ($actual !== $expected || count(API::$host->calls) !== 3) {
		throw new RuntimeException('Incorrect deduplicated count for '.$search.': '.$actual);
	}
}

echo "PASS: counts preserve hosts without inventory, overlap, interface matches and permissions using scalar API queries.\n";
