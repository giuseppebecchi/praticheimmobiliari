<?php
if (session_id() == "") session_start(); // Init session data
ob_start(); // Turn on output buffering
?>
<?php include_once "ewcfg13.php" ?>
<?php include_once ((EW_USE_ADODB) ? "adodb5/adodb.inc.php" : "ewmysql13.php") ?>
<?php include_once "phpfn13.php" ?>
<?php include_once "rilievi_sintesi_praticheinfo.php" ?>
<?php include_once "praticheinfo.php" ?>
<?php include_once "usersinfo.php" ?>
<?php include_once "userfn13.php" ?>
<?php

//
// Page class
//

$rilievi_sintesi_pratiche_edit = NULL; // Initialize page object first

class crilievi_sintesi_pratiche_edit extends crilievi_sintesi_pratiche {

	// Page ID
	var $PageID = 'edit';

	// Project ID
	var $ProjectID = "{F9143693-A079-4864-B202-E72B9CAF2AFA}";

	// Table name
	var $TableName = 'rilievi_sintesi_pratiche';

	// Page object name
	var $PageObjName = 'rilievi_sintesi_pratiche_edit';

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

		// Table object (rilievi_sintesi_pratiche)
		if (!isset($GLOBALS["rilievi_sintesi_pratiche"]) || get_class($GLOBALS["rilievi_sintesi_pratiche"]) == "crilievi_sintesi_pratiche") {
			$GLOBALS["rilievi_sintesi_pratiche"] = &$this;
			$GLOBALS["Table"] = &$GLOBALS["rilievi_sintesi_pratiche"];
		}

		// Table object (pratiche)
		if (!isset($GLOBALS['pratiche'])) $GLOBALS['pratiche'] = new cpratiche();

