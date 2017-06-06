<?php

class m170606_083417_blog extends CDbMigration
{
	public function safeUp()
	{
		$innodbOptions = 'ENGINE=InnoDB DEFAULT CHARSET=utf8';

		$this->createTable('{{blog_author}}', [
			'id' => 'pk',
			'url' => 'VARCHAR(255) NOT NULL',
			'name' => 'VARCHAR(255) NOT NULL',
			'notice' => 'VARCHAR(255)',
			'img' => 'VARCHAR(255)',
			'department' => 'TEXT',
			'position' => 'INT DEFAULT 500',
			'visible' => 'SMALLINT NOT NULL DEFAULT 0',
		], $innodbOptions);
		$this->createIndex('idx_blog_author_url', '{{blog_author}}', 'url', true);

		$this->createTable('{{blog_section}}', [
			'id' => 'pk',
			'position' => 'INT DEFAULT 500',
			'url' => 'VARCHAR(255) NOT NULL',
			'name' => 'VARCHAR(255) NOT NULL',
			'notice' => "TEXT NOT NULL DEFAULT ''",
			'img' => "TEXT NOT NULL DEFAULT ''",
			'visible' => 'SMALLINT NOT NULL DEFAULT 0',
		], $innodbOptions);
		$this->createIndex('idx_blog_section_url', '{{blog_section}}', 'url', true);

		$this->createTable('{{blog_section_img}}', [
			'id' => 'pk',
			'parent' => 'INT NOT NULL',
			'name' => 'VARCHAR(255) NOT NULL',
			'notice' => 'VARCHAR(255) NOT NULL',
			'type' => 'VARCHAR(255) NOT NULL DEFAULT \'main\'',
			'position' => 'INTEGER NOT NULL DEFAULT 500',
		], $innodbOptions);

		$this->createTable('{{blog_post}}', [
			'id' => 'pk',
			'section_id' => 'INT NOT NULL DEFAULT 1',
			'position' =>  "INT NOT NULL DEFAULT 500",
			'url' => "VARCHAR(255) NOT NULL",
			'visible' => "SMALLINT NOT NULL",
			'main' => "SMALLINT NOT NULL DEFAULT 0",
			'date' => "DATE DEFAULT NULL",
			'author_id' => "INT NOT NULL DEFAULT 0",
			'redactor_id' => "INT NOT NULL DEFAULT 0",
			'name' => "VARCHAR(255) NOT NULL DEFAULT ''",
			'subcaption' => "VARCHAR(255) NOT NULL DEFAULT ''",
			'notice' => "TEXT NOT NULL DEFAULT ''",
			'content' => "TEXT NOT NULL DEFAULT ''",
			'img' => " VARCHAR(255) NOT NULL",
			'views' => " INT NOT NULL DEFAULT '0'",
			'time_read' => "VARCHAR(255) NOT NULL DEFAULT ''",
			'meta_title' => "TEXT",
			'meta_description' => "TEXT",
		], $innodbOptions);

		$this->addForeignKey('fk_blog_section', '{{blog_post}}', 'section_id', '{{blog_section}}', 'id');

		$this->createTable('{{blog_post_img}}', [
			'id' => 'pk',
			'parent' => 'INT NOT NULL',
			'name' => 'VARCHAR(255) NOT NULL',
			'notice' => 'VARCHAR(255) NOT NULL',
			'type' => 'VARCHAR(255) NOT NULL DEFAULT \'main\'',
			'position' => 'INTEGER NOT NULL DEFAULT 500',
		], $innodbOptions);

		$this->execute("
			CREATE TABLE {{blog_subscriber}} (
				`id` INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
				`email` VARCHAR(255) NOT NULL,
				`confimation_key` VARCHAR(32) NOT NULL,
				`active` INT(1) NOT NULL DEFAULT 0
			) ENGINE=InnoDB DEFAULT CHARSET=utf8
		");
		$this->createIndex('idx_blog_subscribers_email', '{{blog_subscriber}}', ['email'], true);
		$this->createIndex('idx_blog_subscribers_active', '{{blog_subscriber}}', ['active']);

		$dir = rtrim(realpath(Yii::getPathOfAlias('frontend') . '/../'), '/');
		CFileHelper::createDirectory($dir.'/f/blog/blogauthor/', null, true);
		CFileHelper::createDirectory($dir.'/f/blog/blogsection/', null, true);

		//Заполняем разделы
		$this->insert('{{blog_section}}', [
			'url' => 'kak_vibrat',
			'name' => 'Как выбрать',
			'visible' => 1,
		]);
		$this->insert('{{blog_section_img}}', [
			'name' => 'section_icon_1.png',
			'type' => 'icon',
			'parent' => 1,
		]);
		copy($dir . '/i/blog/section-icon-1.png', $dir . '/f/blog/blogsection/section_icon_1.png');

		//Заполняем авторов
		$this->insert('{{blog_author}}', [
			'name' => 'Алексей Шабельский',
			'department' => 'независимый эксперт',
			'visible' => 1,
			'img' => 'author.jpg',
		]);
		copy($dir . '/i/blog/post-1/author.jpg', $dir . '/f/blog/blogauthor/author.jpg');


		$news = $this->getDbConnection()->createCommand()->from('{{news}}')->queryAll();
		$this->insertMultiple('{{blog_post}}', array_reduce($news, function($items, $item) {
			$items[] = [
				'section_id' => '1',
				'url' => $item['url'],
				'date' => $item['date'],
				'name' => $item['name'],
				'notice' => $item['notice'],
				'subcaption' => $item['subcaption'],
				'content' => $item['content'],
				'views' => 1,
				'visible' => 1,
				'time_read' => '15 мин.',
				'meta_title' => $item['name'],
				'meta_description' => $item['subcaption'],
				'author_id' => 1,
			];
			return $items;
		}, []));


		CFileHelper::copyDirectory($dir . '/f/news', $dir . '/f/blog/blogpost');
		$this->insertMultiple('{{blog_post_img}}', array_reduce($news, function($items, $item) {
			$items[] = [
				'parent' => $item['id'],
				'name' => $item['img'],
				'type' => 'preview',
			];
			return $items;
		}, []));

	}

	public function safeDown()
	{
		/*
		$this->dropTable('{{blog_subscriber}}');
		$this->dropTable('{{blog_post_img}}');
		$this->dropTable('{{blog_section_img}}');
		$this->dropTable('{{blog_post}}');
		$this->dropTable('{{blog_section}}');
		$this->dropTable('{{blog_author}}');
		*/
		return false;
	}
}