<?php

namespace Modules\ItemValueImage\Actions;

use CControllerDashboardWidgetView;
use CControllerResponseData;
use API;

class WidgetView extends CControllerDashboardWidgetView {

	protected function doAction(): void {
		$items_field = $this->fields_values['items'];
		$bg_image = $this->fields_values['bg_image'];
		
		$thresholds = [];
		for ($i = 0; $i < 10; $i++) {
			$val = $this->fields_values['threshold_val_'.$i];
			$img = $this->fields_values['threshold_img_'.$i];
			if ($val !== '' && $img != 0) {
				$thresholds[] = [
					'value' => (float) $val,
					'imageid' => $img
				];
			}
		}

		// Sort thresholds descending so we can easily check $value >= $threshold
		usort($thresholds, function($a, $b) {
			return $b['value'] <=> $a['value'];
		});

		$config = [
			'show_name' => array_key_exists('show_name', $this->fields_values) ? $this->fields_values['show_name'] : 1,
			'name_pos' => array_key_exists('name_pos', $this->fields_values) ? $this->fields_values['name_pos'] : 1,
			'name_size' => array_key_exists('name_size', $this->fields_values) ? $this->fields_values['name_size'] : 100,
			'name_bold' => array_key_exists('name_bold', $this->fields_values) ? $this->fields_values['name_bold'] : 0,
			
			'show_value' => array_key_exists('show_value', $this->fields_values) ? $this->fields_values['show_value'] : 1,
			'value_pos' => array_key_exists('value_pos', $this->fields_values) ? $this->fields_values['value_pos'] : 1,
			'value_size' => array_key_exists('value_size', $this->fields_values) ? $this->fields_values['value_size'] : 100,
			'value_bold' => array_key_exists('value_bold', $this->fields_values) ? $this->fields_values['value_bold'] : 0,
			'value_decimals' => array_key_exists('value_decimals', $this->fields_values) ? $this->fields_values['value_decimals'] : 2,

			'show_units' => array_key_exists('show_units', $this->fields_values) ? $this->fields_values['show_units'] : 1,
			'units' => array_key_exists('units', $this->fields_values) ? $this->fields_values['units'] : '',
			'units_size' => array_key_exists('units_size', $this->fields_values) ? $this->fields_values['units_size'] : 100,
			'units_bold' => array_key_exists('units_bold', $this->fields_values) ? $this->fields_values['units_bold'] : 0,
			'units_pos' => array_key_exists('units_pos', $this->fields_values) ? $this->fields_values['units_pos'] : 1,
			'item_units' => ''
		];

		$selected_imageid = $bg_image;
		$item_value = null;
		$item_name = '';
		$item_value_str = '';

		if ($items_field) {
			$pattern = $items_field[0]; // PatternSelectItem returns an array of strings
			
			// Find actual itemid based on pattern
			$items = API::Item()->get([
				'output' => ['itemid', 'name', 'units', 'value_type'],
				'search' => ['name' => $pattern],
				'searchWildcardsEnabled' => true,
				'limit' => 1
			]);

			if ($items) {
				$actual_itemid = $items[0]['itemid'];
				
				// Get item value
				$history = API::History()->get([
					'output' => 'extend',
					'itemids' => $actual_itemid,
					'sortfield' => 'clock',
					'sortorder' => 'DESC',
					'limit' => 1
				]);

				if ($history) {
					$item_value = (float) $history[0]['value'];
					$item_name = $items[0]['name'];
					
					$item_value_str = number_format($item_value, $config['value_decimals'], '.', '');
					$config['item_units'] = $config['units'] !== '' ? $config['units'] : $items[0]['units'];

					foreach ($thresholds as $threshold) {
						if ($item_value >= $threshold['value']) {
							$selected_imageid = $threshold['imageid'];
							break;
						}
					}
				}
			}
		}

		$image_url = '';
		if ($selected_imageid != 0) {
			$image_url = 'imgstore.php?iconid='.$selected_imageid;
		}

		$this->setResponse(new CControllerResponseData([
			'name' => $this->getInput('name', $this->widget->getDefaultName()),
			'image_url' => $image_url,
			'item_value' => $item_value,
			'item_name' => $item_name,
			'item_value_str' => $item_value_str,
			'config' => $config,
			'user' => [
				'debug_mode' => $this->getDebugMode()
			]
		]));
	}
}
