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

$proprietari_addopt = NULL; // Initialize page object first

class cproprietari_addopt extends cproprietari {

	// Page ID
	var $PageID = 'addopt';

	// Project ID
	var $ProjectID = "{F9143693-A079-4864-B202-E72B9CAF2AFA}";

	// Table name
	var $TableName = 'proprietari';

	// Page object name
	var $PageObjName = 'proprietari_addopt';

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
			define("EW_PAGE_ID", 'addopt', TRUE);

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
		if (!$Security->CanAdd()) {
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

		// Create form object
		$objForm = new cFormObj();
		$this->CurrentAction = (@$_GET["a"] <> "") ? $_GET["a"] : @$_POST["a_list"]; // Set up current action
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

	//
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError;
		set_error_handler("ew_ErrorHandler");

		// Set up Breadcrumb
		//$this->SetupBreadcrumb(); // Not used
		// Process form if post back

		if ($objForm->GetValue("a_addopt") <> "") {
			$this->CurrentAction = $objForm->GetValue("a_addopt"); // Get form action
			$this->LoadFormValues(); // Load form values

			// Validate form
			if (!$this->ValidateForm()) {
				$this->CurrentAction = "I"; // Form error, reset action
				$this->setFailureMessage($gsFormError);
			}
		} else { // Not post back
			$this->CurrentAction = "I"; // Display blank record
			$this->LoadDefaultValues(); // Load default values
		}

		// Perform action based on action code
		switch ($this->CurrentAction) {
			case "I": // Blank record, no action required
				break;
			case "A": // Add new record
				$this->SendEmail = TRUE; // Send email on add success
				if ($this->AddRow()) { // Add successful
					$row = array();
					$row["x_id"] = $this->id->DbValue;
					$row["x_nominativo"] = $this->nominativo->DbValue;
					$row["x_tipo"] = $this->tipo->DbValue;
					$row["x_azienda"] = $this->azienda->DbValue;
					$row["x_cf_piva"] = $this->cf_piva->DbValue;
					$row["x_indirizzo"] = $this->indirizzo->DbValue;
					$row["x_comune"] = $this->comune->DbValue;
					$row["x_telefono"] = $this->telefono->DbValue;
					$row["x_cellulare"] = $this->cellulare->DbValue;
					$row["x__email"] = $this->_email->DbValue;
					$row["x_divisioni_id"] = $this->divisioni_id->DbValue;
					if (!EW_DEBUG_ENABLED && ob_get_length())
						ob_end_clean();
					echo ew_ArrayToJson(array($row));
				} else {
					$this->ShowMessage();
				}
				$this->Page_Terminate();
				exit();
		}

		// Render row
		$this->RowType = EW_ROWTYPE_ADD; // Render add type
		$this->ResetAttrs();
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $Language;

		// Get upload data
	}

