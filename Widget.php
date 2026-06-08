<?php

namespace Modules\ItemValueImage;

use Zabbix\Core\CWidget;

class Widget extends CWidget {

	public function getDefaultName(): string {
		return _('Item Value Image');
	}
}