		// Table object (users)
		if (!isset($GLOBALS['users'])) $GLOBALS['users'] = new cusers();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'rilievi_sintesi_pratiche', TRUE);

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
		if (!$Security->CanEdit()) {
			$Security->SaveLastUrl();
			$this->setFailureMessage(ew_DeniedMsg()); // Set no permission
			if ($Security->CanList())
				$this->Page_Terminate(ew_GetUrl("rilievi_sintesi_pratichelist.php"));
			else
				$this->Page_Terminate(ew_GetUrl("login.php"));
		}
		if ($Security->IsLoggedIn()) {
			$Security->UserID_Loading();
			$Security->LoadUserID();
			$Security->UserID_Loaded();
		}

		// Create form object
		$objForm = new cFormObj();
		$this->CurrentAction = (@$_GET["a"] <> "") ? $_GET["a"] : @$_POST["a_list"]; // Set up current action
		$this->id->SetVisibility();
		$this->id->Visible = !$this->IsAdd() && !$this->IsCopy() && !$this->IsGridAdd();
		$this->created_at->SetVisibility();
		$this->updated_at->SetVisibility();
		$this->pratiche_id->SetVisibility();
		$this->descrizione->SetVisibility();
		$this->valore->SetVisibility();
		$this->deleted_at->SetVisibility();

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

		// Process auto fill
		if (@$_POST["ajax"] == "autofill") {
			$results = $this->GetAutoFill(@$_POST["name"], @$_POST["q"]);
			if ($results) {

				// Clean output buffer
				if (!EW_DEBUG_ENABLED && ob_get_length())
					ob_end_clean();
				echo $results;
				$this->Page_Terminate();
				exit();
			}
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
		global $EW_EXPORT, $rilievi_sintesi_pratiche;
		if ($this->CustomExport <> "" && $this->CustomExport == $this->Export && array_key_exists($this->CustomExport, $EW_EXPORT)) {
				$sContent = ob_get_contents();
			if ($gsExportFile == "") $gsExportFile = $this->TableVar;
			$class = $EW_EXPORT[$this->CustomExport];
			if (class_exists($class)) {
				$doc = new $class($rilievi_sintesi_pratiche);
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

			// Handle modal response
			if ($this->IsModal) {
				$row = array();
				$row["url"] = $url;
				echo ew_ArrayToJson(array($row));
			} else {
				header("Location: " . $url);
			}
		}
		exit();
	}
	var $FormClassName = "form-horizontal ewForm ewEditForm";
	var $IsModal = FALSE;
	var $DbMasterFilter;
	var $DbDetailFilter;

	// 
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError;
		global $gbSkipHeaderFooter;

		// Check modal
		$this->IsModal = (@$_GET["modal"] == "1" || @$_POST["modal"] == "1");
		if ($this->IsModal)
			$gbSkipHeaderFooter = TRUE;

		// Load key from QueryString
		if (@$_GET["id"] <> "") {
			$this->id->setQueryStringValue($_GET["id"]);
		}

		// Set up master detail parameters
		$this->SetUpMasterParms();

		// Set up Breadcrumb
		$this->SetupBreadcrumb();

		// Process form if post back
		if (@$_POST["a_edit"] <> "") {
			$this->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values
		} else {
			$this->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($this->id->CurrentValue == "") {
			$this->Page_Terminate("rilievi_sintesi_pratichelist.php"); // Invalid key, return to list
		}

		// Validate form if post back
		if (@$_POST["a_edit"] <> "") {
			if (!$this->ValidateForm()) {
				$this->CurrentAction = ""; // Form error, reset action
				$this->setFailureMessage($gsFormError);
				$this->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		}
		switch ($this->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					if ($this->getFailureMessage() == "") $this->setFailureMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("rilievi_sintesi_pratichelist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$sReturnUrl = $this->getReturnUrl();
				if (ew_GetPageName($sReturnUrl) == "rilievi_sintesi_pratichelist.php")
					$sReturnUrl = $this->AddMasterUrl($sReturnUrl); // List page, return to list page with correct master key if necessary
				$this->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					if ($this->getSuccessMessage() == "")
						$this->setSuccessMessage($Language->Phrase("UpdateSuccess")); // Update success
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} elseif ($this->getFailureMessage() == $Language->Phrase("NoRecord")) {
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$this->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$this->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->ResetAttrs();
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		if ($this->DisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->StartRec = $_GET[EW_TABLE_START_REC];
				$this->setStartRecordNumber($this->StartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$PageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($PageNo)) {
					$this->StartRec = ($PageNo-1)*$this->DisplayRecs+1;
					if ($this->StartRec <= 0) {
						$this->StartRec = 1;
					} elseif ($this->StartRec >= intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1) {
						$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1;
					}
					$this->setStartRecordNumber($this->StartRec);
				}
			}
		}
		$this->StartRec = $this->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->StartRec) || $this->StartRec == "") { // Avoid invalid start record counter
			$this->StartRec = 1; // Reset start record counter
			$this->setStartRecordNumber($this->StartRec);
		} elseif (intval($this->StartRec) > intval($this->TotalRecs)) { // Avoid starting record > total records
			$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to last page first record
			$this->setStartRecordNumber($this->StartRec);
		} elseif (($this->StartRec-1) % $this->DisplayRecs <> 0) {
			$this->StartRec = intval(($this->StartRec-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to page boundary
			$this->setStartRecordNumber($this->StartRec);
		}
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $Language;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm;
		if (!$this->id->FldIsDetailKey)
			$this->id->setFormValue($objForm->GetValue("x_id"));
		if (!$this->created_at->FldIsDetailKey) {
			$this->created_at->setFormValue($objForm->GetValue("x_created_at"));
			$this->created_at->CurrentValue = ew_UnFormatDateTime($this->created_at->CurrentValue, 0);
		}
		if (!$this->updated_at->FldIsDetailKey) {
			$this->updated_at->setFormValue($objForm->GetValue("x_updated_at"));
			$this->updated_at->CurrentValue = ew_UnFormatDateTime($this->updated_at->CurrentValue, 0);
		}
		if (!$this->pratiche_id->FldIsDetailKey) {
			$this->pratiche_id->setFormValue($objForm->GetValue("x_pratiche_id"));
		}
		if (!$this->descrizione->FldIsDetailKey) {
			$this->descrizione->setFormValue($objForm->GetValue("x_descrizione"));
		}
		if (!$this->valore->FldIsDetailKey) {
			$this->valore->setFormValue($objForm->GetValue("x_valore"));
		}
		if (!$this->deleted_at->FldIsDetailKey) {
			$this->deleted_at->setFormValue($objForm->GetValue("x_deleted_at"));
			$this->deleted_at->CurrentValue = ew_UnFormatDateTime($this->deleted_at->CurrentValue, 0);
		}
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm;
		$this->LoadRow();
		$this->id->CurrentValue = $this->id->FormValue;
		$this->created_at->CurrentValue = $this->created_at->FormValue;
		$this->created_at->CurrentValue = ew_UnFormatDateTime($this->created_at->CurrentValue, 0);
		$this->updated_at->CurrentValue = $this->updated_at->FormValue;
		$this->updated_at->CurrentValue = ew_UnFormatDateTime($this->updated_at->CurrentValue, 0);
		$this->pratiche_id->CurrentValue = $this->pratiche_id->FormValue;
		$this->descrizione->CurrentValue = $this->descrizione->FormValue;
		$this->valore->CurrentValue = $this->valore->FormValue;
		$this->deleted_at->CurrentValue = $this->deleted_at->FormValue;
		$this->deleted_at->CurrentValue = ew_UnFormatDateTime($this->deleted_at->CurrentValue, 0);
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
		$this->created_at->setDbValue($rs->fields('created_at'));
		$this->updated_at->setDbValue($rs->fields('updated_at'));
		$this->pratiche_id->setDbValue($rs->fields('pratiche_id'));
		$this->descrizione->setDbValue($rs->fields('descrizione'));
		$this->valore->setDbValue($rs->fields('valore'));
		$this->deleted_at->setDbValue($rs->fields('deleted_at'));
	}

	// Load DbValue from recordset
	function LoadDbValues(&$rs) {
		if (!$rs || !is_array($rs) && $rs->EOF) return;
		$row = is_array($rs) ? $rs : $rs->fields;
		$this->id->DbValue = $row['id'];
		$this->created_at->DbValue = $row['created_at'];
		$this->updated_at->DbValue = $row['updated_at'];
		$this->pratiche_id->DbValue = $row['pratiche_id'];
		$this->descrizione->DbValue = $row['descrizione'];
		$this->valore->DbValue = $row['valore'];
		$this->deleted_at->DbValue = $row['deleted_at'];
	}

	// Render row values based on field settings
	function RenderRow() {
		global $Security, $Language, $gsLanguage;

		// Initialize URLs
		// Convert decimal values if posted back

		if ($this->valore->FormValue == $this->valore->CurrentValue && is_numeric(ew_StrToFloat($this->valore->CurrentValue)))
			$this->valore->CurrentValue = ew_StrToFloat($this->valore->CurrentValue);

		// Call Row_Rendering event
		$this->Row_Rendering();

		// Common render codes for all row types
		// id
		// created_at
		// updated_at
		// pratiche_id
		// descrizione
		// valore
		// deleted_at

		if ($this->RowType == EW_ROWTYPE_VIEW) { // View row

		// id
		$this->id->ViewValue = $this->id->CurrentValue;
		$this->id->ViewCustomAttributes = "";

		// created_at
		$this->created_at->ViewValue = $this->created_at->CurrentValue;
		$this->created_at->ViewValue = ew_FormatDateTime($this->created_at->ViewValue, 0);
		$this->created_at->ViewCustomAttributes = "";

		// updated_at
		$this->updated_at->ViewValue = $this->updated_at->CurrentValue;
		$this->updated_at->ViewValue = ew_FormatDateTime($this->updated_at->ViewValue, 0);
		$this->updated_at->ViewCustomAttributes = "";

		// pratiche_id
		$this->pratiche_id->ViewValue = $this->pratiche_id->CurrentValue;
		$this->pratiche_id->ViewCustomAttributes = "";

		// descrizione
		$this->descrizione->ViewValue = $this->descrizione->CurrentValue;
		if (strval($this->descrizione->CurrentValue) <> "") {
			$sFilterWrk = "`titolo`" . ew_SearchString("=", $this->descrizione->CurrentValue, EW_DATATYPE_STRING, "");
		$sSqlWrk = "SELECT `titolo`, `titolo` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `tipologie_rilievi_sintesi`";
		$sWhereWrk = "";
		$this->descrizione->LookupFilters = array();
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->descrizione, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->descrizione->ViewValue = $this->descrizione->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->descrizione->ViewValue = $this->descrizione->CurrentValue;
			}
		} else {
			$this->descrizione->ViewValue = NULL;
		}
		$this->descrizione->ViewCustomAttributes = "";

		// valore
		$this->valore->ViewValue = $this->valore->CurrentValue;
		$this->valore->ViewCustomAttributes = "";

		// deleted_at
		$this->deleted_at->ViewValue = $this->deleted_at->CurrentValue;
		$this->deleted_at->ViewValue = ew_FormatDateTime($this->deleted_at->ViewValue, 0);
		$this->deleted_at->ViewCustomAttributes = "";

			// id
			$this->id->LinkCustomAttributes = "";
			$this->id->HrefValue = "";
			$this->id->TooltipValue = "";

			// created_at
			$this->created_at->LinkCustomAttributes = "";
			$this->created_at->HrefValue = "";
			$this->created_at->TooltipValue = "";

			// updated_at
			$this->updated_at->LinkCustomAttributes = "";
			$this->updated_at->HrefValue = "";
			$this->updated_at->TooltipValue = "";

			// pratiche_id
			$this->pratiche_id->LinkCustomAttributes = "";
			$this->pratiche_id->HrefValue = "";
			$this->pratiche_id->TooltipValue = "";

			// descrizione
			$this->descrizione->LinkCustomAttributes = "";
			$this->descrizione->HrefValue = "";
			$this->descrizione->TooltipValue = "";

			// valore
			$this->valore->LinkCustomAttributes = "";
			$this->valore->HrefValue = "";
			$this->valore->TooltipValue = "";

			// deleted_at
			$this->deleted_at->LinkCustomAttributes = "";
			$this->deleted_at->HrefValue = "";
			$this->deleted_at->TooltipValue = "";
		} elseif ($this->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// id
			$this->id->EditAttrs["class"] = "form-control";
			$this->id->EditCustomAttributes = "";
			$this->id->EditValue = $this->id->CurrentValue;
			$this->id->ViewCustomAttributes = "";

			// created_at
			$this->created_at->EditAttrs["class"] = "form-control";
			$this->created_at->EditCustomAttributes = "";
			$this->created_at->EditValue = ew_HtmlEncode(ew_FormatDateTime($this->created_at->CurrentValue, 8));
			$this->created_at->PlaceHolder = ew_RemoveHtml($this->created_at->FldCaption());

			// updated_at
			$this->updated_at->EditAttrs["class"] = "form-control";
			$this->updated_at->EditCustomAttributes = "";
			$this->updated_at->EditValue = ew_HtmlEncode(ew_FormatDateTime($this->updated_at->CurrentValue, 8));
			$this->updated_at->PlaceHolder = ew_RemoveHtml($this->updated_at->FldCaption());

			// pratiche_id
			$this->pratiche_id->EditAttrs["class"] = "form-control";
			$this->pratiche_id->EditCustomAttributes = "";
			if ($this->pratiche_id->getSessionValue() <> "") {
				$this->pratiche_id->CurrentValue = $this->pratiche_id->getSessionValue();
			$this->pratiche_id->ViewValue = $this->pratiche_id->CurrentValue;
			$this->pratiche_id->ViewCustomAttributes = "";
			} else {
			$this->pratiche_id->EditValue = ew_HtmlEncode($this->pratiche_id->CurrentValue);
			$this->pratiche_id->PlaceHolder = ew_RemoveHtml($this->pratiche_id->FldCaption());
			}

			// descrizione
			$this->descrizione->EditAttrs["class"] = "form-control";
			$this->descrizione->EditCustomAttributes = "";
			$this->descrizione->EditValue = ew_HtmlEncode($this->descrizione->CurrentValue);
			if (strval($this->descrizione->CurrentValue) <> "") {
				$sFilterWrk = "`titolo`" . ew_SearchString("=", $this->descrizione->CurrentValue, EW_DATATYPE_STRING, "");
			$sSqlWrk = "SELECT `titolo`, `titolo` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `tipologie_rilievi_sintesi`";
			$sWhereWrk = "";
			$this->descrizione->LookupFilters = array();
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->descrizione, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = Conn()->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$arwrk = array();
					$arwrk[1] = ew_HtmlEncode($rswrk->fields('DispFld'));
					$this->descrizione->EditValue = $this->descrizione->DisplayValue($arwrk);
					$rswrk->Close();
				} else {
					$this->descrizione->EditValue = ew_HtmlEncode($this->descrizione->CurrentValue);
				}
			} else {
				$this->descrizione->EditValue = NULL;
			}
			$this->descrizione->PlaceHolder = ew_RemoveHtml($this->descrizione->FldCaption());

			// valore
			$this->valore->EditAttrs["class"] = "form-control";
			$this->valore->EditCustomAttributes = "";
			$this->valore->EditValue = ew_HtmlEncode($this->valore->CurrentValue);
			$this->valore->PlaceHolder = ew_RemoveHtml($this->valore->FldCaption());
			if (strval($this->valore->EditValue) <> "" && is_numeric($this->valore->EditValue)) $this->valore->EditValue = ew_FormatNumber($this->valore->EditValue, -2, -1, -2, 0);

			// deleted_at
			$this->deleted_at->EditAttrs["class"] = "form-control";
			$this->deleted_at->EditCustomAttributes = "";
			$this->deleted_at->EditValue = ew_HtmlEncode(ew_FormatDateTime($this->deleted_at->CurrentValue, 8));
			$this->deleted_at->PlaceHolder = ew_RemoveHtml($this->deleted_at->FldCaption());

			// Edit refer script
			// id

			$this->id->LinkCustomAttributes = "";
			$this->id->HrefValue = "";

			// created_at
			$this->created_at->LinkCustomAttributes = "";
			$this->created_at->HrefValue = "";

			// updated_at
			$this->updated_at->LinkCustomAttributes = "";
			$this->updated_at->HrefValue = "";

			// pratiche_id
			$this->pratiche_id->LinkCustomAttributes = "";
			$this->pratiche_id->HrefValue = "";

			// descrizione
			$this->descrizione->LinkCustomAttributes = "";
			$this->descrizione->HrefValue = "";

			// valore
			$this->valore->LinkCustomAttributes = "";
			$this->valore->HrefValue = "";

			// deleted_at
			$this->deleted_at->LinkCustomAttributes = "";
			$this->deleted_at->HrefValue = "";
		}
		if ($this->RowType == EW_ROWTYPE_ADD ||
			$this->RowType == EW_ROWTYPE_EDIT ||
			$this->RowType == EW_ROWTYPE_SEARCH) { // Add / Edit / Search row
			$this->SetupFieldTitles();
		}

		// Call Row Rendered event
		if ($this->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$this->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!ew_CheckDateDef($this->created_at->FormValue)) {
			ew_AddMessage($gsFormError, $this->created_at->FldErrMsg());
		}
		if (!ew_CheckDateDef($this->updated_at->FormValue)) {
			ew_AddMessage($gsFormError, $this->updated_at->FldErrMsg());
		}
		if (!$this->pratiche_id->FldIsDetailKey && !is_null($this->pratiche_id->FormValue) && $this->pratiche_id->FormValue == "") {
			ew_AddMessage($gsFormError, str_replace("%s", $this->pratiche_id->FldCaption(), $this->pratiche_id->ReqErrMsg));
		}
		if (!ew_CheckInteger($this->pratiche_id->FormValue)) {
			ew_AddMessage($gsFormError, $this->pratiche_id->FldErrMsg());
		}
		if (!$this->descrizione->FldIsDetailKey && !is_null($this->descrizione->FormValue) && $this->descrizione->FormValue == "") {
			ew_AddMessage($gsFormError, str_replace("%s", $this->descrizione->FldCaption(), $this->descrizione->ReqErrMsg));
		}
		if (!$this->valore->FldIsDetailKey && !is_null($this->valore->FormValue) && $this->valore->FormValue == "") {
			ew_AddMessage($gsFormError, str_replace("%s", $this->valore->FldCaption(), $this->valore->ReqErrMsg));
		}
		if (!ew_CheckNumber($this->valore->FormValue)) {
			ew_AddMessage($gsFormError, $this->valore->FldErrMsg());
		}
		if (!ew_CheckDateDef($this->deleted_at->FormValue)) {
			ew_AddMessage($gsFormError, $this->deleted_at->FldErrMsg());
		}

		// Return validate result
		$ValidateForm = ($gsFormError == "");

		// Call Form_CustomValidate event
		$sFormCustomError = "";
		$ValidateForm = $ValidateForm && $this->Form_CustomValidate($sFormCustomError);
		if ($sFormCustomError <> "") {
			ew_AddMessage($gsFormError, $sFormCustomError);
		}
		return $ValidateForm;
	}

	// Update record based on key values
	function EditRow() {
		global $Security, $Language;
		$sFilter = $this->KeyFilter();
		$sFilter = $this->ApplyUserIDFilters($sFilter);
		$conn = &$this->Connection();
		$this->CurrentFilter = $sFilter;
		$sSql = $this->SQL();
		$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE)
			return FALSE;
		if ($rs->EOF) {
			$this->setFailureMessage($Language->Phrase("NoRecord")); // Set no record message
			$EditRow = FALSE; // Update Failed
		} else {

			// Save old values
			$rsold = &$rs->fields;
			$this->LoadDbValues($rsold);
			$rsnew = array();

			// created_at
			$this->created_at->SetDbValueDef($rsnew, ew_UnFormatDateTime($this->created_at->CurrentValue, 0), NULL, $this->created_at->ReadOnly);

			// updated_at
			$this->updated_at->SetDbValueDef($rsnew, ew_UnFormatDateTime($this->updated_at->CurrentValue, 0), NULL, $this->updated_at->ReadOnly);

			// pratiche_id
			$this->pratiche_id->SetDbValueDef($rsnew, $this->pratiche_id->CurrentValue, 0, $this->pratiche_id->ReadOnly);

			// descrizione
			$this->descrizione->SetDbValueDef($rsnew, $this->descrizione->CurrentValue, "", $this->descrizione->ReadOnly);

			// valore
			$this->valore->SetDbValueDef($rsnew, $this->valore->CurrentValue, 0, $this->valore->ReadOnly);

			// deleted_at
			$this->deleted_at->SetDbValueDef($rsnew, ew_UnFormatDateTime($this->deleted_at->CurrentValue, 0), NULL, $this->deleted_at->ReadOnly);

			// Check referential integrity for master table 'pratiche'
			$bValidMasterRecord = TRUE;
			$sMasterFilter = $this->SqlMasterFilter_pratiche();
			$KeyValue = isset($rsnew['pratiche_id']) ? $rsnew['pratiche_id'] : $rsold['pratiche_id'];
			if (strval($KeyValue) <> "") {
				$sMasterFilter = str_replace("@id@", ew_AdjustSql($KeyValue), $sMasterFilter);
			} else {
				$bValidMasterRecord = FALSE;
			}
			if ($bValidMasterRecord) {
				if (!isset($GLOBALS["pratiche"])) $GLOBALS["pratiche"] = new cpratiche();
				$rsmaster = $GLOBALS["pratiche"]->LoadRs($sMasterFilter);
				$bValidMasterRecord = ($rsmaster && !$rsmaster->EOF);
				$rsmaster->Close();
			}
			if (!$bValidMasterRecord) {
				$sRelatedRecordMsg = str_replace("%t", "pratiche", $Language->Phrase("RelatedRecordRequired"));
				$this->setFailureMessage($sRelatedRecordMsg);
				$rs->Close();
				return FALSE;
			}

			// Call Row Updating event
			$bUpdateRow = $this->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
				if (count($rsnew) > 0)
					$EditRow = $this->Update($rsnew, "", $rsold);
				else
					$EditRow = TRUE; // No field to update
				$conn->raiseErrorFn = '';
				if ($EditRow) {
				}
			} else {
				if ($this->getSuccessMessage() <> "" || $this->getFailureMessage() <> "") {

					// Use the message, do nothing
				} elseif ($this->CancelMessage <> "") {
					$this->setFailureMessage($this->CancelMessage);
					$this->CancelMessage = "";
				} else {
					$this->setFailureMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$this->Row_Updated($rsold, $rsnew);
		$rs->Close();
		return $EditRow;
	}

	// Set up master/detail based on QueryString
	function SetUpMasterParms() {
		$bValidMaster = FALSE;

		// Get the keys for master table
		if (isset($_GET[EW_TABLE_SHOW_MASTER])) {
			$sMasterTblVar = $_GET[EW_TABLE_SHOW_MASTER];
			if ($sMasterTblVar == "") {
				$bValidMaster = TRUE;
				$this->DbMasterFilter = "";
				$this->DbDetailFilter = "";
			}
			if ($sMasterTblVar == "pratiche") {
				$bValidMaster = TRUE;
				if (@$_GET["fk_id"] <> "") {
					$GLOBALS["pratiche"]->id->setQueryStringValue($_GET["fk_id"]);
					$this->pratiche_id->setQueryStringValue($GLOBALS["pratiche"]->id->QueryStringValue);
					$this->pratiche_id->setSessionValue($this->pratiche_id->QueryStringValue);
					if (!is_numeric($GLOBALS["pratiche"]->id->QueryStringValue)) $bValidMaster = FALSE;
				} else {
					$bValidMaster = FALSE;
				}
			}
		} elseif (isset($_POST[EW_TABLE_SHOW_MASTER])) {
			$sMasterTblVar = $_POST[EW_TABLE_SHOW_MASTER];
			if ($sMasterTblVar == "") {
				$bValidMaster = TRUE;
				$this->DbMasterFilter = "";
				$this->DbDetailFilter = "";
			}
			if ($sMasterTblVar == "pratiche") {
				$bValidMaster = TRUE;
				if (@$_POST["fk_id"] <> "") {
					$GLOBALS["pratiche"]->id->setFormValue($_POST["fk_id"]);
					$this->pratiche_id->setFormValue($GLOBALS["pratiche"]->id->FormValue);
					$this->pratiche_id->setSessionValue($this->pratiche_id->FormValue);
					if (!is_numeric($GLOBALS["pratiche"]->id->FormValue)) $bValidMaster = FALSE;
				} else {
					$bValidMaster = FALSE;
				}
			}
		}
		if ($bValidMaster) {

			// Save current master table
			$this->setCurrentMasterTable($sMasterTblVar);
			$this->setSessionWhere($this->GetDetailFilter());

			// Reset start record counter (new master key)
			$this->StartRec = 1;
			$this->setStartRecordNumber($this->StartRec);

			// Clear previous master key from Session
			if ($sMasterTblVar <> "pratiche") {
				if ($this->pratiche_id->CurrentValue == "") $this->pratiche_id->setSessionValue("");
			}
		}
		$this->DbMasterFilter = $this->GetMasterFilter(); // Get master filter
		$this->DbDetailFilter = $this->GetDetailFilter(); // Get detail filter
	}

	// Set up Breadcrumb
	function SetupBreadcrumb() {
		global $Breadcrumb, $Language;
		$Breadcrumb = new cBreadcrumb();
		$url = substr(ew_CurrentUrl(), strrpos(ew_CurrentUrl(), "/")+1);
		$Breadcrumb->Add("list", $this->TableVar, $this->AddMasterUrl("rilievi_sintesi_pratichelist.php"), "", $this->TableVar, TRUE);
		$PageId = "edit";
		$Breadcrumb->Add("edit", $PageId, $url);
	}

	// Setup lookup filters of a field
	function SetupLookupFilters($fld, $pageId = null) {
		$pageId = $pageId ?: $this->PageID;
		switch ($fld->FldVar) {
		case "x_descrizione":
			$sSqlWrk = "";
			$sSqlWrk = "SELECT `titolo` AS `LinkFld`, `titolo` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `tipologie_rilievi_sintesi`";
			$sWhereWrk = "{filter}";
			$this->descrizione->LookupFilters = array();
			$fld->LookupFilters += array("s" => $sSqlWrk, "d" => "", "f0" => "`titolo` = {filter_value}", "t0" => "200", "fn0" => "");
			$sSqlWrk = "";
			$this->Lookup_Selecting($this->descrizione, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			if ($sSqlWrk <> "")
				$fld->LookupFilters["s"] .= $sSqlWrk;
			break;
		}
	}

	// Setup AutoSuggest filters of a field
	function SetupAutoSuggestFilters($fld, $pageId = null) {
		$pageId = $pageId ?: $this->PageID;
		switch ($fld->FldVar) {
		case "x_descrizione":
			$sSqlWrk = "";
			$sSqlWrk = "SELECT `titolo`, `titolo` AS `DispFld` FROM `tipologie_rilievi_sintesi`";
			$sWhereWrk = "`titolo` LIKE '{query_value}%'";
			$this->descrizione->LookupFilters = array();
			$fld->LookupFilters += array("s" => $sSqlWrk, "d" => "");
			$sSqlWrk = "";
			$this->Lookup_Selecting($this->descrizione, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$sSqlWrk .= " LIMIT " . EW_AUTO_SUGGEST_MAX_ENTRIES;
			if ($sSqlWrk <> "")
				$fld->LookupFilters["s"] .= $sSqlWrk;
			break;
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

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}
}
?>
<?php ew_Header(FALSE) ?>
<?php

// Create page object
if (!isset($rilievi_sintesi_pratiche_edit)) $rilievi_sintesi_pratiche_edit = new crilievi_sintesi_pratiche_edit();

// Page init
$rilievi_sintesi_pratiche_edit->Page_Init();

// Page main
$rilievi_sintesi_pratiche_edit->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$rilievi_sintesi_pratiche_edit->Page_Render();
?>
<?php include_once "header.php" ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "edit";
var CurrentForm = frilievi_sintesi_praticheedit = new ew_Form("frilievi_sintesi_praticheedit", "edit");

// Validate form
frilievi_sintesi_praticheedit.Validate = function() {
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
			elm = this.GetElements("x" + infix + "_created_at");
			if (elm && !ew_CheckDateDef(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($rilievi_sintesi_pratiche->created_at->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_updated_at");
			if (elm && !ew_CheckDateDef(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($rilievi_sintesi_pratiche->updated_at->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_pratiche_id");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $rilievi_sintesi_pratiche->pratiche_id->FldCaption(), $rilievi_sintesi_pratiche->pratiche_id->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_pratiche_id");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($rilievi_sintesi_pratiche->pratiche_id->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_descrizione");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $rilievi_sintesi_pratiche->descrizione->FldCaption(), $rilievi_sintesi_pratiche->descrizione->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_valore");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $rilievi_sintesi_pratiche->valore->FldCaption(), $rilievi_sintesi_pratiche->valore->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_valore");
			if (elm && !ew_CheckNumber(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($rilievi_sintesi_pratiche->valore->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_deleted_at");
			if (elm && !ew_CheckDateDef(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($rilievi_sintesi_pratiche->deleted_at->FldErrMsg()) ?>");

			// Fire Form_CustomValidate event
			if (!this.Form_CustomValidate(fobj))
				return false;
	}

	// Process detail forms
	var dfs = $fobj.find("input[name='detailpage']").get();
	for (var i = 0; i < dfs.length; i++) {
		var df = dfs[i], val = df.value;
		if (val && ewForms[val])
			if (!ewForms[val].Validate())
				return false;
	}
	return true;
}

// Form_CustomValidate event
frilievi_sintesi_praticheedit.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
frilievi_sintesi_praticheedit.ValidateRequired = true;
<?php } else { ?>
frilievi_sintesi_praticheedit.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
frilievi_sintesi_praticheedit.Lists["x_descrizione"] = {"LinkField":"x_titolo","Ajax":true,"AutoFill":false,"DisplayFields":["x_titolo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"tipologie_rilievi_sintesi"};

// Form object for search
</script>
<script type="text/javascript">

// Write your client script here, no need to add script tags.
</script>
<?php if (!$rilievi_sintesi_pratiche_edit->IsModal) { ?>
<div class="ewToolbar">
<?php $Breadcrumb->Render(); ?>
<?php echo $Language->SelectionForm(); ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php $rilievi_sintesi_pratiche_edit->ShowPageHeader(); ?>
<?php
$rilievi_sintesi_pratiche_edit->ShowMessage();
?>
<form name="frilievi_sintesi_praticheedit" id="frilievi_sintesi_praticheedit" class="<?php echo $rilievi_sintesi_pratiche_edit->FormClassName ?>" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($rilievi_sintesi_pratiche_edit->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $rilievi_sintesi_pratiche_edit->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="rilievi_sintesi_pratiche">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<?php if ($rilievi_sintesi_pratiche_edit->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->getCurrentMasterTable() == "pratiche") { ?>
<input type="hidden" name="<?php echo EW_TABLE_SHOW_MASTER ?>" value="pratiche">
<input type="hidden" name="fk_id" value="<?php echo $rilievi_sintesi_pratiche->pratiche_id->getSessionValue() ?>">
<?php } ?>
<div>
<?php if ($rilievi_sintesi_pratiche->id->Visible) { // id ?>
	<div id="r_id" class="form-group">
		<label id="elh_rilievi_sintesi_pratiche_id" class="col-sm-2 control-label ewLabel"><?php echo $rilievi_sintesi_pratiche->id->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $rilievi_sintesi_pratiche->id->CellAttributes() ?>>
<span id="el_rilievi_sintesi_pratiche_id">
<span<?php echo $rilievi_sintesi_pratiche->id->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $rilievi_sintesi_pratiche->id->EditValue ?></p></span>
</span>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_id" name="x_id" id="x_id" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->id->CurrentValue) ?>">
<?php echo $rilievi_sintesi_pratiche->id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->created_at->Visible) { // created_at ?>
	<div id="r_created_at" class="form-group">
		<label id="elh_rilievi_sintesi_pratiche_created_at" for="x_created_at" class="col-sm-2 control-label ewLabel"><?php echo $rilievi_sintesi_pratiche->created_at->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $rilievi_sintesi_pratiche->created_at->CellAttributes() ?>>
<span id="el_rilievi_sintesi_pratiche_created_at">
<input type="text" data-table="rilievi_sintesi_pratiche" data-field="x_created_at" name="x_created_at" id="x_created_at" placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->created_at->getPlaceHolder()) ?>" value="<?php echo $rilievi_sintesi_pratiche->created_at->EditValue ?>"<?php echo $rilievi_sintesi_pratiche->created_at->EditAttributes() ?>>
</span>
<?php echo $rilievi_sintesi_pratiche->created_at->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->updated_at->Visible) { // updated_at ?>
	<div id="r_updated_at" class="form-group">
		<label id="elh_rilievi_sintesi_pratiche_updated_at" for="x_updated_at" class="col-sm-2 control-label ewLabel"><?php echo $rilievi_sintesi_pratiche->updated_at->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $rilievi_sintesi_pratiche->updated_at->CellAttributes() ?>>
<span id="el_rilievi_sintesi_pratiche_updated_at">
<input type="text" data-table="rilievi_sintesi_pratiche" data-field="x_updated_at" name="x_updated_at" id="x_updated_at" placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->updated_at->getPlaceHolder()) ?>" value="<?php echo $rilievi_sintesi_pratiche->updated_at->EditValue ?>"<?php echo $rilievi_sintesi_pratiche->updated_at->EditAttributes() ?>>
</span>
<?php echo $rilievi_sintesi_pratiche->updated_at->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->pratiche_id->Visible) { // pratiche_id ?>
	<div id="r_pratiche_id" class="form-group">
		<label id="elh_rilievi_sintesi_pratiche_pratiche_id" for="x_pratiche_id" class="col-sm-2 control-label ewLabel"><?php echo $rilievi_sintesi_pratiche->pratiche_id->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></label>
		<div class="col-sm-10"><div<?php echo $rilievi_sintesi_pratiche->pratiche_id->CellAttributes() ?>>
<?php if ($rilievi_sintesi_pratiche->pratiche_id->getSessionValue() <> "") { ?>
<span id="el_rilievi_sintesi_pratiche_pratiche_id">
<span<?php echo $rilievi_sintesi_pratiche->pratiche_id->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $rilievi_sintesi_pratiche->pratiche_id->ViewValue ?></p></span>
</span>
<input type="hidden" id="x_pratiche_id" name="x_pratiche_id" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->pratiche_id->CurrentValue) ?>">
<?php } else { ?>
<span id="el_rilievi_sintesi_pratiche_pratiche_id">
<input type="text" data-table="rilievi_sintesi_pratiche" data-field="x_pratiche_id" name="x_pratiche_id" id="x_pratiche_id" size="30" placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->pratiche_id->getPlaceHolder()) ?>" value="<?php echo $rilievi_sintesi_pratiche->pratiche_id->EditValue ?>"<?php echo $rilievi_sintesi_pratiche->pratiche_id->EditAttributes() ?>>
</span>
<?php } ?>
<?php echo $rilievi_sintesi_pratiche->pratiche_id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->descrizione->Visible) { // descrizione ?>
	<div id="r_descrizione" class="form-group">
		<label id="elh_rilievi_sintesi_pratiche_descrizione" class="col-sm-2 control-label ewLabel"><?php echo $rilievi_sintesi_pratiche->descrizione->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></label>
		<div class="col-sm-10"><div<?php echo $rilievi_sintesi_pratiche->descrizione->CellAttributes() ?>>
<span id="el_rilievi_sintesi_pratiche_descrizione">
<?php
$wrkonchange = trim(" " . @$rilievi_sintesi_pratiche->descrizione->EditAttrs["onchange"]);
if ($wrkonchange <> "") $wrkonchange = " onchange=\"" . ew_JsEncode2($wrkonchange) . "\"";
$rilievi_sintesi_pratiche->descrizione->EditAttrs["onchange"] = "";
?>
<span id="as_x_descrizione" style="white-space: nowrap; z-index: NaN">
	<input type="text" name="sv_x_descrizione" id="sv_x_descrizione" value="<?php echo $rilievi_sintesi_pratiche->descrizione->EditValue ?>" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->getPlaceHolder()) ?>" data-placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->getPlaceHolder()) ?>"<?php echo $rilievi_sintesi_pratiche->descrizione->EditAttributes() ?>>
</span>
<input type="hidden" data-table="rilievi_sintesi_pratiche" data-field="x_descrizione" data-value-separator="<?php echo $rilievi_sintesi_pratiche->descrizione->DisplayValueSeparatorAttribute() ?>" name="x_descrizione" id="x_descrizione" value="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->descrizione->CurrentValue) ?>"<?php echo $wrkonchange ?>>
<input type="hidden" name="q_x_descrizione" id="q_x_descrizione" value="<?php echo $rilievi_sintesi_pratiche->descrizione->LookupFilterQuery(true) ?>">
<script type="text/javascript">
frilievi_sintesi_praticheedit.CreateAutoSuggest({"id":"x_descrizione","forceSelect":false});
</script>
</span>
<?php echo $rilievi_sintesi_pratiche->descrizione->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->valore->Visible) { // valore ?>
	<div id="r_valore" class="form-group">
		<label id="elh_rilievi_sintesi_pratiche_valore" for="x_valore" class="col-sm-2 control-label ewLabel"><?php echo $rilievi_sintesi_pratiche->valore->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></label>
		<div class="col-sm-10"><div<?php echo $rilievi_sintesi_pratiche->valore->CellAttributes() ?>>
<span id="el_rilievi_sintesi_pratiche_valore">
<input type="text" data-table="rilievi_sintesi_pratiche" data-field="x_valore" name="x_valore" id="x_valore" size="30" placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->valore->getPlaceHolder()) ?>" value="<?php echo $rilievi_sintesi_pratiche->valore->EditValue ?>"<?php echo $rilievi_sintesi_pratiche->valore->EditAttributes() ?>>
</span>
<?php echo $rilievi_sintesi_pratiche->valore->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($rilievi_sintesi_pratiche->deleted_at->Visible) { // deleted_at ?>
	<div id="r_deleted_at" class="form-group">
		<label id="elh_rilievi_sintesi_pratiche_deleted_at" for="x_deleted_at" class="col-sm-2 control-label ewLabel"><?php echo $rilievi_sintesi_pratiche->deleted_at->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $rilievi_sintesi_pratiche->deleted_at->CellAttributes() ?>>
<span id="el_rilievi_sintesi_pratiche_deleted_at">
<input type="text" data-table="rilievi_sintesi_pratiche" data-field="x_deleted_at" name="x_deleted_at" id="x_deleted_at" placeholder="<?php echo ew_HtmlEncode($rilievi_sintesi_pratiche->deleted_at->getPlaceHolder()) ?>" value="<?php echo $rilievi_sintesi_pratiche->deleted_at->EditValue ?>"<?php echo $rilievi_sintesi_pratiche->deleted_at->EditAttributes() ?>>
</span>
<?php echo $rilievi_sintesi_pratiche->deleted_at->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div>
<?php if (!$rilievi_sintesi_pratiche_edit->IsModal) { ?>
<div class="form-group">
	<div class="col-sm-offset-2 col-sm-10">
<button class="btn btn-primary ewButton" name="btnAction" id="btnAction" type="submit"><?php echo $Language->Phrase("SaveBtn") ?></button>
<button class="btn btn-default ewButton" name="btnCancel" id="btnCancel" type="button" data-href="<?php echo $rilievi_sintesi_pratiche_edit->getReturnUrl() ?>"><?php echo $Language->Phrase("CancelBtn") ?></button>
	</div>
</div>
<?php } ?>
</form>
<script type="text/javascript">
frilievi_sintesi_praticheedit.Init();
</script>
<?php
$rilievi_sintesi_pratiche_edit->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php include_once "footer.php" ?>
<?php
$rilievi_sintesi_pratiche_edit->Page_Terminate();
?>
