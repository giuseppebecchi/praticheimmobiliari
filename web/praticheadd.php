<?php
if (session_id() == "") session_start(); // Init session data
ob_start(); // Turn on output buffering
?>
<?php include_once "ewcfg13.php" ?>
<?php include_once ((EW_USE_ADODB) ? "adodb5/adodb.inc.php" : "ewmysql13.php") ?>
<?php include_once "phpfn13.php" ?>
<?php include_once "praticheinfo.php" ?>
<?php include_once "divisioniinfo.php" ?>
<?php include_once "usersinfo.php" ?>
<?php include_once "rilievi_pratichegridcls.php" ?>
<?php include_once "documentigridcls.php" ?>
<?php include_once "rilievi_accessori_pratichegridcls.php" ?>
<?php include_once "rilievi_sintesi_pratichegridcls.php" ?>
<?php include_once "userfn13.php" ?>
<?php

//
// Page class
//

$pratiche_add = NULL; // Initialize page object first

class cpratiche_add extends cpratiche {

	// Page ID
	var $PageID = 'add';

	// Project ID
	var $ProjectID = "{F9143693-A079-4864-B202-E72B9CAF2AFA}";

	// Table name
	var $TableName = 'pratiche';

	// Page object name
	var $PageObjName = 'pratiche_add';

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

		// Table object (pratiche)
		if (!isset($GLOBALS["pratiche"]) || get_class($GLOBALS["pratiche"]) == "cpratiche") {
			$GLOBALS["pratiche"] = &$this;
			$GLOBALS["Table"] = &$GLOBALS["pratiche"];
		}

		// Table object (divisioni)
		if (!isset($GLOBALS['divisioni'])) $GLOBALS['divisioni'] = new cdivisioni();