	// Load default values
	function LoadDefaultValues() {
		$this->nominativo->CurrentValue = NULL;
		$this->nominativo->OldValue = $this->nominativo->CurrentValue;
		$this->tipo->CurrentValue = NULL;
		$this->tipo->OldValue = $this->tipo->CurrentValue;
		$this->azienda->CurrentValue = NULL;
		$this->azienda->OldValue = $this->azienda->CurrentValue;
		$this->cf_piva->CurrentValue = NULL;
		$this->cf_piva->OldValue = $this->cf_piva->CurrentValue;
		$this->indirizzo->CurrentValue = NULL;
		$this->indirizzo->OldValue = $this->indirizzo->CurrentValue;
		$this->comune->CurrentValue = NULL;
		$this->comune->OldValue = $this->comune->CurrentValue;
		$this->telefono->CurrentValue = NULL;
		$this->telefono->OldValue = $this->telefono->CurrentValue;
		$this->cellulare->CurrentValue = NULL;
		$this->cellulare->OldValue = $this->cellulare->CurrentValue;
		$this->_email->CurrentValue = NULL;
		$this->_email->OldValue = $this->_email->CurrentValue;
		$this->divisioni_id->CurrentValue = ew_ExecuteScalar("SELECT divisioni_id FROM users WHERE id = '".CurrentUserId()."'");
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm;
		if (!$this->nominativo->FldIsDetailKey) {
			$this->nominativo->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x_nominativo")));
		}
		if (!$this->tipo->FldIsDetailKey) {
			$this->tipo->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x_tipo")));
		}
		if (!$this->azienda->FldIsDetailKey) {
			$this->azienda->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x_azienda")));
		}
		if (!$this->cf_piva->FldIsDetailKey) {
			$this->cf_piva->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x_cf_piva")));
		}
		if (!$this->indirizzo->FldIsDetailKey) {
			$this->indirizzo->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x_indirizzo")));
		}
		if (!$this->comune->FldIsDetailKey) {
			$this->comune->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x_comune")));
		}
		if (!$this->telefono->FldIsDetailKey) {
			$this->telefono->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x_telefono")));
		}
		if (!$this->cellulare->FldIsDetailKey) {
			$this->cellulare->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x_cellulare")));
		}
		if (!$this->_email->FldIsDetailKey) {
			$this->_email->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x__email")));
		}
		if (!$this->divisioni_id->FldIsDetailKey) {
			$this->divisioni_id->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x_divisioni_id")));
		}
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm;
		$this->nominativo->CurrentValue = ew_ConvertToUtf8($this->nominativo->FormValue);
		$this->tipo->CurrentValue = ew_ConvertToUtf8($this->tipo->FormValue);
		$this->azienda->CurrentValue = ew_ConvertToUtf8($this->azienda->FormValue);
		$this->cf_piva->CurrentValue = ew_ConvertToUtf8($this->cf_piva->FormValue);
		$this->indirizzo->CurrentValue = ew_ConvertToUtf8($this->indirizzo->FormValue);
		$this->comune->CurrentValue = ew_ConvertToUtf8($this->comune->FormValue);
		$this->telefono->CurrentValue = ew_ConvertToUtf8($this->telefono->FormValue);
		$this->cellulare->CurrentValue = ew_ConvertToUtf8($this->cellulare->FormValue);
		$this->_email->CurrentValue = ew_ConvertToUtf8($this->_email->FormValue);
		$this->divisioni_id->CurrentValue = ew_ConvertToUtf8($this->divisioni_id->FormValue);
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
		} elseif ($this->RowType == EW_ROWTYPE_ADD) { // Add row

			// nominativo
			$this->nominativo->EditAttrs["class"] = "form-control";
			$this->nominativo->EditCustomAttributes = "";
			$this->nominativo->EditValue = ew_HtmlEncode($this->nominativo->CurrentValue);
			$this->nominativo->PlaceHolder = ew_RemoveHtml($this->nominativo->FldCaption());

			// tipo
			$this->tipo->EditAttrs["class"] = "form-control";
			$this->tipo->EditCustomAttributes = "";
			$this->tipo->EditValue = ew_HtmlEncode($this->tipo->CurrentValue);
			$this->tipo->PlaceHolder = ew_RemoveHtml($this->tipo->FldCaption());

			// azienda
			$this->azienda->EditAttrs["class"] = "form-control";
			$this->azienda->EditCustomAttributes = "";
			$this->azienda->EditValue = ew_HtmlEncode($this->azienda->CurrentValue);
			$this->azienda->PlaceHolder = ew_RemoveHtml($this->azienda->FldCaption());

			// cf_piva
			$this->cf_piva->EditAttrs["class"] = "form-control";
			$this->cf_piva->EditCustomAttributes = "";
			$this->cf_piva->EditValue = ew_HtmlEncode($this->cf_piva->CurrentValue);
			$this->cf_piva->PlaceHolder = ew_RemoveHtml($this->cf_piva->FldCaption());

			// indirizzo
			$this->indirizzo->EditAttrs["class"] = "form-control";
			$this->indirizzo->EditCustomAttributes = "";
			$this->indirizzo->EditValue = ew_HtmlEncode($this->indirizzo->CurrentValue);
			$this->indirizzo->PlaceHolder = ew_RemoveHtml($this->indirizzo->FldCaption());

			// comune
			$this->comune->EditAttrs["class"] = "form-control";
			$this->comune->EditCustomAttributes = "";
			$this->comune->EditValue = ew_HtmlEncode($this->comune->CurrentValue);
			$this->comune->PlaceHolder = ew_RemoveHtml($this->comune->FldCaption());

			// telefono
			$this->telefono->EditAttrs["class"] = "form-control";
			$this->telefono->EditCustomAttributes = "";
			$this->telefono->EditValue = ew_HtmlEncode($this->telefono->CurrentValue);
			$this->telefono->PlaceHolder = ew_RemoveHtml($this->telefono->FldCaption());

			// cellulare
			$this->cellulare->EditAttrs["class"] = "form-control";
			$this->cellulare->EditCustomAttributes = "";
			$this->cellulare->EditValue = ew_HtmlEncode($this->cellulare->CurrentValue);
			$this->cellulare->PlaceHolder = ew_RemoveHtml($this->cellulare->FldCaption());

			// email
			$this->_email->EditAttrs["class"] = "form-control";
			$this->_email->EditCustomAttributes = "";
			$this->_email->EditValue = ew_HtmlEncode($this->_email->CurrentValue);
			$this->_email->PlaceHolder = ew_RemoveHtml($this->_email->FldCaption());

			// divisioni_id
			$this->divisioni_id->EditAttrs["class"] = "form-control";
			$this->divisioni_id->EditCustomAttributes = "";
			if (trim(strval($this->divisioni_id->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->divisioni_id->CurrentValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `denominazione` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `divisioni`";
			$sWhereWrk = "";
			$this->divisioni_id->LookupFilters = array();
			$lookuptblfilter = (($divisioni_id = ew_ExecuteScalar("SELECT divisioni_id FROM users WHERE id = '".CurrentUserId()."'"))!= ""?"id = '".$divisioni_id."'":"");
			ew_AddFilter($sWhereWrk, $lookuptblfilter);
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->divisioni_id, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			$this->divisioni_id->EditValue = $arwrk;

			// Add refer script
			// nominativo

			$this->nominativo->LinkCustomAttributes = "";
			$this->nominativo->HrefValue = "";

			// tipo
			$this->tipo->LinkCustomAttributes = "";
			$this->tipo->HrefValue = "";

			// azienda
			$this->azienda->LinkCustomAttributes = "";
			$this->azienda->HrefValue = "";

			// cf_piva
			$this->cf_piva->LinkCustomAttributes = "";
			$this->cf_piva->HrefValue = "";

			// indirizzo
			$this->indirizzo->LinkCustomAttributes = "";
			$this->indirizzo->HrefValue = "";

			// comune
			$this->comune->LinkCustomAttributes = "";
			$this->comune->HrefValue = "";

			// telefono
			$this->telefono->LinkCustomAttributes = "";
			$this->telefono->HrefValue = "";

			// cellulare
			$this->cellulare->LinkCustomAttributes = "";
			$this->cellulare->HrefValue = "";

			// email
			$this->_email->LinkCustomAttributes = "";
			$this->_email->HrefValue = "";

			// divisioni_id
			$this->divisioni_id->LinkCustomAttributes = "";
			$this->divisioni_id->HrefValue = "";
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
		if (!$this->divisioni_id->FldIsDetailKey && !is_null($this->divisioni_id->FormValue) && $this->divisioni_id->FormValue == "") {
			ew_AddMessage($gsFormError, str_replace("%s", $this->divisioni_id->FldCaption(), $this->divisioni_id->ReqErrMsg));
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

	// Add record
	function AddRow($rsold = NULL) {
		global $Language, $Security;
		$conn = &$this->Connection();

		// Load db values from rsold
		if ($rsold) {
			$this->LoadDbValues($rsold);
		}
		$rsnew = array();

		// nominativo
		$this->nominativo->SetDbValueDef($rsnew, $this->nominativo->CurrentValue, NULL, FALSE);

		// tipo
		$this->tipo->SetDbValueDef($rsnew, $this->tipo->CurrentValue, NULL, FALSE);

		// azienda
		$this->azienda->SetDbValueDef($rsnew, $this->azienda->CurrentValue, NULL, FALSE);

		// cf_piva
		$this->cf_piva->SetDbValueDef($rsnew, $this->cf_piva->CurrentValue, NULL, FALSE);

		// indirizzo
		$this->indirizzo->SetDbValueDef($rsnew, $this->indirizzo->CurrentValue, NULL, FALSE);

		// comune
		$this->comune->SetDbValueDef($rsnew, $this->comune->CurrentValue, NULL, FALSE);

		// telefono
		$this->telefono->SetDbValueDef($rsnew, $this->telefono->CurrentValue, NULL, FALSE);

		// cellulare
		$this->cellulare->SetDbValueDef($rsnew, $this->cellulare->CurrentValue, NULL, FALSE);

		// email
		$this->_email->SetDbValueDef($rsnew, $this->_email->CurrentValue, NULL, FALSE);

		// divisioni_id
		$this->divisioni_id->SetDbValueDef($rsnew, $this->divisioni_id->CurrentValue, NULL, FALSE);

		// Call Row Inserting event
		$rs = ($rsold == NULL) ? NULL : $rsold->fields;
		$bInsertRow = $this->Row_Inserting($rs, $rsnew);
		if ($bInsertRow) {
			$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
			$AddRow = $this->Insert($rsnew);
			$conn->raiseErrorFn = '';
			if ($AddRow) {

				// Get insert id if necessary
				$this->id->setDbValue($conn->Insert_ID());
				$rsnew['id'] = $this->id->DbValue;
			}
		} else {
			if ($this->getSuccessMessage() <> "" || $this->getFailureMessage() <> "") {

				// Use the message, do nothing
			} elseif ($this->CancelMessage <> "") {
				$this->setFailureMessage($this->CancelMessage);
				$this->CancelMessage = "";
			} else {
				$this->setFailureMessage($Language->Phrase("InsertCancelled"));
			}
			$AddRow = FALSE;
		}
		if ($AddRow) {

			// Call Row Inserted event
			$rs = ($rsold == NULL) ? NULL : $rsold->fields;
			$this->Row_Inserted($rs, $rsnew);
		}
		return $AddRow;
	}

	// Set up Breadcrumb
	function SetupBreadcrumb() {
		global $Breadcrumb, $Language;
		$Breadcrumb = new cBreadcrumb();
		$url = substr(ew_CurrentUrl(), strrpos(ew_CurrentUrl(), "/")+1);
		$Breadcrumb->Add("list", $this->TableVar, $this->AddMasterUrl("proprietarilist.php"), "", $this->TableVar, TRUE);
		$PageId = "addopt";
		$Breadcrumb->Add("addopt", $PageId, $url);
	}

	// Setup lookup filters of a field
	function SetupLookupFilters($fld, $pageId = null) {
		$pageId = $pageId ?: $this->PageID;
		switch ($fld->FldVar) {
		case "x_divisioni_id":
			$sSqlWrk = "";
			$sSqlWrk = "SELECT `id` AS `LinkFld`, `denominazione` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `divisioni`";
			$sWhereWrk = "";
			$this->divisioni_id->LookupFilters = array();
			$lookuptblfilter = (($divisioni_id = ew_ExecuteScalar("SELECT divisioni_id FROM users WHERE id = '".CurrentUserId()."'"))!= ""?"id = '".$divisioni_id."'":"");
			ew_AddFilter($sWhereWrk, $lookuptblfilter);
			$fld->LookupFilters += array("s" => $sSqlWrk, "d" => "", "f0" => "`id` = {filter_value}", "t0" => "19", "fn0" => "");
			$sSqlWrk = "";
			$this->Lookup_Selecting($this->divisioni_id, $sWhereWrk); // Call Lookup selecting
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

	// Custom validate event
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
if (!isset($proprietari_addopt)) $proprietari_addopt = new cproprietari_addopt();

// Page init
$proprietari_addopt->Page_Init();

// Page main
$proprietari_addopt->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$proprietari_addopt->Page_Render();
?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "addopt";
var CurrentForm = fproprietariaddopt = new ew_Form("fproprietariaddopt", "addopt");

// Validate form
fproprietariaddopt.Validate = function() {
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
			elm = this.GetElements("x" + infix + "_divisioni_id");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $proprietari->divisioni_id->FldCaption(), $proprietari->divisioni_id->ReqErrMsg)) ?>");

			// Fire Form_CustomValidate event
			if (!this.Form_CustomValidate(fobj))
				return false;
	}
	return true;
}

// Form_CustomValidate event
fproprietariaddopt.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fproprietariaddopt.ValidateRequired = true;
<?php } else { ?>
fproprietariaddopt.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
fproprietariaddopt.Lists["x_divisioni_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_denominazione","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"divisioni"};

// Form object for search
</script>
<script type="text/javascript">

// Write your client script here, no need to add script tags.
</script>
<?php
$proprietari_addopt->ShowMessage();
?>
<form name="fproprietariaddopt" id="fproprietariaddopt" class="ewForm form-horizontal" action="proprietariaddopt.php" method="post">
<?php if ($proprietari_addopt->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $proprietari_addopt->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="proprietari">
<input type="hidden" name="a_addopt" id="a_addopt" value="A">
<?php if ($proprietari->nominativo->Visible) { // nominativo ?>
	<div class="form-group">
		<label class="col-sm-3 control-label ewLabel" for="x_nominativo"><?php echo $proprietari->nominativo->FldCaption() ?></label>
		<div class="col-sm-9">
<input type="text" data-table="proprietari" data-field="x_nominativo" name="x_nominativo" id="x_nominativo" size="30" maxlength="100" placeholder="<?php echo ew_HtmlEncode($proprietari->nominativo->getPlaceHolder()) ?>" value="<?php echo $proprietari->nominativo->EditValue ?>"<?php echo $proprietari->nominativo->EditAttributes() ?>>
</div>
	</div>
<?php } ?>	
<?php if ($proprietari->tipo->Visible) { // tipo ?>
	<div class="form-group">
		<label class="col-sm-3 control-label ewLabel" for="x_tipo"><?php echo $proprietari->tipo->FldCaption() ?></label>
		<div class="col-sm-9">
<input type="text" data-table="proprietari" data-field="x_tipo" name="x_tipo" id="x_tipo" size="30" maxlength="100" placeholder="<?php echo ew_HtmlEncode($proprietari->tipo->getPlaceHolder()) ?>" value="<?php echo $proprietari->tipo->EditValue ?>"<?php echo $proprietari->tipo->EditAttributes() ?>>
</div>
	</div>
<?php } ?>	
<?php if ($proprietari->azienda->Visible) { // azienda ?>
	<div class="form-group">
		<label class="col-sm-3 control-label ewLabel" for="x_azienda"><?php echo $proprietari->azienda->FldCaption() ?></label>
		<div class="col-sm-9">
<input type="text" data-table="proprietari" data-field="x_azienda" name="x_azienda" id="x_azienda" size="30" maxlength="100" placeholder="<?php echo ew_HtmlEncode($proprietari->azienda->getPlaceHolder()) ?>" value="<?php echo $proprietari->azienda->EditValue ?>"<?php echo $proprietari->azienda->EditAttributes() ?>>
</div>
	</div>
<?php } ?>	
<?php if ($proprietari->cf_piva->Visible) { // cf_piva ?>
	<div class="form-group">
		<label class="col-sm-3 control-label ewLabel" for="x_cf_piva"><?php echo $proprietari->cf_piva->FldCaption() ?></label>
		<div class="col-sm-9">
<input type="text" data-table="proprietari" data-field="x_cf_piva" name="x_cf_piva" id="x_cf_piva" size="30" maxlength="100" placeholder="<?php echo ew_HtmlEncode($proprietari->cf_piva->getPlaceHolder()) ?>" value="<?php echo $proprietari->cf_piva->EditValue ?>"<?php echo $proprietari->cf_piva->EditAttributes() ?>>
</div>
	</div>
<?php } ?>	
<?php if ($proprietari->indirizzo->Visible) { // indirizzo ?>
	<div class="form-group">
		<label class="col-sm-3 control-label ewLabel" for="x_indirizzo"><?php echo $proprietari->indirizzo->FldCaption() ?></label>
		<div class="col-sm-9">
<input type="text" data-table="proprietari" data-field="x_indirizzo" name="x_indirizzo" id="x_indirizzo" size="30" maxlength="100" placeholder="<?php echo ew_HtmlEncode($proprietari->indirizzo->getPlaceHolder()) ?>" value="<?php echo $proprietari->indirizzo->EditValue ?>"<?php echo $proprietari->indirizzo->EditAttributes() ?>>
</div>
	</div>
<?php } ?>	
<?php if ($proprietari->comune->Visible) { // comune ?>
	<div class="form-group">
		<label class="col-sm-3 control-label ewLabel" for="x_comune"><?php echo $proprietari->comune->FldCaption() ?></label>
		<div class="col-sm-9">
<input type="text" data-table="proprietari" data-field="x_comune" name="x_comune" id="x_comune" size="30" maxlength="100" placeholder="<?php echo ew_HtmlEncode($proprietari->comune->getPlaceHolder()) ?>" value="<?php echo $proprietari->comune->EditValue ?>"<?php echo $proprietari->comune->EditAttributes() ?>>
</div>
	</div>
<?php } ?>	
<?php if ($proprietari->telefono->Visible) { // telefono ?>
	<div class="form-group">
		<label class="col-sm-3 control-label ewLabel" for="x_telefono"><?php echo $proprietari->telefono->FldCaption() ?></label>
		<div class="col-sm-9">
<input type="text" data-table="proprietari" data-field="x_telefono" name="x_telefono" id="x_telefono" size="30" maxlength="100" placeholder="<?php echo ew_HtmlEncode($proprietari->telefono->getPlaceHolder()) ?>" value="<?php echo $proprietari->telefono->EditValue ?>"<?php echo $proprietari->telefono->EditAttributes() ?>>
</div>
	</div>
<?php } ?>	
<?php if ($proprietari->cellulare->Visible) { // cellulare ?>
	<div class="form-group">
		<label class="col-sm-3 control-label ewLabel" for="x_cellulare"><?php echo $proprietari->cellulare->FldCaption() ?></label>
		<div class="col-sm-9">
<input type="text" data-table="proprietari" data-field="x_cellulare" name="x_cellulare" id="x_cellulare" size="30" maxlength="100" placeholder="<?php echo ew_HtmlEncode($proprietari->cellulare->getPlaceHolder()) ?>" value="<?php echo $proprietari->cellulare->EditValue ?>"<?php echo $proprietari->cellulare->EditAttributes() ?>>
</div>
	</div>
<?php } ?>	
<?php if ($proprietari->_email->Visible) { // email ?>
	<div class="form-group">
		<label class="col-sm-3 control-label ewLabel" for="x__email"><?php echo $proprietari->_email->FldCaption() ?></label>
		<div class="col-sm-9">
<input type="text" data-table="proprietari" data-field="x__email" name="x__email" id="x__email" size="30" maxlength="100" placeholder="<?php echo ew_HtmlEncode($proprietari->_email->getPlaceHolder()) ?>" value="<?php echo $proprietari->_email->EditValue ?>"<?php echo $proprietari->_email->EditAttributes() ?>>
</div>
	</div>
<?php } ?>	
<?php if ($proprietari->divisioni_id->Visible) { // divisioni_id ?>
	<div class="form-group">
		<label class="col-sm-3 control-label ewLabel" for="x_divisioni_id"><?php echo $proprietari->divisioni_id->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></label>
		<div class="col-sm-9">
<select data-table="proprietari" data-field="x_divisioni_id" data-value-separator="<?php echo $proprietari->divisioni_id->DisplayValueSeparatorAttribute() ?>" id="x_divisioni_id" name="x_divisioni_id"<?php echo $proprietari->divisioni_id->EditAttributes() ?>>
<?php echo $proprietari->divisioni_id->SelectOptionListHtml("x_divisioni_id") ?>
</select>
<input type="hidden" name="s_x_divisioni_id" id="s_x_divisioni_id" value="<?php echo $proprietari->divisioni_id->LookupFilterQuery() ?>">
</div>
	</div>
<?php } ?>	
</form>
<script type="text/javascript">
fproprietariaddopt.Init();
</script>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php
$proprietari_addopt->Page_Terminate();
?>
