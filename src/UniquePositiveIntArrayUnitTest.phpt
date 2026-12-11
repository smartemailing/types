<?php

declare(strict_types = 1);

namespace SmartEmailing\App\Features\Mcp\Shared;

use SE20\Tests\BaseTestCase;
use SmartEmailing\Types\InvalidTypeException;
use Tester\Assert;

$container = require __DIR__ . '/../../../../../tests/bootstrap.php';

final class UniquePositiveIntArrayUnitTest extends BaseTestCase
{

	public function testReturnsPositiveIds(): void
	{
		$ids = UniquePositiveIntArray::extractNotEmpty(['list_ids' => [3, 1]], 'list_ids');

		Assert::same([3, 1], $ids->getValues());
	}

	public function testUnifiesDuplicatedIds(): void
	{
		$ids = UniquePositiveIntArray::extractNotEmpty(['list_ids' => [3, 1, 3, 4, 1]], 'list_ids');

		Assert::same([3, 1, 4], $ids->getValues());
	}

	/**
	 * @dataProvider nonPositiveIdsProvider
	 */
	public function testRejectsNonPositiveIds(
		int $id
	): void
	{
		Assert::exception(
			static fn () => UniquePositiveIntArray::extractOrNull(['purpose_ids' => [5, $id]], 'purpose_ids'),
			InvalidTypeException::class,
			'Problem at key purpose_ids: Expected all members of array to be positive int, got integer (' . $id . ')'
		);
	}

	/**
	 * @return \Generator<string, array<mixed>, void, void>
	 */
	public static function nonPositiveIdsProvider(): \Generator
	{
		yield 'zero' => [0];
		yield 'negative' => [-1];
	}

}

(new UniquePositiveIntArrayUnitTest($container))->run();