		// Table object (users)
		if (!isset($GLOBALS['users'])) $GLOBALS['users'] = new cusers();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'add', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'pratiche', TRUE);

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
				$this->Page_Terminate(ew_GetUrl("pratichelist.php"));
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
		$this->proprietari_id->SetVisibility();
		$this->stati_pratiche_id->SetVisibility();
		$this->agenzia_id->SetVisibility();
		$this->data_scadenza_mandato->SetVisibility();
		$this->cod_regione->SetVisibility();
		$this->cod_provincia->SetVisibility();
		$this->cod_comune->SetVisibility();
		$this->indirizzo->SetVisibility();
		$this->conformita_urbanistica->SetVisibility();
		$this->conformita_catastale->SetVisibility();
		$this->abitabilita->SetVisibility();
		$this->valore_rif_imposte->SetVisibility();
		$this->mq_appartamento->SetVisibility();
		$this->mq_indipendente->SetVisibility();
		$this->mq_semi_indipendente->SetVisibility();
		$this->mq_negozio->SetVisibility();
		$this->mq_capannone->SetVisibility();
		$this->mq_magazzino->SetVisibility();
		$this->mq_ufficio->SetVisibility();
		$this->mq_piano_terra->SetVisibility();
		$this->mq_piano_primo->SetVisibility();
		$this->mq_piano_secondo->SetVisibility();
		$this->mq_garage->SetVisibility();
		$this->mq_cantina->SetVisibility();
		$this->mq_soffitta_mansarda->SetVisibility();
		$this->mq_terreno_giardino->SetVisibility();
		$this->mq_terrazzi_balconi->SetVisibility();
		$this->mq_taverna->SetVisibility();
		$this->mq_soppalco->SetVisibility();
		$this->mq_campo_libero_testo->SetVisibility();
		$this->mq_campo_libero->SetVisibility();
		$this->atto_provenienza->SetVisibility();
		$this->classe_energetica->SetVisibility();
		$this->eventuali_difformita_rilevate->SetVisibility();
		$this->soluzioni_proposte->SetVisibility();
		$this->note->SetVisibility();
		$this->tempo_stimato_rogito->Visible = false;
		$this->created_at->SetVisibility();
		$this->relazione_completa->SetVisibility();
		$this->data_completamento_relazione->SetVisibility();
		$this->user_id->SetVisibility();
		$this->divisioni_id->SetVisibility();
		$this->updated_at->SetVisibility();
		$this->deleted_at->SetVisibility();

		// Set up multi page object
		$this->SetupMultiPages();

		// Set up detail page object
		$this->SetupDetailPages();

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

			// Process auto fill for detail table 'rilievi_pratiche'
			if (@$_POST["grid"] == "frilievi_pratichegrid") {
				if (!isset($GLOBALS["rilievi_pratiche_grid"])) $GLOBALS["rilievi_pratiche_grid"] = new crilievi_pratiche_grid;
				$GLOBALS["rilievi_pratiche_grid"]->Page_Init();
				$this->Page_Terminate();
				exit();
			}

			// Process auto fill for detail table 'documenti'
			if (@$_POST["grid"] == "fdocumentigrid") {
				if (!isset($GLOBALS["documenti_grid"])) $GLOBALS["documenti_grid"] = new cdocumenti_grid;
				$GLOBALS["documenti_grid"]->Page_Init();
				$this->Page_Terminate();
				exit();
			}

			// Process auto fill for detail table 'rilievi_accessori_pratiche'
			if (@$_POST["grid"] == "frilievi_accessori_pratichegrid") {
				if (!isset($GLOBALS["rilievi_accessori_pratiche_grid"])) $GLOBALS["rilievi_accessori_pratiche_grid"] = new crilievi_accessori_pratiche_grid;
				$GLOBALS["rilievi_accessori_pratiche_grid"]->Page_Init();
				$this->Page_Terminate();
				exit();
			}

			// Process auto fill for detail table 'rilievi_sintesi_pratiche'
			if (@$_POST["grid"] == "frilievi_sintesi_pratichegrid") {
				if (!isset($GLOBALS["rilievi_sintesi_pratiche_grid"])) $GLOBALS["rilievi_sintesi_pratiche_grid"] = new crilievi_sintesi_pratiche_grid;
				$GLOBALS["rilievi_sintesi_pratiche_grid"]->Page_Init();
				$this->Page_Terminate();
				exit();
			}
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
		global $EW_EXPORT, $pratiche;
		if ($this->CustomExport <> "" && $this->CustomExport == $this->Export && array_key_exists($this->CustomExport, $EW_EXPORT)) {
				$sContent = ob_get_contents();
			if ($gsExportFile == "") $gsExportFile = $this->TableVar;
			$class = $EW_EXPORT[$this->CustomExport];
			if (class_exists($class)) {
				$doc = new $class($pratiche);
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
	var $FormClassName = "form-horizontal ewForm ewAddForm";
	var $IsModal = FALSE;
	var $DbMasterFilter = "";
	var $DbDetailFilter = "";
	var $StartRec;
	var $Priv = 0;
	var $OldRecordset;
	var $CopyRecord;
	var $MultiPages; // Multi pages object
	var $DetailPages; // Detail pages object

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

		// Set up master/detail parameters
		$this->SetUpMasterParms();

		// Process form if post back
		if (@$_POST["a_add"] <> "") {
			$this->CurrentAction = $_POST["a_add"]; // Get form action
			$this->CopyRecord = $this->LoadOldRecord(); // Load old recordset
			$this->LoadFormValues(); // Load form values
		} else { // Not post back

			// Load key values from QueryString
			$this->CopyRecord = TRUE;
			if (@$_GET["id"] != "") {
				$this->id->setQueryStringValue($_GET["id"]);
				$this->setKey("id", $this->id->CurrentValue); // Set up key
			} else {
				$this->setKey("id", ""); // Clear key
				$this->CopyRecord = FALSE;
			}
			if ($this->CopyRecord) {
				$this->CurrentAction = "C"; // Copy record
			} else {
				$this->CurrentAction = "I"; // Display blank record
			}
		}

		// Set up Breadcrumb
		$this->SetupBreadcrumb();

		// Set up detail parameters
		$this->SetUpDetailParms();

		// Validate form if post back
		if (@$_POST["a_add"] <> "") {
			if (!$this->ValidateForm()) {
				$this->CurrentAction = "I"; // Form error, reset action
				$this->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues(); // Restore form values
				$this->setFailureMessage($gsFormError);
			}
		} else {
			if ($this->CurrentAction == "I") // Load default values for blank record
				$this->LoadDefaultValues();
		}

		// Perform action based on action code
		switch ($this->CurrentAction) {
			case "I": // Blank record, no action required
				break;
			case "C": // Copy an existing record
				if (!$this->LoadRow()) { // Load record based on key
					if ($this->getFailureMessage() == "") $this->setFailureMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("pratichelist.php"); // No matching record, return to list
				}

				// Set up detail parameters
				$this->SetUpDetailParms();
				break;
			case "A": // Add new record
				$this->SendEmail = TRUE; // Send email on add success
				if ($this->AddRow($this->OldRecordset)) { // Add successful
					if ($this->getSuccessMessage() == "")
						$this->setSuccessMessage($Language->Phrase("AddSuccess")); // Set up success message
					if ($this->getCurrentDetailTable() <> "") // Master/detail add
						$sReturnUrl = $this->GetDetailUrl();
					else
						$sReturnUrl = $this->getReturnUrl();
					if (ew_GetPageName($sReturnUrl) == "pratichelist.php")
						$sReturnUrl = $this->AddMasterUrl($sReturnUrl); // List page, return to list page with correct master key if necessary
					elseif (ew_GetPageName($sReturnUrl) == "praticheview.php")
						$sReturnUrl = $this->GetViewUrl(); // View page, return to view page with keyurl directly
					$this->Page_Terminate($sReturnUrl); // Clean up and return
				} else {
					$this->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Add failed, restore form values

					// Set up detail parameters
					$this->SetUpDetailParms();
				}
		}

		// Render row based on row type
		$this->RowType = EW_ROWTYPE_ADD; // Render add type

		// Render row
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
		$this->proprietari_id->CurrentValue = NULL;
		$this->proprietari_id->OldValue = $this->proprietari_id->CurrentValue;
		$this->stati_pratiche_id->CurrentValue = NULL;
		$this->stati_pratiche_id->OldValue = $this->stati_pratiche_id->CurrentValue;
		$this->agenzia_id->CurrentValue = NULL;
		$this->agenzia_id->OldValue = $this->agenzia_id->CurrentValue;
		$this->data_scadenza_mandato->CurrentValue = NULL;
		$this->data_scadenza_mandato->OldValue = $this->data_scadenza_mandato->CurrentValue;
		$this->cod_regione->CurrentValue = NULL;
		$this->cod_regione->OldValue = $this->cod_regione->CurrentValue;
		$this->cod_provincia->CurrentValue = NULL;
		$this->cod_provincia->OldValue = $this->cod_provincia->CurrentValue;
		$this->cod_comune->CurrentValue = NULL;
		$this->cod_comune->OldValue = $this->cod_comune->CurrentValue;
		$this->indirizzo->CurrentValue = NULL;
		$this->indirizzo->OldValue = $this->indirizzo->CurrentValue;
		$this->conformita_urbanistica->CurrentValue = NULL;
		$this->conformita_urbanistica->OldValue = $this->conformita_urbanistica->CurrentValue;
		$this->conformita_catastale->CurrentValue = NULL;
		$this->conformita_catastale->OldValue = $this->conformita_catastale->CurrentValue;
		$this->abitabilita->CurrentValue = NULL;
		$this->abitabilita->OldValue = $this->abitabilita->CurrentValue;
		$this->valore_rif_imposte->CurrentValue = NULL;
		$this->valore_rif_imposte->OldValue = $this->valore_rif_imposte->CurrentValue;
		$this->mq_appartamento->CurrentValue = NULL;
		$this->mq_appartamento->OldValue = $this->mq_appartamento->CurrentValue;
		$this->mq_indipendente->CurrentValue = NULL;
		$this->mq_indipendente->OldValue = $this->mq_indipendente->CurrentValue;
		$this->mq_semi_indipendente->CurrentValue = NULL;
		$this->mq_semi_indipendente->OldValue = $this->mq_semi_indipendente->CurrentValue;
		$this->mq_negozio->CurrentValue = NULL;
		$this->mq_negozio->OldValue = $this->mq_negozio->CurrentValue;
		$this->mq_capannone->CurrentValue = NULL;
		$this->mq_capannone->OldValue = $this->mq_capannone->CurrentValue;
		$this->mq_magazzino->CurrentValue = NULL;
		$this->mq_magazzino->OldValue = $this->mq_magazzino->CurrentValue;
		$this->mq_ufficio->CurrentValue = NULL;
		$this->mq_ufficio->OldValue = $this->mq_ufficio->CurrentValue;
		$this->mq_piano_terra->CurrentValue = NULL;
		$this->mq_piano_terra->OldValue = $this->mq_piano_terra->CurrentValue;
		$this->mq_piano_primo->CurrentValue = NULL;
		$this->mq_piano_primo->OldValue = $this->mq_piano_primo->CurrentValue;
		$this->mq_piano_secondo->CurrentValue = NULL;
		$this->mq_piano_secondo->OldValue = $this->mq_piano_secondo->CurrentValue;
		$this->mq_garage->CurrentValue = NULL;
		$this->mq_garage->OldValue = $this->mq_garage->CurrentValue;
		$this->mq_cantina->CurrentValue = NULL;
		$this->mq_cantina->OldValue = $this->mq_cantina->CurrentValue;
		$this->mq_soffitta_mansarda->CurrentValue = NULL;
		$this->mq_soffitta_mansarda->OldValue = $this->mq_soffitta_mansarda->CurrentValue;
		$this->mq_terreno_giardino->CurrentValue = NULL;
		$this->mq_terreno_giardino->OldValue = $this->mq_terreno_giardino->CurrentValue;
		$this->mq_terrazzi_balconi->CurrentValue = NULL;
		$this->mq_terrazzi_balconi->OldValue = $this->mq_terrazzi_balconi->CurrentValue;
		$this->mq_taverna->CurrentValue = NULL;
		$this->mq_taverna->OldValue = $this->mq_taverna->CurrentValue;
		$this->mq_soppalco->CurrentValue = NULL;
		$this->mq_soppalco->OldValue = $this->mq_soppalco->CurrentValue;
		$this->mq_campo_libero_testo->CurrentValue = NULL;
		$this->mq_campo_libero_testo->OldValue = $this->mq_campo_libero_testo->CurrentValue;
		$this->mq_campo_libero->CurrentValue = NULL;
		$this->mq_campo_libero->OldValue = $this->mq_campo_libero->CurrentValue;
		$this->atto_provenienza->CurrentValue = NULL;
		$this->atto_provenienza->OldValue = $this->atto_provenienza->CurrentValue;
		$this->classe_energetica->CurrentValue = NULL;
		$this->classe_energetica->OldValue = $this->classe_energetica->CurrentValue;
		$this->eventuali_difformita_rilevate->CurrentValue = NULL;
		$this->eventuali_difformita_rilevate->OldValue = $this->eventuali_difformita_rilevate->CurrentValue;
		$this->soluzioni_proposte->CurrentValue = "Catasto:\n\nComune:\n\nAbitabilità:\n\nEventuali annotazioni:";
		$this->note->CurrentValue = NULL;
		$this->note->OldValue = $this->note->CurrentValue;
		$this->tempo_stimato_rogito->CurrentValue = NULL;
		$this->tempo_stimato_rogito->OldValue = $this->tempo_stimato_rogito->CurrentValue;
		$this->created_at->CurrentValue = NULL;
		$this->created_at->OldValue = $this->created_at->CurrentValue;
		$this->relazione_completa->CurrentValue = NULL;
		$this->relazione_completa->OldValue = $this->relazione_completa->CurrentValue;
		$this->data_completamento_relazione->CurrentValue = NULL;
		$this->data_completamento_relazione->OldValue = $this->data_completamento_relazione->CurrentValue;
		$this->user_id->CurrentValue = CurrentUserId();
		$this->user_id->OldValue = CurrentUserId();//$this->user_id->CurrentValue;
		$this->divisioni_id->CurrentValue = ew_ExecuteScalar("SELECT divisioni_id FROM users WHERE id = '".CurrentUserId()."'");
		$this->updated_at->CurrentValue = NULL;
		$this->updated_at->OldValue = $this->updated_at->CurrentValue;
		$this->deleted_at->CurrentValue = NULL;
		$this->deleted_at->OldValue = $this->deleted_at->CurrentValue;
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm;
		if (!$this->proprietari_id->FldIsDetailKey) {
			$this->proprietari_id->setFormValue($objForm->GetValue("x_proprietari_id"));
		}
		if (!$this->stati_pratiche_id->FldIsDetailKey) {
			$this->stati_pratiche_id->setFormValue($objForm->GetValue("x_stati_pratiche_id"));
		}
		if (!$this->agenzia_id->FldIsDetailKey) {
			$this->agenzia_id->setFormValue($objForm->GetValue("x_agenzia_id"));
		}
		if (!$this->data_scadenza_mandato->FldIsDetailKey) {
			$this->data_scadenza_mandato->setFormValue($objForm->GetValue("x_data_scadenza_mandato"));
			$this->data_scadenza_mandato->CurrentValue = ew_UnFormatDateTime($this->data_scadenza_mandato->CurrentValue, 0);
		}
		if (!$this->cod_regione->FldIsDetailKey) {
			$this->cod_regione->setFormValue($objForm->GetValue("x_cod_regione"));
		}
		if (!$this->cod_provincia->FldIsDetailKey) {
			$this->cod_provincia->setFormValue($objForm->GetValue("x_cod_provincia"));
		}
		if (!$this->cod_comune->FldIsDetailKey) {
			$this->cod_comune->setFormValue($objForm->GetValue("x_cod_comune"));
		}
		if (!$this->indirizzo->FldIsDetailKey) {
			$this->indirizzo->setFormValue($objForm->GetValue("x_indirizzo"));
		}
		if (!$this->conformita_urbanistica->FldIsDetailKey) {
			$this->conformita_urbanistica->setFormValue($objForm->GetValue("x_conformita_urbanistica"));
		}
		if (!$this->conformita_catastale->FldIsDetailKey) {
			$this->conformita_catastale->setFormValue($objForm->GetValue("x_conformita_catastale"));
		}
		if (!$this->abitabilita->FldIsDetailKey) {
			$this->abitabilita->setFormValue($objForm->GetValue("x_abitabilita"));
		}
		if (!$this->valore_rif_imposte->FldIsDetailKey) {
			$this->valore_rif_imposte->setFormValue($objForm->GetValue("x_valore_rif_imposte"));
		}
		if (!$this->mq_appartamento->FldIsDetailKey) {
			$this->mq_appartamento->setFormValue($objForm->GetValue("x_mq_appartamento"));
		}
		if (!$this->mq_indipendente->FldIsDetailKey) {
			$this->mq_indipendente->setFormValue($objForm->GetValue("x_mq_indipendente"));
		}
		if (!$this->mq_semi_indipendente->FldIsDetailKey) {
			$this->mq_semi_indipendente->setFormValue($objForm->GetValue("x_mq_semi_indipendente"));
		}
		if (!$this->mq_negozio->FldIsDetailKey) {
			$this->mq_negozio->setFormValue($objForm->GetValue("x_mq_negozio"));
		}
		if (!$this->mq_capannone->FldIsDetailKey) {
			$this->mq_capannone->setFormValue($objForm->GetValue("x_mq_capannone"));
		}
		if (!$this->mq_magazzino->FldIsDetailKey) {
			$this->mq_magazzino->setFormValue($objForm->GetValue("x_mq_magazzino"));
		}
		if (!$this->mq_ufficio->FldIsDetailKey) {
			$this->mq_ufficio->setFormValue($objForm->GetValue("x_mq_ufficio"));
		}
		if (!$this->mq_piano_terra->FldIsDetailKey) {
			$this->mq_piano_terra->setFormValue($objForm->GetValue("x_mq_piano_terra"));
		}
		if (!$this->mq_piano_primo->FldIsDetailKey) {
			$this->mq_piano_primo->setFormValue($objForm->GetValue("x_mq_piano_primo"));
		}
		if (!$this->mq_piano_secondo->FldIsDetailKey) {
			$this->mq_piano_secondo->setFormValue($objForm->GetValue("x_mq_piano_secondo"));
		}
		if (!$this->mq_garage->FldIsDetailKey) {
			$this->mq_garage->setFormValue($objForm->GetValue("x_mq_garage"));
		}
		if (!$this->mq_cantina->FldIsDetailKey) {
			$this->mq_cantina->setFormValue($objForm->GetValue("x_mq_cantina"));
		}
		if (!$this->mq_soffitta_mansarda->FldIsDetailKey) {
			$this->mq_soffitta_mansarda->setFormValue($objForm->GetValue("x_mq_soffitta_mansarda"));
		}
		if (!$this->mq_terreno_giardino->FldIsDetailKey) {
			$this->mq_terreno_giardino->setFormValue($objForm->GetValue("x_mq_terreno_giardino"));
		}
		if (!$this->mq_terrazzi_balconi->FldIsDetailKey) {
			$this->mq_terrazzi_balconi->setFormValue($objForm->GetValue("x_mq_terrazzi_balconi"));
		}
		if (!$this->mq_taverna->FldIsDetailKey) {
			$this->mq_taverna->setFormValue($objForm->GetValue("x_mq_taverna"));
		}
		if (!$this->mq_soppalco->FldIsDetailKey) {
			$this->mq_soppalco->setFormValue($objForm->GetValue("x_mq_soppalco"));
		}
		if (!$this->mq_campo_libero_testo->FldIsDetailKey) {
			$this->mq_campo_libero_testo->setFormValue($objForm->GetValue("x_mq_campo_libero_testo"));
		}
		if (!$this->mq_campo_libero->FldIsDetailKey) {
			$this->mq_campo_libero->setFormValue($objForm->GetValue("x_mq_campo_libero"));
		}
		if (!$this->atto_provenienza->FldIsDetailKey) {
			$this->atto_provenienza->setFormValue($objForm->GetValue("x_atto_provenienza"));
		}
		if (!$this->classe_energetica->FldIsDetailKey) {
			$this->classe_energetica->setFormValue($objForm->GetValue("x_classe_energetica"));
		}
		if (!$this->eventuali_difformita_rilevate->FldIsDetailKey) {
			$this->eventuali_difformita_rilevate->setFormValue($objForm->GetValue("x_eventuali_difformita_rilevate"));
		}
		if (!$this->soluzioni_proposte->FldIsDetailKey) {
			$this->soluzioni_proposte->setFormValue($objForm->GetValue("x_soluzioni_proposte"));
		}
		if (!$this->note->FldIsDetailKey) {
			$this->note->setFormValue($objForm->GetValue("x_note"));
		}
		if (!$this->tempo_stimato_rogito->FldIsDetailKey) {
			$this->tempo_stimato_rogito->setFormValue($objForm->GetValue("x_tempo_stimato_rogito"));
		}
		if (!$this->created_at->FldIsDetailKey) {
			$this->created_at->setFormValue($objForm->GetValue("x_created_at"));
			$this->created_at->CurrentValue = ew_UnFormatDateTime($this->created_at->CurrentValue, 2);
		}
		if (!$this->relazione_completa->FldIsDetailKey) {
			$this->relazione_completa->setFormValue($objForm->GetValue("x_relazione_completa"));
		}
		if (!$this->data_completamento_relazione->FldIsDetailKey) {
			$this->data_completamento_relazione->setFormValue($objForm->GetValue("x_data_completamento_relazione"));
			$this->data_completamento_relazione->CurrentValue = ew_UnFormatDateTime($this->data_completamento_relazione->CurrentValue, 0);
		}
		if (!$this->user_id->FldIsDetailKey) {
			$this->user_id->setFormValue($objForm->GetValue("x_user_id"));
		}
		if (!$this->divisioni_id->FldIsDetailKey) {
			$this->divisioni_id->setFormValue($objForm->GetValue("x_divisioni_id"));
		}
		if (!$this->updated_at->FldIsDetailKey) {
			$this->updated_at->setFormValue($objForm->GetValue("x_updated_at"));
			$this->updated_at->CurrentValue = ew_UnFormatDateTime($this->updated_at->CurrentValue, 0);
		}
		if (!$this->deleted_at->FldIsDetailKey) {
			$this->deleted_at->setFormValue($objForm->GetValue("x_deleted_at"));
			$this->deleted_at->CurrentValue = ew_UnFormatDateTime($this->deleted_at->CurrentValue, 0);
		}
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm;
		$this->LoadOldRecord();
		$this->proprietari_id->CurrentValue = $this->proprietari_id->FormValue;
		$this->stati_pratiche_id->CurrentValue = $this->stati_pratiche_id->FormValue;
		$this->agenzia_id->CurrentValue = $this->agenzia_id->FormValue;
		$this->data_scadenza_mandato->CurrentValue = $this->data_scadenza_mandato->FormValue;
		$this->data_scadenza_mandato->CurrentValue = ew_UnFormatDateTime($this->data_scadenza_mandato->CurrentValue, 0);
		$this->cod_regione->CurrentValue = $this->cod_regione->FormValue;
		$this->cod_provincia->CurrentValue = $this->cod_provincia->FormValue;
		$this->cod_comune->CurrentValue = $this->cod_comune->FormValue;
		$this->indirizzo->CurrentValue = $this->indirizzo->FormValue;
		$this->conformita_urbanistica->CurrentValue = $this->conformita_urbanistica->FormValue;
		$this->conformita_catastale->CurrentValue = $this->conformita_catastale->FormValue;
		$this->abitabilita->CurrentValue = $this->abitabilita->FormValue;
		$this->valore_rif_imposte->CurrentValue = $this->valore_rif_imposte->FormValue;
		$this->mq_appartamento->CurrentValue = $this->mq_appartamento->FormValue;
		$this->mq_indipendente->CurrentValue = $this->mq_indipendente->FormValue;
		$this->mq_semi_indipendente->CurrentValue = $this->mq_semi_indipendente->FormValue;
		$this->mq_negozio->CurrentValue = $this->mq_negozio->FormValue;
		$this->mq_capannone->CurrentValue = $this->mq_capannone->FormValue;
		$this->mq_magazzino->CurrentValue = $this->mq_magazzino->FormValue;
		$this->mq_ufficio->CurrentValue = $this->mq_ufficio->FormValue;
		$this->mq_piano_terra->CurrentValue = $this->mq_piano_terra->FormValue;
		$this->mq_piano_primo->CurrentValue = $this->mq_piano_primo->FormValue;
		$this->mq_piano_secondo->CurrentValue = $this->mq_piano_secondo->FormValue;
		$this->mq_garage->CurrentValue = $this->mq_garage->FormValue;
		$this->mq_cantina->CurrentValue = $this->mq_cantina->FormValue;
		$this->mq_soffitta_mansarda->CurrentValue = $this->mq_soffitta_mansarda->FormValue;
		$this->mq_terreno_giardino->CurrentValue = $this->mq_terreno_giardino->FormValue;
		$this->mq_terrazzi_balconi->CurrentValue = $this->mq_terrazzi_balconi->FormValue;
		$this->mq_taverna->CurrentValue = $this->mq_taverna->FormValue;
		$this->mq_soppalco->CurrentValue = $this->mq_soppalco->FormValue;
		$this->mq_campo_libero_testo->CurrentValue = $this->mq_campo_libero_testo->FormValue;
		$this->mq_campo_libero->CurrentValue = $this->mq_campo_libero->FormValue;
		$this->atto_provenienza->CurrentValue = $this->atto_provenienza->FormValue;
		$this->classe_energetica->CurrentValue = $this->classe_energetica->FormValue;
		$this->eventuali_difformita_rilevate->CurrentValue = $this->eventuali_difformita_rilevate->FormValue;
		$this->soluzioni_proposte->CurrentValue = $this->soluzioni_proposte->FormValue;
		$this->note->CurrentValue = $this->note->FormValue;
		$this->tempo_stimato_rogito->CurrentValue = $this->tempo_stimato_rogito->FormValue;
		$this->created_at->CurrentValue = $this->created_at->FormValue;
		$this->created_at->CurrentValue = ew_UnFormatDateTime($this->created_at->CurrentValue, 2);
		$this->relazione_completa->CurrentValue = $this->relazione_completa->FormValue;
		$this->data_completamento_relazione->CurrentValue = $this->data_completamento_relazione->FormValue;
		$this->data_completamento_relazione->CurrentValue = ew_UnFormatDateTime($this->data_completamento_relazione->CurrentValue, 0);
		$this->user_id->CurrentValue = $this->user_id->FormValue;
		$this->divisioni_id->CurrentValue = $this->divisioni_id->FormValue;
		$this->updated_at->CurrentValue = $this->updated_at->FormValue;
		$this->updated_at->CurrentValue = ew_UnFormatDateTime($this->updated_at->CurrentValue, 0);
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
		$this->proprietari_id->setDbValue($rs->fields('proprietari_id'));
		$this->stati_pratiche_id->setDbValue($rs->fields('stati_pratiche_id'));
		$this->agenzia_id->setDbValue($rs->fields('agenzia_id'));
		$this->data_scadenza_mandato->setDbValue($rs->fields('data_scadenza_mandato'));
		$this->cod_regione->setDbValue($rs->fields('cod_regione'));
		$this->cod_provincia->setDbValue($rs->fields('cod_provincia'));
		$this->cod_comune->setDbValue($rs->fields('cod_comune'));
		$this->indirizzo->setDbValue($rs->fields('indirizzo'));
		$this->conformita_urbanistica->setDbValue($rs->fields('conformita_urbanistica'));
		$this->conformita_catastale->setDbValue($rs->fields('conformita_catastale'));
		$this->abitabilita->setDbValue($rs->fields('abitabilita'));
		$this->valore_rif_imposte->setDbValue($rs->fields('valore_rif_imposte'));
		$this->mq_appartamento->setDbValue($rs->fields('mq_appartamento'));
		$this->mq_indipendente->setDbValue($rs->fields('mq_indipendente'));
		$this->mq_semi_indipendente->setDbValue($rs->fields('mq_semi_indipendente'));
		$this->mq_negozio->setDbValue($rs->fields('mq_negozio'));
		$this->mq_capannone->setDbValue($rs->fields('mq_capannone'));
		$this->mq_magazzino->setDbValue($rs->fields('mq_magazzino'));
		$this->mq_ufficio->setDbValue($rs->fields('mq_ufficio'));
		$this->mq_piano_terra->setDbValue($rs->fields('mq_piano_terra'));
		$this->mq_piano_primo->setDbValue($rs->fields('mq_piano_primo'));
		$this->mq_piano_secondo->setDbValue($rs->fields('mq_piano_secondo'));
		$this->mq_garage->setDbValue($rs->fields('mq_garage'));
		$this->mq_cantina->setDbValue($rs->fields('mq_cantina'));
		$this->mq_soffitta_mansarda->setDbValue($rs->fields('mq_soffitta_mansarda'));
		$this->mq_terreno_giardino->setDbValue($rs->fields('mq_terreno_giardino'));
		$this->mq_terrazzi_balconi->setDbValue($rs->fields('mq_terrazzi_balconi'));
		$this->mq_taverna->setDbValue($rs->fields('mq_taverna'));
		$this->mq_soppalco->setDbValue($rs->fields('mq_soppalco'));
		$this->mq_campo_libero_testo->setDbValue($rs->fields('mq_campo_libero_testo'));
		$this->mq_campo_libero->setDbValue($rs->fields('mq_campo_libero'));
		$this->atto_provenienza->setDbValue($rs->fields('atto_provenienza'));
		$this->classe_energetica->setDbValue($rs->fields('classe_energetica'));
		$this->eventuali_difformita_rilevate->setDbValue($rs->fields('eventuali_difformita_rilevate'));
		$this->soluzioni_proposte->setDbValue($rs->fields('soluzioni_proposte'));
		$this->note->setDbValue($rs->fields('note'));
		$this->tempo_stimato_rogito->setDbValue($rs->fields('tempo_stimato_rogito'));
		$this->created_at->setDbValue($rs->fields('created_at'));
		$this->relazione_completa->setDbValue($rs->fields('relazione_completa'));
		$this->data_completamento_relazione->setDbValue($rs->fields('data_completamento_relazione'));
		$this->user_id->setDbValue($rs->fields('user_id'));
		$this->divisioni_id->setDbValue($rs->fields('divisioni_id'));
		$this->updated_at->setDbValue($rs->fields('updated_at'));
		$this->deleted_at->setDbValue($rs->fields('deleted_at'));
	}

	// Load DbValue from recordset
	function LoadDbValues(&$rs) {
		if (!$rs || !is_array($rs) && $rs->EOF) return;
		$row = is_array($rs) ? $rs : $rs->fields;
		$this->id->DbValue = $row['id'];
		$this->proprietari_id->DbValue = $row['proprietari_id'];
		$this->stati_pratiche_id->DbValue = $row['stati_pratiche_id'];
		$this->agenzia_id->DbValue = $row['agenzia_id'];
		$this->data_scadenza_mandato->DbValue = $row['data_scadenza_mandato'];
		$this->cod_regione->DbValue = $row['cod_regione'];
		$this->cod_provincia->DbValue = $row['cod_provincia'];
		$this->cod_comune->DbValue = $row['cod_comune'];
		$this->indirizzo->DbValue = $row['indirizzo'];
		$this->conformita_urbanistica->DbValue = $row['conformita_urbanistica'];
		$this->conformita_catastale->DbValue = $row['conformita_catastale'];
		$this->abitabilita->DbValue = $row['abitabilita'];
		$this->valore_rif_imposte->DbValue = $row['valore_rif_imposte'];
		$this->mq_appartamento->DbValue = $row['mq_appartamento'];
		$this->mq_indipendente->DbValue = $row['mq_indipendente'];
		$this->mq_semi_indipendente->DbValue = $row['mq_semi_indipendente'];
		$this->mq_negozio->DbValue = $row['mq_negozio'];
		$this->mq_capannone->DbValue = $row['mq_capannone'];
		$this->mq_magazzino->DbValue = $row['mq_magazzino'];
		$this->mq_ufficio->DbValue = $row['mq_ufficio'];
		$this->mq_piano_terra->DbValue = $row['mq_piano_terra'];
		$this->mq_piano_primo->DbValue = $row['mq_piano_primo'];
		$this->mq_piano_secondo->DbValue = $row['mq_piano_secondo'];
		$this->mq_garage->DbValue = $row['mq_garage'];
		$this->mq_cantina->DbValue = $row['mq_cantina'];
		$this->mq_soffitta_mansarda->DbValue = $row['mq_soffitta_mansarda'];
		$this->mq_terreno_giardino->DbValue = $row['mq_terreno_giardino'];
		$this->mq_terrazzi_balconi->DbValue = $row['mq_terrazzi_balconi'];
		$this->mq_taverna->DbValue = $row['mq_taverna'];
		$this->mq_soppalco->DbValue = $row['mq_soppalco'];
		$this->mq_campo_libero_testo->DbValue = $row['mq_campo_libero_testo'];
		$this->mq_campo_libero->DbValue = $row['mq_campo_libero'];
		$this->atto_provenienza->DbValue = $row['atto_provenienza'];
		$this->classe_energetica->DbValue = $row['classe_energetica'];
		$this->eventuali_difformita_rilevate->DbValue = $row['eventuali_difformita_rilevate'];
		$this->soluzioni_proposte->DbValue = $row['soluzioni_proposte'];
		$this->note->DbValue = $row['note'];
		$this->tempo_stimato_rogito->DbValue = $row['tempo_stimato_rogito'];
		$this->created_at->DbValue = $row['created_at'];
		$this->relazione_completa->DbValue = $row['relazione_completa'];
		$this->data_completamento_relazione->DbValue = $row['data_completamento_relazione'];
		$this->user_id->DbValue = $row['user_id'];
		$this->divisioni_id->DbValue = $row['divisioni_id'];
		$this->updated_at->DbValue = $row['updated_at'];
		$this->deleted_at->DbValue = $row['deleted_at'];
	}

	// Load old record
	function LoadOldRecord() {

		// Load key values from Session
		$bValidKey = TRUE;
		if (strval($this->getKey("id")) <> "")
			$this->id->CurrentValue = $this->getKey("id"); // id
		else
			$bValidKey = FALSE;

		// Load old recordset
		if ($bValidKey) {
			$this->CurrentFilter = $this->KeyFilter();
			$sSql = $this->SQL();
			$conn = &$this->Connection();
			$this->OldRecordset = ew_LoadRecordset($sSql, $conn);
			$this->LoadRowValues($this->OldRecordset); // Load row values
		} else {
			$this->OldRecordset = NULL;
		}
		return $bValidKey;
	}

	// Render row values based on field settings
	function RenderRow() {
		global $Security, $Language, $gsLanguage;

		// Initialize URLs
		// Call Row_Rendering event

		$this->Row_Rendering();

		// Common render codes for all row types
		// id
		// proprietari_id
		// stati_pratiche_id
		// agenzia_id
		// data_scadenza_mandato
		// cod_regione
		// cod_provincia
		// cod_comune
		// indirizzo
		// conformita_urbanistica
		// conformita_catastale
		// abitabilita
		// valore_rif_imposte
		// mq_appartamento
		// mq_indipendente
		// mq_semi_indipendente
		// mq_negozio
		// mq_capannone
		// mq_magazzino
		// mq_ufficio
		// mq_piano_terra
		// mq_piano_primo
		// mq_piano_secondo
		// mq_garage
		// mq_cantina
		// mq_soffitta_mansarda
		// mq_terreno_giardino
		// mq_terrazzi_balconi
		// mq_taverna
		// mq_soppalco
		// mq_campo_libero_testo
		// mq_campo_libero
		// atto_provenienza
		// classe_energetica
		// eventuali_difformita_rilevate
		// soluzioni_proposte
		// note
		// tempo_stimato_rogito
		// created_at
		// relazione_completa
		// data_completamento_relazione
		// user_id
		// divisioni_id
		// updated_at
		// deleted_at

		if ($this->RowType == EW_ROWTYPE_VIEW) { // View row

		// id
		$this->id->ViewValue = $this->id->CurrentValue;
		$this->id->ViewCustomAttributes = "";

		// proprietari_id
		if (strval($this->proprietari_id->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->proprietari_id->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `nominativo` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `proprietari`";
		$sWhereWrk = "";
		$this->proprietari_id->LookupFilters = array();
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->proprietari_id, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
		$sSqlWrk .= " ORDER BY `nominativo`";
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->proprietari_id->ViewValue = $this->proprietari_id->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->proprietari_id->ViewValue = $this->proprietari_id->CurrentValue;
			}
		} else {
			$this->proprietari_id->ViewValue = NULL;
		}
		$this->proprietari_id->ViewCustomAttributes = "";

		// stati_pratiche_id
		if (strval($this->stati_pratiche_id->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->stati_pratiche_id->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `titolo` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `stati_pratiche`";
		$sWhereWrk = "";
		$this->stati_pratiche_id->LookupFilters = array();
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->stati_pratiche_id, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
		$sSqlWrk .= " ORDER BY `order`";
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->stati_pratiche_id->ViewValue = $this->stati_pratiche_id->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->stati_pratiche_id->ViewValue = $this->stati_pratiche_id->CurrentValue;
			}
		} else {
			$this->stati_pratiche_id->ViewValue = NULL;
		}
		$this->stati_pratiche_id->ViewCustomAttributes = "";

		// agenzia_id
		if (strval($this->agenzia_id->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->agenzia_id->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `name` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `users`";
		$sWhereWrk = "";
		$this->agenzia_id->LookupFilters = array();
		$lookuptblfilter = "`group_id` = 3";
		ew_AddFilter($sWhereWrk, $lookuptblfilter);
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->agenzia_id, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->agenzia_id->ViewValue = $this->agenzia_id->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->agenzia_id->ViewValue = $this->agenzia_id->CurrentValue;
			}
		} else {
			$this->agenzia_id->ViewValue = NULL;
		}
		$this->agenzia_id->ViewCustomAttributes = "";

		// data_scadenza_mandato
		$this->data_scadenza_mandato->ViewValue = $this->data_scadenza_mandato->CurrentValue;
		$this->data_scadenza_mandato->ViewValue = ew_FormatDateTime($this->data_scadenza_mandato->ViewValue, 0);
		$this->data_scadenza_mandato->ViewCustomAttributes = "";

		// cod_regione
		if (strval($this->cod_regione->CurrentValue) <> "") {
			$sFilterWrk = "`cod_regione`" . ew_SearchString("=", $this->cod_regione->CurrentValue, EW_DATATYPE_STRING, "");
		$sSqlWrk = "SELECT `cod_regione`, `regione` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `regioni`";
		$sWhereWrk = "";
		$this->cod_regione->LookupFilters = array();
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->cod_regione, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->cod_regione->ViewValue = $this->cod_regione->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->cod_regione->ViewValue = $this->cod_regione->CurrentValue;
			}
		} else {
			$this->cod_regione->ViewValue = NULL;
		}
		$this->cod_regione->ViewCustomAttributes = "";

		// cod_provincia
		if (strval($this->cod_provincia->CurrentValue) <> "") {
			$sFilterWrk = "`cod_provincia`" . ew_SearchString("=", $this->cod_provincia->CurrentValue, EW_DATATYPE_STRING, "");
		$sSqlWrk = "SELECT `cod_provincia`, `provincia` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `province`";
		$sWhereWrk = "";
		$this->cod_provincia->LookupFilters = array();
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->cod_provincia, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->cod_provincia->ViewValue = $this->cod_provincia->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->cod_provincia->ViewValue = $this->cod_provincia->CurrentValue;
			}
		} else {
			$this->cod_provincia->ViewValue = NULL;
		}
		$this->cod_provincia->ViewCustomAttributes = "";

		// cod_comune
		if (strval($this->cod_comune->CurrentValue) <> "") {
			$sFilterWrk = "`cod_comune`" . ew_SearchString("=", $this->cod_comune->CurrentValue, EW_DATATYPE_STRING, "");
		$sSqlWrk = "SELECT `cod_comune`, `comune` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `comuni`";
		$sWhereWrk = "";
		$this->cod_comune->LookupFilters = array();
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->cod_comune, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
		$sSqlWrk .= " ORDER BY `comune`";
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->cod_comune->ViewValue = $this->cod_comune->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->cod_comune->ViewValue = $this->cod_comune->CurrentValue;
			}
		} else {
			$this->cod_comune->ViewValue = NULL;
		}
		$this->cod_comune->ViewCustomAttributes = "";

		// indirizzo
		$this->indirizzo->ViewValue = $this->indirizzo->CurrentValue;
		$this->indirizzo->ViewCustomAttributes = "";

		// conformita_urbanistica
		if (strval($this->conformita_urbanistica->CurrentValue) <> "") {
			$this->conformita_urbanistica->ViewValue = $this->conformita_urbanistica->OptionCaption($this->conformita_urbanistica->CurrentValue);
		} else {
			$this->conformita_urbanistica->ViewValue = NULL;
		}
		$this->conformita_urbanistica->ViewCustomAttributes = "";

		// conformita_catastale
		if (strval($this->conformita_catastale->CurrentValue) <> "") {
			$this->conformita_catastale->ViewValue = $this->conformita_catastale->OptionCaption($this->conformita_catastale->CurrentValue);
		} else {
			$this->conformita_catastale->ViewValue = NULL;
		}
		$this->conformita_catastale->ViewCustomAttributes = "";

		// abitabilita
		if (strval($this->abitabilita->CurrentValue) <> "") {
			$this->abitabilita->ViewValue = $this->abitabilita->OptionCaption($this->abitabilita->CurrentValue);
		} else {
			$this->abitabilita->ViewValue = NULL;
		}
		$this->abitabilita->ViewCustomAttributes = "";

		// valore_rif_imposte
		$this->valore_rif_imposte->ViewValue = $this->valore_rif_imposte->CurrentValue;
		$this->valore_rif_imposte->ViewCustomAttributes = "";

		// mq_appartamento
		$this->mq_appartamento->ViewValue = $this->mq_appartamento->CurrentValue;
		$this->mq_appartamento->ViewCustomAttributes = "";

		// mq_indipendente
		$this->mq_indipendente->ViewValue = $this->mq_indipendente->CurrentValue;
		$this->mq_indipendente->ViewCustomAttributes = "";

		// mq_semi_indipendente
		$this->mq_semi_indipendente->ViewValue = $this->mq_semi_indipendente->CurrentValue;
		$this->mq_semi_indipendente->ViewCustomAttributes = "";

		// mq_negozio
		$this->mq_negozio->ViewValue = $this->mq_negozio->CurrentValue;
		$this->mq_negozio->ViewCustomAttributes = "";

		// mq_capannone
		$this->mq_capannone->ViewValue = $this->mq_capannone->CurrentValue;
		$this->mq_capannone->ViewCustomAttributes = "";

		// mq_magazzino
		$this->mq_magazzino->ViewValue = $this->mq_magazzino->CurrentValue;
		$this->mq_magazzino->ViewCustomAttributes = "";

		// mq_ufficio
		$this->mq_ufficio->ViewValue = $this->mq_ufficio->CurrentValue;
		$this->mq_ufficio->ViewCustomAttributes = "";

		// mq_piano_terra
		$this->mq_piano_terra->ViewValue = $this->mq_piano_terra->CurrentValue;
		$this->mq_piano_terra->ViewCustomAttributes = "";

		// mq_piano_primo
		$this->mq_piano_primo->ViewValue = $this->mq_piano_primo->CurrentValue;
		$this->mq_piano_primo->ViewCustomAttributes = "";

		// mq_piano_secondo
		$this->mq_piano_secondo->ViewValue = $this->mq_piano_secondo->CurrentValue;
		$this->mq_piano_secondo->ViewCustomAttributes = "";

		// mq_garage
		$this->mq_garage->ViewValue = $this->mq_garage->CurrentValue;
		$this->mq_garage->ViewCustomAttributes = "";

		// mq_cantina
		$this->mq_cantina->ViewValue = $this->mq_cantina->CurrentValue;
		$this->mq_cantina->ViewCustomAttributes = "";

		// mq_soffitta_mansarda
		$this->mq_soffitta_mansarda->ViewValue = $this->mq_soffitta_mansarda->CurrentValue;
		$this->mq_soffitta_mansarda->ViewCustomAttributes = "";

		// mq_terreno_giardino
		$this->mq_terreno_giardino->ViewValue = $this->mq_terreno_giardino->CurrentValue;
		$this->mq_terreno_giardino->ViewCustomAttributes = "";

		// mq_terrazzi_balconi
		$this->mq_terrazzi_balconi->ViewValue = $this->mq_terrazzi_balconi->CurrentValue;
		$this->mq_terrazzi_balconi->ViewCustomAttributes = "";

		// mq_taverna
		$this->mq_taverna->ViewValue = $this->mq_taverna->CurrentValue;
		$this->mq_taverna->ViewCustomAttributes = "";

		// mq_soppalco
		$this->mq_soppalco->ViewValue = $this->mq_soppalco->CurrentValue;
		$this->mq_soppalco->ViewCustomAttributes = "";

		// mq_campo_libero_testo
		$this->mq_campo_libero_testo->ViewValue = $this->mq_campo_libero_testo->CurrentValue;
		$this->mq_campo_libero_testo->ViewCustomAttributes = "";

		// mq_campo_libero
		$this->mq_campo_libero->ViewValue = $this->mq_campo_libero->CurrentValue;
		$this->mq_campo_libero->ViewCustomAttributes = "";

		// atto_provenienza
		if (strval($this->atto_provenienza->CurrentValue) <> "") {
			$this->atto_provenienza->ViewValue = $this->atto_provenienza->OptionCaption($this->atto_provenienza->CurrentValue);
		} else {
			$this->atto_provenienza->ViewValue = NULL;
		}
		$this->atto_provenienza->ViewCustomAttributes = "";

		// classe_energetica
		$this->classe_energetica->ViewValue = $this->classe_energetica->CurrentValue;
		$this->classe_energetica->ViewCustomAttributes = "";

		// eventuali_difformita_rilevate
		$this->eventuali_difformita_rilevate->ViewValue = $this->eventuali_difformita_rilevate->CurrentValue;
		$this->eventuali_difformita_rilevate->ViewCustomAttributes = "";

		// soluzioni_proposte
		$this->soluzioni_proposte->ViewValue = $this->soluzioni_proposte->CurrentValue;
		$this->soluzioni_proposte->ViewCustomAttributes = "";

		// note
		$this->note->ViewValue = $this->note->CurrentValue;
		$this->note->ViewCustomAttributes = "";

		// tempo_stimato_rogito
		$this->tempo_stimato_rogito->ViewValue = $this->tempo_stimato_rogito->CurrentValue;
		$this->tempo_stimato_rogito->ViewCustomAttributes = "";

		// created_at
		$this->created_at->ViewValue = $this->created_at->CurrentValue;
		$this->created_at->ViewValue = ew_FormatDateTime($this->created_at->ViewValue, 2);
		$this->created_at->ViewCustomAttributes = "";

		// relazione_completa
		if (strval($this->relazione_completa->CurrentValue) <> "") {
			$this->relazione_completa->ViewValue = $this->relazione_completa->OptionCaption($this->relazione_completa->CurrentValue);
		} else {
			$this->relazione_completa->ViewValue = NULL;
		}
		$this->relazione_completa->ViewCustomAttributes = "";

		// data_completamento_relazione
		$this->data_completamento_relazione->ViewValue = $this->data_completamento_relazione->CurrentValue;
		$this->data_completamento_relazione->ViewValue = ew_FormatDateTime($this->data_completamento_relazione->ViewValue, 0);
		$this->data_completamento_relazione->ViewCustomAttributes = "";

		// user_id
		if (strval($this->user_id->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->user_id->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `name` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `users`";
		$sWhereWrk = "";
		$this->user_id->LookupFilters = array();
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->user_id, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->user_id->ViewValue = $this->user_id->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->user_id->ViewValue = $this->user_id->CurrentValue;
			}
		} else {
			$this->user_id->ViewValue = NULL;
		}
		$this->user_id->ViewCustomAttributes = "";

		// divisioni_id
		if (strval($this->divisioni_id->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->divisioni_id->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `denominazione` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `divisioni`";
		$sWhereWrk = "";
		$this->divisioni_id->LookupFilters = array();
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

		// updated_at
		$this->updated_at->ViewValue = $this->updated_at->CurrentValue;
		$this->updated_at->ViewValue = ew_FormatDateTime($this->updated_at->ViewValue, 0);
		$this->updated_at->ViewCustomAttributes = "";

		// deleted_at
		$this->deleted_at->ViewValue = $this->deleted_at->CurrentValue;
		$this->deleted_at->ViewValue = ew_FormatDateTime($this->deleted_at->ViewValue, 0);
		$this->deleted_at->ViewCustomAttributes = "";

			// proprietari_id
			$this->proprietari_id->LinkCustomAttributes = "";
			$this->proprietari_id->HrefValue = "";
			$this->proprietari_id->TooltipValue = "";

			// stati_pratiche_id
			$this->stati_pratiche_id->LinkCustomAttributes = "";
			$this->stati_pratiche_id->HrefValue = "";
			$this->stati_pratiche_id->TooltipValue = "";

			// agenzia_id
			$this->agenzia_id->LinkCustomAttributes = "";
			$this->agenzia_id->HrefValue = "";
			$this->agenzia_id->TooltipValue = "";

			// data_scadenza_mandato
			$this->data_scadenza_mandato->LinkCustomAttributes = "";
			$this->data_scadenza_mandato->HrefValue = "";
			$this->data_scadenza_mandato->TooltipValue = "";

			// cod_regione
			$this->cod_regione->LinkCustomAttributes = "";
			$this->cod_regione->HrefValue = "";
			$this->cod_regione->TooltipValue = "";

			// cod_provincia
			$this->cod_provincia->LinkCustomAttributes = "";
			$this->cod_provincia->HrefValue = "";
			$this->cod_provincia->TooltipValue = "";

			// cod_comune
			$this->cod_comune->LinkCustomAttributes = "";
			$this->cod_comune->HrefValue = "";
			$this->cod_comune->TooltipValue = "";

			// indirizzo
			$this->indirizzo->LinkCustomAttributes = "";
			$this->indirizzo->HrefValue = "";
			$this->indirizzo->TooltipValue = "";

			// conformita_urbanistica
			$this->conformita_urbanistica->LinkCustomAttributes = "";
			$this->conformita_urbanistica->HrefValue = "";
			$this->conformita_urbanistica->TooltipValue = "";

			// conformita_catastale
			$this->conformita_catastale->LinkCustomAttributes = "";
			$this->conformita_catastale->HrefValue = "";
			$this->conformita_catastale->TooltipValue = "";

			// abitabilita
			$this->abitabilita->LinkCustomAttributes = "";
			$this->abitabilita->HrefValue = "";
			$this->abitabilita->TooltipValue = "";

			// valore_rif_imposte
			$this->valore_rif_imposte->LinkCustomAttributes = "";
			$this->valore_rif_imposte->HrefValue = "";
			$this->valore_rif_imposte->TooltipValue = "";

			// mq_appartamento
			$this->mq_appartamento->LinkCustomAttributes = "";
			$this->mq_appartamento->HrefValue = "";
			$this->mq_appartamento->TooltipValue = "";

			// mq_indipendente
			$this->mq_indipendente->LinkCustomAttributes = "";
			$this->mq_indipendente->HrefValue = "";
			$this->mq_indipendente->TooltipValue = "";

			// mq_semi_indipendente
			$this->mq_semi_indipendente->LinkCustomAttributes = "";
			$this->mq_semi_indipendente->HrefValue = "";
			$this->mq_semi_indipendente->TooltipValue = "";

			// mq_negozio
			$this->mq_negozio->LinkCustomAttributes = "";
			$this->mq_negozio->HrefValue = "";
			$this->mq_negozio->TooltipValue = "";

			// mq_capannone
			$this->mq_capannone->LinkCustomAttributes = "";
			$this->mq_capannone->HrefValue = "";
			$this->mq_capannone->TooltipValue = "";

			// mq_magazzino
			$this->mq_magazzino->LinkCustomAttributes = "";
			$this->mq_magazzino->HrefValue = "";
			$this->mq_magazzino->TooltipValue = "";

			// mq_ufficio
			$this->mq_ufficio->LinkCustomAttributes = "";
			$this->mq_ufficio->HrefValue = "";
			$this->mq_ufficio->TooltipValue = "";

			// mq_piano_terra
			$this->mq_piano_terra->LinkCustomAttributes = "";
			$this->mq_piano_terra->HrefValue = "";
			$this->mq_piano_terra->TooltipValue = "";

			// mq_piano_primo
			$this->mq_piano_primo->LinkCustomAttributes = "";
			$this->mq_piano_primo->HrefValue = "";
			$this->mq_piano_primo->TooltipValue = "";

			// mq_piano_secondo
			$this->mq_piano_secondo->LinkCustomAttributes = "";
			$this->mq_piano_secondo->HrefValue = "";
			$this->mq_piano_secondo->TooltipValue = "";

			// mq_garage
			$this->mq_garage->LinkCustomAttributes = "";
			$this->mq_garage->HrefValue = "";
			$this->mq_garage->TooltipValue = "";

			// mq_cantina
			$this->mq_cantina->LinkCustomAttributes = "";
			$this->mq_cantina->HrefValue = "";
			$this->mq_cantina->TooltipValue = "";

			// mq_soffitta_mansarda
			$this->mq_soffitta_mansarda->LinkCustomAttributes = "";
			$this->mq_soffitta_mansarda->HrefValue = "";
			$this->mq_soffitta_mansarda->TooltipValue = "";

			// mq_terreno_giardino
			$this->mq_terreno_giardino->LinkCustomAttributes = "";
			$this->mq_terreno_giardino->HrefValue = "";
			$this->mq_terreno_giardino->TooltipValue = "";

			// mq_terrazzi_balconi
			$this->mq_terrazzi_balconi->LinkCustomAttributes = "";
			$this->mq_terrazzi_balconi->HrefValue = "";
			$this->mq_terrazzi_balconi->TooltipValue = "";

			// mq_taverna
			$this->mq_taverna->LinkCustomAttributes = "";
			$this->mq_taverna->HrefValue = "";
			$this->mq_taverna->TooltipValue = "";

			// mq_soppalco
			$this->mq_soppalco->LinkCustomAttributes = "";
			$this->mq_soppalco->HrefValue = "";
			$this->mq_soppalco->TooltipValue = "";

			// mq_campo_libero_testo
			$this->mq_campo_libero_testo->LinkCustomAttributes = "";
			$this->mq_campo_libero_testo->HrefValue = "";
			$this->mq_campo_libero_testo->TooltipValue = "";

			// mq_campo_libero
			$this->mq_campo_libero->LinkCustomAttributes = "";
			$this->mq_campo_libero->HrefValue = "";
			$this->mq_campo_libero->TooltipValue = "";

			// atto_provenienza
			$this->atto_provenienza->LinkCustomAttributes = "";
			$this->atto_provenienza->HrefValue = "";
			$this->atto_provenienza->TooltipValue = "";

			// classe_energetica
			$this->classe_energetica->LinkCustomAttributes = "";
			$this->classe_energetica->HrefValue = "";
			$this->classe_energetica->TooltipValue = "";

			// eventuali_difformita_rilevate
			$this->eventuali_difformita_rilevate->LinkCustomAttributes = "";
			$this->eventuali_difformita_rilevate->HrefValue = "";
			$this->eventuali_difformita_rilevate->TooltipValue = "";

			// soluzioni_proposte
			$this->soluzioni_proposte->LinkCustomAttributes = "";
			$this->soluzioni_proposte->HrefValue = "";
			$this->soluzioni_proposte->TooltipValue = "";

			// note
			$this->note->LinkCustomAttributes = "";
			$this->note->HrefValue = "";
			$this->note->TooltipValue = "";

			// tempo_stimato_rogito
			$this->tempo_stimato_rogito->LinkCustomAttributes = "";
			$this->tempo_stimato_rogito->HrefValue = "";
			$this->tempo_stimato_rogito->TooltipValue = "";

			// created_at
			$this->created_at->LinkCustomAttributes = "";
			$this->created_at->HrefValue = "";
			$this->created_at->TooltipValue = "";

			// relazione_completa
			$this->relazione_completa->LinkCustomAttributes = "";
			$this->relazione_completa->HrefValue = "";
			$this->relazione_completa->TooltipValue = "";

			// data_completamento_relazione
			$this->data_completamento_relazione->LinkCustomAttributes = "";
			$this->data_completamento_relazione->HrefValue = "";
			$this->data_completamento_relazione->TooltipValue = "";

			// user_id
			$this->user_id->LinkCustomAttributes = "";
			$this->user_id->HrefValue = "";
			$this->user_id->TooltipValue = "";

			// divisioni_id
			$this->divisioni_id->LinkCustomAttributes = "";
			$this->divisioni_id->HrefValue = "";
			$this->divisioni_id->TooltipValue = "";

			// updated_at
			$this->updated_at->LinkCustomAttributes = "";
			$this->updated_at->HrefValue = "";
			$this->updated_at->TooltipValue = "";

			// deleted_at
			$this->deleted_at->LinkCustomAttributes = "";
			$this->deleted_at->HrefValue = "";
			$this->deleted_at->TooltipValue = "";
		} elseif ($this->RowType == EW_ROWTYPE_ADD) { // Add row

			// proprietari_id
			$this->proprietari_id->EditAttrs["class"] = "form-control";
			$this->proprietari_id->EditCustomAttributes = "";
			if (trim(strval($this->proprietari_id->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->proprietari_id->CurrentValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `nominativo` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `proprietari`";
			$sWhereWrk = "";
			$this->proprietari_id->LookupFilters = array();
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->proprietari_id, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$sSqlWrk .= " ORDER BY `nominativo`";
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			$this->proprietari_id->EditValue = $arwrk;

			// stati_pratiche_id
			$this->stati_pratiche_id->EditAttrs["class"] = "form-control";
			$this->stati_pratiche_id->EditCustomAttributes = "";
			if (trim(strval($this->stati_pratiche_id->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->stati_pratiche_id->CurrentValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `titolo` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `stati_pratiche`";
			$sWhereWrk = "";
			$this->stati_pratiche_id->LookupFilters = array();
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->stati_pratiche_id, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$sSqlWrk .= " ORDER BY `order`";
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			$this->stati_pratiche_id->EditValue = $arwrk;

			// agenzia_id
			$this->agenzia_id->EditAttrs["class"] = "form-control";
			$this->agenzia_id->EditCustomAttributes = "";
			if (trim(strval($this->agenzia_id->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->agenzia_id->CurrentValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `name` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `users`";
			$sWhereWrk = "";
			$this->agenzia_id->LookupFilters = array();
			$lookuptblfilter = "`group_id` = 3";
			ew_AddFilter($sWhereWrk, $lookuptblfilter);
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			if (!$GLOBALS["pratiche"]->UserIDAllow("add")) $sWhereWrk = $GLOBALS["users"]->AddUserIDFilter($sWhereWrk);
			$this->Lookup_Selecting($this->agenzia_id, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			$this->agenzia_id->EditValue = $arwrk;

			// data_scadenza_mandato
			$this->data_scadenza_mandato->EditAttrs["class"] = "form-control";
			$this->data_scadenza_mandato->EditCustomAttributes = "";
			$this->data_scadenza_mandato->EditValue = ew_HtmlEncode(ew_FormatDateTime($this->data_scadenza_mandato->CurrentValue, 8));
			$this->data_scadenza_mandato->PlaceHolder = ew_RemoveHtml($this->data_scadenza_mandato->FldCaption());

			// cod_regione
			$this->cod_regione->EditAttrs["class"] = "form-control";
			$this->cod_regione->EditCustomAttributes = "";
			if (trim(strval($this->cod_regione->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`cod_regione`" . ew_SearchString("=", $this->cod_regione->CurrentValue, EW_DATATYPE_STRING, "");
			}
			$sSqlWrk = "SELECT `cod_regione`, `regione` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `regioni`";
			$sWhereWrk = "";
			$this->cod_regione->LookupFilters = array();
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->cod_regione, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			$this->cod_regione->EditValue = $arwrk;

			// cod_provincia
			$this->cod_provincia->EditAttrs["class"] = "form-control";
			$this->cod_provincia->EditCustomAttributes = "";
			if (trim(strval($this->cod_provincia->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`cod_provincia`" . ew_SearchString("=", $this->cod_provincia->CurrentValue, EW_DATATYPE_STRING, "");
			}
			$sSqlWrk = "SELECT `cod_provincia`, `provincia` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, `cod_regione` AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `province`";
			$sWhereWrk = "";
			$this->cod_provincia->LookupFilters = array();
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->cod_provincia, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			$this->cod_provincia->EditValue = $arwrk;

			// cod_comune
			$this->cod_comune->EditAttrs["class"] = "form-control";
			$this->cod_comune->EditCustomAttributes = "";
			if (trim(strval($this->cod_comune->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`cod_comune`" . ew_SearchString("=", $this->cod_comune->CurrentValue, EW_DATATYPE_STRING, "");
			}
			$sSqlWrk = "SELECT `cod_comune`, `comune` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, `cod_provincia` AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `comuni`";
			$sWhereWrk = "";
			$this->cod_comune->LookupFilters = array();
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->cod_comune, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$sSqlWrk .= " ORDER BY `comune`";
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			$this->cod_comune->EditValue = $arwrk;

			// indirizzo
			$this->indirizzo->EditAttrs["class"] = "form-control";
			$this->indirizzo->EditCustomAttributes = "";
			$this->indirizzo->EditValue = ew_HtmlEncode($this->indirizzo->CurrentValue);
			$this->indirizzo->PlaceHolder = ew_RemoveHtml($this->indirizzo->FldCaption());

			// conformita_urbanistica
			$this->conformita_urbanistica->EditCustomAttributes = "";
			$this->conformita_urbanistica->EditValue = $this->conformita_urbanistica->Options(FALSE);

			// conformita_catastale
			$this->conformita_catastale->EditCustomAttributes = "";
			$this->conformita_catastale->EditValue = $this->conformita_catastale->Options(FALSE);

			// abitabilita
			$this->abitabilita->EditCustomAttributes = "";
			$this->abitabilita->EditValue = $this->abitabilita->Options(FALSE);

			// valore_rif_imposte
			$this->valore_rif_imposte->EditAttrs["class"] = "form-control";
			$this->valore_rif_imposte->EditCustomAttributes = "";
			$this->valore_rif_imposte->EditValue = ew_HtmlEncode($this->valore_rif_imposte->CurrentValue);
			$this->valore_rif_imposte->PlaceHolder = ew_RemoveHtml($this->valore_rif_imposte->FldCaption());

			// mq_appartamento
			$this->mq_appartamento->EditAttrs["class"] = "form-control";
			$this->mq_appartamento->EditCustomAttributes = "";
			$this->mq_appartamento->EditValue = ew_HtmlEncode($this->mq_appartamento->CurrentValue);
			$this->mq_appartamento->PlaceHolder = ew_RemoveHtml($this->mq_appartamento->FldCaption());

			// mq_indipendente
			$this->mq_indipendente->EditAttrs["class"] = "form-control";
			$this->mq_indipendente->EditCustomAttributes = "";
			$this->mq_indipendente->EditValue = ew_HtmlEncode($this->mq_indipendente->CurrentValue);
			$this->mq_indipendente->PlaceHolder = ew_RemoveHtml($this->mq_indipendente->FldCaption());

			// mq_semi_indipendente
			$this->mq_semi_indipendente->EditAttrs["class"] = "form-control";
			$this->mq_semi_indipendente->EditCustomAttributes = "";
			$this->mq_semi_indipendente->EditValue = ew_HtmlEncode($this->mq_semi_indipendente->CurrentValue);
			$this->mq_semi_indipendente->PlaceHolder = ew_RemoveHtml($this->mq_semi_indipendente->FldCaption());

			// mq_negozio
			$this->mq_negozio->EditAttrs["class"] = "form-control";
			$this->mq_negozio->EditCustomAttributes = "";
			$this->mq_negozio->EditValue = ew_HtmlEncode($this->mq_negozio->CurrentValue);
			$this->mq_negozio->PlaceHolder = ew_RemoveHtml($this->mq_negozio->FldCaption());

			// mq_capannone
			$this->mq_capannone->EditAttrs["class"] = "form-control";
			$this->mq_capannone->EditCustomAttributes = "";
			$this->mq_capannone->EditValue = ew_HtmlEncode($this->mq_capannone->CurrentValue);
			$this->mq_capannone->PlaceHolder = ew_RemoveHtml($this->mq_capannone->FldCaption());

			// mq_magazzino
			$this->mq_magazzino->EditAttrs["class"] = "form-control";
			$this->mq_magazzino->EditCustomAttributes = "";
			$this->mq_magazzino->EditValue = ew_HtmlEncode($this->mq_magazzino->CurrentValue);
			$this->mq_magazzino->PlaceHolder = ew_RemoveHtml($this->mq_magazzino->FldCaption());

			// mq_ufficio
			$this->mq_ufficio->EditAttrs["class"] = "form-control";
			$this->mq_ufficio->EditCustomAttributes = "";
			$this->mq_ufficio->EditValue = ew_HtmlEncode($this->mq_ufficio->CurrentValue);
			$this->mq_ufficio->PlaceHolder = ew_RemoveHtml($this->mq_ufficio->FldCaption());

			// mq_piano_terra
			$this->mq_piano_terra->EditAttrs["class"] = "form-control";
			$this->mq_piano_terra->EditCustomAttributes = "";
			$this->mq_piano_terra->EditValue = ew_HtmlEncode($this->mq_piano_terra->CurrentValue);
			$this->mq_piano_terra->PlaceHolder = ew_RemoveHtml($this->mq_piano_terra->FldCaption());

			// mq_piano_primo
			$this->mq_piano_primo->EditAttrs["class"] = "form-control";
			$this->mq_piano_primo->EditCustomAttributes = "";
			$this->mq_piano_primo->EditValue = ew_HtmlEncode($this->mq_piano_primo->CurrentValue);
			$this->mq_piano_primo->PlaceHolder = ew_RemoveHtml($this->mq_piano_primo->FldCaption());

			// mq_piano_secondo
			$this->mq_piano_secondo->EditAttrs["class"] = "form-control";
			$this->mq_piano_secondo->EditCustomAttributes = "";
			$this->mq_piano_secondo->EditValue = ew_HtmlEncode($this->mq_piano_secondo->CurrentValue);
			$this->mq_piano_secondo->PlaceHolder = ew_RemoveHtml($this->mq_piano_secondo->FldCaption());

			// mq_garage
			$this->mq_garage->EditAttrs["class"] = "form-control";
			$this->mq_garage->EditCustomAttributes = "";
			$this->mq_garage->EditValue = ew_HtmlEncode($this->mq_garage->CurrentValue);
			$this->mq_garage->PlaceHolder = ew_RemoveHtml($this->mq_garage->FldCaption());

			// mq_cantina
			$this->mq_cantina->EditAttrs["class"] = "form-control";
			$this->mq_cantina->EditCustomAttributes = "";
			$this->mq_cantina->EditValue = ew_HtmlEncode($this->mq_cantina->CurrentValue);
			$this->mq_cantina->PlaceHolder = ew_RemoveHtml($this->mq_cantina->FldCaption());

			// mq_soffitta_mansarda
			$this->mq_soffitta_mansarda->EditAttrs["class"] = "form-control";
			$this->mq_soffitta_mansarda->EditCustomAttributes = "";
			$this->mq_soffitta_mansarda->EditValue = ew_HtmlEncode($this->mq_soffitta_mansarda->CurrentValue);
			$this->mq_soffitta_mansarda->PlaceHolder = ew_RemoveHtml($this->mq_soffitta_mansarda->FldCaption());

			// mq_terreno_giardino
			$this->mq_terreno_giardino->EditAttrs["class"] = "form-control";
			$this->mq_terreno_giardino->EditCustomAttributes = "";
			$this->mq_terreno_giardino->EditValue = ew_HtmlEncode($this->mq_terreno_giardino->CurrentValue);
			$this->mq_terreno_giardino->PlaceHolder = ew_RemoveHtml($this->mq_terreno_giardino->FldCaption());

			// mq_terrazzi_balconi
			$this->mq_terrazzi_balconi->EditAttrs["class"] = "form-control";
			$this->mq_terrazzi_balconi->EditCustomAttributes = "";
			$this->mq_terrazzi_balconi->EditValue = ew_HtmlEncode($this->mq_terrazzi_balconi->CurrentValue);
			$this->mq_terrazzi_balconi->PlaceHolder = ew_RemoveHtml($this->mq_terrazzi_balconi->FldCaption());

			// mq_taverna
			$this->mq_taverna->EditAttrs["class"] = "form-control";
			$this->mq_taverna->EditCustomAttributes = "";
			$this->mq_taverna->EditValue = ew_HtmlEncode($this->mq_taverna->CurrentValue);
			$this->mq_taverna->PlaceHolder = ew_RemoveHtml($this->mq_taverna->FldCaption());

			// mq_soppalco
			$this->mq_soppalco->EditAttrs["class"] = "form-control";
			$this->mq_soppalco->EditCustomAttributes = "";
			$this->mq_soppalco->EditValue = ew_HtmlEncode($this->mq_soppalco->CurrentValue);
			$this->mq_soppalco->PlaceHolder = ew_RemoveHtml($this->mq_soppalco->FldCaption());

			// mq_campo_libero_testo
			$this->mq_campo_libero_testo->EditAttrs["class"] = "form-control";
			$this->mq_campo_libero_testo->EditCustomAttributes = "";
			$this->mq_campo_libero_testo->EditValue = ew_HtmlEncode($this->mq_campo_libero_testo->CurrentValue);
			$this->mq_campo_libero_testo->PlaceHolder = ew_RemoveHtml($this->mq_campo_libero_testo->FldCaption());

			// mq_campo_libero
			$this->mq_campo_libero->EditAttrs["class"] = "form-control";
			$this->mq_campo_libero->EditCustomAttributes = "";
			$this->mq_campo_libero->EditValue = ew_HtmlEncode($this->mq_campo_libero->CurrentValue);
			$this->mq_campo_libero->PlaceHolder = ew_RemoveHtml($this->mq_campo_libero->FldCaption());

			// atto_provenienza
			$this->atto_provenienza->EditCustomAttributes = "";
			$this->atto_provenienza->EditValue = $this->atto_provenienza->Options(FALSE);

			// classe_energetica
			$this->classe_energetica->EditAttrs["class"] = "form-control";
			$this->classe_energetica->EditCustomAttributes = "";
			$this->classe_energetica->EditValue = ew_HtmlEncode($this->classe_energetica->CurrentValue);
			$this->classe_energetica->PlaceHolder = ew_RemoveHtml($this->classe_energetica->FldCaption());

			// eventuali_difformita_rilevate
			$this->eventuali_difformita_rilevate->EditAttrs["class"] = "form-control";
			$this->eventuali_difformita_rilevate->EditCustomAttributes = "";
			$this->eventuali_difformita_rilevate->EditValue = ew_HtmlEncode($this->eventuali_difformita_rilevate->CurrentValue);
			$this->eventuali_difformita_rilevate->PlaceHolder = ew_RemoveHtml($this->eventuali_difformita_rilevate->FldCaption());

			// soluzioni_proposte
			$this->soluzioni_proposte->EditAttrs["class"] = "form-control";
			$this->soluzioni_proposte->EditCustomAttributes = "";
			$this->soluzioni_proposte->EditValue = ew_HtmlEncode($this->soluzioni_proposte->CurrentValue);
			$this->soluzioni_proposte->PlaceHolder = ew_RemoveHtml($this->soluzioni_proposte->FldCaption());

			// note
			$this->note->EditAttrs["class"] = "form-control";
			$this->note->EditCustomAttributes = "";
			$this->note->EditValue = ew_HtmlEncode($this->note->CurrentValue);
			$this->note->PlaceHolder = ew_RemoveHtml($this->note->FldCaption());

			// tempo_stimato_rogito
			$this->tempo_stimato_rogito->EditAttrs["class"] = "form-control";
			$this->tempo_stimato_rogito->EditCustomAttributes = "";
			$this->tempo_stimato_rogito->EditValue = ew_HtmlEncode($this->tempo_stimato_rogito->CurrentValue);
			$this->tempo_stimato_rogito->PlaceHolder = ew_RemoveHtml($this->tempo_stimato_rogito->FldCaption());

			// created_at
			$this->created_at->EditAttrs["class"] = "form-control";
			$this->created_at->EditCustomAttributes = "";
			$this->created_at->EditValue = ew_HtmlEncode(date("d/m/y"));
			$this->created_at->PlaceHolder = ew_RemoveHtml($this->created_at->FldCaption());

			// relazione_completa
			$this->relazione_completa->EditCustomAttributes = "";
			$this->relazione_completa->EditValue = $this->relazione_completa->Options(FALSE);

			// data_completamento_relazione
			$this->data_completamento_relazione->EditAttrs["class"] = "form-control";
			$this->data_completamento_relazione->EditCustomAttributes = "";
			$this->data_completamento_relazione->EditValue = ew_HtmlEncode(ew_FormatDateTime($this->data_completamento_relazione->CurrentValue, 8));
			$this->data_completamento_relazione->PlaceHolder = ew_RemoveHtml($this->data_completamento_relazione->FldCaption());

			// user_id
			$this->user_id->EditAttrs["class"] = "form-control";
			$this->user_id->EditCustomAttributes = "";
			if (trim(strval($this->user_id->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->user_id->CurrentValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `name` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `users`";
			$sWhereWrk = "";
			$this->user_id->LookupFilters = array();
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			if (!$GLOBALS["pratiche"]->UserIDAllow("add")) $sWhereWrk = $GLOBALS["users"]->AddUserIDFilter($sWhereWrk);
			$this->Lookup_Selecting($this->user_id, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			$this->user_id->EditValue = $arwrk;

			// divisioni_id
			$this->divisioni_id->EditAttrs["class"] = "form-control";
			$this->divisioni_id->EditCustomAttributes = "";
			if ($this->divisioni_id->getSessionValue() <> "") {
				$this->divisioni_id->CurrentValue = $this->divisioni_id->getSessionValue();
			if (strval($this->divisioni_id->CurrentValue) <> "") {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->divisioni_id->CurrentValue, EW_DATATYPE_NUMBER, "");
			$sSqlWrk = "SELECT `id`, `denominazione` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `divisioni`";
			$sWhereWrk = "";
			$this->divisioni_id->LookupFilters = array();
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
			} else {
			if (trim(strval($this->divisioni_id->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->divisioni_id->CurrentValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `denominazione` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `divisioni`";
			$sWhereWrk = "";
			$this->divisioni_id->LookupFilters = array();
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->divisioni_id, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			$this->divisioni_id->EditValue = $arwrk;
			}

			// updated_at
			$this->updated_at->EditAttrs["class"] = "form-control";
			$this->updated_at->EditCustomAttributes = "";
			$this->updated_at->EditValue = ew_HtmlEncode(ew_FormatDateTime($this->updated_at->CurrentValue, 8));
			$this->updated_at->PlaceHolder = ew_RemoveHtml($this->updated_at->FldCaption());

			// deleted_at
			$this->deleted_at->EditAttrs["class"] = "form-control";
			$this->deleted_at->EditCustomAttributes = "";
			$this->deleted_at->EditValue = ew_HtmlEncode(ew_FormatDateTime($this->deleted_at->CurrentValue, 8));
			$this->deleted_at->PlaceHolder = ew_RemoveHtml($this->deleted_at->FldCaption());

			// Add refer script
			// proprietari_id

			$this->proprietari_id->LinkCustomAttributes = "";
			$this->proprietari_id->HrefValue = "";

			// stati_pratiche_id
			$this->stati_pratiche_id->LinkCustomAttributes = "";
			$this->stati_pratiche_id->HrefValue = "";

			// agenzia_id
			$this->agenzia_id->LinkCustomAttributes = "";
			$this->agenzia_id->HrefValue = "";

			// data_scadenza_mandato
			$this->data_scadenza_mandato->LinkCustomAttributes = "";
			$this->data_scadenza_mandato->HrefValue = "";

			// cod_regione
			$this->cod_regione->LinkCustomAttributes = "";
			$this->cod_regione->HrefValue = "";

			// cod_provincia
			$this->cod_provincia->LinkCustomAttributes = "";
			$this->cod_provincia->HrefValue = "";

			// cod_comune
			$this->cod_comune->LinkCustomAttributes = "";
			$this->cod_comune->HrefValue = "";

			// indirizzo
			$this->indirizzo->LinkCustomAttributes = "";
			$this->indirizzo->HrefValue = "";

			// conformita_urbanistica
			$this->conformita_urbanistica->LinkCustomAttributes = "";
			$this->conformita_urbanistica->HrefValue = "";

			// conformita_catastale
			$this->conformita_catastale->LinkCustomAttributes = "";
			$this->conformita_catastale->HrefValue = "";

			// abitabilita
			$this->abitabilita->LinkCustomAttributes = "";
			$this->abitabilita->HrefValue = "";

			// valore_rif_imposte
			$this->valore_rif_imposte->LinkCustomAttributes = "";
			$this->valore_rif_imposte->HrefValue = "";

			// mq_appartamento
			$this->mq_appartamento->LinkCustomAttributes = "";
			$this->mq_appartamento->HrefValue = "";

			// mq_indipendente
			$this->mq_indipendente->LinkCustomAttributes = "";
			$this->mq_indipendente->HrefValue = "";

			// mq_semi_indipendente
			$this->mq_semi_indipendente->LinkCustomAttributes = "";
			$this->mq_semi_indipendente->HrefValue = "";

			// mq_negozio
			$this->mq_negozio->LinkCustomAttributes = "";
			$this->mq_negozio->HrefValue = "";

			// mq_capannone
			$this->mq_capannone->LinkCustomAttributes = "";
			$this->mq_capannone->HrefValue = "";

			// mq_magazzino
			$this->mq_magazzino->LinkCustomAttributes = "";
			$this->mq_magazzino->HrefValue = "";

			// mq_ufficio
			$this->mq_ufficio->LinkCustomAttributes = "";
			$this->mq_ufficio->HrefValue = "";

			// mq_piano_terra
			$this->mq_piano_terra->LinkCustomAttributes = "";
			$this->mq_piano_terra->HrefValue = "";

			// mq_piano_primo
			$this->mq_piano_primo->LinkCustomAttributes = "";
			$this->mq_piano_primo->HrefValue = "";

			// mq_piano_secondo
			$this->mq_piano_secondo->LinkCustomAttributes = "";
			$this->mq_piano_secondo->HrefValue = "";

			// mq_garage
			$this->mq_garage->LinkCustomAttributes = "";
			$this->mq_garage->HrefValue = "";

			// mq_cantina
			$this->mq_cantina->LinkCustomAttributes = "";
			$this->mq_cantina->HrefValue = "";

			// mq_soffitta_mansarda
			$this->mq_soffitta_mansarda->LinkCustomAttributes = "";
			$this->mq_soffitta_mansarda->HrefValue = "";

			// mq_terreno_giardino
			$this->mq_terreno_giardino->LinkCustomAttributes = "";
			$this->mq_terreno_giardino->HrefValue = "";

			// mq_terrazzi_balconi
			$this->mq_terrazzi_balconi->LinkCustomAttributes = "";
			$this->mq_terrazzi_balconi->HrefValue = "";

			// mq_taverna
			$this->mq_taverna->LinkCustomAttributes = "";
			$this->mq_taverna->HrefValue = "";

			// mq_soppalco
			$this->mq_soppalco->LinkCustomAttributes = "";
			$this->mq_soppalco->HrefValue = "";

			// mq_campo_libero_testo
			$this->mq_campo_libero_testo->LinkCustomAttributes = "";
			$this->mq_campo_libero_testo->HrefValue = "";

			// mq_campo_libero
			$this->mq_campo_libero->LinkCustomAttributes = "";
			$this->mq_campo_libero->HrefValue = "";

			// atto_provenienza
			$this->atto_provenienza->LinkCustomAttributes = "";
			$this->atto_provenienza->HrefValue = "";

			// classe_energetica
			$this->classe_energetica->LinkCustomAttributes = "";
			$this->classe_energetica->HrefValue = "";

			// eventuali_difformita_rilevate
			$this->eventuali_difformita_rilevate->LinkCustomAttributes = "";
			$this->eventuali_difformita_rilevate->HrefValue = "";

			// soluzioni_proposte
			$this->soluzioni_proposte->LinkCustomAttributes = "";
			$this->soluzioni_proposte->HrefValue = "";

			// note
			$this->note->LinkCustomAttributes = "";
			$this->note->HrefValue = "";

			// tempo_stimato_rogito
			$this->tempo_stimato_rogito->LinkCustomAttributes = "";
			$this->tempo_stimato_rogito->HrefValue = "";

			// created_at
			$this->created_at->LinkCustomAttributes = "";
			$this->created_at->HrefValue = "";

			// relazione_completa
			$this->relazione_completa->LinkCustomAttributes = "";
			$this->relazione_completa->HrefValue = "";

			// data_completamento_relazione
			$this->data_completamento_relazione->LinkCustomAttributes = "";
			$this->data_completamento_relazione->HrefValue = "";

			// user_id
			$this->user_id->LinkCustomAttributes = "";
			$this->user_id->HrefValue = "";

			// divisioni_id
			$this->divisioni_id->LinkCustomAttributes = "";
			$this->divisioni_id->HrefValue = "";

			// updated_at
			$this->updated_at->LinkCustomAttributes = "";
			$this->updated_at->HrefValue = "";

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
		if (!ew_CheckDateDef($this->data_scadenza_mandato->FormValue)) {
			ew_AddMessage($gsFormError, $this->data_scadenza_mandato->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_appartamento->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_appartamento->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_indipendente->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_indipendente->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_semi_indipendente->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_semi_indipendente->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_negozio->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_negozio->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_capannone->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_capannone->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_magazzino->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_magazzino->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_ufficio->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_ufficio->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_piano_terra->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_piano_terra->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_piano_primo->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_piano_primo->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_piano_secondo->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_piano_secondo->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_garage->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_garage->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_cantina->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_cantina->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_soffitta_mansarda->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_soffitta_mansarda->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_terreno_giardino->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_terreno_giardino->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_terrazzi_balconi->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_terrazzi_balconi->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_taverna->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_taverna->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_soppalco->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_soppalco->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_campo_libero_testo->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_campo_libero_testo->FldErrMsg());
		}
		if (!ew_CheckInteger($this->mq_campo_libero->FormValue)) {
			ew_AddMessage($gsFormError, $this->mq_campo_libero->FldErrMsg());
		}
		if (!ew_CheckDateDef($this->created_at->FormValue)) {
			ew_AddMessage($gsFormError, $this->created_at->FldErrMsg());
		}
		if (!ew_CheckDateDef($this->data_completamento_relazione->FormValue)) {
			ew_AddMessage($gsFormError, $this->data_completamento_relazione->FldErrMsg());
		}
		if (!ew_CheckDateDef($this->updated_at->FormValue)) {
			ew_AddMessage($gsFormError, $this->updated_at->FldErrMsg());
		}
		if (!ew_CheckDateDef($this->deleted_at->FormValue)) {
			ew_AddMessage($gsFormError, $this->deleted_at->FldErrMsg());
		}

		// Validate detail grid
		$DetailTblVar = explode(",", $this->getCurrentDetailTable());
		if (in_array("rilievi_pratiche", $DetailTblVar) && $GLOBALS["rilievi_pratiche"]->DetailAdd) {
			if (!isset($GLOBALS["rilievi_pratiche_grid"])) $GLOBALS["rilievi_pratiche_grid"] = new crilievi_pratiche_grid(); // get detail page object
			$GLOBALS["rilievi_pratiche_grid"]->ValidateGridForm();
		}
		if (in_array("documenti", $DetailTblVar) && $GLOBALS["documenti"]->DetailAdd) {
			if (!isset($GLOBALS["documenti_grid"])) $GLOBALS["documenti_grid"] = new cdocumenti_grid(); // get detail page object
			$GLOBALS["documenti_grid"]->ValidateGridForm();
		}
		if (in_array("rilievi_accessori_pratiche", $DetailTblVar) && $GLOBALS["rilievi_accessori_pratiche"]->DetailAdd) {
			if (!isset($GLOBALS["rilievi_accessori_pratiche_grid"])) $GLOBALS["rilievi_accessori_pratiche_grid"] = new crilievi_accessori_pratiche_grid(); // get detail page object
			$GLOBALS["rilievi_accessori_pratiche_grid"]->ValidateGridForm();
		}
		if (in_array("rilievi_sintesi_pratiche", $DetailTblVar) && $GLOBALS["rilievi_sintesi_pratiche"]->DetailAdd) {
			if (!isset($GLOBALS["rilievi_sintesi_pratiche_grid"])) $GLOBALS["rilievi_sintesi_pratiche_grid"] = new crilievi_sintesi_pratiche_grid(); // get detail page object
			$GLOBALS["rilievi_sintesi_pratiche_grid"]->ValidateGridForm();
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

		// Check referential integrity for master table 'divisioni'
		$bValidMasterRecord = TRUE;
		$sMasterFilter = $this->SqlMasterFilter_divisioni();
		if (strval($this->divisioni_id->CurrentValue) <> "") {
			$sMasterFilter = str_replace("@id@", ew_AdjustSql($this->divisioni_id->CurrentValue, "DB"), $sMasterFilter);
		} else {
			$bValidMasterRecord = FALSE;
		}
		if ($bValidMasterRecord) {
			if (!isset($GLOBALS["divisioni"])) $GLOBALS["divisioni"] = new cdivisioni();
			$rsmaster = $GLOBALS["divisioni"]->LoadRs($sMasterFilter);
			$bValidMasterRecord = ($rsmaster && !$rsmaster->EOF);
			$rsmaster->Close();
		}
		if (!$bValidMasterRecord) {
			$sRelatedRecordMsg = str_replace("%t", "divisioni", $Language->Phrase("RelatedRecordRequired"));
			$this->setFailureMessage($sRelatedRecordMsg);
			return FALSE;
		}
		$conn = &$this->Connection();

		// Begin transaction
		if ($this->getCurrentDetailTable() <> "")
			$conn->BeginTrans();

		// Load db values from rsold
		if ($rsold) {
			$this->LoadDbValues($rsold);
		}
		$rsnew = array();

		// proprietari_id
		$this->proprietari_id->SetDbValueDef($rsnew, $this->proprietari_id->CurrentValue, NULL, FALSE);

		// stati_pratiche_id
		$this->stati_pratiche_id->SetDbValueDef($rsnew, $this->stati_pratiche_id->CurrentValue, NULL, FALSE);

		// agenzia_id
		$this->agenzia_id->SetDbValueDef($rsnew, $this->agenzia_id->CurrentValue, NULL, FALSE);

		// data_scadenza_mandato
		$this->data_scadenza_mandato->SetDbValueDef($rsnew, ew_UnFormatDateTime($this->data_scadenza_mandato->CurrentValue, 0), NULL, FALSE);

		// cod_regione
		$this->cod_regione->SetDbValueDef($rsnew, $this->cod_regione->CurrentValue, NULL, FALSE);

		// cod_provincia
		$this->cod_provincia->SetDbValueDef($rsnew, $this->cod_provincia->CurrentValue, NULL, FALSE);

		// cod_comune
		$this->cod_comune->SetDbValueDef($rsnew, $this->cod_comune->CurrentValue, NULL, FALSE);

		// indirizzo
		$this->indirizzo->SetDbValueDef($rsnew, $this->indirizzo->CurrentValue, NULL, FALSE);

		// conformita_urbanistica
		$this->conformita_urbanistica->SetDbValueDef($rsnew, $this->conformita_urbanistica->CurrentValue, NULL, FALSE);

		// conformita_catastale
		$this->conformita_catastale->SetDbValueDef($rsnew, $this->conformita_catastale->CurrentValue, NULL, FALSE);

		// abitabilita
		$this->abitabilita->SetDbValueDef($rsnew, $this->abitabilita->CurrentValue, NULL, FALSE);

		// valore_rif_imposte
		$this->valore_rif_imposte->SetDbValueDef($rsnew, $this->valore_rif_imposte->CurrentValue, NULL, FALSE);

		// mq_appartamento
		$this->mq_appartamento->SetDbValueDef($rsnew, $this->mq_appartamento->CurrentValue, NULL, FALSE);

		// mq_indipendente
		$this->mq_indipendente->SetDbValueDef($rsnew, $this->mq_indipendente->CurrentValue, NULL, FALSE);

		// mq_semi_indipendente
		$this->mq_semi_indipendente->SetDbValueDef($rsnew, $this->mq_semi_indipendente->CurrentValue, NULL, FALSE);

		// mq_negozio
		$this->mq_negozio->SetDbValueDef($rsnew, $this->mq_negozio->CurrentValue, NULL, FALSE);

		// mq_capannone
		$this->mq_capannone->SetDbValueDef($rsnew, $this->mq_capannone->CurrentValue, NULL, FALSE);

		// mq_magazzino
		$this->mq_magazzino->SetDbValueDef($rsnew, $this->mq_magazzino->CurrentValue, NULL, FALSE);

		// mq_ufficio
		$this->mq_ufficio->SetDbValueDef($rsnew, $this->mq_ufficio->CurrentValue, NULL, FALSE);

		// mq_piano_terra
		$this->mq_piano_terra->SetDbValueDef($rsnew, $this->mq_piano_terra->CurrentValue, NULL, FALSE);

		// mq_piano_primo
		$this->mq_piano_primo->SetDbValueDef($rsnew, $this->mq_piano_primo->CurrentValue, NULL, FALSE);

		// mq_piano_secondo
		$this->mq_piano_secondo->SetDbValueDef($rsnew, $this->mq_piano_secondo->CurrentValue, NULL, FALSE);

		// mq_garage
		$this->mq_garage->SetDbValueDef($rsnew, $this->mq_garage->CurrentValue, NULL, FALSE);

		// mq_cantina
		$this->mq_cantina->SetDbValueDef($rsnew, $this->mq_cantina->CurrentValue, NULL, FALSE);

		// mq_soffitta_mansarda
		$this->mq_soffitta_mansarda->SetDbValueDef($rsnew, $this->mq_soffitta_mansarda->CurrentValue, NULL, FALSE);

		// mq_terreno_giardino
		$this->mq_terreno_giardino->SetDbValueDef($rsnew, $this->mq_terreno_giardino->CurrentValue, NULL, FALSE);

		// mq_terrazzi_balconi
		$this->mq_terrazzi_balconi->SetDbValueDef($rsnew, $this->mq_terrazzi_balconi->CurrentValue, NULL, FALSE);

		// mq_taverna
		$this->mq_taverna->SetDbValueDef($rsnew, $this->mq_taverna->CurrentValue, NULL, FALSE);

		// mq_soppalco
		$this->mq_soppalco->SetDbValueDef($rsnew, $this->mq_soppalco->CurrentValue, NULL, FALSE);

		// mq_campo_libero_testo
		$this->mq_campo_libero_testo->SetDbValueDef($rsnew, $this->mq_campo_libero_testo->CurrentValue, NULL, FALSE);

		// mq_campo_libero
		$this->mq_campo_libero->SetDbValueDef($rsnew, $this->mq_campo_libero->CurrentValue, NULL, FALSE);

		// atto_provenienza
		$this->atto_provenienza->SetDbValueDef($rsnew, $this->atto_provenienza->CurrentValue, NULL, FALSE);

		// classe_energetica
		$this->classe_energetica->SetDbValueDef($rsnew, $this->classe_energetica->CurrentValue, NULL, FALSE);

		// eventuali_difformita_rilevate
		$this->eventuali_difformita_rilevate->SetDbValueDef($rsnew, $this->eventuali_difformita_rilevate->CurrentValue, NULL, FALSE);

		// soluzioni_proposte
		$this->soluzioni_proposte->SetDbValueDef($rsnew, $this->soluzioni_proposte->CurrentValue, NULL, FALSE);

		// note
		$this->note->SetDbValueDef($rsnew, $this->note->CurrentValue, NULL, FALSE);

		// tempo_stimato_rogito
		$this->tempo_stimato_rogito->SetDbValueDef($rsnew, $this->tempo_stimato_rogito->CurrentValue, NULL, FALSE);

		// created_at
		$this->created_at->SetDbValueDef($rsnew, ew_UnFormatDateTime($this->created_at->CurrentValue, 2), NULL, FALSE);

		// relazione_completa
		$this->relazione_completa->SetDbValueDef($rsnew, $this->relazione_completa->CurrentValue, NULL, FALSE);

		// data_completamento_relazione
		$this->data_completamento_relazione->SetDbValueDef($rsnew, ew_UnFormatDateTime($this->data_completamento_relazione->CurrentValue, 0), NULL, FALSE);

		// user_id
		$this->user_id->SetDbValueDef($rsnew, $this->user_id->CurrentValue, NULL, FALSE);

		// divisioni_id
		$this->divisioni_id->SetDbValueDef($rsnew, $this->divisioni_id->CurrentValue, NULL, FALSE);

		// updated_at
		$this->updated_at->SetDbValueDef($rsnew, ew_UnFormatDateTime($this->updated_at->CurrentValue, 0), NULL, FALSE);

		// deleted_at
		$this->deleted_at->SetDbValueDef($rsnew, ew_UnFormatDateTime($this->deleted_at->CurrentValue, 0), NULL, FALSE);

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

		// Add detail records
		if ($AddRow) {
			$DetailTblVar = explode(",", $this->getCurrentDetailTable());
			if (in_array("rilievi_pratiche", $DetailTblVar) && $GLOBALS["rilievi_pratiche"]->DetailAdd) {
				$GLOBALS["rilievi_pratiche"]->pratiche_id->setSessionValue($this->id->CurrentValue); // Set master key
				if (!isset($GLOBALS["rilievi_pratiche_grid"])) $GLOBALS["rilievi_pratiche_grid"] = new crilievi_pratiche_grid(); // Get detail page object
				$Security->LoadCurrentUserLevel($this->ProjectID . "rilievi_pratiche"); // Load user level of detail table
				$AddRow = $GLOBALS["rilievi_pratiche_grid"]->GridInsert();
				$Security->LoadCurrentUserLevel($this->ProjectID . $this->TableName); // Restore user level of master table
				if (!$AddRow)
					$GLOBALS["rilievi_pratiche"]->pratiche_id->setSessionValue(""); // Clear master key if insert failed
			}
			if (in_array("documenti", $DetailTblVar) && $GLOBALS["documenti"]->DetailAdd) {
				$GLOBALS["documenti"]->pratiche_id->setSessionValue($this->id->CurrentValue); // Set master key
				if (!isset($GLOBALS["documenti_grid"])) $GLOBALS["documenti_grid"] = new cdocumenti_grid(); // Get detail page object
				$Security->LoadCurrentUserLevel($this->ProjectID . "documenti"); // Load user level of detail table
				$AddRow = $GLOBALS["documenti_grid"]->GridInsert();
				$Security->LoadCurrentUserLevel($this->ProjectID . $this->TableName); // Restore user level of master table
				if (!$AddRow)
					$GLOBALS["documenti"]->pratiche_id->setSessionValue(""); // Clear master key if insert failed
			}
			if (in_array("rilievi_accessori_pratiche", $DetailTblVar) && $GLOBALS["rilievi_accessori_pratiche"]->DetailAdd) {
				$GLOBALS["rilievi_accessori_pratiche"]->pratiche_id->setSessionValue($this->id->CurrentValue); // Set master key
				if (!isset($GLOBALS["rilievi_accessori_pratiche_grid"])) $GLOBALS["rilievi_accessori_pratiche_grid"] = new crilievi_accessori_pratiche_grid(); // Get detail page object
				$Security->LoadCurrentUserLevel($this->ProjectID . "rilievi_accessori_pratiche"); // Load user level of detail table
				$AddRow = $GLOBALS["rilievi_accessori_pratiche_grid"]->GridInsert();
				$Security->LoadCurrentUserLevel($this->ProjectID . $this->TableName); // Restore user level of master table
				if (!$AddRow)
					$GLOBALS["rilievi_accessori_pratiche"]->pratiche_id->setSessionValue(""); // Clear master key if insert failed
			}
			if (in_array("rilievi_sintesi_pratiche", $DetailTblVar) && $GLOBALS["rilievi_sintesi_pratiche"]->DetailAdd) {
				$GLOBALS["rilievi_sintesi_pratiche"]->pratiche_id->setSessionValue($this->id->CurrentValue); // Set master key
				if (!isset($GLOBALS["rilievi_sintesi_pratiche_grid"])) $GLOBALS["rilievi_sintesi_pratiche_grid"] = new crilievi_sintesi_pratiche_grid(); // Get detail page object
				$Security->LoadCurrentUserLevel($this->ProjectID . "rilievi_sintesi_pratiche"); // Load user level of detail table
				$AddRow = $GLOBALS["rilievi_sintesi_pratiche_grid"]->GridInsert();
				$Security->LoadCurrentUserLevel($this->ProjectID . $this->TableName); // Restore user level of master table
				if (!$AddRow)
					$GLOBALS["rilievi_sintesi_pratiche"]->pratiche_id->setSessionValue(""); // Clear master key if insert failed
			}
		}

		// Commit/Rollback transaction
		if ($this->getCurrentDetailTable() <> "") {
			if ($AddRow) {
				$conn->CommitTrans(); // Commit transaction
			} else {
				$conn->RollbackTrans(); // Rollback transaction
			}
		}
		if ($AddRow) {

			// Call Row Inserted event
			$rs = ($rsold == NULL) ? NULL : $rsold->fields;
			$this->Row_Inserted($rs, $rsnew);
		}
		return $AddRow;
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
			if ($sMasterTblVar == "divisioni") {
				$bValidMaster = TRUE;
				if (@$_GET["fk_id"] <> "") {
					$GLOBALS["divisioni"]->id->setQueryStringValue($_GET["fk_id"]);
					$this->divisioni_id->setQueryStringValue($GLOBALS["divisioni"]->id->QueryStringValue);
					$this->divisioni_id->setSessionValue($this->divisioni_id->QueryStringValue);
					if (!is_numeric($GLOBALS["divisioni"]->id->QueryStringValue)) $bValidMaster = FALSE;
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
			if ($sMasterTblVar == "divisioni") {
				$bValidMaster = TRUE;
				if (@$_POST["fk_id"] <> "") {
					$GLOBALS["divisioni"]->id->setFormValue($_POST["fk_id"]);
					$this->divisioni_id->setFormValue($GLOBALS["divisioni"]->id->FormValue);
					$this->divisioni_id->setSessionValue($this->divisioni_id->FormValue);
					if (!is_numeric($GLOBALS["divisioni"]->id->FormValue)) $bValidMaster = FALSE;
				} else {
					$bValidMaster = FALSE;
				}
			}
		}
		if ($bValidMaster) {

			// Save current master table
			$this->setCurrentMasterTable($sMasterTblVar);

			// Reset start record counter (new master key)
			$this->StartRec = 1;
			$this->setStartRecordNumber($this->StartRec);

			// Clear previous master key from Session
			if ($sMasterTblVar <> "divisioni") {
				if ($this->divisioni_id->CurrentValue == "") $this->divisioni_id->setSessionValue("");
			}
		}
		$this->DbMasterFilter = $this->GetMasterFilter(); // Get master filter
		$this->DbDetailFilter = $this->GetDetailFilter(); // Get detail filter
	}

	// Set up detail parms based on QueryString
	function SetUpDetailParms() {

		// Get the keys for master table
		if (isset($_GET[EW_TABLE_SHOW_DETAIL])) {
			$sDetailTblVar = $_GET[EW_TABLE_SHOW_DETAIL];
			$this->setCurrentDetailTable($sDetailTblVar);
		} else {
			$sDetailTblVar = $this->getCurrentDetailTable();
		}
		if ($sDetailTblVar <> "") {
			$DetailTblVar = explode(",", $sDetailTblVar);
			if (in_array("rilievi_pratiche", $DetailTblVar)) {
				if (!isset($GLOBALS["rilievi_pratiche_grid"]))
					$GLOBALS["rilievi_pratiche_grid"] = new crilievi_pratiche_grid;
				if ($GLOBALS["rilievi_pratiche_grid"]->DetailAdd) {
					if ($this->CopyRecord)
						$GLOBALS["rilievi_pratiche_grid"]->CurrentMode = "copy";
					else
						$GLOBALS["rilievi_pratiche_grid"]->CurrentMode = "add";
					$GLOBALS["rilievi_pratiche_grid"]->CurrentAction = "gridadd";

					// Save current master table to detail table
					$GLOBALS["rilievi_pratiche_grid"]->setCurrentMasterTable($this->TableVar);
					$GLOBALS["rilievi_pratiche_grid"]->setStartRecordNumber(1);
					$GLOBALS["rilievi_pratiche_grid"]->pratiche_id->FldIsDetailKey = TRUE;
					$GLOBALS["rilievi_pratiche_grid"]->pratiche_id->CurrentValue = $this->id->CurrentValue;
					$GLOBALS["rilievi_pratiche_grid"]->pratiche_id->setSessionValue($GLOBALS["rilievi_pratiche_grid"]->pratiche_id->CurrentValue);
				}
			}
			if (in_array("documenti", $DetailTblVar)) {
				if (!isset($GLOBALS["documenti_grid"]))
					$GLOBALS["documenti_grid"] = new cdocumenti_grid;
				if ($GLOBALS["documenti_grid"]->DetailAdd) {
					if ($this->CopyRecord)
						$GLOBALS["documenti_grid"]->CurrentMode = "copy";
					else
						$GLOBALS["documenti_grid"]->CurrentMode = "add";
					$GLOBALS["documenti_grid"]->CurrentAction = "gridadd";

					// Save current master table to detail table
					$GLOBALS["documenti_grid"]->setCurrentMasterTable($this->TableVar);
					$GLOBALS["documenti_grid"]->setStartRecordNumber(1);
					$GLOBALS["documenti_grid"]->pratiche_id->FldIsDetailKey = TRUE;
					$GLOBALS["documenti_grid"]->pratiche_id->CurrentValue = $this->id->CurrentValue;
					$GLOBALS["documenti_grid"]->pratiche_id->setSessionValue($GLOBALS["documenti_grid"]->pratiche_id->CurrentValue);
				}
			}
			if (in_array("rilievi_accessori_pratiche", $DetailTblVar)) {
				if (!isset($GLOBALS["rilievi_accessori_pratiche_grid"]))
					$GLOBALS["rilievi_accessori_pratiche_grid"] = new crilievi_accessori_pratiche_grid;
				if ($GLOBALS["rilievi_accessori_pratiche_grid"]->DetailAdd) {
					if ($this->CopyRecord)
						$GLOBALS["rilievi_accessori_pratiche_grid"]->CurrentMode = "copy";
					else
						$GLOBALS["rilievi_accessori_pratiche_grid"]->CurrentMode = "add";
					$GLOBALS["rilievi_accessori_pratiche_grid"]->CurrentAction = "gridadd";

					// Save current master table to detail table
					$GLOBALS["rilievi_accessori_pratiche_grid"]->setCurrentMasterTable($this->TableVar);
					$GLOBALS["rilievi_accessori_pratiche_grid"]->setStartRecordNumber(1);
					$GLOBALS["rilievi_accessori_pratiche_grid"]->pratiche_id->FldIsDetailKey = TRUE;
					$GLOBALS["rilievi_accessori_pratiche_grid"]->pratiche_id->CurrentValue = $this->id->CurrentValue;
					$GLOBALS["rilievi_accessori_pratiche_grid"]->pratiche_id->setSessionValue($GLOBALS["rilievi_accessori_pratiche_grid"]->pratiche_id->CurrentValue);
				}
			}
			if (in_array("rilievi_sintesi_pratiche", $DetailTblVar)) {
				if (!isset($GLOBALS["rilievi_sintesi_pratiche_grid"]))
					$GLOBALS["rilievi_sintesi_pratiche_grid"] = new crilievi_sintesi_pratiche_grid;
				if ($GLOBALS["rilievi_sintesi_pratiche_grid"]->DetailAdd) {
					if ($this->CopyRecord)
						$GLOBALS["rilievi_sintesi_pratiche_grid"]->CurrentMode = "copy";
					else
						$GLOBALS["rilievi_sintesi_pratiche_grid"]->CurrentMode = "add";
					$GLOBALS["rilievi_sintesi_pratiche_grid"]->CurrentAction = "gridadd";

					// Save current master table to detail table
					$GLOBALS["rilievi_sintesi_pratiche_grid"]->setCurrentMasterTable($this->TableVar);
					$GLOBALS["rilievi_sintesi_pratiche_grid"]->setStartRecordNumber(1);
					$GLOBALS["rilievi_sintesi_pratiche_grid"]->pratiche_id->FldIsDetailKey = TRUE;
					$GLOBALS["rilievi_sintesi_pratiche_grid"]->pratiche_id->CurrentValue = $this->id->CurrentValue;
					$GLOBALS["rilievi_sintesi_pratiche_grid"]->pratiche_id->setSessionValue($GLOBALS["rilievi_sintesi_pratiche_grid"]->pratiche_id->CurrentValue);
				}
			}
		}
	}

	// Set up Breadcrumb
	function SetupBreadcrumb() {
		global $Breadcrumb, $Language;
		$Breadcrumb = new cBreadcrumb();
		$url = substr(ew_CurrentUrl(), strrpos(ew_CurrentUrl(), "/")+1);
		$Breadcrumb->Add("list", $this->TableVar, $this->AddMasterUrl("pratichelist.php"), "", $this->TableVar, TRUE);
		$PageId = ($this->CurrentAction == "C") ? "Copy" : "Add";
		$Breadcrumb->Add("add", $PageId, $url);
	}

	// Set up multi pages
	function SetupMultiPages() {
		$pages = new cSubPages();
		$pages->Add(0);
		$pages->Add(1);
		$pages->Add(2);
		$pages->Add(3);
		$pages->Add(4);
		$pages->Add(5);
		$this->MultiPages = $pages;
	}

	// Set up detail pages
	function SetupDetailPages() {
		$pages = new cSubPages();
		$pages->Add('rilievi_pratiche');
		$pages->Add('documenti');
		$pages->Add('rilievi_accessori_pratiche');
		$pages->Add('rilievi_sintesi_pratiche');
		$this->DetailPages = $pages;
	}

	// Setup lookup filters of a field
	function SetupLookupFilters($fld, $pageId = null) {
		$pageId = $pageId ?: $this->PageID;

		$divisioni_id = ew_ExecuteScalar("SELECT divisioni_id FROM users WHERE id = '".CurrentUserId()."'");

		switch ($fld->FldVar) {
		case "x_proprietari_id":
			$sSqlWrk = "";
			$sSqlWrk = "SELECT `id` AS `LinkFld`, `nominativo` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `proprietari`";
			$sWhereWrk = "";
			$this->proprietari_id->LookupFilters = array();
			$fld->LookupFilters += array("s" => $sSqlWrk, "d" => "", "f0" => "`id` = {filter_value}", "t0" => "20", "fn0" => "");
			$sSqlWrk = "";
			$this->Lookup_Selecting($this->proprietari_id, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$sSqlWrk .= " ORDER BY `nominativo`";
			if ($sSqlWrk <> "")
				$fld->LookupFilters["s"] .= $sSqlWrk;
			break;
		case "x_stati_pratiche_id":
			$sSqlWrk = "";
			$sSqlWrk = "SELECT `id` AS `LinkFld`, `titolo` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `stati_pratiche`";
			$sWhereWrk = "";
			$this->stati_pratiche_id->LookupFilters = array();
			$fld->LookupFilters += array("s" => $sSqlWrk, "d" => "", "f0" => "`id` = {filter_value}", "t0" => "19", "fn0" => "");
			$sSqlWrk = "";
			$this->Lookup_Selecting($this->stati_pratiche_id, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$sSqlWrk .= " ORDER BY `order`";
			if ($sSqlWrk <> "")
				$fld->LookupFilters["s"] .= $sSqlWrk;
			break;
		case "x_agenzia_id":
			$sSqlWrk = "";
			$sSqlWrk = "SELECT `id` AS `LinkFld`, `name` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `users`";
			$sWhereWrk = "";
			$this->agenzia_id->LookupFilters = array();
			$lookuptblfilter = "`group_id` = 3 ";
			ew_AddFilter($sWhereWrk, $lookuptblfilter);

			if($divisioni_id != "") ew_AddFilter($sWhereWrk, "divisioni_id = '".$divisioni_id."'");
			//if (!$GLOBALS["pratiche"]->UserIDAllow("add")) $sWhereWrk = $GLOBALS["users"]->AddUserIDFilter($sWhereWrk);
			$fld->LookupFilters += array("s" => $sSqlWrk, "d" => "", "f0" => "`id` = {filter_value}", "t0" => "19", "fn0" => "");
			$sSqlWrk = "";
			$this->Lookup_Selecting($this->agenzia_id, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			if ($sSqlWrk <> "")
				$fld->LookupFilters["s"] .= $sSqlWrk;
			break;
		case "x_cod_regione":
			$sSqlWrk = "";
			$sSqlWrk = "SELECT `cod_regione` AS `LinkFld`, `regione` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `regioni`";
			$sWhereWrk = "";
			$this->cod_regione->LookupFilters = array();
			$fld->LookupFilters += array("s" => $sSqlWrk, "d" => "", "f0" => "`cod_regione` = {filter_value}", "t0" => "200", "fn0" => "");
			$sSqlWrk = "";
			$this->Lookup_Selecting($this->cod_regione, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			if ($sSqlWrk <> "")
				$fld->LookupFilters["s"] .= $sSqlWrk;
			break;
		case "x_cod_provincia":
			$sSqlWrk = "";
			$sSqlWrk = "SELECT `cod_provincia` AS `LinkFld`, `provincia` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `province`";
			$sWhereWrk = "{filter}";
			$this->cod_provincia->LookupFilters = array();
			$fld->LookupFilters += array("s" => $sSqlWrk, "d" => "", "f0" => "`cod_provincia` = {filter_value}", "t0" => "200", "fn0" => "", "f1" => "`cod_regione` IN ({filter_value})", "t1" => "200", "fn1" => "");
			$sSqlWrk = "";
			$this->Lookup_Selecting($this->cod_provincia, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			if ($sSqlWrk <> "")
				$fld->LookupFilters["s"] .= $sSqlWrk;
			break;
		case "x_cod_comune":
			$sSqlWrk = "";
			$sSqlWrk = "SELECT `cod_comune` AS `LinkFld`, `comune` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `comuni`";
			$sWhereWrk = "{filter}";
			$this->cod_comune->LookupFilters = array();
			$fld->LookupFilters += array("s" => $sSqlWrk, "d" => "", "f0" => "`cod_comune` = {filter_value}", "t0" => "200", "fn0" => "", "f1" => "`cod_provincia` IN ({filter_value})", "t1" => "200", "fn1" => "");
			$sSqlWrk = "";
			$this->Lookup_Selecting($this->cod_comune, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$sSqlWrk .= " ORDER BY `comune`";
			if ($sSqlWrk <> "")
				$fld->LookupFilters["s"] .= $sSqlWrk;
			break;
		case "x_user_id":
			$sSqlWrk = "";
			$sSqlWrk = "SELECT `id` AS `LinkFld`, `name` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `users`";
			$sWhereWrk = "";
			$this->user_id->LookupFilters = array();
			if (!$GLOBALS["pratiche"]->UserIDAllow("add")) $sWhereWrk = $GLOBALS["users"]->AddUserIDFilter($sWhereWrk);

			if($divisioni_id != "") ew_AddFilter($sWhereWrk, "divisioni_id = '".$divisioni_id."'");
			$fld->LookupFilters += array("s" => $sSqlWrk, "d" => "", "f0" => "`id` = {filter_value}", "t0" => "19", "fn0" => "");
			$sSqlWrk = "";
			$this->Lookup_Selecting($this->user_id, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			if ($sSqlWrk <> "")
				$fld->LookupFilters["s"] .= $sSqlWrk;
			break;
		case "x_divisioni_id":
			$sSqlWrk = "";
			$sSqlWrk = "SELECT `id` AS `LinkFld`, `denominazione` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `divisioni`";
			$sWhereWrk = "";

			if($divisioni_id != "") ew_AddFilter($sWhereWrk, "id = '".$divisioni_id."'");

			$this->divisioni_id->LookupFilters = array();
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
if (!isset($pratiche_add)) $pratiche_add = new cpratiche_add();

// Page init
$pratiche_add->Page_Init();

// Page main
$pratiche_add->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$pratiche_add->Page_Render();
?>
<?php include_once "header.php" ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "add";
var CurrentForm = fpraticheadd = new ew_Form("fpraticheadd", "add");

// Validate form
fpraticheadd.Validate = function() {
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
			elm = this.GetElements("x" + infix + "_data_scadenza_mandato");
			if (elm && !ew_CheckDateDef(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->data_scadenza_mandato->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_appartamento");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_appartamento->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_indipendente");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_indipendente->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_semi_indipendente");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_semi_indipendente->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_negozio");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_negozio->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_capannone");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_capannone->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_magazzino");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_magazzino->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_ufficio");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_ufficio->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_piano_terra");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_piano_terra->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_piano_primo");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_piano_primo->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_piano_secondo");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_piano_secondo->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_garage");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_garage->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_cantina");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_cantina->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_soffitta_mansarda");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_soffitta_mansarda->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_terreno_giardino");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_terreno_giardino->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_terrazzi_balconi");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_terrazzi_balconi->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_taverna");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_taverna->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_soppalco");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_soppalco->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_campo_libero_testo");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_campo_libero_testo->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_mq_campo_libero");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->mq_campo_libero->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_created_at");
			if (elm && !ew_CheckDateDef(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->created_at->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_data_completamento_relazione");
			if (elm && !ew_CheckDateDef(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->data_completamento_relazione->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_updated_at");
			if (elm && !ew_CheckDateDef(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->updated_at->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_deleted_at");
			if (elm && !ew_CheckDateDef(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($pratiche->deleted_at->FldErrMsg()) ?>");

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
fpraticheadd.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fpraticheadd.ValidateRequired = true;
<?php } else { ?>
fpraticheadd.ValidateRequired = false; 
<?php } ?>

// Multi-Page
fpraticheadd.MultiPage = new ew_MultiPage("fpraticheadd");

// Dynamic selection lists
fpraticheadd.Lists["x_proprietari_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_nominativo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"proprietari"};
fpraticheadd.Lists["x_stati_pratiche_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_titolo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"stati_pratiche"};
fpraticheadd.Lists["x_agenzia_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_name","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"users"};
fpraticheadd.Lists["x_cod_regione"] = {"LinkField":"x_cod_regione","Ajax":true,"AutoFill":false,"DisplayFields":["x_regione","","",""],"ParentFields":[],"ChildFields":["x_cod_provincia"],"FilterFields":[],"Options":[],"Template":"","LinkTable":"regioni"};
fpraticheadd.Lists["x_cod_provincia"] = {"LinkField":"x_cod_provincia","Ajax":true,"AutoFill":false,"DisplayFields":["x_provincia","","",""],"ParentFields":["x_cod_regione"],"ChildFields":["x_cod_comune"],"FilterFields":["x_cod_regione"],"Options":[],"Template":"","LinkTable":"province"};
fpraticheadd.Lists["x_cod_comune"] = {"LinkField":"x_cod_comune","Ajax":true,"AutoFill":false,"DisplayFields":["x_comune","","",""],"ParentFields":["x_cod_provincia"],"ChildFields":[],"FilterFields":["x_cod_provincia"],"Options":[],"Template":"","LinkTable":"comuni"};
fpraticheadd.Lists["x_conformita_urbanistica"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpraticheadd.Lists["x_conformita_urbanistica"].Options = <?php echo json_encode($pratiche->conformita_urbanistica->Options()) ?>;
fpraticheadd.Lists["x_conformita_catastale"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpraticheadd.Lists["x_conformita_catastale"].Options = <?php echo json_encode($pratiche->conformita_catastale->Options()) ?>;
fpraticheadd.Lists["x_abitabilita"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpraticheadd.Lists["x_abitabilita"].Options = <?php echo json_encode($pratiche->abitabilita->Options()) ?>;
fpraticheadd.Lists["x_atto_provenienza"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpraticheadd.Lists["x_atto_provenienza"].Options = <?php echo json_encode($pratiche->atto_provenienza->Options()) ?>;
fpraticheadd.Lists["x_relazione_completa"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpraticheadd.Lists["x_relazione_completa"].Options = <?php echo json_encode($pratiche->relazione_completa->Options()) ?>;
fpraticheadd.Lists["x_user_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_name","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"users"};
fpraticheadd.Lists["x_divisioni_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_denominazione","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"divisioni"};

// Form object for search
</script>
<script type="text/javascript">

// Write your client script here, no need to add script tags.
</script>
<?php if (!$pratiche_add->IsModal) { ?>
<div class="ewToolbar">
<?php $Breadcrumb->Render(); ?>
<?php echo $Language->SelectionForm(); ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php $pratiche_add->ShowPageHeader(); ?>
<?php
$pratiche_add->ShowMessage();
?>
<form name="fpraticheadd" id="fpraticheadd" class="<?php echo $pratiche_add->FormClassName ?>" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($pratiche_add->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $pratiche_add->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="pratiche">
<input type="hidden" name="a_add" id="a_add" value="A">
<?php if ($pratiche_add->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<?php if ($pratiche->getCurrentMasterTable() == "divisioni") { ?>
<input type="hidden" name="<?php echo EW_TABLE_SHOW_MASTER ?>" value="divisioni">
<input type="hidden" name="fk_id" value="<?php echo $pratiche->divisioni_id->getSessionValue() ?>">
<?php } ?>
<div class="ewMultiPage">
<div class="panel-group" id="pratiche_add">
	<div class="panel panel-default<?php echo $pratiche_add->MultiPages->PageStyle("1") ?>">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a  data-parent="#pratiche_add" href="#tab_pratiche1"><?php echo $pratiche->PageCaption(1) ?></a>
			</h4>
		</div>
		<div class="<?php echo $pratiche_add->MultiPages->PageStyle("1") ?>" id="tab_pratiche1">
			<div class="panel-body">
<div>
<?php if ($pratiche->proprietari_id->Visible) { // proprietari_id ?>
	<div id="r_proprietari_id" class="form-group">
		<label id="elh_pratiche_proprietari_id" for="x_proprietari_id" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->proprietari_id->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->proprietari_id->CellAttributes() ?>>
<span id="el_pratiche_proprietari_id">
<select data-table="pratiche" data-field="x_proprietari_id" data-page="1" data-value-separator="<?php echo $pratiche->proprietari_id->DisplayValueSeparatorAttribute() ?>" id="x_proprietari_id" name="x_proprietari_id"<?php echo $pratiche->proprietari_id->EditAttributes() ?>>
<?php echo $pratiche->proprietari_id->SelectOptionListHtml("x_proprietari_id") ?>
</select>
<?php if (AllowAdd(CurrentProjectID() . "proprietari")) { ?>
<button type="button" title="<?php echo ew_HtmlTitle($Language->Phrase("AddLink")) . "&nbsp;" . $pratiche->proprietari_id->FldCaption() ?>" onclick="ew_AddOptDialogShow({lnk:this,el:'x_proprietari_id',url:'proprietariaddopt.php'});" class="ewAddOptBtn btn btn-default btn-sm" id="aol_x_proprietari_id"><span class="glyphicon glyphicon-plus ewIcon"></span><span class="hide"><?php echo $Language->Phrase("AddLink") ?>&nbsp;<?php echo $pratiche->proprietari_id->FldCaption() ?></span></button>
<?php } ?>
<input type="hidden" name="s_x_proprietari_id" id="s_x_proprietari_id" value="<?php echo $pratiche->proprietari_id->LookupFilterQuery() ?>">
</span>
<?php echo $pratiche->proprietari_id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->stati_pratiche_id->Visible) { // stati_pratiche_id ?>
	<div id="r_stati_pratiche_id" class="form-group">
		<label id="elh_pratiche_stati_pratiche_id" for="x_stati_pratiche_id" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->stati_pratiche_id->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->stati_pratiche_id->CellAttributes() ?>>
<span id="el_pratiche_stati_pratiche_id">
<select data-table="pratiche" data-field="x_stati_pratiche_id" data-page="1" data-value-separator="<?php echo $pratiche->stati_pratiche_id->DisplayValueSeparatorAttribute() ?>" id="x_stati_pratiche_id" name="x_stati_pratiche_id"<?php echo $pratiche->stati_pratiche_id->EditAttributes() ?>>
<?php echo $pratiche->stati_pratiche_id->SelectOptionListHtml("x_stati_pratiche_id") ?>
</select>
<input type="hidden" name="s_x_stati_pratiche_id" id="s_x_stati_pratiche_id" value="<?php echo $pratiche->stati_pratiche_id->LookupFilterQuery() ?>">
</span>
<?php echo $pratiche->stati_pratiche_id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->agenzia_id->Visible) { // agenzia_id ?>
	<div id="r_agenzia_id" class="form-group">
		<label id="elh_pratiche_agenzia_id" for="x_agenzia_id" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->agenzia_id->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->agenzia_id->CellAttributes() ?>>
<span id="el_pratiche_agenzia_id">
<select data-table="pratiche" data-field="x_agenzia_id" data-page="1" data-value-separator="<?php echo $pratiche->agenzia_id->DisplayValueSeparatorAttribute() ?>" id="x_agenzia_id" name="x_agenzia_id"<?php echo $pratiche->agenzia_id->EditAttributes() ?>>
<?php echo $pratiche->agenzia_id->SelectOptionListHtml("x_agenzia_id") ?>
</select>
<input type="hidden" name="s_x_agenzia_id" id="s_x_agenzia_id" value="<?php echo $pratiche->agenzia_id->LookupFilterQuery() ?>">
</span>
<?php echo $pratiche->agenzia_id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->data_scadenza_mandato->Visible) { // data_scadenza_mandato ?>
	<div id="r_data_scadenza_mandato" class="form-group">
		<label id="elh_pratiche_data_scadenza_mandato" for="x_data_scadenza_mandato" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->data_scadenza_mandato->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->data_scadenza_mandato->CellAttributes() ?>>
<span id="el_pratiche_data_scadenza_mandato">
<input type="text" data-table="pratiche" data-field="x_data_scadenza_mandato" data-page="1" name="x_data_scadenza_mandato" id="x_data_scadenza_mandato" placeholder="<?php echo ew_HtmlEncode($pratiche->data_scadenza_mandato->getPlaceHolder()) ?>" value="<?php echo $pratiche->data_scadenza_mandato->EditValue ?>"<?php echo $pratiche->data_scadenza_mandato->EditAttributes() ?>>
<?php if (!$pratiche->data_scadenza_mandato->ReadOnly && !$pratiche->data_scadenza_mandato->Disabled && !isset($pratiche->data_scadenza_mandato->EditAttrs["readonly"]) && !isset($pratiche->data_scadenza_mandato->EditAttrs["disabled"])) { ?>
<script type="text/javascript">
ew_CreateCalendar("fpraticheadd", "x_data_scadenza_mandato", 0);
</script>
<?php } ?>
</span>
<?php echo $pratiche->data_scadenza_mandato->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div>
			</div>
		</div>
	</div>
	<div class="panel panel-default<?php echo $pratiche_add->MultiPages->PageStyle("2") ?>">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a  data-parent="#pratiche_add" href="#tab_pratiche2"><?php echo $pratiche->PageCaption(2) ?></a>
			</h4>
		</div>
		<div class="<?php echo $pratiche_add->MultiPages->PageStyle("2") ?>" id="tab_pratiche2">
			<div class="panel-body">
<div>
<?php if ($pratiche->cod_regione->Visible) { // cod_regione ?>
	<div id="r_cod_regione" class="form-group">
		<label id="elh_pratiche_cod_regione" for="x_cod_regione" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->cod_regione->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->cod_regione->CellAttributes() ?>>
<span id="el_pratiche_cod_regione">
<?php $pratiche->cod_regione->EditAttrs["onchange"] = "ew_UpdateOpt.call(this); " . @$pratiche->cod_regione->EditAttrs["onchange"]; ?>
<select data-table="pratiche" data-field="x_cod_regione" data-page="2" data-value-separator="<?php echo $pratiche->cod_regione->DisplayValueSeparatorAttribute() ?>" id="x_cod_regione" name="x_cod_regione"<?php echo $pratiche->cod_regione->EditAttributes() ?>>
<?php echo $pratiche->cod_regione->SelectOptionListHtml("x_cod_regione") ?>
</select>
<input type="hidden" name="s_x_cod_regione" id="s_x_cod_regione" value="<?php echo $pratiche->cod_regione->LookupFilterQuery() ?>">
</span>
<?php echo $pratiche->cod_regione->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->cod_provincia->Visible) { // cod_provincia ?>
	<div id="r_cod_provincia" class="form-group">
		<label id="elh_pratiche_cod_provincia" for="x_cod_provincia" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->cod_provincia->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->cod_provincia->CellAttributes() ?>>
<span id="el_pratiche_cod_provincia">
<?php $pratiche->cod_provincia->EditAttrs["onchange"] = "ew_UpdateOpt.call(this); " . @$pratiche->cod_provincia->EditAttrs["onchange"]; ?>
<select data-table="pratiche" data-field="x_cod_provincia" data-page="2" data-value-separator="<?php echo $pratiche->cod_provincia->DisplayValueSeparatorAttribute() ?>" id="x_cod_provincia" name="x_cod_provincia"<?php echo $pratiche->cod_provincia->EditAttributes() ?>>
<?php echo $pratiche->cod_provincia->SelectOptionListHtml("x_cod_provincia") ?>
</select>
<input type="hidden" name="s_x_cod_provincia" id="s_x_cod_provincia" value="<?php echo $pratiche->cod_provincia->LookupFilterQuery() ?>">
</span>
<?php echo $pratiche->cod_provincia->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->cod_comune->Visible) { // cod_comune ?>
	<div id="r_cod_comune" class="form-group">
		<label id="elh_pratiche_cod_comune" for="x_cod_comune" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->cod_comune->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->cod_comune->CellAttributes() ?>>
<span id="el_pratiche_cod_comune">
<select data-table="pratiche" data-field="x_cod_comune" data-page="2" data-value-separator="<?php echo $pratiche->cod_comune->DisplayValueSeparatorAttribute() ?>" id="x_cod_comune" name="x_cod_comune"<?php echo $pratiche->cod_comune->EditAttributes() ?>>
<?php echo $pratiche->cod_comune->SelectOptionListHtml("x_cod_comune") ?>
</select>
<input type="hidden" name="s_x_cod_comune" id="s_x_cod_comune" value="<?php echo $pratiche->cod_comune->LookupFilterQuery() ?>">
</span>
<?php echo $pratiche->cod_comune->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->indirizzo->Visible) { // indirizzo ?>
	<div id="r_indirizzo" class="form-group">
		<label id="elh_pratiche_indirizzo" for="x_indirizzo" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->indirizzo->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->indirizzo->CellAttributes() ?>>
<span id="el_pratiche_indirizzo">
<input type="text" data-table="pratiche" data-field="x_indirizzo" data-page="2" name="x_indirizzo" id="x_indirizzo" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($pratiche->indirizzo->getPlaceHolder()) ?>" value="<?php echo $pratiche->indirizzo->EditValue ?>"<?php echo $pratiche->indirizzo->EditAttributes() ?>>
</span>
<?php echo $pratiche->indirizzo->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->conformita_urbanistica->Visible) { // conformita_urbanistica ?>
	<div id="r_conformita_urbanistica" class="form-group">
		<label id="elh_pratiche_conformita_urbanistica" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->conformita_urbanistica->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->conformita_urbanistica->CellAttributes() ?>>
<span id="el_pratiche_conformita_urbanistica">
<div id="tp_x_conformita_urbanistica" class="ewTemplate"><input type="radio" data-table="pratiche" data-field="x_conformita_urbanistica" data-page="2" data-value-separator="<?php echo $pratiche->conformita_urbanistica->DisplayValueSeparatorAttribute() ?>" name="x_conformita_urbanistica" id="x_conformita_urbanistica" value="{value}"<?php echo $pratiche->conformita_urbanistica->EditAttributes() ?>></div>
<div id="dsl_x_conformita_urbanistica" data-repeatcolumn="5" class="ewItemList" style="display: none;"><div>
<?php echo $pratiche->conformita_urbanistica->RadioButtonListHtml(FALSE, "x_conformita_urbanistica", 2) ?>
</div></div>
</span>
<?php echo $pratiche->conformita_urbanistica->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->conformita_catastale->Visible) { // conformita_catastale ?>
	<div id="r_conformita_catastale" class="form-group">
		<label id="elh_pratiche_conformita_catastale" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->conformita_catastale->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->conformita_catastale->CellAttributes() ?>>
<span id="el_pratiche_conformita_catastale">
<div id="tp_x_conformita_catastale" class="ewTemplate"><input type="radio" data-table="pratiche" data-field="x_conformita_catastale" data-page="2" data-value-separator="<?php echo $pratiche->conformita_catastale->DisplayValueSeparatorAttribute() ?>" name="x_conformita_catastale" id="x_conformita_catastale" value="{value}"<?php echo $pratiche->conformita_catastale->EditAttributes() ?>></div>
<div id="dsl_x_conformita_catastale" data-repeatcolumn="5" class="ewItemList" style="display: none;"><div>
<?php echo $pratiche->conformita_catastale->RadioButtonListHtml(FALSE, "x_conformita_catastale", 2) ?>
</div></div>
</span>
<?php echo $pratiche->conformita_catastale->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->abitabilita->Visible) { // abitabilita ?>
	<div id="r_abitabilita" class="form-group">
		<label id="elh_pratiche_abitabilita" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->abitabilita->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->abitabilita->CellAttributes() ?>>
<span id="el_pratiche_abitabilita">
<div id="tp_x_abitabilita" class="ewTemplate"><input type="radio" data-table="pratiche" data-field="x_abitabilita" data-page="2" data-value-separator="<?php echo $pratiche->abitabilita->DisplayValueSeparatorAttribute() ?>" name="x_abitabilita" id="x_abitabilita" value="{value}"<?php echo $pratiche->abitabilita->EditAttributes() ?>></div>
<div id="dsl_x_abitabilita" data-repeatcolumn="5" class="ewItemList" style="display: none;"><div>
<?php echo $pratiche->abitabilita->RadioButtonListHtml(FALSE, "x_abitabilita", 2) ?>
</div></div>
</span>
<?php echo $pratiche->abitabilita->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->valore_rif_imposte->Visible) { // valore_rif_imposte ?>
	<div id="r_valore_rif_imposte" class="form-group">
		<label id="elh_pratiche_valore_rif_imposte" for="x_valore_rif_imposte" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->valore_rif_imposte->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->valore_rif_imposte->CellAttributes() ?>>
<span id="el_pratiche_valore_rif_imposte">
<input type="text" data-table="pratiche" data-field="x_valore_rif_imposte" data-page="2" name="x_valore_rif_imposte" id="x_valore_rif_imposte" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($pratiche->valore_rif_imposte->getPlaceHolder()) ?>" value="<?php echo $pratiche->valore_rif_imposte->EditValue ?>"<?php echo $pratiche->valore_rif_imposte->EditAttributes() ?>>
</span>
<?php echo $pratiche->valore_rif_imposte->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div>
			</div>
		</div>
	</div>


	<!--
	<div class="panel panel-default<?php echo $pratiche_add->MultiPages->PageStyle("3") ?>">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a  data-parent="#pratiche_add" href="#tab_pratiche3"><?php echo $pratiche->PageCaption(3) ?></a>
			</h4>
		</div>
		<div class="<?php echo $pratiche_add->MultiPages->PageStyle("3") ?>" id="tab_pratiche3">
			<div class="panel-body">
<div>
<?php if ($pratiche->mq_appartamento->Visible) { // mq_appartamento ?>
	<div id="r_mq_appartamento" class="form-group">
		<label id="elh_pratiche_mq_appartamento" for="x_mq_appartamento" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_appartamento->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_appartamento->CellAttributes() ?>>
<span id="el_pratiche_mq_appartamento">
<input type="text" data-table="pratiche" data-field="x_mq_appartamento" data-page="3" name="x_mq_appartamento" id="x_mq_appartamento" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_appartamento->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_appartamento->EditValue ?>"<?php echo $pratiche->mq_appartamento->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_appartamento->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_indipendente->Visible) { // mq_indipendente ?>
	<div id="r_mq_indipendente" class="form-group">
		<label id="elh_pratiche_mq_indipendente" for="x_mq_indipendente" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_indipendente->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_indipendente->CellAttributes() ?>>
<span id="el_pratiche_mq_indipendente">
<input type="text" data-table="pratiche" data-field="x_mq_indipendente" data-page="3" name="x_mq_indipendente" id="x_mq_indipendente" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_indipendente->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_indipendente->EditValue ?>"<?php echo $pratiche->mq_indipendente->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_indipendente->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_semi_indipendente->Visible) { // mq_semi_indipendente ?>
	<div id="r_mq_semi_indipendente" class="form-group">
		<label id="elh_pratiche_mq_semi_indipendente" for="x_mq_semi_indipendente" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_semi_indipendente->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_semi_indipendente->CellAttributes() ?>>
<span id="el_pratiche_mq_semi_indipendente">
<input type="text" data-table="pratiche" data-field="x_mq_semi_indipendente" data-page="3" name="x_mq_semi_indipendente" id="x_mq_semi_indipendente" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_semi_indipendente->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_semi_indipendente->EditValue ?>"<?php echo $pratiche->mq_semi_indipendente->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_semi_indipendente->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_negozio->Visible) { // mq_negozio ?>
	<div id="r_mq_negozio" class="form-group">
		<label id="elh_pratiche_mq_negozio" for="x_mq_negozio" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_negozio->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_negozio->CellAttributes() ?>>
<span id="el_pratiche_mq_negozio">
<input type="text" data-table="pratiche" data-field="x_mq_negozio" data-page="3" name="x_mq_negozio" id="x_mq_negozio" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_negozio->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_negozio->EditValue ?>"<?php echo $pratiche->mq_negozio->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_negozio->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_capannone->Visible) { // mq_capannone ?>
	<div id="r_mq_capannone" class="form-group">
		<label id="elh_pratiche_mq_capannone" for="x_mq_capannone" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_capannone->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_capannone->CellAttributes() ?>>
<span id="el_pratiche_mq_capannone">
<input type="text" data-table="pratiche" data-field="x_mq_capannone" data-page="3" name="x_mq_capannone" id="x_mq_capannone" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_capannone->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_capannone->EditValue ?>"<?php echo $pratiche->mq_capannone->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_capannone->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_magazzino->Visible) { // mq_magazzino ?>
	<div id="r_mq_magazzino" class="form-group">
		<label id="elh_pratiche_mq_magazzino" for="x_mq_magazzino" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_magazzino->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_magazzino->CellAttributes() ?>>
<span id="el_pratiche_mq_magazzino">
<input type="text" data-table="pratiche" data-field="x_mq_magazzino" data-page="3" name="x_mq_magazzino" id="x_mq_magazzino" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_magazzino->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_magazzino->EditValue ?>"<?php echo $pratiche->mq_magazzino->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_magazzino->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_ufficio->Visible) { // mq_ufficio ?>
	<div id="r_mq_ufficio" class="form-group">
		<label id="elh_pratiche_mq_ufficio" for="x_mq_ufficio" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_ufficio->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_ufficio->CellAttributes() ?>>
<span id="el_pratiche_mq_ufficio">
<input type="text" data-table="pratiche" data-field="x_mq_ufficio" data-page="3" name="x_mq_ufficio" id="x_mq_ufficio" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_ufficio->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_ufficio->EditValue ?>"<?php echo $pratiche->mq_ufficio->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_ufficio->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_piano_terra->Visible) { // mq_piano_terra ?>
	<div id="r_mq_piano_terra" class="form-group">
		<label id="elh_pratiche_mq_piano_terra" for="x_mq_piano_terra" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_piano_terra->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_piano_terra->CellAttributes() ?>>
<span id="el_pratiche_mq_piano_terra">
<input type="text" data-table="pratiche" data-field="x_mq_piano_terra" data-page="3" name="x_mq_piano_terra" id="x_mq_piano_terra" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_piano_terra->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_piano_terra->EditValue ?>"<?php echo $pratiche->mq_piano_terra->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_piano_terra->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_piano_primo->Visible) { // mq_piano_primo ?>
	<div id="r_mq_piano_primo" class="form-group">
		<label id="elh_pratiche_mq_piano_primo" for="x_mq_piano_primo" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_piano_primo->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_piano_primo->CellAttributes() ?>>
<span id="el_pratiche_mq_piano_primo">
<input type="text" data-table="pratiche" data-field="x_mq_piano_primo" data-page="3" name="x_mq_piano_primo" id="x_mq_piano_primo" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_piano_primo->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_piano_primo->EditValue ?>"<?php echo $pratiche->mq_piano_primo->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_piano_primo->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_piano_secondo->Visible) { // mq_piano_secondo ?>
	<div id="r_mq_piano_secondo" class="form-group">
		<label id="elh_pratiche_mq_piano_secondo" for="x_mq_piano_secondo" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_piano_secondo->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_piano_secondo->CellAttributes() ?>>
<span id="el_pratiche_mq_piano_secondo">
<input type="text" data-table="pratiche" data-field="x_mq_piano_secondo" data-page="3" name="x_mq_piano_secondo" id="x_mq_piano_secondo" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_piano_secondo->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_piano_secondo->EditValue ?>"<?php echo $pratiche->mq_piano_secondo->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_piano_secondo->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_garage->Visible) { // mq_garage ?>
	<div id="r_mq_garage" class="form-group">
		<label id="elh_pratiche_mq_garage" for="x_mq_garage" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_garage->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_garage->CellAttributes() ?>>
<span id="el_pratiche_mq_garage">
<input type="text" data-table="pratiche" data-field="x_mq_garage" data-page="3" name="x_mq_garage" id="x_mq_garage" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_garage->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_garage->EditValue ?>"<?php echo $pratiche->mq_garage->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_garage->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_cantina->Visible) { // mq_cantina ?>
	<div id="r_mq_cantina" class="form-group">
		<label id="elh_pratiche_mq_cantina" for="x_mq_cantina" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_cantina->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_cantina->CellAttributes() ?>>
<span id="el_pratiche_mq_cantina">
<input type="text" data-table="pratiche" data-field="x_mq_cantina" data-page="3" name="x_mq_cantina" id="x_mq_cantina" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_cantina->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_cantina->EditValue ?>"<?php echo $pratiche->mq_cantina->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_cantina->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_soffitta_mansarda->Visible) { // mq_soffitta_mansarda ?>
	<div id="r_mq_soffitta_mansarda" class="form-group">
		<label id="elh_pratiche_mq_soffitta_mansarda" for="x_mq_soffitta_mansarda" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_soffitta_mansarda->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_soffitta_mansarda->CellAttributes() ?>>
<span id="el_pratiche_mq_soffitta_mansarda">
<input type="text" data-table="pratiche" data-field="x_mq_soffitta_mansarda" data-page="3" name="x_mq_soffitta_mansarda" id="x_mq_soffitta_mansarda" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_soffitta_mansarda->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_soffitta_mansarda->EditValue ?>"<?php echo $pratiche->mq_soffitta_mansarda->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_soffitta_mansarda->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_terreno_giardino->Visible) { // mq_terreno_giardino ?>
	<div id="r_mq_terreno_giardino" class="form-group">
		<label id="elh_pratiche_mq_terreno_giardino" for="x_mq_terreno_giardino" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_terreno_giardino->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_terreno_giardino->CellAttributes() ?>>
<span id="el_pratiche_mq_terreno_giardino">
<input type="text" data-table="pratiche" data-field="x_mq_terreno_giardino" data-page="3" name="x_mq_terreno_giardino" id="x_mq_terreno_giardino" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_terreno_giardino->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_terreno_giardino->EditValue ?>"<?php echo $pratiche->mq_terreno_giardino->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_terreno_giardino->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_terrazzi_balconi->Visible) { // mq_terrazzi_balconi ?>
	<div id="r_mq_terrazzi_balconi" class="form-group">
		<label id="elh_pratiche_mq_terrazzi_balconi" for="x_mq_terrazzi_balconi" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_terrazzi_balconi->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_terrazzi_balconi->CellAttributes() ?>>
<span id="el_pratiche_mq_terrazzi_balconi">
<input type="text" data-table="pratiche" data-field="x_mq_terrazzi_balconi" data-page="3" name="x_mq_terrazzi_balconi" id="x_mq_terrazzi_balconi" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_terrazzi_balconi->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_terrazzi_balconi->EditValue ?>"<?php echo $pratiche->mq_terrazzi_balconi->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_terrazzi_balconi->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_taverna->Visible) { // mq_taverna ?>
	<div id="r_mq_taverna" class="form-group">
		<label id="elh_pratiche_mq_taverna" for="x_mq_taverna" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_taverna->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_taverna->CellAttributes() ?>>
<span id="el_pratiche_mq_taverna">
<input type="text" data-table="pratiche" data-field="x_mq_taverna" data-page="3" name="x_mq_taverna" id="x_mq_taverna" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_taverna->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_taverna->EditValue ?>"<?php echo $pratiche->mq_taverna->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_taverna->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_soppalco->Visible) { // mq_soppalco ?>
	<div id="r_mq_soppalco" class="form-group">
		<label id="elh_pratiche_mq_soppalco" for="x_mq_soppalco" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_soppalco->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_soppalco->CellAttributes() ?>>
<span id="el_pratiche_mq_soppalco">
<input type="text" data-table="pratiche" data-field="x_mq_soppalco" data-page="3" name="x_mq_soppalco" id="x_mq_soppalco" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_soppalco->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_soppalco->EditValue ?>"<?php echo $pratiche->mq_soppalco->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_soppalco->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_campo_libero_testo->Visible) { // mq_campo_libero_testo ?>
	<div id="r_mq_campo_libero_testo" class="form-group">
		<label id="elh_pratiche_mq_campo_libero_testo" for="x_mq_campo_libero_testo" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_campo_libero_testo->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_campo_libero_testo->CellAttributes() ?>>
<span id="el_pratiche_mq_campo_libero_testo">
<input type="text" data-table="pratiche" data-field="x_mq_campo_libero_testo" data-page="3" name="x_mq_campo_libero_testo" id="x_mq_campo_libero_testo" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_campo_libero_testo->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_campo_libero_testo->EditValue ?>"<?php echo $pratiche->mq_campo_libero_testo->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_campo_libero_testo->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->mq_campo_libero->Visible) { // mq_campo_libero ?>
	<div id="r_mq_campo_libero" class="form-group">
		<label id="elh_pratiche_mq_campo_libero" for="x_mq_campo_libero" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->mq_campo_libero->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->mq_campo_libero->CellAttributes() ?>>
<span id="el_pratiche_mq_campo_libero">
<input type="text" data-table="pratiche" data-field="x_mq_campo_libero" data-page="3" name="x_mq_campo_libero" id="x_mq_campo_libero" size="30" placeholder="<?php echo ew_HtmlEncode($pratiche->mq_campo_libero->getPlaceHolder()) ?>" value="<?php echo $pratiche->mq_campo_libero->EditValue ?>"<?php echo $pratiche->mq_campo_libero->EditAttributes() ?>>
</span>
<?php echo $pratiche->mq_campo_libero->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div>
			</div>
		</div>
	</div>
-->

	<?php

	$FirstActiveDetailTable = "";
	if (in_array("rilievi_sintesi_pratiche", explode(",", $pratiche->getCurrentDetailTable())) && $rilievi_sintesi_pratiche->DetailAdd) {
		if ($FirstActiveDetailTable == "" || $FirstActiveDetailTable == "rilievi_sintesi_pratiche") {
			$FirstActiveDetailTable = "rilievi_sintesi_pratiche";
		}
		?>
		<div class="panel panel-default<?php echo $pratiche_add->DetailPages->PageStyle("rilievi_sintesi_pratiche") ?>">
			<div class="panel-heading">
				<h4 class="panel-title">
					<a  data-parent="#pratiche_add_details" href="#tab_rilievi_sintesi_pratiche"><?php echo $Language->TablePhrase("rilievi_sintesi_pratiche", "TblCaption") ?> (approssimate al MQ - superfici al netto dei muri)</a>
				</h4>
			</div>
			<div class="<?php echo $pratiche_add->DetailPages->PageStyle("rilievi_sintesi_pratiche") ?>" id="tab_rilievi_sintesi_pratiche">
				<div class="panel-body">
					<?php include_once "rilievi_sintesi_pratichegrid.php" ?>
				</div>
			</div>
		</div>
	<?php } ?>





	<div class="panel panel-default<?php echo $pratiche_add->MultiPages->PageStyle("4") ?>">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a  data-parent="#pratiche_add" href="#tab_pratiche4"><?php echo $pratiche->PageCaption(4) ?></a>
			</h4>
		</div>
		<div class="<?php echo $pratiche_add->MultiPages->PageStyle("4") ?>" id="tab_pratiche4">
			<div class="panel-body">
<div>
<?php if ($pratiche->atto_provenienza->Visible) { // atto_provenienza ?>
	<div id="r_atto_provenienza" class="form-group">
		<label id="elh_pratiche_atto_provenienza" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->atto_provenienza->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->atto_provenienza->CellAttributes() ?>>
<span id="el_pratiche_atto_provenienza">
<div id="tp_x_atto_provenienza" class="ewTemplate"><input type="radio" data-table="pratiche" data-field="x_atto_provenienza" data-page="4" data-value-separator="<?php echo $pratiche->atto_provenienza->DisplayValueSeparatorAttribute() ?>" name="x_atto_provenienza" id="x_atto_provenienza" value="{value}"<?php echo $pratiche->atto_provenienza->EditAttributes() ?>></div>
<div id="dsl_x_atto_provenienza" data-repeatcolumn="5" class="ewItemList" style="display: none;"><div>
<?php echo $pratiche->atto_provenienza->RadioButtonListHtml(FALSE, "x_atto_provenienza", 4) ?>
</div></div>
</span>
<?php echo $pratiche->atto_provenienza->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->classe_energetica->Visible) { // classe_energetica ?>
	<div id="r_classe_energetica" class="form-group">
		<label id="elh_pratiche_classe_energetica" for="x_classe_energetica" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->classe_energetica->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->classe_energetica->CellAttributes() ?>>
<span id="el_pratiche_classe_energetica">
<input type="text" data-table="pratiche" data-field="x_classe_energetica" data-page="4" name="x_classe_energetica" id="x_classe_energetica" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($pratiche->classe_energetica->getPlaceHolder()) ?>" value="<?php echo $pratiche->classe_energetica->EditValue ?>"<?php echo $pratiche->classe_energetica->EditAttributes() ?>>
</span>
<?php echo $pratiche->classe_energetica->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->eventuali_difformita_rilevate->Visible) { // eventuali_difformita_rilevate ?>
	<div id="r_eventuali_difformita_rilevate" class="form-group">
		<label id="elh_pratiche_eventuali_difformita_rilevate" for="x_eventuali_difformita_rilevate" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->eventuali_difformita_rilevate->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->eventuali_difformita_rilevate->CellAttributes() ?>>
<span id="el_pratiche_eventuali_difformita_rilevate">
<textarea data-table="pratiche" data-field="x_eventuali_difformita_rilevate" data-page="4" name="x_eventuali_difformita_rilevate" id="x_eventuali_difformita_rilevate" cols="35" rows="4" placeholder="<?php echo ew_HtmlEncode($pratiche->eventuali_difformita_rilevate->getPlaceHolder()) ?>"<?php echo $pratiche->eventuali_difformita_rilevate->EditAttributes() ?>><?php echo $pratiche->eventuali_difformita_rilevate->EditValue ?></textarea>
</span>
<?php echo $pratiche->eventuali_difformita_rilevate->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->soluzioni_proposte->Visible) { // soluzioni_proposte ?>
	<div id="r_soluzioni_proposte" class="form-group">
		<label id="elh_pratiche_soluzioni_proposte" for="x_soluzioni_proposte" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->soluzioni_proposte->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->soluzioni_proposte->CellAttributes() ?>>
<span id="el_pratiche_soluzioni_proposte">
<textarea data-table="pratiche" data-field="x_soluzioni_proposte" data-page="4" name="x_soluzioni_proposte" id="x_soluzioni_proposte" cols="70" rows="10" placeholder="<?php echo ew_HtmlEncode($pratiche->soluzioni_proposte->getPlaceHolder()) ?>"<?php echo $pratiche->soluzioni_proposte->EditAttributes() ?>><?php echo $pratiche->soluzioni_proposte->EditValue ?></textarea>
</span>
<?php echo $pratiche->soluzioni_proposte->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->note->Visible) { // note ?>
	<div id="r_note" class="form-group">
		<label id="elh_pratiche_note" for="x_note" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->note->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->note->CellAttributes() ?>>
<span id="el_pratiche_note">
<textarea data-table="pratiche" data-field="x_note" data-page="4" name="x_note" id="x_note" cols="35" rows="4" placeholder="<?php echo ew_HtmlEncode($pratiche->note->getPlaceHolder()) ?>"<?php echo $pratiche->note->EditAttributes() ?>><?php echo $pratiche->note->EditValue ?></textarea>
</span>
<?php echo $pratiche->note->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->tempo_stimato_rogito->Visible) { // tempo_stimato_rogito ?>
	<div id="r_tempo_stimato_rogito" class="form-group">
		<label id="elh_pratiche_tempo_stimato_rogito" for="x_tempo_stimato_rogito" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->tempo_stimato_rogito->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->tempo_stimato_rogito->CellAttributes() ?>>
<span id="el_pratiche_tempo_stimato_rogito">
<input type="text" data-table="pratiche" data-field="x_tempo_stimato_rogito" data-page="4" name="x_tempo_stimato_rogito" id="x_tempo_stimato_rogito" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($pratiche->tempo_stimato_rogito->getPlaceHolder()) ?>" value="<?php echo $pratiche->tempo_stimato_rogito->EditValue ?>"<?php echo $pratiche->tempo_stimato_rogito->EditAttributes() ?>>
</span>
<?php echo $pratiche->tempo_stimato_rogito->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->relazione_completa->Visible) { // relazione_completa ?>
	<div id="r_relazione_completa" class="form-group">
		<label id="elh_pratiche_relazione_completa" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->relazione_completa->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->relazione_completa->CellAttributes() ?>>
<span id="el_pratiche_relazione_completa">
<div id="tp_x_relazione_completa" class="ewTemplate"><input type="radio" data-table="pratiche" data-field="x_relazione_completa" data-page="4" data-value-separator="<?php echo $pratiche->relazione_completa->DisplayValueSeparatorAttribute() ?>" name="x_relazione_completa" id="x_relazione_completa" value="{value}"<?php echo $pratiche->relazione_completa->EditAttributes() ?>></div>
<div id="dsl_x_relazione_completa" data-repeatcolumn="5" class="ewItemList" style="display: none;"><div>
<?php echo $pratiche->relazione_completa->RadioButtonListHtml(FALSE, "x_relazione_completa", 4) ?>
</div></div>
</span>
<?php echo $pratiche->relazione_completa->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->data_completamento_relazione->Visible) { // data_completamento_relazione ?>
	<div id="r_data_completamento_relazione" class="form-group">
		<label id="elh_pratiche_data_completamento_relazione" for="x_data_completamento_relazione" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->data_completamento_relazione->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->data_completamento_relazione->CellAttributes() ?>>
<span id="el_pratiche_data_completamento_relazione">
<input type="text" data-table="pratiche" data-field="x_data_completamento_relazione" data-page="4" name="x_data_completamento_relazione" id="x_data_completamento_relazione" placeholder="<?php echo ew_HtmlEncode($pratiche->data_completamento_relazione->getPlaceHolder()) ?>" value="<?php echo $pratiche->data_completamento_relazione->EditValue ?>"<?php echo $pratiche->data_completamento_relazione->EditAttributes() ?>>
<?php if (!$pratiche->data_completamento_relazione->ReadOnly && !$pratiche->data_completamento_relazione->Disabled && !isset($pratiche->data_completamento_relazione->EditAttrs["readonly"]) && !isset($pratiche->data_completamento_relazione->EditAttrs["disabled"])) { ?>
<script type="text/javascript">
ew_CreateCalendar("fpraticheadd", "x_data_completamento_relazione", 0);
</script>
<?php } ?>
</span>
<?php echo $pratiche->data_completamento_relazione->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div>
			</div>
		</div>
	</div>

	<?php
	if (in_array("documenti", explode(",", $pratiche->getCurrentDetailTable())) && $documenti->DetailAdd) {
		if ($FirstActiveDetailTable == "" || $FirstActiveDetailTable == "documenti") {
			$FirstActiveDetailTable = "documenti";
		}
		?>
		<div class="panel panel-default<?php echo $pratiche_add->DetailPages->PageStyle("documenti") ?>">
			<div class="panel-heading">
				<h4 class="panel-title">
					<a  data-parent="#pratiche_add_details" href="#tab_documenti"><?php echo $Language->TablePhrase("documenti", "TblCaption") ?></a>
				</h4>
			</div>
			<div class="<?php echo $pratiche_add->DetailPages->PageStyle("documenti") ?>" id="tab_documenti">
				<div class="panel-body">
					<?php include_once "documentigrid.php" ?>
				</div>
			</div>
		</div>
	<?php } ?>
	<?php
	if (in_array("rilievi_pratiche", explode(",", $pratiche->getCurrentDetailTable())) && $rilievi_pratiche->DetailAdd) {
		if ($FirstActiveDetailTable == "" || $FirstActiveDetailTable == "rilievi_pratiche") {
			$FirstActiveDetailTable = "rilievi_pratiche";
		}
		?>
		<div class="panel panel-default<?php echo $pratiche_add->DetailPages->PageStyle("rilievi_pratiche") ?>">
			<div class="panel-heading">
				<h4 class="panel-title">
					<a  data-parent="#pratiche_add_details" href="#tab_rilievi_pratiche"><?php echo $Language->TablePhrase("rilievi_pratiche", "TblCaption") ?></a>
				</h4>
			</div>
			<div class="<?php echo $pratiche_add->DetailPages->PageStyle("rilievi_pratiche") ?>" id="tab_rilievi_pratiche">
				<div class="panel-body">
					<?php include_once "rilievi_pratichegrid.php" ?>
				</div>
			</div>
		</div>
	<?php } ?>
	<?php
	if (in_array("rilievi_accessori_pratiche", explode(",", $pratiche->getCurrentDetailTable())) && $rilievi_accessori_pratiche->DetailAdd) {
		if ($FirstActiveDetailTable == "" || $FirstActiveDetailTable == "rilievi_accessori_pratiche") {
			$FirstActiveDetailTable = "rilievi_accessori_pratiche";
		}
		?>
		<div class="panel panel-default<?php echo $pratiche_add->DetailPages->PageStyle("rilievi_accessori_pratiche") ?>">
			<div class="panel-heading">
				<h4 class="panel-title">
					<a  data-parent="#pratiche_add_details" href="#tab_rilievi_accessori_pratiche"><?php echo $Language->TablePhrase("rilievi_accessori_pratiche", "TblCaption") ?></a>
				</h4>
			</div>
			<div class="<?php echo $pratiche_add->DetailPages->PageStyle("rilievi_accessori_pratiche") ?>" id="tab_rilievi_accessori_pratiche">
				<div class="panel-body">
					<?php include_once "rilievi_accessori_pratichegrid.php" ?>
				</div>
			</div>
		</div>
	<?php } ?>





	<div class="panel panel-default<?php echo $pratiche_add->MultiPages->PageStyle("5") ?>">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a  data-parent="#pratiche_add" href="#tab_pratiche5"><?php echo $pratiche->PageCaption(5) ?></a>
			</h4>
		</div>
		<div class="<?php echo $pratiche_add->MultiPages->PageStyle("5") ?>" id="tab_pratiche5">
			<div class="panel-body">
<div>
<?php if ($pratiche->created_at->Visible) { // created_at ?>
	<div id="r_created_at" class="form-group">
		<label id="elh_pratiche_created_at" for="x_created_at" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->created_at->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->created_at->CellAttributes() ?>>
<span id="el_pratiche_created_at">
<input type="text" data-table="pratiche" data-field="x_created_at" data-page="5" data-format="2" name="x_created_at" id="x_created_at" placeholder="<?php echo ew_HtmlEncode($pratiche->created_at->getPlaceHolder()) ?>" value="<?php echo $pratiche->created_at->EditValue ?>"<?php echo $pratiche->created_at->EditAttributes() ?>>
</span>
<?php echo $pratiche->created_at->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->user_id->Visible) { // user_id ?>
	<div id="r_user_id" class="form-group">
		<label id="elh_pratiche_user_id" for="x_user_id" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->user_id->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->user_id->CellAttributes() ?>>
<span id="el_pratiche_user_id">
<select data-table="pratiche" data-field="x_user_id" data-page="5" data-value-separator="<?php echo $pratiche->user_id->DisplayValueSeparatorAttribute() ?>" id="x_user_id" name="x_user_id"<?php echo $pratiche->user_id->EditAttributes() ?>>
<?php echo $pratiche->user_id->SelectOptionListHtml("x_user_id") ?>
</select>
<input type="hidden" name="s_x_user_id" id="s_x_user_id" value="<?php echo $pratiche->user_id->LookupFilterQuery() ?>">
</span>
<?php echo $pratiche->user_id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->divisioni_id->Visible) { // divisioni_id ?>
	<div id="r_divisioni_id" class="form-group">
		<label id="elh_pratiche_divisioni_id" for="x_divisioni_id" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->divisioni_id->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->divisioni_id->CellAttributes() ?>>
<?php if ($pratiche->divisioni_id->getSessionValue() <> "") { ?>
<span id="el_pratiche_divisioni_id">
<span<?php echo $pratiche->divisioni_id->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $pratiche->divisioni_id->ViewValue ?></p></span>
</span>
<input type="hidden" id="x_divisioni_id" name="x_divisioni_id" value="<?php echo ew_HtmlEncode($pratiche->divisioni_id->CurrentValue) ?>">
<?php } else { ?>
<span id="el_pratiche_divisioni_id">
<select data-table="pratiche" data-field="x_divisioni_id" data-page="5" data-value-separator="<?php echo $pratiche->divisioni_id->DisplayValueSeparatorAttribute() ?>" id="x_divisioni_id" name="x_divisioni_id"<?php echo $pratiche->divisioni_id->EditAttributes() ?>>
<?php echo $pratiche->divisioni_id->SelectOptionListHtml("x_divisioni_id") ?>
</select>
<input type="hidden" name="s_x_divisioni_id" id="s_x_divisioni_id" value="<?php echo $pratiche->divisioni_id->LookupFilterQuery() ?>">
</span>
<?php } ?>
<?php echo $pratiche->divisioni_id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php /*if ($pratiche->updated_at->Visible) { // updated_at ?>
	<div id="r_updated_at" class="form-group">
		<label id="elh_pratiche_updated_at" for="x_updated_at" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->updated_at->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->updated_at->CellAttributes() ?>>
<span id="el_pratiche_updated_at">
<input type="text" data-table="pratiche" data-field="x_updated_at" data-page="5" name="x_updated_at" id="x_updated_at" placeholder="<?php echo ew_HtmlEncode($pratiche->updated_at->getPlaceHolder()) ?>" value="<?php echo $pratiche->updated_at->EditValue ?>"<?php echo $pratiche->updated_at->EditAttributes() ?>>
</span>
<?php echo $pratiche->updated_at->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($pratiche->deleted_at->Visible) { // deleted_at ?>
	<div id="r_deleted_at" class="form-group">
		<label id="elh_pratiche_deleted_at" for="x_deleted_at" class="col-sm-2 control-label ewLabel"><?php echo $pratiche->deleted_at->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $pratiche->deleted_at->CellAttributes() ?>>
<span id="el_pratiche_deleted_at">
<input type="text" data-table="pratiche" data-field="x_deleted_at" data-page="5" name="x_deleted_at" id="x_deleted_at" placeholder="<?php echo ew_HtmlEncode($pratiche->deleted_at->getPlaceHolder()) ?>" value="<?php echo $pratiche->deleted_at->EditValue ?>"<?php echo $pratiche->deleted_at->EditAttributes() ?>>
</span>
<?php echo $pratiche->deleted_at->CustomMsg ?></div></div>
	</div>
<?php } */ ?>
</div>
			</div>
		</div>
	</div>
</div>
</div>
<?php if ($pratiche->getCurrentDetailTable() <> "") { ?>
<?php
	$FirstActiveDetailTable = $pratiche_add->DetailPages->ActivePageIndex();
?>
<div class="ewDetailPages">
<div class="panel-group" id="pratiche_add_details">

</div>
</div>
<?php } ?>
<?php if (!$pratiche_add->IsModal) { ?>
<div class="form-group">
	<div class="col-sm-offset-2 col-sm-10">
<button class="btn btn-primary ewButton" name="btnAction" id="btnAction" type="submit"><?php echo $Language->Phrase("AddBtn") ?></button>
<button class="btn btn-default ewButton" name="btnCancel" id="btnCancel" type="button" data-href="<?php echo $pratiche_add->getReturnUrl() ?>"><?php echo $Language->Phrase("CancelBtn") ?></button>
	</div>
</div>
<?php } ?>
</form>
<script type="text/javascript">
fpraticheadd.Init();
</script>
<?php
$pratiche_add->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php include_once "footer.php" ?>
<?php
$pratiche_add->Page_Terminate();
?>
