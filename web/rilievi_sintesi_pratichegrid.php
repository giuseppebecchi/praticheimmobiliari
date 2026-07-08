<?php include_once "usersinfo.php" ?>
<?php

// Create page object
if (!isset($rilievi_sintesi_pratiche_grid)) $rilievi_sintesi_pratiche_grid = new crilievi_sintesi_pratiche_grid();

// Page init
$rilievi_sintesi_pratiche_grid->Page_Init();

// Page main
$rilievi_sintesi_pratiche_grid->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$rilievi_sintesi_pratiche_grid->Page_Render();
?>
<?php if ($rilievi_sintesi_pratiche->Export == "") { ?>
<script type="text/javascript">

// Form object
var frilievi_sintesi_pratichegrid = new ew_Form("frilievi_sintesi_pratichegrid", "grid");
frilievi_sintesi_pratichegrid.FormKeyCountName = '<?php echo $rilievi_sintesi_pratiche_grid->FormKeyCountName ?>';

// Validate form
frilievi_sintesi_pratichegrid.Validate = function() {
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
			elm = this.GetElements("x" + infix + "_descrizione");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $rilievi_sintesi_pratiche->descrizione->FldCaption(), $rilievi_sintesi_pratiche->descrizione->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_valore");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $rilievi_sintesi_pratiche->valore->FldCaption(), $rilievi_sintesi_pratiche->valore->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_valore");
			if (elm && !ew_CheckNumber(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($rilievi_sintesi_pratiche->valore->FldErrMsg()) ?>");

			// Fire Form_CustomValidate event
			if (!this.Form_CustomValidate(fobj))
				return false;
		} // End Grid Add checking
	}
	return true;
}

// Check empty row
frilievi_sintesi_pratichegrid.EmptyRow = function(infix) {
	var fobj = this.Form;
	if (ew_ValueChanged(fobj, infix, "descrizione", false)) return false;
	if (ew_ValueChanged(fobj, infix, "valore", false)) return false;
	return true;
}

