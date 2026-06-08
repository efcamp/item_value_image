<?php

/**
 * @var CView $this
 * @var array $data
 */

$form = new CWidgetFormView($data);

$form
	->addField(
		new CWidgetFieldPatternSelectItemView($data['fields']['items'])
	)
	->addField(
		new CWidgetFieldSelectView($data['fields']['bg_image'])
	)
	->addField(new CWidgetFieldCheckBoxView($data['fields']['show_name']))
	->addField(new CWidgetFieldSelectView($data['fields']['name_pos']))
	->addField(new CWidgetFieldIntegerBoxView($data['fields']['name_size']))
	->addField(new CWidgetFieldCheckBoxView($data['fields']['name_bold']))
	->addField(new CWidgetFieldCheckBoxView($data['fields']['show_value']))
	->addField(new CWidgetFieldSelectView($data['fields']['value_pos']))
	->addField(new CWidgetFieldIntegerBoxView($data['fields']['value_size']))
	->addField(new CWidgetFieldCheckBoxView($data['fields']['value_bold']))
	->addField(new CWidgetFieldIntegerBoxView($data['fields']['value_decimals']))
	->addField(new CWidgetFieldCheckBoxView($data['fields']['show_units']))
	->addField(new CWidgetFieldTextBoxView($data['fields']['units']))
	->addField(new CWidgetFieldIntegerBoxView($data['fields']['units_size']))
	->addField(new CWidgetFieldCheckBoxView($data['fields']['units_bold']))
	->addField(new CWidgetFieldSelectView($data['fields']['units_pos']));

// Build the thresholds table manually
$threshold_header_row = [
	_('Threshold (>=)'),
	_('Image'),
	_('Action')
];

$thresholds = (new CTable())
	->setId('thresholds_table')
	->addClass(ZBX_STYLE_TABLE_FORMS)
	->setHeader($threshold_header_row)
	->setFooter(
		(new CCol(
			(new CButton('threshold_add', _('Add')))
				->addClass(ZBX_STYLE_BTN_LINK)
				->addClass('element-table-add')
				->onClick('
					let rows = document.querySelectorAll("#thresholds_table .threshold-row.hidden");
					if (rows.length > 0) {
						rows[0].classList.remove("hidden");
						rows[0].style.display = "";
					}
				')
		))->setColSpan(count($threshold_header_row))
	);

for ($i = 0; $i < 10; $i++) {
	$val_field = $data['fields']['threshold_val_'.$i];
	$img_field = $data['fields']['threshold_img_'.$i];

	$row = (new CRow([
		(new CTextBox($val_field->getName(), $val_field->getValue(), false, 255))
			->setWidth(ZBX_TEXTAREA_SMALL_WIDTH),
		(new CSelect($img_field->getName()))
			->setValue($img_field->getValue())
			->addOptions(CSelect::createOptionsFromArray($img_field->getValues())),
		(new CButton('remove_'.$i, _('Remove')))
			->addClass(ZBX_STYLE_BTN_LINK)
			->addClass('element-table-remove')
			->onClick('
				let tr = this.closest("tr");
				tr.classList.add("hidden");
				tr.style.display = "none";
				tr.querySelector("input[type=text]").value = "";
				tr.querySelector("select").value = "0";
			')
	]))->addClass('threshold-row');

	// Hide rows that are empty, except the first one if all are empty
	if ($val_field->getValue() === '' && $img_field->getValue() == 0) {
		$row->addClass('hidden')->setAttribute('style', 'display: none;');
	}

	$thresholds->addRow($row);
}

$form->addItem([
	(new CLabel(_('Thresholds'), 'thresholds_table')),
	(new CFormField($thresholds))
]);

$form->show();
?>
