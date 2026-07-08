<?php
if (session_id() == "") session_start(); // Init session data
ob_start(); // Turn on output buffering
?>
<?php include_once "ewcfg13.php" ?>
<?php include_once ((EW_USE_ADODB) ? "adodb5/adodb.inc.php" : "ewmysql13.php") ?>
<?php include_once "phpfn13.php" ?>
<?php include_once "proprietariinfo.php" ?>
<?php include_once "usersinfo.php" ?>
<?php include_once "userfn13.php" ?>
<?php

//
// Page class
//

$proprietari_delete = NULL; // Initialize page object first

class cproprietari_delete extends cproprietari {

	// Page ID
	var $PageID = 'delete';

	// Project ID
	var $ProjectID = "{F9143693-A079-4864-B202-E72B9CAF2AFA}";

	// Table name
	var $TableName = 'proprietari';

	// Page object name
	var $PageObjName = 'proprietari_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		if ($this->UseTokenInUrl) $PageUrl .= "t=" . $this->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_MESSAGE], $v);
	}

	function getFailureMessage() {
		return @$_SESSION[EW_SESSION_FAILURE_MESSAGE];
	}

	function setFailureMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_FAILURE_MESSAGE], $v);
	}

	function getSuccessMessage() {
		return @$_SESSION[EW_SESSION_SUCCESS_MESSAGE];
	}

	function setSuccessMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_SUCCESS_MESSAGE], $v);
	}

	function getWarningMessage() {
		return @$_SESSION[EW_SESSION_WARNING_MESSAGE];
	}

	function setWarningMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_WARNING_MESSAGE], $v);
	}

	// Methods to clear message
	function ClearMessage() {
		$_SESSION[EW_SESSION_MESSAGE] = "";
	}

	function ClearFailureMessage() {
		$_SESSION[EW_SESSION_FAILURE_MESSAGE] = "";
	}

	function ClearSuccessMessage() {
		$_SESSION[EW_SESSION_SUCCESS_MESSAGE] = "";
	}

	function ClearWarningMessage() {
		$_SESSION[EW_SESSION_WARNING_MESSAGE] = "";
	}

	function ClearMessages() {
		$_SESSION[EW_SESSION_MESSAGE] = "";
		$_SESSION[EW_SESSION_FAILURE_MESSAGE] = "";
		$_SESSION[EW_SESSION_SUCCESS_MESSAGE] = "";
		$_SESSION[EW_SESSION_WARNING_MESSAGE] = "";
	}

	// Show message
	function ShowMessage() {
		$hidden = FALSE;
		$html = "";

		// Message
		$sMessage = $this->getMessage();
		if (method_exists($this, "Message_Showing"))
			$this->Message_Showing($sMessage, "");
		if ($sMessage <> "") { // Message in Session, display
			if (!$hidden)
				$sMessage = "<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>" . $sMessage;
			$html .= "<div class=\"alert alert-info ewInfo\">" . $sMessage . "</div>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}

		// Warning message
		$sWarningMessage = $this->getWarningMessage();
		if (method_exists($this, "Message_Showing"))
			$this->Message_Showing($sWarningMessage, "warning");
		if ($sWarningMessage <> "") { // Message in Session, display
			if (!$hidden)
				$sWarningMessage = "<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>" . $sWarningMessage;
			$html .= "<div class=\"alert alert-warning ewWarning\">" . $sWarningMessage . "</div>";
			$_SESSION[EW_SESSION_WARNING_MESSAGE] = ""; // Clear message in Session
		}

		// Success message
		$sSuccessMessage = $this->getSuccessMessage();
		if (method_exists($this, "Message_Showing"))
			$this->Message_Showing($sSuccessMessage, "success");
		if ($sSuccessMessage <> "") { // Message in Session, display
			if (!$hidden)
				$sSuccessMessage = "<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>" . $sSuccessMessage;
			$html .= "<div class=\"alert alert-success ewSuccess\">" . $sSuccessMessage . "</div>";
			$_SESSION[EW_SESSION_SUCCESS_MESSAGE] = ""; // Clear message in Session
		}

		// Failure message
		$sErrorMessage = $this->getFailureMessage();
		if (method_exists($this, "Message_Showing"))
			$this->Message_Showing($sErrorMessage, "failure");
		if ($sErrorMessage <> "") { // Message in Session, display
			if (!$hidden)
				$sErrorMessage = "<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>" . $sErrorMessage;
			$html .= "<div class=\"alert alert-danger ewError\">" . $sErrorMessage . "</div>";
			$_SESSION[EW_SESSION_FAILURE_MESSAGE] = ""; // Clear message in Session
		}
		echo "<div class=\"ewMessageDialog\"" . (($hidden) ? " style=\"display: none;\"" : "") . ">" . $html . "</div>";
	}
	var $PageHeader;
	var $PageFooter;

	// Show Page Header
	function ShowPageHeader() {
		$sHeader = $this->PageHeader;
		$this->Page_DataRendering($sHeader);
		if ($sHeader <> "") { // Header exists, display
			echo "<p>" . $sHeader . "</p>";
		}
	}

	// Show Page Footer
	function ShowPageFooter() {
		$sFooter = $this->PageFooter;
		$this->Page_DataRendered($sFooter);
		if ($sFooter <> "") { // Footer exists, display
			echo "<p>" . $sFooter . "</p>";
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm;
		if ($this->UseTokenInUrl) {
			if ($objForm)
				return ($this->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($this->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}
	var $Token = "";
	var $TokenTimeout = 0;
	var $CheckToken = EW_CHECK_TOKEN;
	var $CheckTokenFn = "ew_CheckToken";
	var $CreateTokenFn = "ew_CreateToken";

	// Valid Post
	function ValidPost() {
		if (!$this->CheckToken || !ew_IsHttpPost())
			return TRUE;
		if (!isset($_POST[EW_TOKEN_NAME]))
			return FALSE;
		$fn = $this->CheckTokenFn;
		if (is_callable($fn))
			return $fn($_POST[EW_TOKEN_NAME], $this->TokenTimeout);
		return FALSE;
	}

	// Create Token
	function CreateToken() {
		global $gsToken;
		if ($this->CheckToken) {
			$fn = $this->CreateTokenFn;
			if ($this->Token == "" && is_callable($fn)) // Create token
				$this->Token = $fn();
			$gsToken = $this->Token; // Save to global variable
		}
	}

	//
	// Page class constructor
	//
	function __construct() {
		global $conn, $Language;
		global $UserTable, $UserTableConn;
		$GLOBALS["Page"] = &$this;
		$this->TokenTimeout = ew_SessionTimeoutTime();

		// Language object
		if (!isset($Language)) $Language = new cLanguage();

		// Parent constuctor
		parent::__construct();

		// Table object (proprietari)
		if (!isset($GLOBALS["proprietari"]) || get_class($GLOBALS["proprietari"]) == "cproprietari") {
			$GLOBALS["proprietari"] = &$this;
			$GLOBALS["Table"] = &$GLOBALS["proprietari"];
		}

		// Table object (users)
		if (!isset($GLOBALS['users'])) $GLOBALS['users'] = new cusers();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'proprietari', TRUE);

		// Start timer
		if (!isset($GLOBALS["gTimer"])) $GLOBALS["gTimer"] = new cTimer();

		// Open connection
		if (!isset($conn)) $conn = ew_Connect($this->DBID);

		// User table object (users)
		if (!isset($UserTable)) {
			$UserTable = new cusers();
			$UserTableConn = Conn($UserTable->DBID);
		}
	}

	//
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsCustomExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;

		// Security
		$Security = new cAdvancedSecurity();
		if (!$Security->IsLoggedIn()) $Security->AutoLogin();
		if ($Security->IsLoggedIn()) $Security->TablePermission_Loading();
		$Security->LoadCurrentUserLevel($this->ProjectID . $this->TableName);
		if ($Security->IsLoggedIn()) $Security->TablePermission_Loaded();
		if (!$Security->CanDelete()) {
			$Security->SaveLastUrl();
			$this->setFailureMessage(ew_DeniedMsg()); // Set no permission
			if ($Security->CanList())
				$this->Page_Terminate(ew_GetUrl("proprietarilist.php"));
			else
				$this->Page_Terminate(ew_GetUrl("login.php"));
		}
		if ($Security->IsLoggedIn()) {
			$Security->UserID_Loading();
			$Security->LoadUserID();
			$Security->UserID_Loaded();
		}
		$this->CurrentAction = (@$_GET["a"] <> "") ? $_GET["a"] : @$_POST["a_list"]; // Set up current action
		$this->id->SetVisibility();
		$this->id->Visible = !$this->IsAdd() && !$this->IsCopy() && !$this->IsGridAdd();
		$this->nominativo->SetVisibility();
		$this->tipo->SetVisibility();
		$this->azienda->SetVisibility();
		$this->cf_piva->SetVisibility();
		$this->indirizzo->SetVisibility();
		$this->comune->SetVisibility();
		$this->telefono->SetVisibility();
		$this->cellulare->SetVisibility();
		$this->_email->SetVisibility();
		$this->divisioni_id->SetVisibility();

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();

		// Check token
		if (!$this->ValidPost()) {
			echo $Language->Phrase("InvalidPostRequest");
			$this->Page_Terminate();
			exit();
		}

		// Create Token
		$this->CreateToken();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $gsExportFile, $gTmpImages;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		// Export
		global $EW_EXPORT, $proprietari;
		if ($this->CustomExport <> "" && $this->CustomExport == $this->Export && array_key_exists($this->CustomExport, $EW_EXPORT)) {
				$sContent = ob_get_contents();
			if ($gsExportFile == "") $gsExportFile = $this->TableVar;
			$class = $EW_EXPORT[$this->CustomExport];
			if (class_exists($class)) {
				$doc = new $class($proprietari);
				$doc->Text = $sContent;
				if ($this->Export == "email")
					echo $this->ExportEmail($doc->Text);
				else
					$doc->Export();
				ew_DeleteTmpImages(); // Delete temp images
				exit();
			}
		}
		$this->Page_Redirecting($url);

		 // Close connection
		ew_CloseConn();

		// Go to URL if specified
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}
	var $DbMasterFilter = "";
	var $DbDetailFilter = "";
	var $StartRec;
	var $TotalRecs = 0;
	var $RecCnt;
	var $RecKeys = array();
	var $Recordset;
	var $StartRowCnt = 1;
	var $RowCnt = 0;

	//
	// Page main
	//
	function Page_Main() {
		global $Language;

		// Set up Breadcrumb
		$this->SetupBreadcrumb();

		// Load key parameters
		$this->RecKeys = $this->GetRecordKeys(); // Load record keys
		$sFilter = $this->GetKeyFilter();
		if ($sFilter == "")
			$this->Page_Terminate("proprietarilist.php"); // Prevent SQL injection, return to list

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in proprietari class, proprietariinfo.php

		$this->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$this->CurrentAction = $_POST["a_delete"];
		} elseif (@$_GET["a_delete"] == "1") {
			$this->CurrentAction = "D"; // Delete record directly
		} else {
			$this->CurrentAction = "I"; // Display record
		}
		if ($this->CurrentAction == "D") {
			$this->SendEmail = TRUE; // Send email on delete success
			if ($this->DeleteRows()) { // Delete rows
				if ($this->getSuccessMessage() == "")
					$this->setSuccessMessage($Language->Phrase("DeleteSuccess")); // Set up success message
				$this->Page_Terminate($this->getReturnUrl()); // Return to caller
			} else { // Delete failed
				$this->CurrentAction = "I"; // Display record
			}
		}
		if ($this->CurrentAction == "I") { // Load records for display
			if ($this->Recordset = $this->LoadRecordset())
				$this->TotalRecs = $this->Recordset->RecordCount(); // Get record count
			if ($this->TotalRecs <= 0) { // No record found, exit
				if ($this->Recordset)
					$this->Recordset->Close();
				$this->Page_Terminate("proprietarilist.php"); // Return to list
			}
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {

		// Load List page SQL
		$sSql = $this->SelectSQL();
		$conn = &$this->Connection();

		// Load recordset
		$dbtype = ew_GetConnectionType($this->DBID);
		if ($this->UseSelectLimit) {
			$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
			if ($dbtype == "MSSQL") {
				$rs = $conn->SelectLimit($sSql, $rowcnt, $offset, array("_hasOrderBy" => trim($this->getOrderBy()) || trim($this->getSessionOrderBy())));
			} else {
				$rs = $conn->SelectLimit($sSql, $rowcnt, $offset);
			}
			$conn->raiseErrorFn = '';
		} else {
			$rs = ew_LoadRecordset($sSql, $conn);
		}

		// Call Recordset Selected event
		$this->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $Security, $Language;
		$sFilter = $this->KeyFilter();

		// Call Row Selecting event
		$this->Row_Selecting($sFilter);

		// Load SQL based on filter
		$this->CurrentFilter = $sFilter;
		$sSql = $this->SQL();
		$conn = &$this->Connection();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql, $conn);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		if (!$rs || $rs->EOF) return;

		// Call Row Selected event
		$row = &$rs->fields;
		$this->Row_Selected($row);
		$this->id->setDbValue($rs->fields('id'));
		$this->nominativo->setDbValue($rs->fields('nominativo'));
		$this->tipo->setDbValue($rs->fields('tipo'));
		$this->azienda->setDbValue($rs->fields('azienda'));
		$this->cf_piva->setDbValue($rs->fields('cf_piva'));
		$this->indirizzo->setDbValue($rs->fields('indirizzo'));
		$this->comune->setDbValue($rs->fields('comune'));
		$this->telefono->setDbValue($rs->fields('telefono'));
		$this->cellulare->setDbValue($rs->fields('cellulare'));
		$this->_email->setDbValue($rs->fields('email'));
		$this->divisioni_id->setDbValue($rs->fields('divisioni_id'));
	}

	// Load DbValue from recordset
	function LoadDbValues(&$rs) {
		if (!$rs || !is_array($rs) && $rs->EOF) return;
		$row = is_array($rs) ? $rs : $rs->fields;
		$this->id->DbValue = $row['id'];
		$this->nominativo->DbValue = $row['nominativo'];
		$this->tipo->DbValue = $row['tipo'];
		$this->azienda->DbValue = $row['azienda'];
		$this->cf_piva->DbValue = $row['cf_piva'];
		$this->indirizzo->DbValue = $row['indirizzo'];
		$this->comune->DbValue = $row['comune'];
		$this->telefono->DbValue = $row['telefono'];
		$this->cellulare->DbValue = $row['cellulare'];
		$this->_email->DbValue = $row['email'];
		$this->divisioni_id->DbValue = $row['divisioni_id'];
	}

	// Render row values based on field settings
	function RenderRow() {
		global $Security, $Language, $gsLanguage;

		// Initialize URLs
		// Call Row_Rendering event

		$this->Row_Rendering();

		// Common render codes for all row types
		// id
		// nominativo
		// tipo
		// azienda
		// cf_piva
		// indirizzo
		// comune
		// telefono
		// cellulare
		// email
		// divisioni_id

		if ($this->RowType == EW_ROWTYPE_VIEW) { // View row

		// id
		$this->id->ViewValue = $this->id->CurrentValue;
		$this->id->ViewCustomAttributes = "";

		// nominativo
		$this->nominativo->ViewValue = $this->nominativo->CurrentValue;
		$this->nominativo->ViewCustomAttributes = "";

		// tipo
		$this->tipo->ViewValue = $this->tipo->CurrentValue;
		$this->tipo->ViewCustomAttributes = "";

		// azienda
		$this->azienda->ViewValue = $this->azienda->CurrentValue;
		$this->azienda->ViewCustomAttributes = "";

		// cf_piva
		$this->cf_piva->ViewValue = $this->cf_piva->CurrentValue;
		$this->cf_piva->ViewCustomAttributes = "";

		// indirizzo
		$this->indirizzo->ViewValue = $this->indirizzo->CurrentValue;
		$this->indirizzo->ViewCustomAttributes = "";

		// comune
		$this->comune->ViewValue = $this->comune->CurrentValue;
		$this->comune->ViewCustomAttributes = "";

		// telefono
		$this->telefono->ViewValue = $this->telefono->CurrentValue;
		$this->telefono->ViewCustomAttributes = "";

		// cellulare
		$this->cellulare->ViewValue = $this->cellulare->CurrentValue;
		$this->cellulare->ViewCustomAttributes = "";

		// email
		$this->_email->ViewValue = $this->_email->CurrentValue;
		$this->_email->ViewCustomAttributes = "";

		// divisioni_id
		if (strval($this->divisioni_id->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->divisioni_id->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `denominazione` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `divisioni`";
		$sWhereWrk = "";
		$this->divisioni_id->LookupFilters = array();
		$lookuptblfilter = (($divisioni_id = ew_ExecuteScalar("SELECT divisioni_id FROM users WHERE id = '".CurrentUserId()."'"))!= ""?"id = '".$divisioni_id."'":"");
		ew_AddFilter($sWhereWrk, $lookuptblfilter);
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->divisioni_id, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->divisioni_id->ViewValue = $this->divisioni_id->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->divisioni_id->ViewValue = $this->divisioni_id->CurrentValue;
			}
		} else {
			$this->divisioni_id->ViewValue = NULL;
		}
		$this->divisioni_id->ViewCustomAttributes = "";

			// id
			$this->id->LinkCustomAttributes = "";
			$this->id->HrefValue = "";
			$this->id->TooltipValue = "";

			// nominativo
			$this->nominativo->LinkCustomAttributes = "";
			$this->nominativo->HrefValue = "";
			$this->nominativo->TooltipValue = "";

			// tipo
			$this->tipo->LinkCustomAttributes = "";
			$this->tipo->HrefValue = "";
			$this->tipo->TooltipValue = "";

			// azienda
			$this->azienda->LinkCustomAttributes = "";
			$this->azienda->HrefValue = "";
			$this->azienda->TooltipValue = "";

			// cf_piva
			$this->cf_piva->LinkCustomAttributes = "";
			$this->cf_piva->HrefValue = "";
			$this->cf_piva->TooltipValue = "";

			// indirizzo
			$this->indirizzo->LinkCustomAttributes = "";
			$this->indirizzo->HrefValue = "";
			$this->indirizzo->TooltipValue = "";

			// comune
			$this->comune->LinkCustomAttributes = "";
			$this->comune->HrefValue = "";
			$this->comune->TooltipValue = "";

			// telefono
			$this->telefono->LinkCustomAttributes = "";
			$this->telefono->HrefValue = "";
			$this->telefono->TooltipValue = "";

			// cellulare
			$this->cellulare->LinkCustomAttributes = "";
			$this->cellulare->HrefValue = "";
			$this->cellulare->TooltipValue = "";

			// email
			$this->_email->LinkCustomAttributes = "";
			$this->_email->HrefValue = "";
			$this->_email->TooltipValue = "";

			// divisioni_id
			$this->divisioni_id->LinkCustomAttributes = "";
			$this->divisioni_id->HrefValue = "";
			$this->divisioni_id->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($this->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$this->Row_Rendered();
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $Language, $Security;
		if (!$Security->CanDelete()) {
			$this->setFailureMessage($Language->Phrase("NoDeletePermission")); // No delete permission
			return FALSE;
		}
		$DeleteRows = TRUE;
		$sSql = $this->SQL();
		$conn = &$this->Connection();
		$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE) {
			return FALSE;
		} elseif ($rs->EOF) {
			$this->setFailureMessage($Language->Phrase("NoRecord")); // No record found
			$rs->Close();
			return FALSE;

		//} else {
		//	$this->LoadRowValues($rs); // Load row values

		}
		$rows = ($rs) ? $rs->GetRows() : array();
		$conn->BeginTrans();

		// Clone old rows
		$rsold = $rows;
		if ($rs)
			$rs->Close();

		// Call row deleting event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$DeleteRows = $this->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= $GLOBALS["EW_COMPOSITE_KEY_SEPARATOR"];
				$sThisKey .= $row['id'];
				$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
				$DeleteRows = $this->Delete($row); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($this->getSuccessMessage() <> "" || $this->getFailureMessage() <> "") {

				// Use the message, do nothing
			} elseif ($this->CancelMessage <> "") {
				$this->setFailureMessage($this->CancelMessage);
				$this->CancelMessage = "";
			} else {
				$this->setFailureMessage($Language->Phrase("DeleteCancelled"));
			}
		}
		if ($DeleteRows) {
			$conn->CommitTrans(); // Commit the changes
		} else {
			$conn->RollbackTrans(); // Rollback changes
		}

		// Call Row Deleted event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$this->Row_Deleted($row);
			}
		}
		return $DeleteRows;
	}

	// Set up Breadcrumb
	function SetupBreadcrumb() {
		global $Breadcrumb, $Language;
		$Breadcrumb = new cBreadcrumb();
		$url = substr(ew_CurrentUrl(), strrpos(ew_CurrentUrl(), "/")+1);
		$Breadcrumb->Add("list", $this->TableVar, $this->AddMasterUrl("proprietarilist.php"), "", $this->TableVar, TRUE);
		$PageId = "delete";
		$Breadcrumb->Add("delete", $PageId, $url);
	}

	// Setup lookup filters of a field
	function SetupLookupFilters($fld, $pageId = null) {
		$pageId = $pageId ?: $this->PageID;
		switch ($fld->FldVar) {
		}
	}

	// Setup AutoSuggest filters of a field
	function SetupAutoSuggestFilters($fld, $pageId = null) {
		$pageId = $pageId ?: $this->PageID;
		switch ($fld->FldVar) {
		}
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	// $type = ''|'success'|'failure'|'warning'
	function Message_Showing(&$msg, $type) {
		if ($type == 'success') {

			//$msg = "your success message";
		} elseif ($type == 'failure') {

			//$msg = "your failure message";
		} elseif ($type == 'warning') {

			//$msg = "your warning message";
		} else {

			//$msg = "your message";
		}
	}

	// Page Render event
	function Page_Render() {

		//echo "Page Render";
	}

	// Page Data Rendering event
	function Page_DataRendering(&$header) {

		// Example:
		//$header = "your header";

	}

	// Page Data Rendered event
	function Page_DataRendered(&$footer) {

		// Example:
		//$footer = "your footer";

	}
}
?>
<?php ew_Header(FALSE) ?>
<?php

// Create page object
if (!isset($proprietari_delete)) $proprietari_delete = new cproprietari_delete();

// Page init
$proprietari_delete->Page_Init();

// Page main
$proprietari_delete->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$proprietari_delete->Page_Render();
?>
<?php include_once "header.php" ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "delete";
var CurrentForm = fproprietaridelete = new ew_Form("fproprietaridelete", "delete");

// Form_CustomValidate event
fproprietaridelete.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fproprietaridelete.ValidateRequired = true;
<?php } else { ?>
fproprietaridelete.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
fproprietaridelete.Lists["x_divisioni_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_denominazione","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"divisioni"};

// Form object for search
</script>
<script type="text/javascript">

// Write your client script here, no need to add script tags.
</script>
<div class="ewToolbar">
<?php $Breadcrumb->Render(); ?>
<?php echo $Language->SelectionForm(); ?>
<div class="clearfix"></div>
</div>
<?php $proprietari_delete->ShowPageHeader(); ?>
<?php
$proprietari_delete->ShowMessage();
?>
<form name="fproprietaridelete" id="fproprietaridelete" class="form-inline ewForm ewDeleteForm" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($proprietari_delete->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $proprietari_delete->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="proprietari">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($proprietari_delete->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode($EW_COMPOSITE_KEY_SEPARATOR, $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?php echo ew_HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="ewGrid">
<div class="<?php if (ew_IsResponsiveLayout()) { echo "table-responsive "; } ?>ewGridMiddlePanel">
<table class="table ewTable">
<?php echo $proprietari->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
<?php if ($proprietari->id->Visible) { // id ?>
		<th><span id="elh_proprietari_id" class="proprietari_id"><?php echo $proprietari->id->FldCaption() ?></span></th>
<?php } ?>
<?php if ($proprietari->nominativo->Visible) { // nominativo ?>
		<th><span id="elh_proprietari_nominativo" class="proprietari_nominativo"><?php echo $proprietari->nominativo->FldCaption() ?></span></th>
<?php } ?>
<?php if ($proprietari->tipo->Visible) { // tipo ?>
		<th><span id="elh_proprietari_tipo" class="proprietari_tipo"><?php echo $proprietari->tipo->FldCaption() ?></span></th>
<?php } ?>
<?php if ($proprietari->azienda->Visible) { // azienda ?>
		<th><span id="elh_proprietari_azienda" class="proprietari_azienda"><?php echo $proprietari->azienda->FldCaption() ?></span></th>
<?php } ?>
<?php if ($proprietari->cf_piva->Visible) { // cf_piva ?>
		<th><span id="elh_proprietari_cf_piva" class="proprietari_cf_piva"><?php echo $proprietari->cf_piva->FldCaption() ?></span></th>
<?php } ?>
<?php if ($proprietari->indirizzo->Visible) { // indirizzo ?>
		<th><span id="elh_proprietari_indirizzo" class="proprietari_indirizzo"><?php echo $proprietari->indirizzo->FldCaption() ?></span></th>
<?php } ?>
<?php if ($proprietari->comune->Visible) { // comune ?>
		<th><span id="elh_proprietari_comune" class="proprietari_comune"><?php echo $proprietari->comune->FldCaption() ?></span></th>
<?php } ?>
<?php if ($proprietari->telefono->Visible) { // telefono ?>
		<th><span id="elh_proprietari_telefono" class="proprietari_telefono"><?php echo $proprietari->telefono->FldCaption() ?></span></th>
<?php } ?>
<?php if ($proprietari->cellulare->Visible) { // cellulare ?>
		<th><span id="elh_proprietari_cellulare" class="proprietari_cellulare"><?php echo $proprietari->cellulare->FldCaption() ?></span></th>
<?php } ?>
<?php if ($proprietari->_email->Visible) { // email ?>
		<th><span id="elh_proprietari__email" class="proprietari__email"><?php echo $proprietari->_email->FldCaption() ?></span></th>
<?php } ?>
<?php if ($proprietari->divisioni_id->Visible) { // divisioni_id ?>
		<th><span id="elh_proprietari_divisioni_id" class="proprietari_divisioni_id"><?php echo $proprietari->divisioni_id->FldCaption() ?></span></th>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
$proprietari_delete->RecCnt = 0;
$i = 0;
while (!$proprietari_delete->Recordset->EOF) {
	$proprietari_delete->RecCnt++;
	$proprietari_delete->RowCnt++;

	// Set row properties
	$proprietari->ResetAttrs();
	$proprietari->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$proprietari_delete->LoadRowValues($proprietari_delete->Recordset);

	// Render row
	$proprietari_delete->RenderRow();
?>
	<tr<?php echo $proprietari->RowAttributes() ?>>
<?php if ($proprietari->id->Visible) { // id ?>
		<td<?php echo $proprietari->id->CellAttributes() ?>>
<span id="el<?php echo $proprietari_delete->RowCnt ?>_proprietari_id" class="proprietari_id">
<span<?php echo $proprietari->id->ViewAttributes() ?>>
<?php echo $proprietari->id->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($proprietari->nominativo->Visible) { // nominativo ?>
		<td<?php echo $proprietari->nominativo->CellAttributes() ?>>
<span id="el<?php echo $proprietari_delete->RowCnt ?>_proprietari_nominativo" class="proprietari_nominativo">
<span<?php echo $proprietari->nominativo->ViewAttributes() ?>>
<?php echo $proprietari->nominativo->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($proprietari->tipo->Visible) { // tipo ?>
		<td<?php echo $proprietari->tipo->CellAttributes() ?>>
<span id="el<?php echo $proprietari_delete->RowCnt ?>_proprietari_tipo" class="proprietari_tipo">
<span<?php echo $proprietari->tipo->ViewAttributes() ?>>
<?php echo $proprietari->tipo->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($proprietari->azienda->Visible) { // azienda ?>
		<td<?php echo $proprietari->azienda->CellAttributes() ?>>
<span id="el<?php echo $proprietari_delete->RowCnt ?>_proprietari_azienda" class="proprietari_azienda">
<span<?php echo $proprietari->azienda->ViewAttributes() ?>>
<?php echo $proprietari->azienda->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($proprietari->cf_piva->Visible) { // cf_piva ?>
		<td<?php echo $proprietari->cf_piva->CellAttributes() ?>>
<span id="el<?php echo $proprietari_delete->RowCnt ?>_proprietari_cf_piva" class="proprietari_cf_piva">
<span<?php echo $proprietari->cf_piva->ViewAttributes() ?>>
<?php echo $proprietari->cf_piva->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($proprietari->indirizzo->Visible) { // indirizzo ?>
		<td<?php echo $proprietari->indirizzo->CellAttributes() ?>>
<span id="el<?php echo $proprietari_delete->RowCnt ?>_proprietari_indirizzo" class="proprietari_indirizzo">
<span<?php echo $proprietari->indirizzo->ViewAttributes() ?>>
<?php echo $proprietari->indirizzo->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($proprietari->comune->Visible) { // comune ?>
		<td<?php echo $proprietari->comune->CellAttributes() ?>>
<span id="el<?php echo $proprietari_delete->RowCnt ?>_proprietari_comune" class="proprietari_comune">
<span<?php echo $proprietari->comune->ViewAttributes() ?>>
<?php echo $proprietari->comune->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($proprietari->telefono->Visible) { // telefono ?>
		<td<?php echo $proprietari->telefono->CellAttributes() ?>>
<span id="el<?php echo $proprietari_delete->RowCnt ?>_proprietari_telefono" class="proprietari_telefono">
<span<?php echo $proprietari->telefono->ViewAttributes() ?>>
<?php echo $proprietari->telefono->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($proprietari->cellulare->Visible) { // cellulare ?>
		<td<?php echo $proprietari->cellulare->CellAttributes() ?>>
<span id="el<?php echo $proprietari_delete->RowCnt ?>_proprietari_cellulare" class="proprietari_cellulare">
<span<?php echo $proprietari->cellulare->ViewAttributes() ?>>
<?php echo $proprietari->cellulare->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($proprietari->_email->Visible) { // email ?>
		<td<?php echo $proprietari->_email->CellAttributes() ?>>
<span id="el<?php echo $proprietari_delete->RowCnt ?>_proprietari__email" class="proprietari__email">
<span<?php echo $proprietari->_email->ViewAttributes() ?>>
<?php echo $proprietari->_email->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($proprietari->divisioni_id->Visible) { // divisioni_id ?>
		<td<?php echo $proprietari->divisioni_id->CellAttributes() ?>>
<span id="el<?php echo $proprietari_delete->RowCnt ?>_proprietari_divisioni_id" class="proprietari_divisioni_id">
<span<?php echo $proprietari->divisioni_id->ViewAttributes() ?>>
<?php echo $proprietari->divisioni_id->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
	</tr>
<?php
	$proprietari_delete->Recordset->MoveNext();
}
$proprietari_delete->Recordset->Close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ewButton" name="btnAction" id="btnAction" type="submit"><?php echo $Language->Phrase("DeleteBtn") ?></button>
<button class="btn btn-default ewButton" name="btnCancel" id="btnCancel" type="button" data-href="<?php echo $proprietari_delete->getReturnUrl() ?>"><?php echo $Language->Phrase("CancelBtn") ?></button>
</div>
</form>
<script type="text/javascript">
fproprietaridelete.Init();
</script>
<?php
$proprietari_delete->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php include_once "footer.php" ?>
<?php
$proprietari_delete->Page_Terminate();
?>