// Form_CustomValidate event
frilievi_sintesi_pratichegrid.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
frilievi_sintesi_pratichegrid.ValidateRequired = true;
<?php } else { ?>
frilievi_sintesi_pratichegrid.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
frilievi_sintesi_pratichegrid.Lists["x_descrizione"] = {"LinkField":"x_titolo","Ajax":true,"AutoFill":false,"DisplayFields":["x_titolo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"tipologie_rilievi_sintesi"};

// Form object for search
</script>
<?php } ?>
<?php
if ($rilievi_sintesi_pratiche->CurrentAction == "gridadd") {
	if ($rilievi_sintesi_pratiche->CurrentMode == "copy") {
		$bSelectLimit = $rilievi_sintesi_pratiche_grid->UseSelectLimit;
		if ($bSelectLimit) {
			$rilievi_sintesi_pratiche_grid->TotalRecs = $rilievi_sintesi_pratiche->SelectRecordCount();
			$rilievi_sintesi_pratiche_grid->Recordset = $rilievi_sintesi_pratiche_grid->LoadRecordset($rilievi_sintesi_pratiche_grid->StartRec-1, $rilievi_sintesi_pratiche_grid->DisplayRecs);
		} else {
			if ($rilievi_sintesi_pratiche_grid->Recordset = $rilievi_sintesi_pratiche_grid->LoadRecordset())
				$rilievi_sintesi_pratiche_grid->TotalRecs = $rilievi_sintesi_pratiche_grid->Recordset->RecordCount();
		}
		$rilievi_sintesi_pratiche_grid->StartRec = 1;
		$rilievi_sintesi_pratiche_grid->DisplayRecs = $rilievi_sintesi_pratiche_grid->TotalRecs;
	} else {
		$rilievi_sintesi_pratiche->CurrentFilter = "0=1";
		$rilievi_sintesi_pratiche_grid->StartRec = 1;
		$rilievi_sintesi_pratiche_grid->DisplayRecs = $rilievi_sintesi_pratiche->GridAddRowCount;
	}
	$rilievi_sintesi_pratiche_grid->TotalRecs = $rilievi_sintesi_pratiche_grid->DisplayRecs;
	$rilievi_sintesi_pratiche_grid->StopRec = $rilievi_sintesi_pratiche_grid->DisplayRecs;
} else {
	$bSelectLimit = $rilievi_sintesi_pratiche_grid->UseSelectLimit;
	if ($bSelectLimit) {
		if ($rilievi_sintesi_pratiche_grid->TotalRecs <= 0)
			$rilievi_sintesi_pratiche_grid->TotalRecs = $rilievi_sintesi_pratiche->SelectRecordCount();
	} else {
		if (!$rilievi_sintesi_pratiche_grid->Recordset && ($rilievi_sintesi_pratiche_grid->Recordset = $rilievi_sintesi_pratiche_grid->LoadRecordset()))
			$rilievi_sintesi_pratiche_grid->TotalRecs = $rilievi_sintesi_pratiche_grid->Recordset->RecordCount();
	}
	$rilievi_sintesi_pratiche_grid->StartRec = 1;
	$rilievi_sintesi_pratiche_grid->DisplayRecs = $rilievi_sintesi_pratiche_grid->TotalRecs; // Display all records
	if ($bSelectLimit)
		$rilievi_sintesi_pratiche_grid->Recordset = $rilievi_sintesi_pratiche_grid->LoadRecordset($rilievi_sintesi_pratiche_grid->StartRec-1, $rilievi_sintesi_pratiche_grid->DisplayRecs);

	// Set no record found message
	if ($rilievi_sintesi_pratiche->CurrentAction == "" && $rilievi_sintesi_pratiche_grid->TotalRecs == 0) {
		if (!$Security->CanList())
			$rilievi_sintesi_pratiche_grid->setWarningMessage(ew_DeniedMsg());
		if ($rilievi_sintesi_pratiche_grid->SearchWhere == "0=101")
			$rilievi_sintesi_pratiche_grid->setWarningMessage($Language->Phrase("EnterSearchCriteria"));
		else
			$rilievi_sintesi_pratiche_grid->setWarningMessage($Language->Phrase("NoRecord"));
	}
}
$rilievi_sintesi_pratiche_grid->RenderOtherOptions();
?>
<?php $rilievi_sintesi_pratiche_grid->ShowPageHeader(); ?>
<?php
$rilievi_sintesi_pratiche_grid->ShowMessage();
?>
<?php if ($rilievi_sintesi_pratiche_grid->TotalRecs > 0 || $rilievi_sintesi_pratiche->CurrentAction <> "") { ?>
<div class="panel panel-default ewGrid rilievi_sintesi_pratiche">
<div id="frilievi_sintesi_pratichegrid" class="ewForm form-inline">
<div id="gmp_rilievi_sintesi_pratiche" class="<?php if (ew_IsResponsiveLayout()) { echo "table-responsive "; } ?>ewGridMiddlePanel">
<table id="tbl_rilievi_sintesi_pratichegrid" class="table ewTable">
<?php echo $rilievi_sintesi_pratiche->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Header row
$rilievi_sintesi_pratiche_grid->RowType = EW_ROWTYPE_HEADER;

// Render list options
$rilievi_sintesi_pratiche_grid->RenderListOptions();

// Render list options (header, left)
$rilievi_sintesi_pratiche_grid->ListOptions->Render("header", "left");
?>
<?php if ($rilievi_sintesi_pratiche->descrizione->Visible) { // descrizione ?>
	<?php if ($rilievi_sintesi_pratiche->SortUrl($rilievi_sintesi_pratiche->descrizione) == "") { ?>
		<th data-name="descrizione"><div id="elh_rilievi_sintesi_pratiche_descrizione" class="rilievi_sintesi_pratiche_descrizione"><div class="ewTableHeaderCaption"><?php echo $rilievi_sintesi_pratiche->descrizione->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="descrizione"><div><div id="elh_rilievi_sintesi_pratiche_descrizione" class="rilievi_sintesi_pratiche_descrizione">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $rilievi_sintesi_pratiche->descrizione->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($rilievi_sintesi_pratiche->descrizione->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($rilievi_sintesi_pratiche->descrizione->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->valore->Visible) { // valore ?>
	<?php if ($rilievi_sintesi_pratiche->SortUrl($rilievi_sintesi_pratiche->valore) == "") { ?>
		<th data-name="valore"><div id="elh_rilievi_sintesi_pratiche_valore" class="rilievi_sintesi_pratiche_valore"><div class="ewTableHeaderCaption"><?php echo $rilievi_sintesi_pratiche->valore->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="valore"><div><div id="elh_rilievi_sintesi_pratiche_valore" class="rilievi_sintesi_pratiche_valore">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $rilievi_sintesi_pratiche->valore->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($rilievi_sintesi_pratiche->valore->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($rilievi_sintesi_pratiche->valore->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>
<?php

// Render list options (header, right)
$rilievi_sintesi_pratiche_grid->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
$rilievi_sintesi_pratiche_grid->StartRec = 1;
$rilievi_sintesi_pratiche_grid->StopRec = $rilievi_sintesi_pratiche_grid->TotalRecs; // Show all records

// Restore number of post back records
if ($objForm) {
	$objForm->Index = -1;
	if ($objForm->HasValue($rilievi_sintesi_pratiche_grid->FormKeyCountName) && ($rilievi_sintesi_pratiche->CurrentAction == "gridadd" || $rilievi_sintesi_pratiche->CurrentAction == "gridedit" || $rilievi_sintesi_pratiche->CurrentAction == "F")) {
		$rilievi_sintesi_pratiche_grid->KeyCount = $objForm->GetValue($rilievi_sintesi_pratiche_grid->FormKeyCountName);
		$rilievi_sintesi_pratiche_grid->StopRec = $rilievi_sintesi_pratiche_grid->StartRec + $rilievi_sintesi_pratiche_grid->KeyCount - 1;
	}
}
$rilievi_sintesi_pratiche_grid->RecCnt = $rilievi_sintesi_pratiche_grid->StartRec - 1;
if ($rilievi_sintesi_pratiche_grid->Recordset && !$rilievi_sintesi_pratiche_grid->Recordset->EOF) {
	$rilievi_sintesi_pratiche_grid->Recordset->MoveFirst();
	$bSelectLimit = $rilievi_sintesi_pratiche_grid->UseSelectLimit;
	if (!$bSelectLimit && $rilievi_sintesi_pratiche_grid->StartRec > 1)
		$rilievi_sintesi_pratiche_grid->Recordset->Move($rilievi_sintesi_pratiche_grid->StartRec - 1);
} elseif (!$rilievi_sintesi_pratiche->AllowAddDeleteRow && $rilievi_sintesi_pratiche_grid->StopRec == 0) {
	$rilievi_sintesi_pratiche_grid->StopRec = $rilievi_sintesi_pratiche->GridAddRowCount;
}

// Initialize aggregate
$rilievi_sintesi_pratiche->RowType = EW_ROWTYPE_AGGREGATEINIT;
$rilievi_sintesi_pratiche->ResetAttrs();
$rilievi_sintesi_pratiche_grid->RenderRow();
if ($rilievi_sintesi_pratiche->CurrentAction == "gridadd")
	$rilievi_sintesi_pratiche_grid->RowIndex = 0;
if ($rilievi_sintesi_pratiche->CurrentAction == "gridedit")
	$rilievi_sintesi_pratiche_grid->RowIndex = 0;
while ($rilievi_sintesi_pratiche_grid->RecCnt < $rilievi_sintesi_pratiche_grid->StopRec) {
	$rilievi_sintesi_pratiche_grid->RecCnt++;
	if (intval($rilievi_sintesi_pratiche_grid->RecCnt) >= intval($rilievi_sintesi_pratiche_grid->StartRec)) {
		$rilievi_sintesi_pratiche_grid->RowCnt++;
		if ($rilievi_sintesi_pratiche->CurrentAction == "gridadd" || $rilievi_sintesi_pratiche->CurrentAction == "gridedit" || $rilievi_sintesi_pratiche->CurrentAction == "F") {
			$rilievi_sintesi_pratiche_grid->RowIndex++;
			$objForm->Index = $rilievi_sintesi_pratiche_grid->RowIndex;
			if ($objForm->HasValue($rilievi_sintesi_pratiche_grid->FormActionName))
				$rilievi_sintesi_pratiche_grid->RowAction = strval($objForm->GetValue($rilievi_sintesi_pratiche_grid->FormActionName));
			elseif ($rilievi_sintesi_pratiche->CurrentAction == "gridadd")
				$rilievi_sintesi_pratiche_grid->RowAction = "insert";
			else
				$rilievi_sintesi_pratiche_grid->RowAction = "";
		}

		// Set up key count
		$rilievi_sintesi_pratiche_grid->KeyCount = $rilievi_sintesi_pratiche_grid->RowIndex;

		// Init row class and style
		$rilievi_sintesi_pratiche->ResetAttrs();
		$rilievi_sintesi_pratiche->CssClass = "";
		if ($rilievi_sintesi_pratiche->CurrentAction == "gridadd") {
			if ($rilievi_sintesi_pratiche->CurrentMode == "copy") {
				$rilievi_sintesi_pratiche_grid->LoadRowValues($rilievi_sintesi_pratiche_grid->Recordset); // Load row values
				$rilievi_sintesi_pratiche_grid->SetRecordKey($rilievi_sintesi_pratiche_grid->RowOldKey, $rilievi_sintesi_pratiche_grid->Recordset); // Set old record key
			} else {
				$rilievi_sintesi_pratiche_grid->LoadDefaultValues(); // Load default values
				$rilievi_sintesi_pratiche_grid->RowOldKey = ""; // Clear old key value
			}
		} else {
			$rilievi_sintesi_pratiche_grid->LoadRowValues($rilievi_sintesi_pratiche_grid->Recordset); // Load row values
		}
		$rilievi_sintesi_pratiche->RowType = EW_ROWTYPE_VIEW; // Render view
		if ($rilievi_sintesi_pratiche->CurrentAction == "gridadd") // Grid add
			$rilievi_sintesi_pratiche->RowType = EW_ROWTYPE_ADD; // Render add
		if ($rilievi_sintesi_pratiche->CurrentAction == "gridadd" && $rilievi_sintesi_pratiche->EventCancelled && !$objForm->HasValue("k_blankrow")) // Insert failed
			$rilievi_sintesi_pratiche_grid->RestoreCurrentRowFormValues($rilievi_sintesi_pratiche_grid->RowIndex); // Restore form values
		if ($rilievi_sintesi_pratiche->CurrentAction == "gridedit") { // Grid edit
			if ($rilievi_sintesi_pratiche->EventCancelled) {
				$rilievi_sintesi_pratiche_grid->RestoreCurrentRowFormValues($rilievi_sintesi_pratiche_grid->RowIndex); // Restore form values
			}
			if ($rilievi_sintesi_pratiche_grid->RowAction == "insert")
				$rilievi_sintesi_pratiche->RowType = EW_ROWTYPE_ADD; // Render add
			else
				$rilievi_sintesi_pratiche->RowType = EW_ROWTYPE_EDIT; // Render edit
		}
		if ($rilievi_sintesi_pratiche->CurrentAction == "gridedit" && ($rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_EDIT || $rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_ADD) && $rilievi_sintesi_pratiche->EventCancelled) // Update failed
			$rilievi_sintesi_pratiche_grid->RestoreCurrentRowFormValues($rilievi_sintesi_pratiche_grid->RowIndex); // Restore form values
		if ($rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_EDIT) // Edit row
			$rilievi_sintesi_pratiche_grid->EditRowCnt++;
		if ($rilievi_sintesi_pratiche->CurrentAction == "F") // Confirm row
			$rilievi_sintesi_pratiche_grid->RestoreCurrentRowFormValues($rilievi_sintesi_pratiche_grid->RowIndex); // Restore form values

		// Set up row id / data-rowindex
		$rilievi_sintesi_pratiche->RowAttrs = array_merge($rilievi_sintesi_pratiche->RowAttrs, array('data-rowindex'=>$rilievi_sintesi_pratiche_grid->RowCnt, 'id'=>'r' . $rilievi_sintesi_pratiche_grid->RowCnt . '_rilievi_sintesi_pratiche', 'data-rowtype'=>$rilievi_sintesi_pratiche->RowType));

		// Render row
		$rilievi_sintesi_pratiche_grid->RenderRow();

		// Render list options
		$rilievi_sintesi_pratiche_grid->RenderListOptions();

		// Skip delete row / empty row for confirm page
		if ($rilievi_sintesi_pratiche_grid->RowAction <> "delete" && $rilievi_sintesi_pratiche_grid->RowAction <> "insertdelete" && !($rilievi_sintesi_pratiche_grid->RowAction == "insert" && $rilievi_sintesi_pratiche->CurrentAction == "F" && $rilievi_sintesi_pratiche_grid->EmptyRow())) {
?>
	<tr<?php echo $rilievi_sintesi_pratiche->RowAttributes() ?>>
<?php

// Render list options (body, left)
$rilievi_sintesi_pratiche_grid->ListOptions->Render("body", "left", $rilievi_sintesi_pratiche_grid->RowCnt);
?>
	<?php if ($rilievi_sintesi_pratiche->descrizione->Visible) { // descrizione ?>
		<td data-name="descrizione"<?php echo $rilievi_sintesi_pratiche->descrizione->CellAttributes() ?>>
<?php if ($rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $rilievi_sintesi_pratiche_grid->RowCnt ?>_rilievi_sintesi_pratiche_descrizione" class="form-group rilievi_sintesi_pratiche_descrizione">
<?php
$wrkonchange = trim(" " . @$rilievi_sintesi_pratiche->descrizione->EditAttrs["onchange"]);
if ($wrkonchange <> "") $wrkonchange = " onchange=\"" . ew_JsEncode2($wrkonchange) . "\"";
$rilievi_sintesi_pratiche->descrizione->EditAttrs["onchange"] = "";
?>
<span id="as_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" style="white-space: nowrap; z-index: <?php echo (9000 - $rilievi_sintesi_pratiche_grid->RowCnt * 10) ?>">
	<input type="text" name="sv_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="sv_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo $rilievi_sintesi_pratiche->descrizione->EditValue ?>" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->getPlaceHolder()) ?>" data-placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->getPlaceHolder()) ?>"<?php echo $rilievi_sintesi_pratiche->descrizione->EditAttributes() ?>>
</span>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_descrizione" data-value-separator="<?php echo $rilievi_sintesi_pratiche->descrizione->DisplayValueSeparatorAttribute() ?>" name="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->CurrentValue) ?>"<?php echo $wrkonchange ?>>
<input type="hidden" name="q_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="q_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo $rilievi_sintesi_pratiche->descrizione->LookupFilterQuery(true) ?>">
<script type="text/javascript">
frilievi_sintesi_pratichegrid.CreateAutoSuggest({"id":"x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione","forceSelect":false});
</script>
</span>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_descrizione" name="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->OldValue) ?>">
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $rilievi_sintesi_pratiche_grid->RowCnt ?>_rilievi_sintesi_pratiche_descrizione" class="form-group rilievi_sintesi_pratiche_descrizione">
<?php
$wrkonchange = trim(" " . @$rilievi_sintesi_pratiche->descrizione->EditAttrs["onchange"]);
if ($wrkonchange <> "") $wrkonchange = " onchange=\"" . ew_JsEncode2($wrkonchange) . "\"";
$rilievi_sintesi_pratiche->descrizione->EditAttrs["onchange"] = "";
?>
<span id="as_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" style="white-space: nowrap; z-index: <?php echo (9000 - $rilievi_sintesi_pratiche_grid->RowCnt * 10) ?>">
	<input type="text" name="sv_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="sv_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo $rilievi_sintesi_pratiche->descrizione->EditValue ?>" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->getPlaceHolder()) ?>" data-placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->getPlaceHolder()) ?>"<?php echo $rilievi_sintesi_pratiche->descrizione->EditAttributes() ?>>
</span>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_descrizione" data-value-separator="<?php echo $rilievi_sintesi_pratiche->descrizione->DisplayValueSeparatorAttribute() ?>" name="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->CurrentValue) ?>"<?php echo $wrkonchange ?>>
<input type="hidden" name="q_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="q_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo $rilievi_sintesi_pratiche->descrizione->LookupFilterQuery(true) ?>">
<script type="text/javascript">
frilievi_sintesi_pratichegrid.CreateAutoSuggest({"id":"x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione","forceSelect":false});
</script>
</span>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $rilievi_sintesi_pratiche_grid->RowCnt ?>_rilievi_sintesi_pratiche_descrizione" class="rilievi_sintesi_pratiche_descrizione">
<span<?php echo $rilievi_sintesi_pratiche->descrizione->ViewAttributes() ?>>
<?php echo $rilievi_sintesi_pratiche->descrizione->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_descrizione" name="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->FormValue) ?>">
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_descrizione" name="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->OldValue) ?>">
<?php } ?>
<a id="<?php echo $rilievi_sintesi_pratiche_grid->PageObjName . "_row_" . $rilievi_sintesi_pratiche_grid->RowCnt ?>"></a></td>
	<?php } ?>
<?php if ($rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_id" name="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_id" id="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->id->CurrentValue) ?>">
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_id" name="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_id" id="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->id->OldValue) ?>">
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_EDIT || $rilievi_sintesi_pratiche->CurrentMode == "edit") { ?>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_id" name="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_id" id="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->id->CurrentValue) ?>">
<?php } ?>
	<?php if ($rilievi_sintesi_pratiche->valore->Visible) { // valore ?>
		<td data-name="valore"<?php echo $rilievi_sintesi_pratiche->valore->CellAttributes() ?>>
<?php if ($rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $rilievi_sintesi_pratiche_grid->RowCnt ?>_rilievi_sintesi_pratiche_valore" class="form-group rilievi_sintesi_pratiche_valore">
<input type="text" data-table="rilievi_sintesi_pratiche" data-field="x_valore" name="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" id="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" size="30" placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->valore->getPlaceHolder()) ?>" value="<?php echo $rilievi_sintesi_pratiche->valore->EditValue ?>"<?php echo $rilievi_sintesi_pratiche->valore->EditAttributes() ?>>
</span>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_valore" name="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" id="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->valore->OldValue) ?>">
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $rilievi_sintesi_pratiche_grid->RowCnt ?>_rilievi_sintesi_pratiche_valore" class="form-group rilievi_sintesi_pratiche_valore">
<input type="text" data-table="rilievi_sintesi_pratiche" data-field="x_valore" name="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" id="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" size="30" placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->valore->getPlaceHolder()) ?>" value="<?php echo $rilievi_sintesi_pratiche->valore->EditValue ?>"<?php echo $rilievi_sintesi_pratiche->valore->EditAttributes() ?>>
</span>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $rilievi_sintesi_pratiche_grid->RowCnt ?>_rilievi_sintesi_pratiche_valore" class="rilievi_sintesi_pratiche_valore">
<span<?php echo $rilievi_sintesi_pratiche->valore->ViewAttributes() ?>>
<?php echo $rilievi_sintesi_pratiche->valore->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_valore" name="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" id="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->valore->FormValue) ?>">
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_valore" name="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" id="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->valore->OldValue) ?>">
<?php } ?>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$rilievi_sintesi_pratiche_grid->ListOptions->Render("body", "right", $rilievi_sintesi_pratiche_grid->RowCnt);
?>
	</tr>
