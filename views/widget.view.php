<?php

/**
 * @var CView $this
 * @var array $data
 */

$view = new CWidgetView($data);

if ($data['image_url'] !== '') {
	$config = array_key_exists('config', $data) ? $data['config'] : null;

	$img = (new CTag('img', true))
		->setAttribute('src', $data['image_url'])
		->addClass('item-value-image')
		->setAttribute('style', 'order: 2;');

	$container = (new CDiv($img))->addClass('item-value-image-container');

	if ($config && $config['show_name'] && array_key_exists('item_name', $data) && $data['item_name'] !== '') {
		$name_style = 'font-size: '.$config['name_size'].'%;';
		if ($config['name_bold']) {
			$name_style .= ' font-weight: bold;';
		}
		$name_style .= ' order: '.($config['name_pos'] == 0 ? 1 : 3).';';
		
		$label = (new CDiv($data['item_name']))
			->addClass('item-value-label-name')
			->setAttribute('style', $name_style);
		$container->addItem($label);
	}

	if ($config && $config['show_value'] && array_key_exists('item_value_str', $data)) {
		$val_style = 'font-size: '.$config['value_size'].'%;';
		if ($config['value_bold']) {
			$val_style .= ' font-weight: bold;';
		}
		$val_style .= ' order: '.($config['value_pos'] == 0 ? 1 : 3).';';

		$val_container = (new CDiv())->addClass('item-value-label-value-container')
			->setAttribute('style', $val_style);
			
		$val_text = (new CSpan($data['item_value_str']))->addClass('item-value-text');

		if ($config['show_units'] && $config['item_units'] !== '') {
			$units_style = 'font-size: '.$config['units_size'].'%;';
			if ($config['units_bold']) {
				$units_style .= ' font-weight: bold;';
			}

			$units_text = (new CSpan($config['item_units']))
				->addClass('item-value-units')
				->setAttribute('style', $units_style);

			// units_pos: 0=Before, 1=After, 2=Above, 3=Below
			if ($config['units_pos'] == 0) {
				$val_container->addClass('units-row');
				$val_container->addItem([$units_text, new CSpan(' '), $val_text]);
			} elseif ($config['units_pos'] == 1) {
				$val_container->addClass('units-row');
				$val_container->addItem([$val_text, new CSpan(' '), $units_text]);
			} elseif ($config['units_pos'] == 2) {
				$val_container->addClass('units-col');
				$val_container->addItem([$units_text, $val_text]);
			} elseif ($config['units_pos'] == 3) {
				$val_container->addClass('units-col');
				$val_container->addItem([$val_text, $units_text]);
			}
		} else {
			$val_container->addItem($val_text);
		}

		$container->addItem($val_container);
	}

	$view->addItem($container);
} else {
	$view->addItem(
		(new CDiv(_('No image selected')))->addClass('item-value-image-empty')
	);
}

$view->show();
