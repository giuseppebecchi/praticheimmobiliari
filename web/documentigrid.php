<?php include_once "usersinfo.php" ?>
<?php

// Create page object
if (!isset($documenti_grid)) $documenti_grid = new cdocumenti_grid();

// Page init
$documenti_grid->Page_Init();

// Page main
$documenti_grid->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$documenti_grid->Page_Render();
?>
<?php if ($documenti->Export == "") { ?>
<script type="text/javascript">

// Form object
var fdocumentigrid = new ew_Form("fdocumentigrid", "grid");
fdocumentigrid.FormKeyCountName = '<?php echo $documenti_grid->FormKeyCountName ?>';

// Validate form
fdocumentigrid.Validate = function() {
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
		var checkrow = (gridinsert) ? !this.EmptyRow(infix) : false;
		if (checkrow) {
			addcnt++;
			felm = this.GetElements("x" + infix + "_file");
			elm = this.GetElements("fn_x" + infix + "_file");
			if (felm && elm && !ew_HasValue(elm))
				return this.OnError(felm, "<?php echo ew_JsEncode2(str_replace("%s", $documenti->file->FldCaption(), $documenti->file->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_data_documento");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $documenti->data_documento->FldCaption(), $documenti->data_documento->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_data_documento");
			if (elm && !ew_CheckDateDef(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($documenti->data_documento->FldErrMsg()) ?>");

			// Fire Form_CustomValidate event
			if (!this.Form_CustomValidate(fobj))
				return false;
		} // End Grid Add checking
	}
	return true;
}

// Check empty row
fdocumentigrid.EmptyRow = function(infix) {
	var fobj = this.Form;
	if (ew_ValueChanged(fobj, infix, "tipologie_documenti_id", false)) return false;
	if (ew_ValueChanged(fobj, infix, "descrizione", false)) return false;
	if (ew_ValueChanged(fobj, infix, "file", false)) return false;
	if (ew_ValueChanged(fobj, infix, "data_documento", false)) return false;
	return true;
}

// Form_CustomValidate event
fdocumentigrid.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fdocumentigrid.ValidateRequired = true;
<?php } else { ?>
fdocumentigrid.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
fdocumentigrid.Lists["x_tipologie_documenti_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_titolo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"tipologie_documenti"};

// Form object for search
</script>
<?php } ?>
<?php
if ($documenti->CurrentAction == "gridadd") {
	if ($documenti->CurrentMode == "copy") {
		$bSelectLimit = $documenti_grid->UseSelectLimit;
		if ($bSelectLimit) {
			$documenti_grid->TotalRecs = $documenti->SelectRecordCount();
			$documenti_grid->Recordset = $documenti_grid->LoadRecordset($documenti_grid->StartRec-1, $documenti_grid->DisplayRecs);
		} else {
			if ($documenti_grid->Recordset = $documenti_grid->LoadRecordset())
				$documenti_grid->TotalRecs = $documenti_grid->Recordset->RecordCount();
		}
		$documenti_grid->StartRec = 1;
		$documenti_grid->DisplayRecs = $documenti_grid->TotalRecs;
	} else {
		$documenti->CurrentFilter = "0=1";
		$documenti_grid->StartRec = 1;
		$documenti_grid->DisplayRecs = $documenti->GridAddRowCount;
	}
	$documenti_grid->TotalRecs = $documenti_grid->DisplayRecs;
	$documenti_grid->StopRec = $documenti_grid->DisplayRecs;
} else {
	$bSelectLimit = $documenti_grid->UseSelectLimit;
	if ($bSelectLimit) {
		if ($documenti_grid->TotalRecs <= 0)
			$documenti_grid->TotalRecs = $documenti->SelectRecordCount();
	} else {
		if (!$documenti_grid->Recordset && ($documenti_grid->Recordset = $documenti_grid->LoadRecordset()))
			$documenti_grid->TotalRecs = $documenti_grid->Recordset->RecordCount();
	}
	$documenti_grid->StartRec = 1;
	$documenti_grid->DisplayRecs = $documenti_grid->TotalRecs; // Display all records
	if ($bSelectLimit)
		$documenti_grid->Recordset = $documenti_grid->LoadRecordset($documenti_grid->StartRec-1, $documenti_grid->DisplayRecs);

	// Set no record found message
	if ($documenti->CurrentAction == "" && $documenti_grid->TotalRecs == 0) {
		if (!$Security->CanList())
			$documenti_grid->setWarningMessage(ew_DeniedMsg());
		if ($documenti_grid->SearchWhere == "0=101")
			$documenti_grid->setWarningMessage($Language->Phrase("EnterSearchCriteria"));
		else
			$documenti_grid->setWarningMessage($Language->Phrase("NoRecord"));
	}
}
$documenti_grid->RenderOtherOptions();
?>
<?php $documenti_grid->ShowPageHeader(); ?>
<?php
$documenti_grid->ShowMessage();
?>
<?php if ($documenti_grid->TotalRecs > 0 || $documenti->CurrentAction <> "") { ?>
<div class="panel panel-default ewGrid documenti">
<div id="fdocumentigrid" class="ewForm form-inline">
<div id="gmp_documenti" class="<?php if (ew_IsResponsiveLayout()) { echo "table-responsive "; } ?>ewGridMiddlePanel">
<table id="tbl_documentigrid" class="table ewTable">
<?php echo $documenti->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Header row
$documenti_grid->RowType = EW_ROWTYPE_HEADER;

// Render list options
$documenti_grid->RenderListOptions();

// Render list options (header, left)
$documenti_grid->ListOptions->Render("header", "left");
?>
<?php if ($documenti->tipologie_documenti_id->Visible) { // tipologie_documenti_id ?>
	<?php if ($documenti->SortUrl($documenti->tipologie_documenti_id) == "") { ?>
		<th data-name="tipologie_documenti_id"><div id="elh_documenti_tipologie_documenti_id" class="documenti_tipologie_documenti_id"><div class="ewTableHeaderCaption"><?php echo $documenti->tipologie_documenti_id->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="tipologie_documenti_id"><div><div id="elh_documenti_tipologie_documenti_id" class="documenti_tipologie_documenti_id">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $documenti->tipologie_documenti_id->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($documenti->tipologie_documenti_id->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($documenti->tipologie_documenti_id->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($documenti->descrizione->Visible) { // descrizione ?>
	<?php if ($documenti->SortUrl($documenti->descrizione) == "") { ?>
		<th data-name="descrizione"><div id="elh_documenti_descrizione" class="documenti_descrizione"><div class="ewTableHeaderCaption"><?php echo $documenti->descrizione->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="descrizione"><div><div id="elh_documenti_descrizione" class="documenti_descrizione">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $documenti->descrizione->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($documenti->descrizione->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($documenti->descrizione->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($documenti->file->Visible) { // file ?>
	<?php if ($documenti->SortUrl($documenti->file) == "") { ?>
		<th data-name="file"><div id="elh_documenti_file" class="documenti_file"><div class="ewTableHeaderCaption"><?php echo $documenti->file->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="file"><div><div id="elh_documenti_file" class="documenti_file">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $documenti->file->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($documenti->file->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($documenti->file->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($documenti->data_documento->Visible) { // data_documento ?>
	<?php if ($documenti->SortUrl($documenti->data_documento) == "") { ?>
		<th data-name="data_documento"><div id="elh_documenti_data_documento" class="documenti_data_documento"><div class="ewTableHeaderCaption"><?php echo $documenti->data_documento->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="data_documento"><div><div id="elh_documenti_data_documento" class="documenti_data_documento">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $documenti->data_documento->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($documenti->data_documento->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($documenti->data_documento->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$documenti_grid->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
$documenti_grid->StartRec = 1;
$documenti_grid->StopRec = $documenti_grid->TotalRecs; // Show all records

// Restore number of post back records
if ($objForm) {
	$objForm->Index = -1;
	if ($objForm->HasValue($documenti_grid->FormKeyCountName) && ($documenti->CurrentAction == "gridadd" || $documenti->CurrentAction == "gridedit" || $documenti->CurrentAction == "F")) {
		$documenti_grid->KeyCount = $objForm->GetValue($documenti_grid->FormKeyCountName);
		$documenti_grid->StopRec = $documenti_grid->StartRec + $documenti_grid->KeyCount - 1;
	}
}
$documenti_grid->RecCnt = $documenti_grid->StartRec - 1;
if ($documenti_grid->Recordset && !$documenti_grid->Recordset->EOF) {
	$documenti_grid->Recordset->MoveFirst();
	$bSelectLimit = $documenti_grid->UseSelectLimit;
	if (!$bSelectLimit && $documenti_grid->StartRec > 1)
		$documenti_grid->Recordset->Move($documenti_grid->StartRec - 1);
} elseif (!$documenti->AllowAddDeleteRow && $documenti_grid->StopRec == 0) {
	$documenti_grid->StopRec = $documenti->GridAddRowCount;
}

// Initialize aggregate
$documenti->RowType = EW_ROWTYPE_AGGREGATEINIT;
$documenti->ResetAttrs();
$documenti_grid->RenderRow();
if ($documenti->CurrentAction == "gridadd")
	$documenti_grid->RowIndex = 0;
if ($documenti->CurrentAction == "gridedit")
	$documenti_grid->RowIndex = 0;


while ($documenti_grid->RecCnt < ($documenti_grid->StopRec + ($documenti->CurrentAction == "gridadd"?0:$documenti->GridAddRowCount))) {
	$documenti_grid->RecCnt++;
	if (intval($documenti_grid->RecCnt) >= intval($documenti_grid->StartRec)) {
		$documenti_grid->RowCnt++;
		if ($documenti->CurrentAction == "gridadd" || $documenti->CurrentAction == "gridedit" || $documenti->CurrentAction == "F") {
			$documenti_grid->RowIndex++;
			$objForm->Index = $documenti_grid->RowIndex;
			if ($objForm->HasValue($documenti_grid->FormActionName))
				$documenti_grid->RowAction = strval($objForm->GetValue($documenti_grid->FormActionName));
			elseif ($documenti->CurrentAction == "gridadd" || $documenti_grid->RecCnt > $documenti_grid->StopRec)
				$documenti_grid->RowAction = "insert";
			else
				$documenti_grid->RowAction = "";
		}

		// Set up key count
		$documenti_grid->KeyCount = $documenti_grid->RowIndex;

		// Init row class and style
		$documenti->ResetAttrs();
		$documenti->CssClass = "";
		if ($documenti->CurrentAction == "gridadd" || $documenti_grid->RecCnt > $documenti_grid->StopRec) {
			if ($documenti->CurrentMode == "copy") {
				$documenti_grid->LoadRowValues($documenti_grid->Recordset); // Load row values
				$documenti_grid->SetRecordKey($documenti_grid->RowOldKey, $documenti_grid->Recordset); // Set old record key
			} else {
				$documenti_grid->LoadDefaultValues(); // Load default values
				$documenti_grid->RowOldKey = ""; // Clear old key value
			}
		} else {
			$documenti_grid->LoadRowValues($documenti_grid->Recordset); // Load row values
		}
		$documenti->RowType = EW_ROWTYPE_VIEW; // Render view
		if ($documenti->CurrentAction == "gridadd") // Grid add
			$documenti->RowType = EW_ROWTYPE_ADD; // Render add
		if ($documenti->CurrentAction == "gridadd" && $documenti->EventCancelled && !$objForm->HasValue("k_blankrow")) // Insert failed
			$documenti_grid->RestoreCurrentRowFormValues($documenti_grid->RowIndex); // Restore form values
		if ($documenti->CurrentAction == "gridedit") { // Grid edit
			if ($documenti->EventCancelled) {
				$documenti_grid->RestoreCurrentRowFormValues($documenti_grid->RowIndex); // Restore form values
			}
			if ($documenti_grid->RowAction == "insert")
				$documenti->RowType = EW_ROWTYPE_ADD; // Render add
			else
				$documenti->RowType = EW_ROWTYPE_EDIT; // Render edit
		}
		if ($documenti->CurrentAction == "gridedit" && ($documenti->RowType == EW_ROWTYPE_EDIT || $documenti->RowType == EW_ROWTYPE_ADD) && $documenti->EventCancelled) // Update failed
			$documenti_grid->RestoreCurrentRowFormValues($documenti_grid->RowIndex); // Restore form values
		if ($documenti->RowType == EW_ROWTYPE_EDIT) // Edit row
			$documenti_grid->EditRowCnt++;
		if ($documenti->CurrentAction == "F") // Confirm row
			$documenti_grid->RestoreCurrentRowFormValues($documenti_grid->RowIndex); // Restore form values

		// Set up row id / data-rowindex
		$documenti->RowAttrs = array_merge($documenti->RowAttrs, array('data-rowindex'=>$documenti_grid->RowCnt, 'id'=>'r' . $documenti_grid->RowCnt . '_documenti', 'data-rowtype'=>$documenti->RowType));

		// Render row
		$documenti_grid->RenderRow();

		// Render list options
		$documenti_grid->RenderListOptions();

		// Skip delete row / empty row for confirm page
		if ($documenti_grid->RowAction <> "delete" && $documenti_grid->RowAction <> "insertdelete" && !($documenti_grid->RowAction == "insert" && $documenti->CurrentAction == "F" && $documenti_grid->EmptyRow())) {
?>
	<tr<?php echo $documenti->RowAttributes() ?>>
<?php

// Render list options (body, left)
$documenti_grid->ListOptions->Render("body", "left", $documenti_grid->RowCnt);
?>
	<?php if ($documenti->tipologie_documenti_id->Visible) { // tipologie_documenti_id ?>
		<td data-name="tipologie_documenti_id"<?php echo $documenti->tipologie_documenti_id->CellAttributes() ?>>
<?php if ($documenti->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $documenti_grid->RowCnt ?>_documenti_tipologie_documenti_id" class="form-group documenti_tipologie_documenti_id">
<select data-table="documenti" data-field="x_tipologie_documenti_id" data-value-separator="<?php echo $documenti->tipologie_documenti_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" name="x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id"<?php echo $documenti->tipologie_documenti_id->EditAttributes() ?>>
<?php echo $documenti->tipologie_documenti_id->SelectOptionListHtml("x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id") ?>
</select>
<input type="hidden" name="s_x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" id="s_x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo $documenti->tipologie_documenti_id->LookupFilterQuery() ?>">
</span>
<input type="hidden" data-table="documenti" data-field="x_tipologie_documenti_id" name="o<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" id="o<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo ew_HtmlEncode($documenti->tipologie_documenti_id->OldValue) ?>">
<?php } ?>
<?php if ($documenti->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $documenti_grid->RowCnt ?>_documenti_tipologie_documenti_id" class="form-group documenti_tipologie_documenti_id">
<select data-table="documenti" data-field="x_tipologie_documenti_id" data-value-separator="<?php echo $documenti->tipologie_documenti_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" name="x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id"<?php echo $documenti->tipologie_documenti_id->EditAttributes() ?>>
<?php echo $documenti->tipologie_documenti_id->SelectOptionListHtml("x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id") ?>
</select>
<input type="hidden" name="s_x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" id="s_x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo $documenti->tipologie_documenti_id->LookupFilterQuery() ?>">
</span>
<?php } ?>
<?php if ($documenti->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $documenti_grid->RowCnt ?>_documenti_tipologie_documenti_id" class="documenti_tipologie_documenti_id">
<span<?php echo $documenti->tipologie_documenti_id->ViewAttributes() ?>>
<?php echo $documenti->tipologie_documenti_id->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="documenti" data-field="x_tipologie_documenti_id" name="x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" id="x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo ew_HtmlEncode($documenti->tipologie_documenti_id->FormValue) ?>">
<input type="hidden" data-table="documenti" data-field="x_tipologie_documenti_id" name="o<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" id="o<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo ew_HtmlEncode($documenti->tipologie_documenti_id->OldValue) ?>">
<?php } ?>
<a id="<?php echo $documenti_grid->PageObjName . "_row_" . $documenti_grid->RowCnt ?>"></a></td>
	<?php } ?>
<?php if ($documenti->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<input type="hidden" data-table="documenti" data-field="x_id" name="x<?php echo $documenti_grid->RowIndex ?>_id" id="x<?php echo $documenti_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($documenti->id->CurrentValue) ?>">
<input type="hidden" data-table="documenti" data-field="x_id" name="o<?php echo $documenti_grid->RowIndex ?>_id" id="o<?php echo $documenti_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($documenti->id->OldValue) ?>">
<?php } ?>
<?php if ($documenti->RowType == EW_ROWTYPE_EDIT || $documenti->CurrentMode == "edit") { ?>
<input type="hidden" data-table="documenti" data-field="x_id" name="x<?php echo $documenti_grid->RowIndex ?>_id" id="x<?php echo $documenti_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($documenti->id->CurrentValue) ?>">
<?php } ?>
	<?php if ($documenti->descrizione->Visible) { // descrizione ?>
		<td data-name="descrizione"<?php echo $documenti->descrizione->CellAttributes() ?>>
<?php if ($documenti->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $documenti_grid->RowCnt ?>_documenti_descrizione" class="form-group documenti_descrizione">
<input type="text" data-table="documenti" data-field="x_descrizione" name="x<?php echo $documenti_grid->RowIndex ?>_descrizione" id="x<?php echo $documenti_grid->RowIndex ?>_descrizione" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($documenti->descrizione->getPlaceHolder()) ?>" value="<?php echo $documenti->descrizione->EditValue ?>"<?php echo $documenti->descrizione->EditAttributes() ?>>
</span>
<input type="hidden" data-table="documenti" data-field="x_descrizione" name="o<?php echo $documenti_grid->RowIndex ?>_descrizione" id="o<?php echo $documenti_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($documenti->descrizione->OldValue) ?>">
<?php } ?>
<?php if ($documenti->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $documenti_grid->RowCnt ?>_documenti_descrizione" class="form-group documenti_descrizione">
<input type="text" data-table="documenti" data-field="x_descrizione" name="x<?php echo $documenti_grid->RowIndex ?>_descrizione" id="x<?php echo $documenti_grid->RowIndex ?>_descrizione" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($documenti->descrizione->getPlaceHolder()) ?>" value="<?php echo $documenti->descrizione->EditValue ?>"<?php echo $documenti->descrizione->EditAttributes() ?>>
</span>
<?php } ?>
<?php if ($documenti->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $documenti_grid->RowCnt ?>_documenti_descrizione" class="documenti_descrizione">
<span<?php echo $documenti->descrizione->ViewAttributes() ?>>
<?php echo $documenti->descrizione->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="documenti" data-field="x_descrizione" name="x<?php echo $documenti_grid->RowIndex ?>_descrizione" id="x<?php echo $documenti_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($documenti->descrizione->FormValue) ?>">
<input type="hidden" data-table="documenti" data-field="x_descrizione" name="o<?php echo $documenti_grid->RowIndex ?>_descrizione" id="o<?php echo $documenti_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($documenti->descrizione->OldValue) ?>">
<?php } ?>
</td>
	<?php } ?>
	<?php if ($documenti->file->Visible) { // file ?>
		<td data-name="file"<?php echo $documenti->file->CellAttributes() ?>>
<?php if ($documenti_grid->RowAction == "insert") { // Add record ?>
<span id="el<?php echo $documenti_grid->RowCnt ?>_documenti_file" class="form-group documenti_file">
<div id="fd_x<?php echo $documenti_grid->RowIndex ?>_file">
<span title="<?php echo $documenti->file->FldTitle() ? $documenti->file->FldTitle() : $Language->Phrase("ChooseFile") ?>" class="btn btn-default btn-sm fileinput-button ewTooltip<?php if ($documenti->file->ReadOnly || $documenti->file->Disabled) echo " hide"; ?>">
	<span><?php echo $Language->Phrase("ChooseFileBtn") ?></span>
	<input type="file" title=" " data-table="documenti" data-field="x_file" name="x<?php echo $documenti_grid->RowIndex ?>_file" id="x<?php echo $documenti_grid->RowIndex ?>_file"<?php echo $documenti->file->EditAttributes() ?>>
</span>
<input type="hidden" name="fn_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fn_x<?php echo $documenti_grid->RowIndex ?>_file" value="<?php echo $documenti->file->Upload->FileName ?>">
<input type="hidden" name="fa_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fa_x<?php echo $documenti_grid->RowIndex ?>_file" value="0">
<input type="hidden" name="fs_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fs_x<?php echo $documenti_grid->RowIndex ?>_file" value="255">
<input type="hidden" name="fx_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fx_x<?php echo $documenti_grid->RowIndex ?>_file" value="<?php echo $documenti->file->UploadAllowedFileExt ?>">
<input type="hidden" name="fm_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fm_x<?php echo $documenti_grid->RowIndex ?>_file" value="<?php echo $documenti->file->UploadMaxFileSize ?>">
</div>
<table id="ft_x<?php echo $documenti_grid->RowIndex ?>_file" class="table table-condensed pull-left ewUploadTable"><tbody class="files"></tbody></table>
</span>
<input type="hidden" data-table="documenti" data-field="x_file" name="o<?php echo $documenti_grid->RowIndex ?>_file" id="o<?php echo $documenti_grid->RowIndex ?>_file" value="<?php echo ew_HtmlEncode($documenti->file->OldValue) ?>">
<?php } elseif ($documenti->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $documenti_grid->RowCnt ?>_documenti_file" class="documenti_file">
<span<?php echo $documenti->file->ViewAttributes() ?>>
<?php echo ew_GetFileViewTag($documenti->file, $documenti->file->ListViewValue()) ?>
</span>
</span>
<?php } else  { // Edit record ?>
<span id="el<?php echo $documenti_grid->RowCnt ?>_documenti_file" class="form-group documenti_file">
<div id="fd_x<?php echo $documenti_grid->RowIndex ?>_file">
<span title="<?php echo $documenti->file->FldTitle() ? $documenti->file->FldTitle() : $Language->Phrase("ChooseFile") ?>" class="btn btn-default btn-sm fileinput-button ewTooltip<?php if ($documenti->file->ReadOnly || $documenti->file->Disabled) echo " hide"; ?>">
	<span><?php echo $Language->Phrase("ChooseFileBtn") ?></span>
	<input type="file" title=" " data-table="documenti" data-field="x_file" name="x<?php echo $documenti_grid->RowIndex ?>_file" id="x<?php echo $documenti_grid->RowIndex ?>_file"<?php echo $documenti->file->EditAttributes() ?>>
</span>
<input type="hidden" name="fn_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fn_x<?php echo $documenti_grid->RowIndex ?>_file" value="<?php echo $documenti->file->Upload->FileName ?>">
<?php if (@$_POST["fa_x<?php echo $documenti_grid->RowIndex ?>_file"] == "0") { ?>
<input type="hidden" name="fa_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fa_x<?php echo $documenti_grid->RowIndex ?>_file" value="0">
<?php } else { ?>
<input type="hidden" name="fa_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fa_x<?php echo $documenti_grid->RowIndex ?>_file" value="1">
<?php } ?>
<input type="hidden" name="fs_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fs_x<?php echo $documenti_grid->RowIndex ?>_file" value="255">
<input type="hidden" name="fx_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fx_x<?php echo $documenti_grid->RowIndex ?>_file" value="<?php echo $documenti->file->UploadAllowedFileExt ?>">
<input type="hidden" name="fm_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fm_x<?php echo $documenti_grid->RowIndex ?>_file" value="<?php echo $documenti->file->UploadMaxFileSize ?>">
</div>
<table id="ft_x<?php echo $documenti_grid->RowIndex ?>_file" class="table table-condensed pull-left ewUploadTable"><tbody class="files"></tbody></table>
</span>
<?php } ?>
</td>
	<?php } ?>
	<?php if ($documenti->data_documento->Visible) { // data_documento ?>
		<td data-name="data_documento"<?php echo $documenti->data_documento->CellAttributes() ?>>
<?php if ($documenti->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $documenti_grid->RowCnt ?>_documenti_data_documento" class="form-group documenti_data_documento">
<input type="text" data-table="documenti" data-field="x_data_documento" name="x<?php echo $documenti_grid->RowIndex ?>_data_documento" id="x<?php echo $documenti_grid->RowIndex ?>_data_documento" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($documenti->data_documento->getPlaceHolder()) ?>" value="<?php echo $documenti->data_documento->EditValue ?>"<?php echo $documenti->data_documento->EditAttributes() ?>>
<?php if (!$documenti->data_documento->ReadOnly && !$documenti->data_documento->Disabled && !isset($documenti->data_documento->EditAttrs["readonly"]) && !isset($documenti->data_documento->EditAttrs["disabled"])) { ?>
<script type="text/javascript">
ew_CreateCalendar("fdocumentigrid", "x<?php echo $documenti_grid->RowIndex ?>_data_documento", 0);
</script>
<?php } ?>
</span>
<input type="hidden" data-table="documenti" data-field="x_data_documento" name="o<?php echo $documenti_grid->RowIndex ?>_data_documento" id="o<?php echo $documenti_grid->RowIndex ?>_data_documento" value="<?php echo ew_HtmlEncode($documenti->data_documento->OldValue) ?>">
<?php } ?>
<?php if ($documenti->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $documenti_grid->RowCnt ?>_documenti_data_documento" class="form-group documenti_data_documento">
<input type="text" data-table="documenti" data-field="x_data_documento" name="x<?php echo $documenti_grid->RowIndex ?>_data_documento" id="x<?php echo $documenti_grid->RowIndex ?>_data_documento" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($documenti->data_documento->getPlaceHolder()) ?>" value="<?php echo $documenti->data_documento->EditValue ?>"<?php echo $documenti->data_documento->EditAttributes() ?>>
<?php if (!$documenti->data_documento->ReadOnly && !$documenti->data_documento->Disabled && !isset($documenti->data_documento->EditAttrs["readonly"]) && !isset($documenti->data_documento->EditAttrs["disabled"])) { ?>
<script type="text/javascript">
ew_CreateCalendar("fdocumentigrid", "x<?php echo $documenti_grid->RowIndex ?>_data_documento", 0);
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($documenti->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $documenti_grid->RowCnt ?>_documenti_data_documento" class="documenti_data_documento">
<span<?php echo $documenti->data_documento->ViewAttributes() ?>>
<?php echo $documenti->data_documento->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="documenti" data-field="x_data_documento" name="x<?php echo $documenti_grid->RowIndex ?>_data_documento" id="x<?php echo $documenti_grid->RowIndex ?>_data_documento" value="<?php echo ew_HtmlEncode($documenti->data_documento->FormValue) ?>">
<input type="hidden" data-table="documenti" data-field="x_data_documento" name="o<?php echo $documenti_grid->RowIndex ?>_data_documento" id="o<?php echo $documenti_grid->RowIndex ?>_data_documento" value="<?php echo ew_HtmlEncode($documenti->data_documento->OldValue) ?>">
<?php } ?>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$documenti_grid->ListOptions->Render("body", "right", $documenti_grid->RowCnt);
?>
	</tr>
<?php if ($documenti->RowType == EW_ROWTYPE_ADD || $documenti->RowType == EW_ROWTYPE_EDIT) { ?>
<script type="text/javascript">
fdocumentigrid.UpdateOpts(<?php echo $documenti_grid->RowIndex ?>);
</script>
<?php } ?>
<?php
	}
	} // End delete row checking
	if ($documenti->CurrentAction <> "gridadd" || $documenti->CurrentMode == "copy")
		if (!$documenti_grid->Recordset->EOF) $documenti_grid->Recordset->MoveNext();
}
?>
<?php
	if ($documenti->CurrentMode == "add" || $documenti->CurrentMode == "copy" || $documenti->CurrentMode == "edit") {
		$documenti_grid->RowIndex = '$rowindex$';
		$documenti_grid->LoadDefaultValues();

		// Set row properties
		$documenti->ResetAttrs();
		$documenti->RowAttrs = array_merge($documenti->RowAttrs, array('data-rowindex'=>$documenti_grid->RowIndex, 'id'=>'r0_documenti', 'data-rowtype'=>EW_ROWTYPE_ADD));
		ew_AppendClass($documenti->RowAttrs["class"], "ewTemplate");
		$documenti->RowType = EW_ROWTYPE_ADD;

		// Render row
		$documenti_grid->RenderRow();

		// Render list options
		$documenti_grid->RenderListOptions();
		$documenti_grid->StartRowCnt = 0;
?>
	<tr<?php echo $documenti->RowAttributes() ?>>
<?php

// Render list options (body, left)
$documenti_grid->ListOptions->Render("body", "left", $documenti_grid->RowIndex);
?>
	<?php if ($documenti->tipologie_documenti_id->Visible) { // tipologie_documenti_id ?>
		<td data-name="tipologie_documenti_id">
<?php if ($documenti->CurrentAction <> "F") { ?>
<span id="el$rowindex$_documenti_tipologie_documenti_id" class="form-group documenti_tipologie_documenti_id">
<select data-table="documenti" data-field="x_tipologie_documenti_id" data-value-separator="<?php echo $documenti->tipologie_documenti_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" name="x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id"<?php echo $documenti->tipologie_documenti_id->EditAttributes() ?>>
<?php echo $documenti->tipologie_documenti_id->SelectOptionListHtml("x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id") ?>
</select>
<input type="hidden" name="s_x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" id="s_x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo $documenti->tipologie_documenti_id->LookupFilterQuery() ?>">
</span>
<?php } else { ?>
<span id="el$rowindex$_documenti_tipologie_documenti_id" class="form-group documenti_tipologie_documenti_id">
<span<?php echo $documenti->tipologie_documenti_id->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $documenti->tipologie_documenti_id->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="documenti" data-field="x_tipologie_documenti_id" name="x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" id="x<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo ew_HtmlEncode($documenti->tipologie_documenti_id->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="documenti" data-field="x_tipologie_documenti_id" name="o<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" id="o<?php echo $documenti_grid->RowIndex ?>_tipologie_documenti_id" value="<?php echo ew_HtmlEncode($documenti->tipologie_documenti_id->OldValue) ?>">
</td>
	<?php } ?>
	<?php if ($documenti->descrizione->Visible) { // descrizione ?>
		<td data-name="descrizione">
<?php if ($documenti->CurrentAction <> "F") { ?>
<span id="el$rowindex$_documenti_descrizione" class="form-group documenti_descrizione">
<input type="text" data-table="documenti" data-field="x_descrizione" name="x<?php echo $documenti_grid->RowIndex ?>_descrizione" id="x<?php echo $documenti_grid->RowIndex ?>_descrizione" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($documenti->descrizione->getPlaceHolder()) ?>" value="<?php echo $documenti->descrizione->EditValue ?>"<?php echo $documenti->descrizione->EditAttributes() ?>>
</span>
<?php } else { ?>
<span id="el$rowindex$_documenti_descrizione" class="form-group documenti_descrizione">
<span<?php echo $documenti->descrizione->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $documenti->descrizione->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="documenti" data-field="x_descrizione" name="x<?php echo $documenti_grid->RowIndex ?>_descrizione" id="x<?php echo $documenti_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($documenti->descrizione->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="documenti" data-field="x_descrizione" name="o<?php echo $documenti_grid->RowIndex ?>_descrizione" id="o<?php echo $documenti_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($documenti->descrizione->OldValue) ?>">
</td>
	<?php } ?>
	<?php if ($documenti->file->Visible) { // file ?>
		<td data-name="file">
<span id="el$rowindex$_documenti_file" class="form-group documenti_file">
<div id="fd_x<?php echo $documenti_grid->RowIndex ?>_file">
<span title="<?php echo $documenti->file->FldTitle() ? $documenti->file->FldTitle() : $Language->Phrase("ChooseFile") ?>" class="btn btn-default btn-sm fileinput-button ewTooltip<?php if ($documenti->file->ReadOnly || $documenti->file->Disabled) echo " hide"; ?>">
	<span><?php echo $Language->Phrase("ChooseFileBtn") ?></span>
	<input type="file" title=" " data-table="documenti" data-field="x_file" name="x<?php echo $documenti_grid->RowIndex ?>_file" id="x<?php echo $documenti_grid->RowIndex ?>_file"<?php echo $documenti->file->EditAttributes() ?>>
</span>
<input type="hidden" name="fn_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fn_x<?php echo $documenti_grid->RowIndex ?>_file" value="">
<input type="hidden" name="fa_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fa_x<?php echo $documenti_grid->RowIndex ?>_file" value="0">
<input type="hidden" name="fs_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fs_x<?php echo $documenti_grid->RowIndex ?>_file" value="255">
<input type="hidden" name="fx_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fx_x<?php echo $documenti_grid->RowIndex ?>_file" value="<?php echo $documenti->file->UploadAllowedFileExt ?>">
<input type="hidden" name="fm_x<?php echo $documenti_grid->RowIndex ?>_file" id= "fm_x<?php echo $documenti_grid->RowIndex ?>_file" value="<?php echo $documenti->file->UploadMaxFileSize ?>">
</div>
<table id="ft_x<?php echo $documenti_grid->RowIndex ?>_file" class="table table-condensed pull-left ewUploadTable"><tbody class="files"></tbody></table>
</span>
<input type="hidden" data-table="documenti" data-field="x_file" name="o<?php echo $documenti_grid->RowIndex ?>_file" id="o<?php echo $documenti_grid->RowIndex ?>_file" value="<?php echo ew_HtmlEncode($documenti->file->OldValue) ?>">
</td>
	<?php } ?>
	<?php if ($documenti->data_documento->Visible) { // data_documento ?>
		<td data-name="data_documento">
<?php if ($documenti->CurrentAction <> "F") { ?>
<span id="el$rowindex$_documenti_data_documento" class="form-group documenti_data_documento">
<input type="text" data-table="documenti" data-field="x_data_documento" name="x<?php echo $documenti_grid->RowIndex ?>_data_documento" id="x<?php echo $documenti_grid->RowIndex ?>_data_documento" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($documenti->data_documento->getPlaceHolder()) ?>" value="<?php echo $documenti->data_documento->EditValue ?>"<?php echo $documenti->data_documento->EditAttributes() ?>>
<?php if (!$documenti->data_documento->ReadOnly && !$documenti->data_documento->Disabled && !isset($documenti->data_documento->EditAttrs["readonly"]) && !isset($documenti->data_documento->EditAttrs["disabled"])) { ?>
<script type="text/javascript">
ew_CreateCalendar("fdocumentigrid", "x<?php echo $documenti_grid->RowIndex ?>_data_documento", 0);
</script>
<?php } ?>
</span>
<?php } else { ?>
<span id="el$rowindex$_documenti_data_documento" class="form-group documenti_data_documento">
<span<?php echo $documenti->data_documento->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $documenti->data_documento->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="documenti" data-field="x_data_documento" name="x<?php echo $documenti_grid->RowIndex ?>_data_documento" id="x<?php echo $documenti_grid->RowIndex ?>_data_documento" value="<?php echo ew_HtmlEncode($documenti->data_documento->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="documenti" data-field="x_data_documento" name="o<?php echo $documenti_grid->RowIndex ?>_data_documento" id="o<?php echo $documenti_grid->RowIndex ?>_data_documento" value="<?php echo ew_HtmlEncode($documenti->data_documento->OldValue) ?>">
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$documenti_grid->ListOptions->Render("body", "right", $documenti_grid->RowCnt);
?>
<script type="text/javascript">
  fdocumentigrid.UpdateOpts(<?php echo $documenti_grid->RowIndex ?>);
</script>
	</tr>
<?php
}
?>
</tbody>
</table>
<?php if ($documenti->CurrentMode == "add" || $documenti->CurrentMode == "copy") { ?>
<input type="hidden" name="a_list" id="a_list" value="gridinsert">
<input type="hidden" name="<?php echo $documenti_grid->FormKeyCountName ?>" id="<?php echo $documenti_grid->FormKeyCountName ?>" value="<?php echo $documenti_grid->KeyCount ?>">
<?php echo $documenti_grid->MultiSelectKey ?>
<?php } ?>
<?php if ($documenti->CurrentMode == "edit") { ?>
<input type="hidden" name="a_list" id="a_list" value="gridupdate">
<input type="hidden" name="<?php echo $documenti_grid->FormKeyCountName ?>" id="<?php echo $documenti_grid->FormKeyCountName ?>" value="<?php echo $documenti_grid->KeyCount ?>">
<?php echo $documenti_grid->MultiSelectKey ?>
<?php } ?>
<?php if ($documenti->CurrentMode == "") { ?>
<input type="hidden" name="a_list" id="a_list" value="">
<?php } ?>
<input type="hidden" name="detailpage" value="fdocumentigrid">
</div>
<?php

// Close recordset
if ($documenti_grid->Recordset)
	$documenti_grid->Recordset->Close();
?>
<?php
//---  UNCOMMENT TO HIDE ADD BUTTON ------
//$documenti_grid->ShowOtherOptions = FALSE;
if ($documenti_grid->ShowOtherOptions) { ?>
<div class="panel-footer ewGridLowerPanel">
<?php
	foreach ($documenti_grid->OtherOptions as &$option)
		$option->Render("body", "bottom");
?>
</div>
<div class="clearfix"></div>
<?php } ?>
</div>
</div>
<?php } ?>
<?php if ($documenti_grid->TotalRecs == 0 && $documenti->CurrentAction == "") { // Show other options ?>
<div class="ewListOtherOptions">
<?php
	foreach ($documenti_grid->OtherOptions as &$option) {
		$option->ButtonClass = "";
		$option->Render("body", "");
	}
?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php if ($documenti->Export == "") { ?>
<script type="text/javascript">
fdocumentigrid.Init();
</script>
<?php } ?>
<?php
$documenti_grid->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<?php
$documenti_grid->Page_Terminate();
?>
