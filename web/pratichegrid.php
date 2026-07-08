<?php include_once "usersinfo.php" ?>
<?php

// Create page object
if (!isset($pratiche_grid)) $pratiche_grid = new cpratiche_grid();

// Page init
$pratiche_grid->Page_Init();

// Page main
$pratiche_grid->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$pratiche_grid->Page_Render();
?>
<?php if ($pratiche->Export == "") { ?>
<script type="text/javascript">

// Form object
var fpratichegrid = new ew_Form("fpratichegrid", "grid");
fpratichegrid.FormKeyCountName = '<?php echo $pratiche_grid->FormKeyCountName ?>';

// Validate form
fpratichegrid.Validate = function() {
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
			elm = this.GetElements("x" + infix + "_created_at");
			if (elm && !ew_CheckDateDef(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->created_at->FldErrMsg()) ?>");

			// Fire Form_CustomValidate event
			if (!this.Form_CustomValidate(fobj))
				return false;
		} // End Grid Add checking
	}
	return true;
}

// Check empty row
fpratichegrid.EmptyRow = function(infix) {
	var fobj = this.Form;
	if (ew_ValueChanged(fobj, infix, "proprietari_id", false)) return false;
	if (ew_ValueChanged(fobj, infix, "stati_pratiche_id", false)) return false;
	if (ew_ValueChanged(fobj, infix, "agenzia_id", false)) return false;
	if (ew_ValueChanged(fobj, infix, "created_at", false)) return false;
	if (ew_ValueChanged(fobj, infix, "relazione_completa", false)) return false;
	return true;
}

