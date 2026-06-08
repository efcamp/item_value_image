<?php

namespace Modules\ItemValueImage\Includes;

use Zabbix\Widgets\CWidgetForm;
use Zabbix\Widgets\CWidgetField;
use Zabbix\Widgets\Fields\CWidgetFieldPatternSelectItem;
use Zabbix\Widgets\Fields\CWidgetFieldSelect;
use Zabbix\Widgets\Fields\CWidgetFieldTextBox;
use Zabbix\Widgets\Fields\CWidgetFieldCheckBox;
use Zabbix\Widgets\Fields\CWidgetFieldIntegerBox;
use API;

class WidgetForm extends CWidgetForm {

	public function addFields(): self {
		$this->addField(
			(new CWidgetFieldPatternSelectItem('items', _('Item pattern')))
				->setFlags(CWidgetField::FLAG_NOT_EMPTY | CWidgetField::FLAG_LABEL_ASTERISK)
		);

		// Get all images
		$images = API::Image()->get([
			'output' => ['imageid', 'name'],
			'filter' => ['imagetype' => 1]
		]);
		
		$image_choices = [0 => _('None')];
		foreach ($images as $image) {
			$image_choices[(int)$image['imageid']] = $image['name'];
		}

		$this->addField(
			(new CWidgetFieldSelect('bg_image', _('Default image'), $image_choices))
				->setDefault(0)
		);

		// Item Name configuration
		$this->addField(
			(new CWidgetFieldCheckBox('show_name', _('Show Item Name')))->setDefault(1)
		);
		$this->addField(
			(new CWidgetFieldSelect('name_pos', _('Position'), [0 => _('Top'), 1 => _('Bottom')]))->setDefault(1)
		);
		$this->addField(
			(new CWidgetFieldIntegerBox('name_size', _('Size (%)'), 1, 1000))->setDefault(100)
		);
		$this->addField(
			(new CWidgetFieldCheckBox('name_bold', _('Bold')))->setDefault(0)
		);

		// Item Value configuration
		$this->addField(
			(new CWidgetFieldCheckBox('show_value', _('Show Item Value')))->setDefault(1)
		);
		$this->addField(
			(new CWidgetFieldSelect('value_pos', _('Position'), [0 => _('Top'), 1 => _('Bottom')]))->setDefault(1)
		);
		$this->addField(
			(new CWidgetFieldIntegerBox('value_size', _('Size (%)'), 1, 1000))->setDefault(100)
		);
		$this->addField(
			(new CWidgetFieldCheckBox('value_bold', _('Bold')))->setDefault(0)
		);
		$this->addField(
			(new CWidgetFieldIntegerBox('value_decimals', _('Decimal places'), 0, 10))->setDefault(2)
		);

		// Units configuration
		$this->addField(
			(new CWidgetFieldCheckBox('show_units', _('Show Units')))->setDefault(1)
		);
		$this->addField(
			(new CWidgetFieldTextBox('units', _('Units (override)')))
		);
		$this->addField(
			(new CWidgetFieldIntegerBox('units_size', _('Size (%)'), 1, 1000))->setDefault(100)
		);
		$this->addField(
			(new CWidgetFieldCheckBox('units_bold', _('Bold')))->setDefault(0)
		);
		$this->addField(
			(new CWidgetFieldSelect('units_pos', _('Position relative to value'), [
				0 => _('Before value'),
				1 => _('After value'),
				2 => _('Above value'),
				3 => _('Below value')
			]))->setDefault(1)
		);

		for ($i = 0; $i < 10; $i++) {
			$this->addField(
				(new CWidgetFieldTextBox('threshold_val_'.$i, _('Threshold')))
			);
			$this->addField(
				(new CWidgetFieldSelect('threshold_img_'.$i, _('Image'), $image_choices))
					->setDefault(0)
			);
		}

		return $this;
	}
}
