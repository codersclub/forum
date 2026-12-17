<?php

class Migration_2026_12_17_12_00_00 extends MpmMigration
{

	public function up(PDO &$pdo)
	{
		// Индекс мог быть добавлен на проде вручную — тогда пропускаем.
		$exists = $pdo
			->query("SHOW INDEX FROM `ibf_sessions` WHERE Key_name = 'running_time'")
			->fetch();

		if ($exists) {
			return;
		}

		$pdo->exec("
			ALTER TABLE `ibf_sessions`
			ADD INDEX `running_time` (`running_time`);
		");
	}

	public function down(PDO &$pdo)
	{
		$pdo->exec("
			ALTER TABLE `ibf_sessions`
			DROP INDEX `running_time`;
		");
	}

}