<?php if ($rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_ADD || $rilievi_sintesi_pratiche->RowType == EW_ROWTYPE_EDIT) { ?>
<script type="text/javascript">
frilievi_sintesi_pratichegrid.UpdateOpts(<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>);
</script>
<?php } ?>
<?php
	}
	} // End delete row checking
	if ($rilievi_sintesi_pratiche->CurrentAction <> "gridadd" || $rilievi_sintesi_pratiche->CurrentMode == "copy")
		if (!$rilievi_sintesi_pratiche_grid->Recordset->EOF) $rilievi_sintesi_pratiche_grid->Recordset->MoveNext();
}
?>
<?php
	if ($rilievi_sintesi_pratiche->CurrentMode == "add" || $rilievi_sintesi_pratiche->CurrentMode == "copy" || $rilievi_sintesi_pratiche->CurrentMode == "edit") {
		$rilievi_sintesi_pratiche_grid->RowIndex = '$rowindex$';
		$rilievi_sintesi_pratiche_grid->LoadDefaultValues();

		// Set row properties
		$rilievi_sintesi_pratiche->ResetAttrs();
		$rilievi_sintesi_pratiche->RowAttrs = array_merge($rilievi_sintesi_pratiche->RowAttrs, array('data-rowindex'=>$rilievi_sintesi_pratiche_grid->RowIndex, 'id'=>'r0_rilievi_sintesi_pratiche', 'data-rowtype'=>EW_ROWTYPE_ADD));
		ew_AppendClass($rilievi_sintesi_pratiche->RowAttrs["class"], "ewTemplate");
		$rilievi_sintesi_pratiche->RowType = EW_ROWTYPE_ADD;

		// Render row
		$rilievi_sintesi_pratiche_grid->RenderRow();

		// Render list options
		$rilievi_sintesi_pratiche_grid->RenderListOptions();
		$rilievi_sintesi_pratiche_grid->StartRowCnt = 0;
?>
	<tr<?php echo $rilievi_sintesi_pratiche->RowAttributes() ?>>
<?php

// Render list options (body, left)
$rilievi_sintesi_pratiche_grid->ListOptions->Render("body", "left", $rilievi_sintesi_pratiche_grid->RowIndex);
?>
	<?php if ($rilievi_sintesi_pratiche->descrizione->Visible) { // descrizione ?>
		<td data-name="descrizione">
<?php if ($rilievi_sintesi_pratiche->CurrentAction <> "F") { ?>
<span id="el$rowindex$_rilievi_sintesi_pratiche_descrizione" class="form-group rilievi_sintesi_pratiche_descrizione">
<?php
$wrkonchange = trim(" " . @$rilievi_sintesi_pratiche->descrizione->EditAttrs["onchange"]);
if ($wrkonchange <> "") $wrkonchange = " onchange=\"" . ew_JsEncode2($wrkonchange) . "\"";
$rilievi_sintesi_pratiche->descrizione->EditAttrs["onchange"] = "";
?>
<span id="as_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" style="white-space: nowrap; z-index: <?php echo (9000 - $rilievi_sintesi_pratiche_grid->RowCnt * 10) ?>">
	<input type="text" name="sv_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="sv_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo $rilievi_sintesi_pratiche->descrizione->EditValue ?>" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->getPlaceHolder()) ?>" data-placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->getPlaceHolder()) ?>"<?php echo $rilievi_sintesi_pratiche->descrizione->EditAttributes() ?>>
</span>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_descrizione" data-value-separator="<?php echo $rilievi_sintesi_pratiche->descrizione->DisplayValueSeparatorAttribute() ?>" name="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->CurrentValue) ?>"<?php echo $wrkonchange ?>>
<input type="hidden" name="q_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="q_x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo $rilievi_sintesi_pratiche->descrizione->LookupFilterQuery(true) ?>">
<script type="text/javascript">
frilievi_sintesi_pratichegrid.CreateAutoSuggest({"id":"x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione","forceSelect":false});
</script>
</span>
<?php } else { ?>
<span id="el$rowindex$_rilievi_sintesi_pratiche_descrizione" class="form-group rilievi_sintesi_pratiche_descrizione">
<span<?php echo $rilievi_sintesi_pratiche->descrizione->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $rilievi_sintesi_pratiche->descrizione->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_descrizione" name="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_descrizione" name="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" id="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_descrizione" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->OldValue) ?>">
</td>
	<?php } ?>
	<?php if ($rilievi_sintesi_pratiche->valore->Visible) { // valore ?>
		<td data-name="valore">
<?php if ($rilievi_sintesi_pratiche->CurrentAction <> "F") { ?>
<span id="el$rowindex$_rilievi_sintesi_pratiche_valore" class="form-group rilievi_sintesi_pratiche_valore">
<input type="text" data-table="rilievi_sintesi_pratiche" data-field="x_valore" name="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" id="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" size="30" placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->valore->getPlaceHolder()) ?>" value="<?php echo $rilievi_sintesi_pratiche->valore->EditValue ?>"<?php echo $rilievi_sintesi_pratiche->valore->EditAttributes() ?>>
</span>
<?php } else { ?>
<span id="el$rowindex$_rilievi_sintesi_pratiche_valore" class="form-group rilievi_sintesi_pratiche_valore">
<span<?php echo $rilievi_sintesi_pratiche->valore->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $rilievi_sintesi_pratiche->valore->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_valore" name="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" id="x<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->valore->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_valore" name="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" id="o<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>_valore" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->valore->OldValue) ?>">
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$rilievi_sintesi_pratiche_grid->ListOptions->Render("body", "right", $rilievi_sintesi_pratiche_grid->RowCnt);
?>
<script type="text/javascript">
frilievi_sintesi_pratichegrid.UpdateOpts(<?php echo $rilievi_sintesi_pratiche_grid->RowIndex ?>);
</script>
	</tr>
<?php
}
?>
</tbody>
</table>
<?php if ($rilievi_sintesi_pratiche->CurrentMode == "add" || $rilievi_sintesi_pratiche->CurrentMode == "copy") { ?>
<input type="hidden" name="a_list" id="a_list" value="gridinsert">
<input type="hidden" name="<?php echo $rilievi_sintesi_pratiche_grid->FormKeyCountName ?>" id="<?php echo $rilievi_sintesi_pratiche_grid->FormKeyCountName ?>" value="<?php echo $rilievi_sintesi_pratiche_grid->KeyCount ?>">
<?php echo $rilievi_sintesi_pratiche_grid->MultiSelectKey ?>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->CurrentMode == "edit") { ?>
<input type="hidden" name="a_list" id="a_list" value="gridupdate">
<input type="hidden" name="<?php echo $rilievi_sintesi_pratiche_grid->FormKeyCountName ?>" id="<?php echo $rilievi_sintesi_pratiche_grid->FormKeyCountName ?>" value="<?php echo $rilievi_sintesi_pratiche_grid->KeyCount ?>">
<?php echo $rilievi_sintesi_pratiche_grid->MultiSelectKey ?>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->CurrentMode == "") { ?>
<input type="hidden" name="a_list" id="a_list" value="">
<?php } ?>
<input type="hidden" name="detailpage" value="frilievi_sintesi_pratichegrid">
</div>
<?php

// Close recordset
if ($rilievi_sintesi_pratiche_grid->Recordset)
	$rilievi_sintesi_pratiche_grid->Recordset->Close();
?>
<?php if ($rilievi_sintesi_pratiche_grid->ShowOtherOptions) { ?>
<div class="panel-footer ewGridLowerPanel">
<?php
	foreach ($rilievi_sintesi_pratiche_grid->OtherOptions as &$option)
		$option->Render("body", "bottom");
?>
</div>
<div class="clearfix"></div>
<?php } ?>
</div>
</div>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche_grid->TotalRecs == 0 && $rilievi_sintesi_pratiche->CurrentAction == "") { // Show other options ?>
<div class="ewListOtherOptions">
<?php
	foreach ($rilievi_sintesi_pratiche_grid->OtherOptions as &$option) {
		$option->ButtonClass = "";
		$option->Render("body", "");
	}
?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->Export == "") { ?>
<script type="text/javascript">
frilievi_sintesi_pratichegrid.Init();
</script>
<?php } ?>
<?php
$rilievi_sintesi_pratiche_grid->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<?php
$rilievi_sintesi_pratiche_grid->Page_Terminate();
?>
