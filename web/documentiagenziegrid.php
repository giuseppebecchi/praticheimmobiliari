<?php include_once "usersinfo.php" ?>
<?php

// Create page object
if (!isset($documentiagenzie_grid)) $documentiagenzie_grid = new cdocumentiagenzie_grid();

// Page init
$documentiagenzie_grid->Page_Init();

// Page main
$documentiagenzie_grid->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$documentiagenzie_grid->Page_Render();
?>
<?php if ($documentiagenzie->Export == "") { ?>
<script type="text/javascript">

// Form object
var fdocumentiagenziegrid = new ew_Form("fdocumentiagenziegrid", "grid");
fdocumentiagenziegrid.FormKeyCountName = '<?php echo $documentiagenzie_grid->FormKeyCountName ?>';

// Validate form
fdocumentiagenziegrid.Validate = function() {
	if (!this.ValidateRequired)
		return true; // Ignore validation
	var $ = jQuery, fobj = this.GetForm(), $fobj = $(fobj);
	if ($fobj.find("#a_confirm").val() == "F")
		return true;
	var elm, felm, uelm, addcnt = 0;
	var $k = $fobj.find("#" + this.FormKeyCountName); // Get key_count
	var rowcnt = ($k[0]) ? parseInt($k.val(), 10) : 1;
	var startcnt = (rowcnt == 0) ? 0 : 1; // Check rowcnt == 0 => Inline-Add
	var gridinsert = $fobj.find("#a_list").val() == "gridinsert";
	for (var i = startcnt; i <= rowcnt; i++) {
		var infix = ($k[0]) ? String(i) : "";
		$fobj.data("rowindex", infix);
		var checkrow = (gridinsert) ? !this.EmptyRow(infix) : true;
		if (checkrow) {
			addcnt++;
			felm = this.GetElements("x" + infix + "_file");
			elm = this.GetElements("fn_x" + infix + "_file");
			if (felm && elm && !ew_HasValue(elm))
				return this.OnError(felm, "<?php echo ew_JsEncode2(str_replace("%s", $documentiagenzie->file->FldCaption(), $documentiagenzie->file->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_data_documento");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $documentiagenzie->data_documento->FldCaption(), $documentiagenzie->data_documento->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_data_documento");
			if (elm && !ew_CheckDateDef(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($documentiagenzie->data_documento->FldErrMsg()) ?>");

			// Fire Form_CustomValidate event
			if (!this.Form_CustomValidate(fobj))
				return false;
		} // End Grid Add checking
	}
	return true;
}

// Check empty row
fdocumentiagenziegrid.EmptyRow = function(infix) {
	var fobj = this.Form;
	if (ew_ValueChanged(fobj, infix, "tipologie_documenti_id", false)) return false;
	if (ew_ValueChanged(fobj, infix, "descrizione", false)) return false;
	if (ew_ValueChanged(fobj, infix, "file", false)) return false;
	if (ew_ValueChanged(fobj, infix, "data_documento", false)) return false;
	return true;
}

// Form_CustomValidate event
fdocumentiagenziegrid.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fdocumentiagenziegrid.ValidateRequired = true;
<?php } else { ?>
fdocumentiagenziegrid.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
fdocumentiagenziegrid.Lists["x_tipologie_documenti_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_titolo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"tipologie_documenti"};

// Form object for search
</script>
<?php } ?>
<?php
if ($documentiagenzie->CurrentAction == "gridadd") {
	if ($documentiagenzie->CurrentMode == "copy") {
		$bSelectLimit = $documentiagenzie_grid->UseSelectLimit;
		if ($bSelectLimit) {
			$documentiagenzie_grid->TotalRecs = $documentiagenzie->SelectRecordCount();
			$documentiagenzie_grid->Recordset = $documentiagenzie_grid->LoadRecordset($documentiagenzie_grid->StartRec-1, $documentiagenzie_grid->DisplayRecs);
		} else {
			if ($documentiagenzie_grid->Recordset = $documentiagenzie_grid->LoadRecordset())
				$documentiagenzie_grid->TotalRecs = $documentiagenzie_grid->Recordset->RecordCount();
		}
		$documentiagenzie_grid->StartRec = 1;
		$documentiagenzie_grid->DisplayRecs = $documentiagenzie_grid->TotalRecs;
	} else {
		$documentiagenzie->CurrentFilter = "0=1";
		$documentiagenzie_grid->StartRec = 1;
		$documentiagenzie_grid->DisplayRecs = $documentiagenzie->GridAddRowCount;
	}
	$documentiagenzie_grid->TotalRecs = $documentiagenzie_grid->DisplayRecs;
	$documentiagenzie_grid->StopRec = $documentiagenzie_grid->DisplayRecs;
} else {
	$bSelectLimit = $documentiagenzie_grid->UseSelectLimit;
	if ($bSelectLimit) {
		if ($documentiagenzie_grid->TotalRecs <= 0)
			$documentiagenzie_grid->TotalRecs = $documentiagenzie->SelectRecordCount();
	} else {
		if (!$documentiagenzie_grid->Recordset && ($documentiagenzie_grid->Recordset = $documentiagenzie_grid->LoadRecordset()))
			$documentiagenzie_grid->TotalRecs = $documentiagenzie_grid->Recordset->RecordCount();
	}
	$documentiagenzie_grid->StartRec = 1;
	$documentiagenzie_grid->DisplayRecs = $documentiagenzie_grid->TotalRecs; // Display all records
	if ($bSelectLimit)
		$documentiagenzie_grid->Recordset = $documentiagenzie_grid->LoadRecordset($documentiagenzie_grid->StartRec-1, $documentiagenzie_grid->DisplayRecs);

	// Set no record found message
	if ($documentiagenzie->CurrentAction == "" && $documentiagenzie_grid->TotalRecs == 0) {
		if (!$Security->CanList())
			$documentiagenzie_grid->setWarningMessage(ew_DeniedMsg());
		if ($documentiagenzie_grid->SearchWhere == "0=101")
			$documentiagenzie_grid->setWarningMessage($Language->Phrase("EnterSearchCriteria"));
		else
			$documentiagenzie_grid->setWarningMessage($Language->Phrase("NoRecord"));
	}
}
$documentiagenzie_grid->RenderOtherOptions();
?>
<?php $documentiagenzie_grid->ShowPageHeader(); ?>
<?php
$documentiagenzie_grid->ShowMessage();
?>
<?php if ($documentiagenzie_grid->TotalRecs > 0 || $documentiagenzie->CurrentAction <> "") { ?>
<div class="panel panel-default ewGrid documentiagenzie">
<div id="fdocumentiagenziegrid" class="ewForm form-inline">
<div id="gmp_documentiagenzie" class="<?php if (ew_IsResponsiveLayout()) { echo "table-responsive "; } ?>ewGridMiddlePanel">
<table id="tbl_documentiagenziegrid" class="table ewTable">
<?php echo $documentiagenzie->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Header row
$documentiagenzie_grid->RowType = EW_ROWTYPE_HEADER;

// Render list options
$documentiagenzie_grid->RenderListOptions();

// Render list options (header, left)
$documentiagenzie_grid->ListOptions->Render("header", "left");
?>
<?php if ($documentiagenzie->tipologie_documenti_id->Visible) { // tipologie_documenti_id ?>
	<?php if ($documentiagenzie->SortUrl($documentiagenzie->tipologie_documenti_id) == "") { ?>
		<th data-name="tipologie_documenti_id"><div id="elh_documentiagenzie_tipologie_documenti_id" class="documentiagenzie_tipologie_documenti_id"><div class="ewTableHeaderCaption"><?php echo $documentiagenzie->tipologie_documenti_id->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="tipologie_documenti_id"><div><div id="elh_documentiagenzie_tipologie_documenti_id" class="documentiagenzie_tipologie_documenti_id">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $documentiagenzie->tipologie_documenti_id->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($documentiagenzie->tipologie_documenti_id->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($documentiagenzie->tipologie_documenti_id->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($documentiagenzie->descrizione->Visible) { // descrizione ?>
	<?php if ($documentiagenzie->SortUrl($documentiagenzie->descrizione) == "") { ?>
		<th data-name="descrizione"><div id="elh_documentiagenzie_descrizione" class="documentiagenzie_descrizione"><div class="ewTableHeaderCaption"><?php echo $documentiagenzie->descrizione->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="descrizione"><div><div id="elh_documentiagenzie_descrizione" class="documentiagenzie_descrizione">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $documentiagenzie->descrizione->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($documentiagenzie->descrizione->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($documentiagenzie->descrizione->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($documentiagenzie->file->Visible) { // file ?>
	<?php if ($documentiagenzie->SortUrl($documentiagenzie->file) == "") { ?>
		<th data-name="file"><div id="elh_documentiagenzie_file" class="documentiagenzie_file"><div class="ewTableHeaderCaption"><?php echo $documentiagenzie->file->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="file"><div><div id="elh_documentiagenzie_file" class="documentiagenzie_file">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $documentiagenzie->file->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($documentiagenzie->file->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($documentiagenzie->file->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($documentiagenzie->data_documento->Visible) { // data_documento ?>
	<?php if ($documentiagenzie->SortUrl($documentiagenzie->data_documento) == "") { ?>
		<th data-name="data_documento"><div id="elh_documentiagenzie_data_documento" class="documentiagenzie_data_documento"><div class="ewTableHeaderCaption"><?php echo $documentiagenzie->data_documento->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="data_documento"><div><div id="elh_documentiagenzie_data_documento" class="documentiagenzie_data_documento">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $documentiagenzie->data_documento->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($documentiagenzie->data_documento->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($documentiagenzie->data_documento->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$documentiagenzie_grid->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
$documentiagenzie_grid->StartRec = 1;
$documentiagenzie_grid->StopRec = $documentiagenzie_grid->TotalRecs; // Show all records

// Restore number of post back records
if ($objForm) {
	$objForm->Index = -1;
	if ($objForm->HasValue($documentiagenzie_grid->FormKeyCountName) && ($documentiagenzie->CurrentAction == "gridadd" || $documentiagenzie->CurrentAction == "gridedit" || $documentiagenzie->CurrentAction == "F")) {
		$documentiagenzie_grid->KeyCount = $objForm->GetValue($documentiagenzie_grid->FormKeyCountName);
		$documentiagenzie_grid->StopRec = $documentiagenzie_grid->StartRec + $documentiagenzie_grid->KeyCount - 1;
	}
}
$documentiagenzie_grid->RecCnt = $documentiagenzie_grid->StartRec - 1;
if ($documentiagenzie_grid->Recordset && !$documentiagenzie_grid->Recordset->EOF) {
	$documentiagenzie_grid->Recordset->MoveFirst();
	$bSelectLimit = $documentiagenzie_grid->UseSelectLimit;
	if (!$bSelectLimit && $documentiagenzie_grid->StartRec > 1)
		$documentiagenzie_grid->Recordset->Move($documentiagenzie_grid->StartRec - 1);
} elseif (!$documentiagenzie->AllowAddDeleteRow && $documentiagenzie_grid->StopRec == 0) {
	$documentiagenzie_grid->StopRec = $documentiagenzie->GridAddRowCount;
}

// Initialize aggregate
$documentiagenzie->RowType = EW_ROWTYPE_AGGREGATEINIT;
$documentiagenzie->ResetAttrs();
$documentiagenzie_grid->RenderRow();
if ($documentiagenzie->CurrentAction == "gridadd")
	$documentiagenzie_grid->RowIndex = 0;
if ($documentiagenzie->CurrentAction == "gridedit")
	$documentiagenzie_grid->RowIndex = 0;
while ($documentiagenzie_grid->RecCnt < $documentiagenzie_grid->StopRec) {
	$documentiagenzie_grid->RecCnt++;
	if (intval($documentiagenzie_grid->RecCnt) >= intval($documentiagenzie_grid->StartRec)) {
		$documentiagenzie_grid->RowCnt++;
		if ($documentiagenzie->CurrentAction == "gridadd" || $documentiagenzie->CurrentAction == "gridedit" || $documentiagenzie->CurrentAction == "F") {
			$documentiagenzie_grid->RowIndex++;
			$objForm->Index = $documentiagenzie_grid->RowIndex;
			if ($objForm->HasValue($documentiagenzie_grid->FormActionName))
				$documentiagenzie_grid->RowAction = strval($objForm->GetValue($documentiagenzie_grid->FormActionName));
			elseif ($documentiagenzie->CurrentAction == "gridadd")
				$documentiagenzie_grid->RowAction = "insert";
			else
				$documentiagenzie_grid->RowAction = "";
		}

		// Set up key count
		$documentiagenzie_grid->KeyCount = $documentiagenzie_grid->RowIndex;

		// Init row class and style
		$documentiagenzie->ResetAttrs();
		$documentiagenzie->CssClass = "";
		if ($documentiagenzie->CurrentAction == "gridadd") {
			if ($documentiagenzie->CurrentMode == "copy") {
				$documentiagenzie_grid->LoadRowValues($documentiagenzie_grid->Recordset); // Load row values
				$documentiagenzie_grid->SetRecordKey($documentiagenzie_grid->RowOldKey, $documentiagenzie_grid->Recordset); // Set old record key
			} else {
				$documentiagenzie_grid->LoadDefaultValues(); // Load default values
				$documentiagenzie_grid->RowOldKey = ""; // Clear old key value
			}
		} else {
			$documentiagenzie_grid->LoadRowValues($documentiagenzie_grid->Recordset); // Load row values
		}
		$documentiagenzie->RowType = EW_ROWTYPE_VIEW; // Render view
		if ($documentiagenzie->CurrentAction == "gridadd") // Grid add
			$documentiagenzie->RowType = EW_ROWTYPE_ADD; // Render add
		if ($documentiagenzie->CurrentAction == "gridadd" && $documentiagenzie->EventCancelled && !$objForm->HasValue("k_blankrow")) // Insert failed
			$documentiagenzie_grid->RestoreCurrentRowFormValues($documentiagenzie_grid->RowIndex); // Restore form values
		if ($documentiagenzie->CurrentAction == "gridedit") { // Grid edit
			if ($documentiagenzie->EventCancelled) {
				$documentiagenzie_grid->RestoreCurrentRowFormValues($documentiagenzie_grid->RowIndex); // Restore form values
			}
			if ($documentiagenzie_grid->RowAction == "insert")
				$documentiagenzie->RowType = EW_ROWTYPE_ADD; // Render add
			else
				$documentiagenzie->RowType = EW_ROWTYPE_EDIT; // Render edit
		}
		if ($documentiagenzie->CurrentAction == "gridedit" && ($documentiagenzie->RowType == EW_ROWTYPE_EDIT || $documentiagenzie->RowType == EW_ROWTYPE_ADD) && $documentiagenzie->EventCancelled) // Update failed
			$documentiagenzie_grid->RestoreCurrentRowFormValues($documentiagenzie_grid->RowIndex); // Restore form values
		if ($documentiagenzie->RowType == EW_ROWTYPE_EDIT) // Edit row
			$documentiagenzie_grid->EditRowCnt++;
		if ($documentiagenzie->CurrentAction == "F") // Confirm row
			$documentiagenzie_grid->RestoreCurrentRowFormValues($documentiagenzie_grid->RowIndex); // Restore form values

		// Set up row id / data-rowindex
		$documentiagenzie->RowAttrs = array_merge($documentiagenzie->RowAttrs, array('data-rowindex'=>$documentiagenzie_grid->RowCnt, 'id'=>'r' . $documentiagenzie_grid->RowCnt . '_documentiagenzie', 'data-rowtype'=>$documentiagenzie->RowType));

		// Render row
		$documentiagenzie_grid->RenderRow();

		// Render list options
		$documentiagenzie_grid->RenderListOptions();

		// Skip delete row / empty row for confirm page
		if ($documentiagenzie_grid->RowAction <> "delete" && $documentiagenzie_grid->RowAction <> "insertdelete" && !($documentiagenzie_grid->RowAction == "insert" && $documentiagenzie->CurrentAction == "F" && $documentiagenzie_grid->EmptyRow())) {
?>
	<tr<?php echo $documentiagenzie->RowAttributes() ?>>
<?php

// Render list options (body, left)
$documentiagenzie_grid->ListOptions->Render("body", "left", $documentiagenzie_grid->RowCnt);
?>
	<?php if ($documentiagenzie->tipologie_documenti_id->Visible) { // tipologie_documenti_id ?>
		<td data-name="tipologie_documenti_id"<?php echo $documentiagenzie->tipologie_documenti_id->CellAttributes() ?>>
<?php if ($documentiagenzie->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $documentiagenzie_grid->RowCnt ?>_documentiagenzie_tipologie_documenti_id" class="form-group documentiagenzie_tipologie_documenti_id">
<select data-table="documentiagenzie" data-field="x_tipologie_documenti_id" data-value-separator="<?php echo $documentiagenzie->tipologie_documenti_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id"<?php echo $documentiagenzie->tipologie_documenti_id->EditAttributes() ?>>
<?php echo $documentiagenzie->tipologie_documenti_id->SelectOptionListHtml("x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id") ?>
</select>
<input type="hidden" name="s_x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" id="s_x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo $documentiagenzie->tipologie_documenti_id->LookupFilterQuery() ?>">
</span>
<input type="hidden" data-table="documentiagenzie" data-field="x_tipologie_documenti_id" name="o<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" id="o<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo ew_HtmlEncode($documentiagenzie->tipologie_documenti_id->OldValue) ?>">
<?php } ?>
<?php if ($documentiagenzie->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $documentiagenzie_grid->RowCnt ?>_documentiagenzie_tipologie_documenti_id" class="form-group documentiagenzie_tipologie_documenti_id">
<select data-table="documentiagenzie" data-field="x_tipologie_documenti_id" data-value-separator="<?php echo $documentiagenzie->tipologie_documenti_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id"<?php echo $documentiagenzie->tipologie_documenti_id->EditAttributes() ?>>
<?php echo $documentiagenzie->tipologie_documenti_id->SelectOptionListHtml("x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id") ?>
</select>
<input type="hidden" name="s_x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" id="s_x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo $documentiagenzie->tipologie_documenti_id->LookupFilterQuery() ?>">
</span>
<?php } ?>
<?php if ($documentiagenzie->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $documentiagenzie_grid->RowCnt ?>_documentiagenzie_tipologie_documenti_id" class="documentiagenzie_tipologie_documenti_id">
<span<?php echo $documentiagenzie->tipologie_documenti_id->ViewAttributes() ?>>
<?php echo $documentiagenzie->tipologie_documenti_id->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="documentiagenzie" data-field="x_tipologie_documenti_id" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo ew_HtmlEncode($documentiagenzie->tipologie_documenti_id->FormValue) ?>">
<input type="hidden" data-table="documentiagenzie" data-field="x_tipologie_documenti_id" name="o<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" id="o<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo ew_HtmlEncode($documentiagenzie->tipologie_documenti_id->OldValue) ?>">
<?php } ?>
<a id="<?php echo $documentiagenzie_grid->PageObjName . "_row_" . $documentiagenzie_grid->RowCnt ?>"></a></td>
	<?php } ?>
<?php if ($documentiagenzie->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<input type="hidden" data-table="documentiagenzie" data-field="x_id" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_id" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($documentiagenzie->id->CurrentValue) ?>">
<input type="hidden" data-table="documentiagenzie" data-field="x_id" name="o<?php echo $documentiagenzie_grid->RowIndex ?>_id" id="o<?php echo $documentiagenzie_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($documentiagenzie->id->OldValue) ?>">
<?php } ?>
<?php if ($documentiagenzie->RowType == EW_ROWTYPE_EDIT || $documentiagenzie->CurrentMode == "edit") { ?>
<input type="hidden" data-table="documentiagenzie" data-field="x_id" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_id" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($documentiagenzie->id->CurrentValue) ?>">
<?php } ?>
	<?php if ($documentiagenzie->descrizione->Visible) { // descrizione ?>
		<td data-name="descrizione"<?php echo $documentiagenzie->descrizione->CellAttributes() ?>>
<?php if ($documentiagenzie->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $documentiagenzie_grid->RowCnt ?>_documentiagenzie_descrizione" class="form-group documentiagenzie_descrizione">
<input type="text" data-table="documentiagenzie" data-field="x_descrizione" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($documentiagenzie->descrizione->getPlaceHolder()) ?>" value="<?php echo $documentiagenzie->descrizione->EditValue ?>"<?php echo $documentiagenzie->descrizione->EditAttributes() ?>>
</span>
<input type="hidden" data-table="documentiagenzie" data-field="x_descrizione" name="o<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" id="o<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($documentiagenzie->descrizione->OldValue) ?>">
<?php } ?>
<?php if ($documentiagenzie->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $documentiagenzie_grid->RowCnt ?>_documentiagenzie_descrizione" class="form-group documentiagenzie_descrizione">
<input type="text" data-table="documentiagenzie" data-field="x_descrizione" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($documentiagenzie->descrizione->getPlaceHolder()) ?>" value="<?php echo $documentiagenzie->descrizione->EditValue ?>"<?php echo $documentiagenzie->descrizione->EditAttributes() ?>>
</span>
<?php } ?>
<?php if ($documentiagenzie->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $documentiagenzie_grid->RowCnt ?>_documentiagenzie_descrizione" class="documentiagenzie_descrizione">
<span<?php echo $documentiagenzie->descrizione->ViewAttributes() ?>>
<?php echo $documentiagenzie->descrizione->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="documentiagenzie" data-field="x_descrizione" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($documentiagenzie->descrizione->FormValue) ?>">
<input type="hidden" data-table="documentiagenzie" data-field="x_descrizione" name="o<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" id="o<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($documentiagenzie->descrizione->OldValue) ?>">
<?php } ?>
</td>
	<?php } ?>
	<?php if ($documentiagenzie->file->Visible) { // file ?>
		<td data-name="file"<?php echo $documentiagenzie->file->CellAttributes() ?>>
<?php if ($documentiagenzie_grid->RowAction == "insert") { // Add record ?>
<span id="el$rowindex$_documentiagenzie_file" class="form-group documentiagenzie_file">
<div id="fd_x<?php echo $documentiagenzie_grid->RowIndex ?>_file">
<span title="<?php echo $documentiagenzie->file->FldTitle() ? $documentiagenzie->file->FldTitle() : $Language->Phrase("ChooseFile") ?>" class="btn btn-default btn-sm fileinput-button ewTooltip<?php if ($documentiagenzie->file->ReadOnly || $documentiagenzie->file->Disabled) echo " hide"; ?>">
	<span><?php echo $Language->Phrase("ChooseFileBtn") ?></span>
	<input type="file" title=" " data-table="documentiagenzie" data-field="x_file" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_file"<?php echo $documentiagenzie->file->EditAttributes() ?>>
</span>
<input type="hidden" name="fn_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fn_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="<?php echo $documentiagenzie->file->Upload->FileName ?>">
<input type="hidden" name="fa_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fa_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="0">
<input type="hidden" name="fs_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fs_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="255">
<input type="hidden" name="fx_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fx_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="<?php echo $documentiagenzie->file->UploadAllowedFileExt ?>">
<input type="hidden" name="fm_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fm_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="<?php echo $documentiagenzie->file->UploadMaxFileSize ?>">
</div>
<table id="ft_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" class="table table-condensed pull-left ewUploadTable"><tbody class="files"></tbody></table>
</span>
<input type="hidden" data-table="documentiagenzie" data-field="x_file" name="o<?php echo $documentiagenzie_grid->RowIndex ?>_file" id="o<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="<?php echo ew_HtmlEncode($documentiagenzie->file->OldValue) ?>">
<?php } elseif ($documentiagenzie->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $documentiagenzie_grid->RowCnt ?>_documentiagenzie_file" class="documentiagenzie_file">
<span<?php echo $documentiagenzie->file->ViewAttributes() ?>>
<?php echo ew_GetFileViewTag($documentiagenzie->file, $documentiagenzie->file->ListViewValue()) ?>
</span>
</span>
<?php } else  { // Edit record ?>
<span id="el<?php echo $documentiagenzie_grid->RowCnt ?>_documentiagenzie_file" class="form-group documentiagenzie_file">
<div id="fd_x<?php echo $documentiagenzie_grid->RowIndex ?>_file">
<span title="<?php echo $documentiagenzie->file->FldTitle() ? $documentiagenzie->file->FldTitle() : $Language->Phrase("ChooseFile") ?>" class="btn btn-default btn-sm fileinput-button ewTooltip<?php if ($documentiagenzie->file->ReadOnly || $documentiagenzie->file->Disabled) echo " hide"; ?>">
	<span><?php echo $Language->Phrase("ChooseFileBtn") ?></span>
	<input type="file" title=" " data-table="documentiagenzie" data-field="x_file" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_file"<?php echo $documentiagenzie->file->EditAttributes() ?>>
</span>
<input type="hidden" name="fn_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fn_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="<?php echo $documentiagenzie->file->Upload->FileName ?>">
<?php if (@$_POST["fa_x<?php echo $documentiagenzie_grid->RowIndex ?>_file"] == "0") { ?>
<input type="hidden" name="fa_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fa_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="0">
<?php } else { ?>
<input type="hidden" name="fa_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fa_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="1">
<?php } ?>
<input type="hidden" name="fs_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fs_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="255">
<input type="hidden" name="fx_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fx_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="<?php echo $documentiagenzie->file->UploadAllowedFileExt ?>">
<input type="hidden" name="fm_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fm_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="<?php echo $documentiagenzie->file->UploadMaxFileSize ?>">
</div>
<table id="ft_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" class="table table-condensed pull-left ewUploadTable"><tbody class="files"></tbody></table>
</span>
<?php } ?>
</td>
	<?php } ?>
	<?php if ($documentiagenzie->data_documento->Visible) { // data_documento ?>
		<td data-name="data_documento"<?php echo $documentiagenzie->data_documento->CellAttributes() ?>>
<?php if ($documentiagenzie->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $documentiagenzie_grid->RowCnt ?>_documentiagenzie_data_documento" class="form-group documentiagenzie_data_documento">
<input type="text" data-table="documentiagenzie" data-field="x_data_documento" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($documentiagenzie->data_documento->getPlaceHolder()) ?>" value="<?php echo $documentiagenzie->data_documento->EditValue ?>"<?php echo $documentiagenzie->data_documento->EditAttributes() ?>>
<?php if (!$documentiagenzie->data_documento->ReadOnly && !$documentiagenzie->data_documento->Disabled && !isset($documentiagenzie->data_documento->EditAttrs["readonly"]) && !isset($documentiagenzie->data_documento->EditAttrs["disabled"])) { ?>
<script type="text/javascript">
ew_CreateCalendar("fdocumentiagenziegrid", "x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento", 0);
</script>
<?php } ?>
</span>
<input type="hidden" data-table="documentiagenzie" data-field="x_data_documento" name="o<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" id="o<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" value="<?php echo ew_HtmlEncode($documentiagenzie->data_documento->OldValue) ?>">
<?php } ?>
<?php if ($documentiagenzie->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $documentiagenzie_grid->RowCnt ?>_documentiagenzie_data_documento" class="form-group documentiagenzie_data_documento">
<input type="text" data-table="documentiagenzie" data-field="x_data_documento" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($documentiagenzie->data_documento->getPlaceHolder()) ?>" value="<?php echo $documentiagenzie->data_documento->EditValue ?>"<?php echo $documentiagenzie->data_documento->EditAttributes() ?>>
<?php if (!$documentiagenzie->data_documento->ReadOnly && !$documentiagenzie->data_documento->Disabled && !isset($documentiagenzie->data_documento->EditAttrs["readonly"]) && !isset($documentiagenzie->data_documento->EditAttrs["disabled"])) { ?>
<script type="text/javascript">
ew_CreateCalendar("fdocumentiagenziegrid", "x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento", 0);
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($documentiagenzie->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $documentiagenzie_grid->RowCnt ?>_documentiagenzie_data_documento" class="documentiagenzie_data_documento">
<span<?php echo $documentiagenzie->data_documento->ViewAttributes() ?>>
<?php echo $documentiagenzie->data_documento->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="documentiagenzie" data-field="x_data_documento" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" value="<?php echo ew_HtmlEncode($documentiagenzie->data_documento->FormValue) ?>">
<input type="hidden" data-table="documentiagenzie" data-field="x_data_documento" name="o<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" id="o<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" value="<?php echo ew_HtmlEncode($documentiagenzie->data_documento->OldValue) ?>">
<?php } ?>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$documentiagenzie_grid->ListOptions->Render("body", "right", $documentiagenzie_grid->RowCnt);
?>
	</tr>
<?php if ($documentiagenzie->RowType == EW_ROWTYPE_ADD || $documentiagenzie->RowType == EW_ROWTYPE_EDIT) { ?>
<script type="text/javascript">
fdocumentiagenziegrid.UpdateOpts(<?php echo $documentiagenzie_grid->RowIndex ?>);
</script>
<?php } ?>
<?php
	}
	} // End delete row checking
	if ($documentiagenzie->CurrentAction <> "gridadd" || $documentiagenzie->CurrentMode == "copy")
		if (!$documentiagenzie_grid->Recordset->EOF) $documentiagenzie_grid->Recordset->MoveNext();
}
?>
<?php
	if ($documentiagenzie->CurrentMode == "add" || $documentiagenzie->CurrentMode == "copy" || $documentiagenzie->CurrentMode == "edit") {
		$documentiagenzie_grid->RowIndex = '$rowindex$';
		$documentiagenzie_grid->LoadDefaultValues();

		// Set row properties
		$documentiagenzie->ResetAttrs();
		$documentiagenzie->RowAttrs = array_merge($documentiagenzie->RowAttrs, array('data-rowindex'=>$documentiagenzie_grid->RowIndex, 'id'=>'r0_documentiagenzie', 'data-rowtype'=>EW_ROWTYPE_ADD));
		ew_AppendClass($documentiagenzie->RowAttrs["class"], "ewTemplate");
		$documentiagenzie->RowType = EW_ROWTYPE_ADD;

		// Render row
		$documentiagenzie_grid->RenderRow();

		// Render list options
		$documentiagenzie_grid->RenderListOptions();
		$documentiagenzie_grid->StartRowCnt = 0;
?>
	<tr<?php echo $documentiagenzie->RowAttributes() ?>>
<?php

// Render list options (body, left)
$documentiagenzie_grid->ListOptions->Render("body", "left", $documentiagenzie_grid->RowIndex);
?>
	<?php if ($documentiagenzie->tipologie_documenti_id->Visible) { // tipologie_documenti_id ?>
		<td data-name="tipologie_documenti_id">
<?php if ($documentiagenzie->CurrentAction <> "F") { ?>
<span id="el$rowindex$_documentiagenzie_tipologie_documenti_id" class="form-group documentiagenzie_tipologie_documenti_id">
<select data-table="documentiagenzie" data-field="x_tipologie_documenti_id" data-value-separator="<?php echo $documentiagenzie->tipologie_documenti_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id"<?php echo $documentiagenzie->tipologie_documenti_id->EditAttributes() ?>>
<?php echo $documentiagenzie->tipologie_documenti_id->SelectOptionListHtml("x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id") ?>
</select>
<input type="hidden" name="s_x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" id="s_x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo $documentiagenzie->tipologie_documenti_id->LookupFilterQuery() ?>">
</span>
<?php } else { ?>
<span id="el$rowindex$_documentiagenzie_tipologie_documenti_id" class="form-group documentiagenzie_tipologie_documenti_id">
<span<?php echo $documentiagenzie->tipologie_documenti_id->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $documentiagenzie->tipologie_documenti_id->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="documentiagenzie" data-field="x_tipologie_documenti_id" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo ew_HtmlEncode($documentiagenzie->tipologie_documenti_id->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="documentiagenzie" data-field="x_tipologie_documenti_id" name="o<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" id="o<?php echo $documentiagenzie_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo ew_HtmlEncode($documentiagenzie->tipologie_documenti_id->OldValue) ?>">
</td>
	<?php } ?>
	<?php if ($documentiagenzie->descrizione->Visible) { // descrizione ?>
		<td data-name="descrizione">
<?php if ($documentiagenzie->CurrentAction <> "F") { ?>
<span id="el$rowindex$_documentiagenzie_descrizione" class="form-group documentiagenzie_descrizione">
<input type="text" data-table="documentiagenzie" data-field="x_descrizione" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($documentiagenzie->descrizione->getPlaceHolder()) ?>" value="<?php echo $documentiagenzie->descrizione->EditValue ?>"<?php echo $documentiagenzie->descrizione->EditAttributes() ?>>
</span>
<?php } else { ?>
<span id="el$rowindex$_documentiagenzie_descrizione" class="form-group documentiagenzie_descrizione">
<span<?php echo $documentiagenzie->descrizione->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $documentiagenzie->descrizione->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="documentiagenzie" data-field="x_descrizione" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($documentiagenzie->descrizione->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="documentiagenzie" data-field="x_descrizione" name="o<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" id="o<?php echo $documentiagenzie_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($documentiagenzie->descrizione->OldValue) ?>">
</td>
	<?php } ?>
	<?php if ($documentiagenzie->file->Visible) { // file ?>
		<td data-name="file">
<span id="el$rowindex$_documentiagenzie_file" class="form-group documentiagenzie_file">
<div id="fd_x<?php echo $documentiagenzie_grid->RowIndex ?>_file">
<span title="<?php echo $documentiagenzie->file->FldTitle() ? $documentiagenzie->file->FldTitle() : $Language->Phrase("ChooseFile") ?>" class="btn btn-default btn-sm fileinput-button ewTooltip<?php if ($documentiagenzie->file->ReadOnly || $documentiagenzie->file->Disabled) echo " hide"; ?>">
	<span><?php echo $Language->Phrase("ChooseFileBtn") ?></span>
	<input type="file" title=" " data-table="documentiagenzie" data-field="x_file" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_file"<?php echo $documentiagenzie->file->EditAttributes() ?>>
</span>
<input type="hidden" name="fn_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fn_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="<?php echo $documentiagenzie->file->Upload->FileName ?>">
<input type="hidden" name="fa_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fa_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="0">
<input type="hidden" name="fs_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fs_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="255">
<input type="hidden" name="fx_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fx_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="<?php echo $documentiagenzie->file->UploadAllowedFileExt ?>">
<input type="hidden" name="fm_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" id= "fm_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="<?php echo $documentiagenzie->file->UploadMaxFileSize ?>">
</div>
<table id="ft_x<?php echo $documentiagenzie_grid->RowIndex ?>_file" class="table table-condensed pull-left ewUploadTable"><tbody class="files"></tbody></table>
</span>
<input type="hidden" data-table="documentiagenzie" data-field="x_file" name="o<?php echo $documentiagenzie_grid->RowIndex ?>_file" id="o<?php echo $documentiagenzie_grid->RowIndex ?>_file" value="<?php echo ew_HtmlEncode($documentiagenzie->file->OldValue) ?>">
</td>
	<?php } ?>
	<?php if ($documentiagenzie->data_documento->Visible) { // data_documento ?>
		<td data-name="data_documento">
<?php if ($documentiagenzie->CurrentAction <> "F") { ?>
<span id="el$rowindex$_documentiagenzie_data_documento" class="form-group documentiagenzie_data_documento">
<input type="text" data-table="documentiagenzie" data-field="x_data_documento" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($documentiagenzie->data_documento->getPlaceHolder()) ?>" value="<?php echo $documentiagenzie->data_documento->EditValue ?>"<?php echo $documentiagenzie->data_documento->EditAttributes() ?>>
<?php if (!$documentiagenzie->data_documento->ReadOnly && !$documentiagenzie->data_documento->Disabled && !isset($documentiagenzie->data_documento->EditAttrs["readonly"]) && !isset($documentiagenzie->data_documento->EditAttrs["disabled"])) { ?>
<script type="text/javascript">
ew_CreateCalendar("fdocumentiagenziegrid", "x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento", 0);
</script>
<?php } ?>
</span>
<?php } else { ?>
<span id="el$rowindex$_documentiagenzie_data_documento" class="form-group documentiagenzie_data_documento">
<span<?php echo $documentiagenzie->data_documento->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $documentiagenzie->data_documento->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="documentiagenzie" data-field="x_data_documento" name="x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" id="x<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" value="<?php echo ew_HtmlEncode($documentiagenzie->data_documento->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="documentiagenzie" data-field="x_data_documento" name="o<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" id="o<?php echo $documentiagenzie_grid->RowIndex ?>_data_documento" value="<?php echo ew_HtmlEncode($documentiagenzie->data_documento->OldValue) ?>">
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$documentiagenzie_grid->ListOptions->Render("body", "right", $documentiagenzie_grid->RowCnt);
?>
<script type="text/javascript">
fdocumentiagenziegrid.UpdateOpts(<?php echo $documentiagenzie_grid->RowIndex ?>);
</script>
	</tr>
<?php
}
?>
</tbody>
</table>
<?php if ($documentiagenzie->CurrentMode == "add" || $documentiagenzie->CurrentMode == "copy") { ?>
<input type="hidden" name="a_list" id="a_list" value="gridinsert">
<input type="hidden" name="<?php echo $documentiagenzie_grid->FormKeyCountName ?>" id="<?php echo $documentiagenzie_grid->FormKeyCountName ?>" value="<?php echo $documentiagenzie_grid->KeyCount ?>">
<?php echo $documentiagenzie_grid->MultiSelectKey ?>
<?php } ?>
<?php if ($documentiagenzie->CurrentMode == "edit") { ?>
<input type="hidden" name="a_list" id="a_list" value="gridupdate">
<input type="hidden" name="<?php echo $documentiagenzie_grid->FormKeyCountName ?>" id="<?php echo $documentiagenzie_grid->FormKeyCountName ?>" value="<?php echo $documentiagenzie_grid->KeyCount ?>">
<?php echo $documentiagenzie_grid->MultiSelectKey ?>
<?php } ?>
<?php if ($documentiagenzie->CurrentMode == "") { ?>
<input type="hidden" name="a_list" id="a_list" value="">
<?php } ?>
<input type="hidden" name="detailpage" value="fdocumentiagenziegrid">
</div>
<?php

// Close recordset
if ($documentiagenzie_grid->Recordset)
	$documentiagenzie_grid->Recordset->Close();
?>
<?php if ($documentiagenzie_grid->ShowOtherOptions) { ?>
<div class="panel-footer ewGridLowerPanel">
<?php
	foreach ($documentiagenzie_grid->OtherOptions as &$option)
		$option->Render("body", "bottom");
?>
</div>
<div class="clearfix"></div>
<?php } ?>
</div>
</div>
<?php } ?>
<?php if ($documentiagenzie_grid->TotalRecs == 0 && $documentiagenzie->CurrentAction == "") { // Show other options ?>
<div class="ewListOtherOptions">
<?php
	foreach ($documentiagenzie_grid->OtherOptions as &$option) {
		$option->ButtonClass = "";
		$option->Render("body", "");
	}
?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php if ($documentiagenzie->Export == "") { ?>
<script type="text/javascript">
fdocumentiagenziegrid.Init();
</script>
<?php } ?>
<?php
$documentiagenzie_grid->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<?php
$documentiagenzie_grid->Page_Terminate();
?>