// Form_CustomValidate event
fpratichegrid.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fpratichegrid.ValidateRequired = true;
<?php } else { ?>
fpratichegrid.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
fpratichegrid.Lists["x_proprietari_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_nominativo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"proprietari"};
fpratichegrid.Lists["x_stati_pratiche_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_titolo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"stati_pratiche"};
fpratichegrid.Lists["x_agenzia_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_name","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"users"};
fpratichegrid.Lists["x_relazione_completa"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpratichegrid.Lists["x_relazione_completa"].Options = <?php echo json_encode($pratiche->relazione_completa->Options()) ?>;

// Form object for search
</script>
<?php } ?>
<?php
if ($pratiche->CurrentAction == "gridadd") {
	if ($pratiche->CurrentMode == "copy") {
		$bSelectLimit = $pratiche_grid->UseSelectLimit;
		if ($bSelectLimit) {
			$pratiche_grid->TotalRecs = $pratiche->SelectRecordCount();
			$pratiche_grid->Recordset = $pratiche_grid->LoadRecordset($pratiche_grid->StartRec-1, $pratiche_grid->DisplayRecs);
		} else {
			if ($pratiche_grid->Recordset = $pratiche_grid->LoadRecordset())
				$pratiche_grid->TotalRecs = $pratiche_grid->Recordset->RecordCount();
		}
		$pratiche_grid->StartRec = 1;
		$pratiche_grid->DisplayRecs = $pratiche_grid->TotalRecs;
	} else {
		$pratiche->CurrentFilter = "0=1";
		$pratiche_grid->StartRec = 1;
		$pratiche_grid->DisplayRecs = $pratiche->GridAddRowCount;
	}
	$pratiche_grid->TotalRecs = $pratiche_grid->DisplayRecs;
	$pratiche_grid->StopRec = $pratiche_grid->DisplayRecs;
} else {
	$bSelectLimit = $pratiche_grid->UseSelectLimit;
	if ($bSelectLimit) {
		if ($pratiche_grid->TotalRecs <= 0)
			$pratiche_grid->TotalRecs = $pratiche->SelectRecordCount();
	} else {
		if (!$pratiche_grid->Recordset && ($pratiche_grid->Recordset = $pratiche_grid->LoadRecordset()))
			$pratiche_grid->TotalRecs = $pratiche_grid->Recordset->RecordCount();
	}
	$pratiche_grid->StartRec = 1;
	$pratiche_grid->DisplayRecs = $pratiche_grid->TotalRecs; // Display all records
	if ($bSelectLimit)
		$pratiche_grid->Recordset = $pratiche_grid->LoadRecordset($pratiche_grid->StartRec-1, $pratiche_grid->DisplayRecs);

	// Set no record found message
	if ($pratiche->CurrentAction == "" && $pratiche_grid->TotalRecs == 0) {
		if (!$Security->CanList())
			$pratiche_grid->setWarningMessage(ew_DeniedMsg());
		if ($pratiche_grid->SearchWhere == "0=101")
			$pratiche_grid->setWarningMessage($Language->Phrase("EnterSearchCriteria"));
		else
			$pratiche_grid->setWarningMessage($Language->Phrase("NoRecord"));
	}
}
$pratiche_grid->RenderOtherOptions();
?>
<?php $pratiche_grid->ShowPageHeader(); ?>
<?php
$pratiche_grid->ShowMessage();
?>
<?php if ($pratiche_grid->TotalRecs > 0 || $pratiche->CurrentAction <> "") { ?>
<div class="panel panel-default ewGrid pratiche">
<div id="fpratichegrid" class="ewForm form-inline">
<div id="gmp_pratiche" class="<?php if (ew_IsResponsiveLayout()) { echo "table-responsive "; } ?>ewGridMiddlePanel">
<table id="tbl_pratichegrid" class="table ewTable">
<?php echo $pratiche->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Header row
$pratiche_grid->RowType = EW_ROWTYPE_HEADER;

// Render list options
$pratiche_grid->RenderListOptions();

// Render list options (header, left)
$pratiche_grid->ListOptions->Render("header", "left");
?>
<?php if ($pratiche->id->Visible) { // id ?>
	<?php if ($pratiche->SortUrl($pratiche->id) == "") { ?>
		<th data-name="id"><div id="elh_pratiche_id" class="pratiche_id"><div class="ewTableHeaderCaption"><?php echo $pratiche->id->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="id"><div><div id="elh_pratiche_id" class="pratiche_id">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $pratiche->id->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($pratiche->id->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->id->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($pratiche->proprietari_id->Visible) { // proprietari_id ?>
	<?php if ($pratiche->SortUrl($pratiche->proprietari_id) == "") { ?>
		<th data-name="proprietari_id"><div id="elh_pratiche_proprietari_id" class="pratiche_proprietari_id"><div class="ewTableHeaderCaption"><?php echo $pratiche->proprietari_id->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="proprietari_id"><div><div id="elh_pratiche_proprietari_id" class="pratiche_proprietari_id">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $pratiche->proprietari_id->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($pratiche->proprietari_id->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->proprietari_id->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($pratiche->stati_pratiche_id->Visible) { // stati_pratiche_id ?>
	<?php if ($pratiche->SortUrl($pratiche->stati_pratiche_id) == "") { ?>
		<th data-name="stati_pratiche_id"><div id="elh_pratiche_stati_pratiche_id" class="pratiche_stati_pratiche_id"><div class="ewTableHeaderCaption"><?php echo $pratiche->stati_pratiche_id->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="stati_pratiche_id"><div><div id="elh_pratiche_stati_pratiche_id" class="pratiche_stati_pratiche_id">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $pratiche->stati_pratiche_id->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($pratiche->stati_pratiche_id->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->stati_pratiche_id->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($pratiche->agenzia_id->Visible) { // agenzia_id ?>
	<?php if ($pratiche->SortUrl($pratiche->agenzia_id) == "") { ?>
		<th data-name="agenzia_id"><div id="elh_pratiche_agenzia_id" class="pratiche_agenzia_id"><div class="ewTableHeaderCaption"><?php echo $pratiche->agenzia_id->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="agenzia_id"><div><div id="elh_pratiche_agenzia_id" class="pratiche_agenzia_id">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $pratiche->agenzia_id->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($pratiche->agenzia_id->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->agenzia_id->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($pratiche->created_at->Visible) { // created_at ?>
	<?php if ($pratiche->SortUrl($pratiche->created_at) == "") { ?>
		<th data-name="created_at"><div id="elh_pratiche_created_at" class="pratiche_created_at"><div class="ewTableHeaderCaption"><?php echo $pratiche->created_at->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="created_at"><div><div id="elh_pratiche_created_at" class="pratiche_created_at">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $pratiche->created_at->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($pratiche->created_at->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->created_at->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($pratiche->relazione_completa->Visible) { // relazione_completa ?>
	<?php if ($pratiche->SortUrl($pratiche->relazione_completa) == "") { ?>
		<th data-name="relazione_completa"><div id="elh_pratiche_relazione_completa" class="pratiche_relazione_completa"><div class="ewTableHeaderCaption"><?php echo $pratiche->relazione_completa->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="relazione_completa"><div><div id="elh_pratiche_relazione_completa" class="pratiche_relazione_completa">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $pratiche->relazione_completa->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($pratiche->relazione_completa->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->relazione_completa->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$pratiche_grid->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
$pratiche_grid->StartRec = 1;
$pratiche_grid->StopRec = $pratiche_grid->TotalRecs; // Show all records

// Restore number of post back records
if ($objForm) {
	$objForm->Index = -1;
	if ($objForm->HasValue($pratiche_grid->FormKeyCountName) && ($pratiche->CurrentAction == "gridadd" || $pratiche->CurrentAction == "gridedit" || $pratiche->CurrentAction == "F")) {
		$pratiche_grid->KeyCount = $objForm->GetValue($pratiche_grid->FormKeyCountName);
		$pratiche_grid->StopRec = $pratiche_grid->StartRec + $pratiche_grid->KeyCount - 1;
	}
}
$pratiche_grid->RecCnt = $pratiche_grid->StartRec - 1;
if ($pratiche_grid->Recordset && !$pratiche_grid->Recordset->EOF) {
	$pratiche_grid->Recordset->MoveFirst();
	$bSelectLimit = $pratiche_grid->UseSelectLimit;
	if (!$bSelectLimit && $pratiche_grid->StartRec > 1)
		$pratiche_grid->Recordset->Move($pratiche_grid->StartRec - 1);
} elseif (!$pratiche->AllowAddDeleteRow && $pratiche_grid->StopRec == 0) {
	$pratiche_grid->StopRec = $pratiche->GridAddRowCount;
}

// Initialize aggregate
$pratiche->RowType = EW_ROWTYPE_AGGREGATEINIT;
$pratiche->ResetAttrs();
$pratiche_grid->RenderRow();
if ($pratiche->CurrentAction == "gridadd")
	$pratiche_grid->RowIndex = 0;
if ($pratiche->CurrentAction == "gridedit")
	$pratiche_grid->RowIndex = 0;
while ($pratiche_grid->RecCnt < $pratiche_grid->StopRec) {
	$pratiche_grid->RecCnt++;
	if (intval($pratiche_grid->RecCnt) >= intval($pratiche_grid->StartRec)) {
		$pratiche_grid->RowCnt++;
		if ($pratiche->CurrentAction == "gridadd" || $pratiche->CurrentAction == "gridedit" || $pratiche->CurrentAction == "F") {
			$pratiche_grid->RowIndex++;
			$objForm->Index = $pratiche_grid->RowIndex;
			if ($objForm->HasValue($pratiche_grid->FormActionName))
				$pratiche_grid->RowAction = strval($objForm->GetValue($pratiche_grid->FormActionName));
			elseif ($pratiche->CurrentAction == "gridadd")
				$pratiche_grid->RowAction = "insert";
			else
				$pratiche_grid->RowAction = "";
		}

		// Set up key count
		$pratiche_grid->KeyCount = $pratiche_grid->RowIndex;

		// Init row class and style
		$pratiche->ResetAttrs();
		$pratiche->CssClass = "";
		if ($pratiche->CurrentAction == "gridadd") {
			if ($pratiche->CurrentMode == "copy") {
				$pratiche_grid->LoadRowValues($pratiche_grid->Recordset); // Load row values
				$pratiche_grid->SetRecordKey($pratiche_grid->RowOldKey, $pratiche_grid->Recordset); // Set old record key
			} else {
				$pratiche_grid->LoadDefaultValues(); // Load default values
				$pratiche_grid->RowOldKey = ""; // Clear old key value
			}
		} else {
			$pratiche_grid->LoadRowValues($pratiche_grid->Recordset); // Load row values
		}
		$pratiche->RowType = EW_ROWTYPE_VIEW; // Render view
		if ($pratiche->CurrentAction == "gridadd") // Grid add
			$pratiche->RowType = EW_ROWTYPE_ADD; // Render add
		if ($pratiche->CurrentAction == "gridadd" && $pratiche->EventCancelled && !$objForm->HasValue("k_blankrow")) // Insert failed
			$pratiche_grid->RestoreCurrentRowFormValues($pratiche_grid->RowIndex); // Restore form values
		if ($pratiche->CurrentAction == "gridedit") { // Grid edit
			if ($pratiche->EventCancelled) {
				$pratiche_grid->RestoreCurrentRowFormValues($pratiche_grid->RowIndex); // Restore form values
			}
			if ($pratiche_grid->RowAction == "insert")
				$pratiche->RowType = EW_ROWTYPE_ADD; // Render add
			else
				$pratiche->RowType = EW_ROWTYPE_EDIT; // Render edit
		}
		if ($pratiche->CurrentAction == "gridedit" && ($pratiche->RowType == EW_ROWTYPE_EDIT || $pratiche->RowType == EW_ROWTYPE_ADD) && $pratiche->EventCancelled) // Update failed
			$pratiche_grid->RestoreCurrentRowFormValues($pratiche_grid->RowIndex); // Restore form values
		if ($pratiche->RowType == EW_ROWTYPE_EDIT) // Edit row
			$pratiche_grid->EditRowCnt++;
		if ($pratiche->CurrentAction == "F") // Confirm row
			$pratiche_grid->RestoreCurrentRowFormValues($pratiche_grid->RowIndex); // Restore form values

		// Set up row id / data-rowindex
		$pratiche->RowAttrs = array_merge($pratiche->RowAttrs, array('data-rowindex'=>$pratiche_grid->RowCnt, 'id'=>'r' . $pratiche_grid->RowCnt . '_pratiche', 'data-rowtype'=>$pratiche->RowType));

		// Render row
		$pratiche_grid->RenderRow();

		// Render list options
		$pratiche_grid->RenderListOptions();

		// Skip delete row / empty row for confirm page
		if ($pratiche_grid->RowAction <> "delete" && $pratiche_grid->RowAction <> "insertdelete" && !($pratiche_grid->RowAction == "insert" && $pratiche->CurrentAction == "F" && $pratiche_grid->EmptyRow())) {
?>
	<tr<?php echo $pratiche->RowAttributes() ?>>
<?php

// Render list options (body, left)
$pratiche_grid->ListOptions->Render("body", "left", $pratiche_grid->RowCnt);
?>
	<?php if ($pratiche->id->Visible) { // id ?>
		<td data-name="id"<?php echo $pratiche->id->CellAttributes() ?>>
<?php if ($pratiche->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<input type="hidden" data-table="pratiche" data-field="x_id" name="o<?php echo $pratiche_grid->RowIndex ?>_id" id="o<?php echo $pratiche_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($pratiche->id->OldValue) ?>">
<?php } ?>
<?php if ($pratiche->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_id" class="form-group pratiche_id">
<span<?php echo $pratiche->id->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $pratiche->id->EditValue ?></p></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_id" name="x<?php echo $pratiche_grid->RowIndex ?>_id" id="x<?php echo $pratiche_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($pratiche->id->CurrentValue) ?>">
<?php } ?>
<?php if ($pratiche->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_id" class="pratiche_id">
<span<?php echo $pratiche->id->ViewAttributes() ?>>
<?php echo $pratiche->id->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_id" name="x<?php echo $pratiche_grid->RowIndex ?>_id" id="x<?php echo $pratiche_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($pratiche->id->FormValue) ?>">
<input type="hidden" data-table="pratiche" data-field="x_id" name="o<?php echo $pratiche_grid->RowIndex ?>_id" id="o<?php echo $pratiche_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($pratiche->id->OldValue) ?>">
<?php } ?>
<a id="<?php echo $pratiche_grid->PageObjName . "_row_" . $pratiche_grid->RowCnt ?>"></a></td>
	<?php } ?>
	<?php if ($pratiche->proprietari_id->Visible) { // proprietari_id ?>
		<td data-name="proprietari_id"<?php echo $pratiche->proprietari_id->CellAttributes() ?>>
<?php if ($pratiche->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_proprietari_id" class="form-group pratiche_proprietari_id">
<select data-table="pratiche" data-field="x_proprietari_id" data-value-separator="<?php echo $pratiche->proprietari_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" name="x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id"<?php echo $pratiche->proprietari_id->EditAttributes() ?>>
<?php echo $pratiche->proprietari_id->SelectOptionListHtml("x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id") ?>
</select>
<?php if (AllowAdd(CurrentProjectID() . "proprietari")) { ?>
<button type="button" title="<?php echo ew_HtmlTitle($Language->Phrase("AddLink")) . "&nbsp;" . $pratiche->proprietari_id->FldCaption() ?>" onclick="ew_AddOptDialogShow({lnk:this,el:'x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id',url:'proprietariaddopt.php'});" class="ewAddOptBtn btn btn-default btn-sm" id="aol_x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id"><span class="glyphicon glyphicon-plus ewIcon"></span><span class="hide"><?php echo $Language->Phrase("AddLink") ?>&nbsp;<?php echo $pratiche->proprietari_id->FldCaption() ?></span></button>
<?php } ?>
<input type="hidden" name="s_x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" id="s_x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" value="<?php echo $pratiche->proprietari_id->LookupFilterQuery() ?>">
</span>
<input type="hidden" data-table="pratiche" data-field="x_proprietari_id" name="o<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" id="o<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" value="<?php echo ew_HtmlEncode($pratiche->proprietari_id->OldValue) ?>">
<?php } ?>
<?php if ($pratiche->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_proprietari_id" class="form-group pratiche_proprietari_id">
<select data-table="pratiche" data-field="x_proprietari_id" data-value-separator="<?php echo $pratiche->proprietari_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" name="x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id"<?php echo $pratiche->proprietari_id->EditAttributes() ?>>
<?php echo $pratiche->proprietari_id->SelectOptionListHtml("x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id") ?>
</select>
<?php if (AllowAdd(CurrentProjectID() . "proprietari")) { ?>
<button type="button" title="<?php echo ew_HtmlTitle($Language->Phrase("AddLink")) . "&nbsp;" . $pratiche->proprietari_id->FldCaption() ?>" onclick="ew_AddOptDialogShow({lnk:this,el:'x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id',url:'proprietariaddopt.php'});" class="ewAddOptBtn btn btn-default btn-sm" id="aol_x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id"><span class="glyphicon glyphicon-plus ewIcon"></span><span class="hide"><?php echo $Language->Phrase("AddLink") ?>&nbsp;<?php echo $pratiche->proprietari_id->FldCaption() ?></span></button>
<?php } ?>
<input type="hidden" name="s_x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" id="s_x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" value="<?php echo $pratiche->proprietari_id->LookupFilterQuery() ?>">
</span>
<?php } ?>
<?php if ($pratiche->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_proprietari_id" class="pratiche_proprietari_id">
<span<?php echo $pratiche->proprietari_id->ViewAttributes() ?>>
<?php echo $pratiche->proprietari_id->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_proprietari_id" name="x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" id="x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" value="<?php echo ew_HtmlEncode($pratiche->proprietari_id->FormValue) ?>">
<input type="hidden" data-table="pratiche" data-field="x_proprietari_id" name="o<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" id="o<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" value="<?php echo ew_HtmlEncode($pratiche->proprietari_id->OldValue) ?>">
<?php } ?>
</td>
	<?php } ?>
	<?php if ($pratiche->stati_pratiche_id->Visible) { // stati_pratiche_id ?>
		<td data-name="stati_pratiche_id"<?php echo $pratiche->stati_pratiche_id->CellAttributes() ?>>
<?php if ($pratiche->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_stati_pratiche_id" class="form-group pratiche_stati_pratiche_id">
<select data-table="pratiche" data-field="x_stati_pratiche_id" data-value-separator="<?php echo $pratiche->stati_pratiche_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" name="x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id"<?php echo $pratiche->stati_pratiche_id->EditAttributes() ?>>
<?php echo $pratiche->stati_pratiche_id->SelectOptionListHtml("x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id") ?>
</select>
<input type="hidden" name="s_x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" id="s_x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" value="<?php echo $pratiche->stati_pratiche_id->LookupFilterQuery() ?>">
</span>
<input type="hidden" data-table="pratiche" data-field="x_stati_pratiche_id" name="o<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" id="o<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" value="<?php echo ew_HtmlEncode($pratiche->stati_pratiche_id->OldValue) ?>">
<?php } ?>
<?php if ($pratiche->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_stati_pratiche_id" class="form-group pratiche_stati_pratiche_id">
<select data-table="pratiche" data-field="x_stati_pratiche_id" data-value-separator="<?php echo $pratiche->stati_pratiche_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" name="x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id"<?php echo $pratiche->stati_pratiche_id->EditAttributes() ?>>
<?php echo $pratiche->stati_pratiche_id->SelectOptionListHtml("x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id") ?>
</select>
<input type="hidden" name="s_x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" id="s_x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" value="<?php echo $pratiche->stati_pratiche_id->LookupFilterQuery() ?>">
</span>
<?php } ?>
<?php if ($pratiche->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_stati_pratiche_id" class="pratiche_stati_pratiche_id">
<span<?php echo $pratiche->stati_pratiche_id->ViewAttributes() ?>>
<?php echo $pratiche->stati_pratiche_id->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_stati_pratiche_id" name="x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" id="x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" value="<?php echo ew_HtmlEncode($pratiche->stati_pratiche_id->FormValue) ?>">
<input type="hidden" data-table="pratiche" data-field="x_stati_pratiche_id" name="o<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" id="o<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" value="<?php echo ew_HtmlEncode($pratiche->stati_pratiche_id->OldValue) ?>">
<?php } ?>
</td>
	<?php } ?>
	<?php if ($pratiche->agenzia_id->Visible) { // agenzia_id ?>
		<td data-name="agenzia_id"<?php echo $pratiche->agenzia_id->CellAttributes() ?>>
<?php if ($pratiche->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_agenzia_id" class="form-group pratiche_agenzia_id">
<select data-table="pratiche" data-field="x_agenzia_id" data-value-separator="<?php echo $pratiche->agenzia_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" name="x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id"<?php echo $pratiche->agenzia_id->EditAttributes() ?>>
<?php echo $pratiche->agenzia_id->SelectOptionListHtml("x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id") ?>
</select>
<input type="hidden" name="s_x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" id="s_x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" value="<?php echo $pratiche->agenzia_id->LookupFilterQuery() ?>">
</span>
<input type="hidden" data-table="pratiche" data-field="x_agenzia_id" name="o<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" id="o<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" value="<?php echo ew_HtmlEncode($pratiche->agenzia_id->OldValue) ?>">
<?php } ?>
<?php if ($pratiche->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_agenzia_id" class="form-group pratiche_agenzia_id">
<select data-table="pratiche" data-field="x_agenzia_id" data-value-separator="<?php echo $pratiche->agenzia_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" name="x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id"<?php echo $pratiche->agenzia_id->EditAttributes() ?>>
<?php echo $pratiche->agenzia_id->SelectOptionListHtml("x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id") ?>
</select>
<input type="hidden" name="s_x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" id="s_x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" value="<?php echo $pratiche->agenzia_id->LookupFilterQuery() ?>">
</span>
<?php } ?>
<?php if ($pratiche->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_agenzia_id" class="pratiche_agenzia_id">
<span<?php echo $pratiche->agenzia_id->ViewAttributes() ?>>
<?php echo $pratiche->agenzia_id->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_agenzia_id" name="x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" id="x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" value="<?php echo ew_HtmlEncode($pratiche->agenzia_id->FormValue) ?>">
<input type="hidden" data-table="pratiche" data-field="x_agenzia_id" name="o<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" id="o<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" value="<?php echo ew_HtmlEncode($pratiche->agenzia_id->OldValue) ?>">
<?php } ?>
</td>
	<?php } ?>
	<?php if ($pratiche->created_at->Visible) { // created_at ?>
		<td data-name="created_at"<?php echo $pratiche->created_at->CellAttributes() ?>>
<?php if ($pratiche->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_created_at" class="form-group pratiche_created_at">
<input type="text" data-table="pratiche" data-field="x_created_at" data-format="2" name="x<?php echo $pratiche_grid->RowIndex ?>_created_at" id="x<?php echo $pratiche_grid->RowIndex ?>_created_at" placeholder="<?php echo ew_HtmlEncode($pratiche->created_at->getPlaceHolder()) ?>" value="<?php echo $pratiche->created_at->EditValue ?>"<?php echo $pratiche->created_at->EditAttributes() ?>>
</span>
<input type="hidden" data-table="pratiche" data-field="x_created_at" name="o<?php echo $pratiche_grid->RowIndex ?>_created_at" id="o<?php echo $pratiche_grid->RowIndex ?>_created_at" value="<?php echo ew_HtmlEncode($pratiche->created_at->OldValue) ?>">
<?php } ?>
<?php if ($pratiche->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_created_at" class="form-group pratiche_created_at">
<input type="text" data-table="pratiche" data-field="x_created_at" data-format="2" name="x<?php echo $pratiche_grid->RowIndex ?>_created_at" id="x<?php echo $pratiche_grid->RowIndex ?>_created_at" placeholder="<?php echo ew_HtmlEncode($pratiche->created_at->getPlaceHolder()) ?>" value="<?php echo $pratiche->created_at->EditValue ?>"<?php echo $pratiche->created_at->EditAttributes() ?>>
</span>
<?php } ?>
<?php if ($pratiche->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_created_at" class="pratiche_created_at">
<span<?php echo $pratiche->created_at->ViewAttributes() ?>>
<?php echo $pratiche->created_at->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_created_at" name="x<?php echo $pratiche_grid->RowIndex ?>_created_at" id="x<?php echo $pratiche_grid->RowIndex ?>_created_at" value="<?php echo ew_HtmlEncode($pratiche->created_at->FormValue) ?>">
<input type="hidden" data-table="pratiche" data-field="x_created_at" name="o<?php echo $pratiche_grid->RowIndex ?>_created_at" id="o<?php echo $pratiche_grid->RowIndex ?>_created_at" value="<?php echo ew_HtmlEncode($pratiche->created_at->OldValue) ?>">
<?php } ?>
</td>
	<?php } ?>
	<?php if ($pratiche->relazione_completa->Visible) { // relazione_completa ?>
		<td data-name="relazione_completa"<?php echo $pratiche->relazione_completa->CellAttributes() ?>>
<?php if ($pratiche->RowType == EW_ROWTYPE_ADD) { // Add record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_relazione_completa" class="form-group pratiche_relazione_completa">
<div id="tp_x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" class="ewTemplate"><input type="radio" data-table="pratiche" data-field="x_relazione_completa" data-value-separator="<?php echo $pratiche->relazione_completa->DisplayValueSeparatorAttribute() ?>" name="x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" id="x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" value="{value}"<?php echo $pratiche->relazione_completa->EditAttributes() ?>></div>
<div id="dsl_x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" data-repeatcolumn="5" class="ewItemList" style="display: none;"><div>
<?php echo $pratiche->relazione_completa->RadioButtonListHtml(FALSE, "x{$pratiche_grid->RowIndex}_relazione_completa") ?>
</div></div>
</span>
<input type="hidden" data-table="pratiche" data-field="x_relazione_completa" name="o<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" id="o<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" value="<?php echo ew_HtmlEncode($pratiche->relazione_completa->OldValue) ?>">
<?php } ?>
<?php if ($pratiche->RowType == EW_ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_relazione_completa" class="form-group pratiche_relazione_completa">
<div id="tp_x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" class="ewTemplate"><input type="radio" data-table="pratiche" data-field="x_relazione_completa" data-value-separator="<?php echo $pratiche->relazione_completa->DisplayValueSeparatorAttribute() ?>" name="x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" id="x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" value="{value}"<?php echo $pratiche->relazione_completa->EditAttributes() ?>></div>
<div id="dsl_x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" data-repeatcolumn="5" class="ewItemList" style="display: none;"><div>
<?php echo $pratiche->relazione_completa->RadioButtonListHtml(FALSE, "x{$pratiche_grid->RowIndex}_relazione_completa") ?>
</div></div>
</span>
<?php } ?>
<?php if ($pratiche->RowType == EW_ROWTYPE_VIEW) { // View record ?>
<span id="el<?php echo $pratiche_grid->RowCnt ?>_pratiche_relazione_completa" class="pratiche_relazione_completa">
<span<?php echo $pratiche->relazione_completa->ViewAttributes() ?>>
<?php echo $pratiche->relazione_completa->ListViewValue() ?></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_relazione_completa" name="x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" id="x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" value="<?php echo ew_HtmlEncode($pratiche->relazione_completa->FormValue) ?>">
<input type="hidden" data-table="pratiche" data-field="x_relazione_completa" name="o<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" id="o<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" value="<?php echo ew_HtmlEncode($pratiche->relazione_completa->OldValue) ?>">
<?php } ?>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$pratiche_grid->ListOptions->Render("body", "right", $pratiche_grid->RowCnt);
?>
	</tr>
<?php if ($pratiche->RowType == EW_ROWTYPE_ADD || $pratiche->RowType == EW_ROWTYPE_EDIT) { ?>
<script type="text/javascript">
fpratichegrid.UpdateOpts(<?php echo $pratiche_grid->RowIndex ?>);
</script>
<?php } ?>
<?php
	}
	} // End delete row checking
	if ($pratiche->CurrentAction <> "gridadd" || $pratiche->CurrentMode == "copy")
		if (!$pratiche_grid->Recordset->EOF) $pratiche_grid->Recordset->MoveNext();
}
?>
<?php
	if ($pratiche->CurrentMode == "add" || $pratiche->CurrentMode == "copy" || $pratiche->CurrentMode == "edit") {
		$pratiche_grid->RowIndex = '$rowindex$';
		$pratiche_grid->LoadDefaultValues();

		// Set row properties
		$pratiche->ResetAttrs();
		$pratiche->RowAttrs = array_merge($pratiche->RowAttrs, array('data-rowindex'=>$pratiche_grid->RowIndex, 'id'=>'r0_pratiche', 'data-rowtype'=>EW_ROWTYPE_ADD));
		ew_AppendClass($pratiche->RowAttrs["class"], "ewTemplate");
		$pratiche->RowType = EW_ROWTYPE_ADD;

		// Render row
		$pratiche_grid->RenderRow();

		// Render list options
		$pratiche_grid->RenderListOptions();
		$pratiche_grid->StartRowCnt = 0;
?>
	<tr<?php echo $pratiche->RowAttributes() ?>>
<?php

// Render list options (body, left)
$pratiche_grid->ListOptions->Render("body", "left", $pratiche_grid->RowIndex);
?>
	<?php if ($pratiche->id->Visible) { // id ?>
		<td data-name="id">
<?php if ($pratiche->CurrentAction <> "F") { ?>
<?php } else { ?>
<span id="el$rowindex$_pratiche_id" class="form-group pratiche_id">
<span<?php echo $pratiche->id->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $pratiche->id->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_id" name="x<?php echo $pratiche_grid->RowIndex ?>_id" id="x<?php echo $pratiche_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($pratiche->id->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="pratiche" data-field="x_id" name="o<?php echo $pratiche_grid->RowIndex ?>_id" id="o<?php echo $pratiche_grid->RowIndex ?>_id" value="<?php echo ew_HtmlEncode($pratiche->id->OldValue) ?>">
</td>
	<?php } ?>
	<?php if ($pratiche->proprietari_id->Visible) { // proprietari_id ?>
		<td data-name="proprietari_id">
<?php if ($pratiche->CurrentAction <> "F") { ?>
<span id="el$rowindex$_pratiche_proprietari_id" class="form-group pratiche_proprietari_id">
<select data-table="pratiche" data-field="x_proprietari_id" data-value-separator="<?php echo $pratiche->proprietari_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" name="x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id"<?php echo $pratiche->proprietari_id->EditAttributes() ?>>
<?php echo $pratiche->proprietari_id->SelectOptionListHtml("x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id") ?>
</select>
<?php if (AllowAdd(CurrentProjectID() . "proprietari")) { ?>
<button type="button" title="<?php echo ew_HtmlTitle($Language->Phrase("AddLink")) . "&nbsp;" . $pratiche->proprietari_id->FldCaption() ?>" onclick="ew_AddOptDialogShow({lnk:this,el:'x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id',url:'proprietariaddopt.php'});" class="ewAddOptBtn btn btn-default btn-sm" id="aol_x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id"><span class="glyphicon glyphicon-plus ewIcon"></span><span class="hide"><?php echo $Language->Phrase("AddLink") ?>&nbsp;<?php echo $pratiche->proprietari_id->FldCaption() ?></span></button>
<?php } ?>
<input type="hidden" name="s_x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" id="s_x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" value="<?php echo $pratiche->proprietari_id->LookupFilterQuery() ?>">
</span>
<?php } else { ?>
<span id="el$rowindex$_pratiche_proprietari_id" class="form-group pratiche_proprietari_id">
<span<?php echo $pratiche->proprietari_id->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $pratiche->proprietari_id->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_proprietari_id" name="x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" id="x<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" value="<?php echo ew_HtmlEncode($pratiche->proprietari_id->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="pratiche" data-field="x_proprietari_id" name="o<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" id="o<?php echo $pratiche_grid->RowIndex ?>_proprietari_id" value="<?php echo ew_HtmlEncode($pratiche->proprietari_id->OldValue) ?>">
</td>
	<?php } ?>
	<?php if ($pratiche->stati_pratiche_id->Visible) { // stati_pratiche_id ?>
		<td data-name="stati_pratiche_id">
<?php if ($pratiche->CurrentAction <> "F") { ?>
<span id="el$rowindex$_pratiche_stati_pratiche_id" class="form-group pratiche_stati_pratiche_id">
<select data-table="pratiche" data-field="x_stati_pratiche_id" data-value-separator="<?php echo $pratiche->stati_pratiche_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" name="x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id"<?php echo $pratiche->stati_pratiche_id->EditAttributes() ?>>
<?php echo $pratiche->stati_pratiche_id->SelectOptionListHtml("x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id") ?>
</select>
<input type="hidden" name="s_x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" id="s_x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" value="<?php echo $pratiche->stati_pratiche_id->LookupFilterQuery() ?>">
</span>
<?php } else { ?>
<span id="el$rowindex$_pratiche_stati_pratiche_id" class="form-group pratiche_stati_pratiche_id">
<span<?php echo $pratiche->stati_pratiche_id->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $pratiche->stati_pratiche_id->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_stati_pratiche_id" name="x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" id="x<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" value="<?php echo ew_HtmlEncode($pratiche->stati_pratiche_id->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="pratiche" data-field="x_stati_pratiche_id" name="o<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" id="o<?php echo $pratiche_grid->RowIndex ?>_stati_pratiche_id" value="<?php echo ew_HtmlEncode($pratiche->stati_pratiche_id->OldValue) ?>">
</td>
	<?php } ?>
	<?php if ($pratiche->agenzia_id->Visible) { // agenzia_id ?>
		<td data-name="agenzia_id">
<?php if ($pratiche->CurrentAction <> "F") { ?>
<span id="el$rowindex$_pratiche_agenzia_id" class="form-group pratiche_agenzia_id">
<select data-table="pratiche" data-field="x_agenzia_id" data-value-separator="<?php echo $pratiche->agenzia_id->DisplayValueSeparatorAttribute() ?>" id="x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" name="x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id"<?php echo $pratiche->agenzia_id->EditAttributes() ?>>
<?php echo $pratiche->agenzia_id->SelectOptionListHtml("x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id") ?>
</select>
<input type="hidden" name="s_x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" id="s_x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" value="<?php echo $pratiche->agenzia_id->LookupFilterQuery() ?>">
</span>
<?php } else { ?>
<span id="el$rowindex$_pratiche_agenzia_id" class="form-group pratiche_agenzia_id">
<span<?php echo $pratiche->agenzia_id->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $pratiche->agenzia_id->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_agenzia_id" name="x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" id="x<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" value="<?php echo ew_HtmlEncode($pratiche->agenzia_id->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="pratiche" data-field="x_agenzia_id" name="o<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" id="o<?php echo $pratiche_grid->RowIndex ?>_agenzia_id" value="<?php echo ew_HtmlEncode($pratiche->agenzia_id->OldValue) ?>">
</td>
	<?php } ?>
	<?php if ($pratiche->created_at->Visible) { // created_at ?>
		<td data-name="created_at">
<?php if ($pratiche->CurrentAction <> "F") { ?>
<span id="el$rowindex$_pratiche_created_at" class="form-group pratiche_created_at">
<input type="text" data-table="pratiche" data-field="x_created_at" data-format="2" name="x<?php echo $pratiche_grid->RowIndex ?>_created_at" id="x<?php echo $pratiche_grid->RowIndex ?>_created_at" placeholder="<?php echo ew_HtmlEncode($pratiche->created_at->getPlaceHolder()) ?>" value="<?php echo $pratiche->created_at->EditValue ?>"<?php echo $pratiche->created_at->EditAttributes() ?>>
</span>
<?php } else { ?>
<span id="el$rowindex$_pratiche_created_at" class="form-group pratiche_created_at">
<span<?php echo $pratiche->created_at->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $pratiche->created_at->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_created_at" name="x<?php echo $pratiche_grid->RowIndex ?>_created_at" id="x<?php echo $pratiche_grid->RowIndex ?>_created_at" value="<?php echo ew_HtmlEncode($pratiche->created_at->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="pratiche" data-field="x_created_at" name="o<?php echo $pratiche_grid->RowIndex ?>_created_at" id="o<?php echo $pratiche_grid->RowIndex ?>_created_at" value="<?php echo ew_HtmlEncode($pratiche->created_at->OldValue) ?>">
</td>
	<?php } ?>
	<?php if ($pratiche->relazione_completa->Visible) { // relazione_completa ?>
		<td data-name="relazione_completa">
<?php if ($pratiche->CurrentAction <> "F") { ?>
<span id="el$rowindex$_pratiche_relazione_completa" class="form-group pratiche_relazione_completa">
<div id="tp_x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" class="ewTemplate"><input type="radio" data-table="pratiche" data-field="x_relazione_completa" data-value-separator="<?php echo $pratiche->relazione_completa->DisplayValueSeparatorAttribute() ?>" name="x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" id="x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" value="{value}"<?php echo $pratiche->relazione_completa->EditAttributes() ?>></div>
<div id="dsl_x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" data-repeatcolumn="5" class="ewItemList" style="display: none;"><div>
<?php echo $pratiche->relazione_completa->RadioButtonListHtml(FALSE, "x{$pratiche_grid->RowIndex}_relazione_completa") ?>
</div></div>
</span>
<?php } else { ?>
<span id="el$rowindex$_pratiche_relazione_completa" class="form-group pratiche_relazione_completa">
<span<?php echo $pratiche->relazione_completa->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $pratiche->relazione_completa->ViewValue ?></p></span>
</span>
<input type="hidden" data-table="pratiche" data-field="x_relazione_completa" name="x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" id="x<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" value="<?php echo ew_HtmlEncode($pratiche->relazione_completa->FormValue) ?>">
<?php } ?>
<input type="hidden" data-table="pratiche" data-field="x_relazione_completa" name="o<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" id="o<?php echo $pratiche_grid->RowIndex ?>_relazione_completa" value="<?php echo ew_HtmlEncode($pratiche->relazione_completa->OldValue) ?>">
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$pratiche_grid->ListOptions->Render("body", "right", $pratiche_grid->RowCnt);
?>
<script type="text/javascript">
fpratichegrid.UpdateOpts(<?php echo $pratiche_grid->RowIndex ?>);
</script>
	</tr>
<?php
}
?>
</tbody>
</table>
<?php if ($pratiche->CurrentMode == "add" || $pratiche->CurrentMode == "copy") { ?>
<input type="hidden" name="a_list" id="a_list" value="gridinsert">
<input type="hidden" name="<?php echo $pratiche_grid->FormKeyCountName ?>" id="<?php echo $pratiche_grid->FormKeyCountName ?>" value="<?php echo $pratiche_grid->KeyCount ?>">
<?php echo $pratiche_grid->MultiSelectKey ?>
<?php } ?>
<?php if ($pratiche->CurrentMode == "edit") { ?>
<input type="hidden" name="a_list" id="a_list" value="gridupdate">
<input type="hidden" name="<?php echo $pratiche_grid->FormKeyCountName ?>" id="<?php echo $pratiche_grid->FormKeyCountName ?>" value="<?php echo $pratiche_grid->KeyCount ?>">
<?php echo $pratiche_grid->MultiSelectKey ?>
<?php } ?>
<?php if ($pratiche->CurrentMode == "") { ?>
<input type="hidden" name="a_list" id="a_list" value="">
<?php } ?>
<input type="hidden" name="detailpage" value="fpratichegrid">
</div>
<?php

// Close recordset
if ($pratiche_grid->Recordset)
	$pratiche_grid->Recordset->Close();
?>
<?php if ($pratiche_grid->ShowOtherOptions) { ?>
<div class="panel-footer ewGridLowerPanel">
<?php
	foreach ($pratiche_grid->OtherOptions as &$option)
		$option->Render("body", "bottom");
?>
</div>
<div class="clearfix"></div>
<?php } ?>
</div>
</div>
<?php } ?>
<?php if ($pratiche_grid->TotalRecs == 0 && $pratiche->CurrentAction == "") { // Show other options ?>
<div class="ewListOtherOptions">
<?php
	foreach ($pratiche_grid->OtherOptions as &$option) {
		$option->ButtonClass = "";
		$option->Render("body", "");
	}
?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php if ($pratiche->Export == "") { ?>
<script type="text/javascript">
fpratichegrid.Init();
</script>
<?php } ?>
<?php
$pratiche_grid->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<?php
$pratiche_grid->Page_Terminate();
?>
