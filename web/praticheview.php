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

$pratiche_view = NULL; // Initialize page object first

class cpratiche_view extends cpratiche {

	// Page ID
	var $PageID = 'view';

	// Project ID
	var $ProjectID = "{F9143693-A079-4864-B202-E72B9CAF2AFA}";

	// Table name
	var $TableName = 'pratiche';

	// Page object name
	var $PageObjName = 'pratiche_view';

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

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;
	var $ExportPdfUrl;

	// Custom export
	var $ExportExcelCustom = FALSE;
	var $ExportWordCustom = FALSE;
	var $ExportPdfCustom = FALSE;
	var $ExportEmailCustom = FALSE;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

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
		$KeyUrl = "";
		if (@$_GET["id"] <> "") {
			$this->RecKey["id"] = $_GET["id"];
			$KeyUrl .= "&amp;id=" . urlencode($this->RecKey["id"]);
		}
		$this->ExportPrintUrl = $this->PageUrl() . "export=print" . $KeyUrl;
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html" . $KeyUrl;
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel" . $KeyUrl;
		$this->ExportWordUrl = $this->PageUrl() . "export=word" . $KeyUrl;
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml" . $KeyUrl;
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv" . $KeyUrl;
		$this->ExportPdfUrl = $this->PageUrl() . "export=pdf" . $KeyUrl;

		// Table object (divisioni)
		if (!isset($GLOBALS['divisioni'])) $GLOBALS['divisioni'] = new cdivisioni();

		// Table object (users)
		if (!isset($GLOBALS['users'])) $GLOBALS['users'] = new cusers();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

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

		// Export options
		$this->ExportOptions = new cListOptions();
		$this->ExportOptions->Tag = "div";
		$this->ExportOptions->TagClassName = "ewExportOption";

		// Other options
		$this->OtherOptions['action'] = new cListOptions();
		$this->OtherOptions['action']->Tag = "div";
		$this->OtherOptions['action']->TagClassName = "ewActionOption";
		$this->OtherOptions['detail'] = new cListOptions();
		$this->OtherOptions['detail']->Tag = "div";
		$this->OtherOptions['detail']->TagClassName = "ewDetailOption";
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
		if (!$Security->CanView()) {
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

		// Get export parameters
		$custom = "";
		if (@$_GET["export"] <> "") {
			$this->Export = $_GET["export"];
			$custom = @$_GET["custom"];
		} elseif (@$_POST["export"] <> "") {
			$this->Export = $_POST["export"];
			$custom = @$_POST["custom"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$this->Export = $_POST["exporttype"];
			$custom = @$_POST["custom"];
		} else {
			$this->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExportFile = $this->TableVar; // Get export file, used in header
		if (@$_GET["id"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["id"]);
		}

		// Get custom export parameters
		if ($this->Export <> "" && $custom <> "") {
			$this->CustomExport = $this->Export;
			$this->Export = "print";
		}
		$gsCustomExport = $this->CustomExport;
		$gsExport = $this->Export; // Get export parameter, used in header

		// Update Export URLs
		if (defined("EW_USE_PHPEXCEL"))
			$this->ExportExcelCustom = FALSE;
		if ($this->ExportExcelCustom)
			$this->ExportExcelUrl .= "&amp;custom=1";
		if (defined("EW_USE_PHPWORD"))
			$this->ExportWordCustom = FALSE;
		if ($this->ExportWordCustom)
			$this->ExportWordUrl .= "&amp;custom=1";
		if ($this->ExportPdfCustom)
			$this->ExportPdfUrl .= "&amp;custom=1";
		$this->CurrentAction = (@$_GET["a"] <> "") ? $_GET["a"] : @$_POST["a_list"]; // Set up current action

		// Setup export options
		$this->SetupExportOptions();
		$this->id->SetVisibility();
		$this->id->Visible = !$this->IsAdd() && !$this->IsCopy() && !$this->IsGridAdd();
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
		$this->tempo_stimato_rogito->SetVisibility();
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
	var $ExportOptions; // Export options
	var $OtherOptions = array(); // Other options
	var $DisplayRecs = 1;
	var $DbMasterFilter;
	var $DbDetailFilter;
	var $StartRec;
	var $StopRec;
	var $TotalRecs = 0;
	var $RecRange = 10;
	var $RecCnt;
	var $RecKey = array();
	var $IsModal = FALSE;
	var $rilievi_pratiche_Count;
	var $documenti_Count;
	var $rilievi_accessori_pratiche_Count;
	var $rilievi_sintesi_pratiche_Count;
	var $Recordset;
	var $MultiPages; // Multi pages object
	var $DetailPages; // Detail pages object

	//
	// Page main
	//
	function Page_Main() {
		global $Language;
		global $gbSkipHeaderFooter;

		// Check modal
		$this->IsModal = (@$_GET["modal"] == "1" || @$_POST["modal"] == "1");
		if ($this->IsModal)
			$gbSkipHeaderFooter = TRUE;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;

		// Set up master/detail parameters
		$this->SetUpMasterParms();

		// Set up Breadcrumb
		if ($this->Export == "")
			$this->SetupBreadcrumb();
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["id"] <> "") {
				$this->id->setQueryStringValue($_GET["id"]);
				$this->RecKey["id"] = $this->id->QueryStringValue;
			} elseif (@$_POST["id"] <> "") {
				$this->id->setFormValue($_POST["id"]);
				$this->RecKey["id"] = $this->id->FormValue;
			} else {
				$sReturnUrl = "pratichelist.php"; // Return to list
			}

			// Get action
			$this->CurrentAction = "I"; // Display form
			switch ($this->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						if ($this->getSuccessMessage() == "" && $this->getFailureMessage() == "")
							$this->setFailureMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "pratichelist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if ($this->CustomExport == "" && in_array($this->Export, array("html","word","excel","xml","csv","email","pdf"))) {
				$this->ExportData();
				$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "pratichelist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$this->RowType = EW_ROWTYPE_VIEW;
		$this->ResetAttrs();
		$this->RenderRow();

		// Set up detail parameters
		$this->SetUpDetailParms();
	}

	// Set up other options
	function SetupOtherOptions() {
		global $Language, $Security;
		$options = &$this->OtherOptions;
		$option = &$options["action"];

		// Add
		$item = &$option->Add("add");
		$addcaption = ew_HtmlTitle($Language->Phrase("ViewPageAddLink"));
		if ($this->IsModal) // Modal
			$item->Body = "<a class=\"ewAction ewAdd\" title=\"" . $addcaption . "\" data-caption=\"" . $addcaption . "\" href=\"javascript:void(0);\" onclick=\"ew_ModalDialogShow({lnk:this,url:'" . ew_HtmlEncode($this->AddUrl) . "',caption:'" . $addcaption . "'});\">" . $Language->Phrase("ViewPageAddLink") . "</a>";
		else
			$item->Body = "<a class=\"ewAction ewAdd\" title=\"" . $addcaption . "\" data-caption=\"" . $addcaption . "\" href=\"" . ew_HtmlEncode($this->AddUrl) . "\">" . $Language->Phrase("ViewPageAddLink") . "</a>";
		//$item->Visible = ($this->AddUrl <> "" && $Security->CanAdd());
		$item->Visible = FALSE;

		// Edit
		$item = &$option->Add("edit");
		$editcaption = ew_HtmlTitle($Language->Phrase("ViewPageEditLink"));
		if ($this->IsModal) // Modal
			$item->Body = "<a class=\"ewAction ewEdit\" title=\"" . $editcaption . "\" data-caption=\"" . $editcaption . "\" href=\"javascript:void(0);\" onclick=\"ew_ModalDialogShow({lnk:this,url:'" . ew_HtmlEncode($this->EditUrl) . "',caption:'" . $editcaption . "'});\">" . $Language->Phrase("ViewPageEditLink") . "</a>";
		else
			$item->Body = "<a class=\"ewAction ewEdit\" title=\"" . $editcaption . "\" data-caption=\"" . $editcaption . "\" href=\"" . ew_HtmlEncode($this->GetEditUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_pratiche,documenti,rilievi_accessori_pratiche,rilievi_sintesi_pratiche")) . "\">" . $Language->Phrase("ViewPageEditLink") . "</a>";
		$item->Visible = ($this->EditUrl <> "" && $Security->CanEdit());

		// Delete
		$item = &$option->Add("delete");
		if ($this->IsModal) // Handle as inline delete
			$item->Body = "<a onclick=\"return ew_ConfirmDelete(this);\" class=\"ewAction ewDelete\" title=\"" . ew_HtmlTitle($Language->Phrase("ViewPageDeleteLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("ViewPageDeleteLink")) . "\" href=\"" . ew_HtmlEncode(ew_AddQueryStringToUrl($this->DeleteUrl, "a_delete=1")) . "\">" . $Language->Phrase("ViewPageDeleteLink") . "</a>";
		else
			$item->Body = "<a class=\"ewAction ewDelete\" title=\"" . ew_HtmlTitle($Language->Phrase("ViewPageDeleteLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("ViewPageDeleteLink")) . "\" href=\"" . ew_HtmlEncode($this->DeleteUrl) . "\">" . $Language->Phrase("ViewPageDeleteLink") . "</a>";
		$item->Visible = ($this->DeleteUrl <> "" && $Security->CanDelete());
		$option = &$options["detail"];
		$DetailTableLink = "";
		$DetailViewTblVar = "";
		$DetailCopyTblVar = "";
		$DetailEditTblVar = "";

		// "detail_rilievi_pratiche"
		$item = &$option->Add("detail_rilievi_pratiche");
		$body = $Language->Phrase("ViewPageDetailLink") . $Language->TablePhrase("rilievi_pratiche", "TblCaption");
		$body .= str_replace("%c", $this->rilievi_pratiche_Count, $Language->Phrase("DetailCount"));
		$body = "<a class=\"btn btn-default btn-sm ewRowLink ewDetail\" data-action=\"list\" href=\"" . ew_HtmlEncode("rilievi_pratichelist.php?" . EW_TABLE_SHOW_MASTER . "=pratiche&fk_id=" . urlencode(strval($this->id->CurrentValue)) . "") . "\">" . $body . "</a>";
		$links = "";
		if ($GLOBALS["rilievi_pratiche_grid"] && $GLOBALS["rilievi_pratiche_grid"]->DetailView && $Security->CanView() && $Security->AllowView(CurrentProjectID() . 'rilievi_pratiche')) {
			$links .= "<li><a class=\"ewRowLink ewDetailView\" data-action=\"view\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailViewLink")) . "\" href=\"" . ew_HtmlEncode($this->GetViewUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_pratiche")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailViewLink")) . "</a></li>";
			if ($DetailViewTblVar <> "") $DetailViewTblVar .= ",";
			$DetailViewTblVar .= "rilievi_pratiche";
		}
		if ($GLOBALS["rilievi_pratiche_grid"] && $GLOBALS["rilievi_pratiche_grid"]->DetailEdit && $Security->CanEdit() && $Security->AllowEdit(CurrentProjectID() . 'rilievi_pratiche')) {
			$links .= "<li><a class=\"ewRowLink ewDetailEdit\" data-action=\"edit\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailEditLink")) . "\" href=\"" . ew_HtmlEncode($this->GetEditUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_pratiche")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailEditLink")) . "</a></li>";
			if ($DetailEditTblVar <> "") $DetailEditTblVar .= ",";
			$DetailEditTblVar .= "rilievi_pratiche";
		}
		if ($links <> "") {
			$body .= "<button class=\"dropdown-toggle btn btn-default btn-sm ewDetail\" data-toggle=\"dropdown\"><b class=\"caret\"></b></button>";
			$body .= "<ul class=\"dropdown-menu\">". $links . "</ul>";
		}
		$body = "<div class=\"btn-group\">" . $body . "</div>";
		$item->Body = $body;
		$item->Visible = $Security->AllowList(CurrentProjectID() . 'rilievi_pratiche');
		if ($item->Visible) {
			if ($DetailTableLink <> "") $DetailTableLink .= ",";
			$DetailTableLink .= "rilievi_pratiche";
		}
		if ($this->ShowMultipleDetails) $item->Visible = FALSE;

		// "detail_documenti"
		$item = &$option->Add("detail_documenti");
		$body = $Language->Phrase("ViewPageDetailLink") . $Language->TablePhrase("documenti", "TblCaption");
		$body .= str_replace("%c", $this->documenti_Count, $Language->Phrase("DetailCount"));
		$body = "<a class=\"btn btn-default btn-sm ewRowLink ewDetail\" data-action=\"list\" href=\"" . ew_HtmlEncode("documentilist.php?" . EW_TABLE_SHOW_MASTER . "=pratiche&fk_id=" . urlencode(strval($this->id->CurrentValue)) . "") . "\">" . $body . "</a>";
		$links = "";
		if ($GLOBALS["documenti_grid"] && $GLOBALS["documenti_grid"]->DetailView && $Security->CanView() && $Security->AllowView(CurrentProjectID() . 'documenti')) {
			$links .= "<li><a class=\"ewRowLink ewDetailView\" data-action=\"view\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailViewLink")) . "\" href=\"" . ew_HtmlEncode($this->GetViewUrl(EW_TABLE_SHOW_DETAIL . "=documenti")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailViewLink")) . "</a></li>";
			if ($DetailViewTblVar <> "") $DetailViewTblVar .= ",";
			$DetailViewTblVar .= "documenti";
		}
		if ($GLOBALS["documenti_grid"] && $GLOBALS["documenti_grid"]->DetailEdit && $Security->CanEdit() && $Security->AllowEdit(CurrentProjectID() . 'documenti')) {
			$links .= "<li><a class=\"ewRowLink ewDetailEdit\" data-action=\"edit\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailEditLink")) . "\" href=\"" . ew_HtmlEncode($this->GetEditUrl(EW_TABLE_SHOW_DETAIL . "=documenti")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailEditLink")) . "</a></li>";
			if ($DetailEditTblVar <> "") $DetailEditTblVar .= ",";
			$DetailEditTblVar .= "documenti";
		}
		if ($links <> "") {
			$body .= "<button class=\"dropdown-toggle btn btn-default btn-sm ewDetail\" data-toggle=\"dropdown\"><b class=\"caret\"></b></button>";
			$body .= "<ul class=\"dropdown-menu\">". $links . "</ul>";
		}
		$body = "<div class=\"btn-group\">" . $body . "</div>";
		$item->Body = $body;
		$item->Visible = $Security->AllowList(CurrentProjectID() . 'documenti');
		if ($item->Visible) {
			if ($DetailTableLink <> "") $DetailTableLink .= ",";
			$DetailTableLink .= "documenti";
		}
		if ($this->ShowMultipleDetails) $item->Visible = FALSE;

		// "detail_rilievi_accessori_pratiche"
		$item = &$option->Add("detail_rilievi_accessori_pratiche");
		$body = $Language->Phrase("ViewPageDetailLink") . $Language->TablePhrase("rilievi_accessori_pratiche", "TblCaption");
		$body .= str_replace("%c", $this->rilievi_accessori_pratiche_Count, $Language->Phrase("DetailCount"));
		$body = "<a class=\"btn btn-default btn-sm ewRowLink ewDetail\" data-action=\"list\" href=\"" . ew_HtmlEncode("rilievi_accessori_pratichelist.php?" . EW_TABLE_SHOW_MASTER . "=pratiche&fk_id=" . urlencode(strval($this->id->CurrentValue)) . "") . "\">" . $body . "</a>";
		$links = "";
		if ($GLOBALS["rilievi_accessori_pratiche_grid"] && $GLOBALS["rilievi_accessori_pratiche_grid"]->DetailView && $Security->CanView() && $Security->AllowView(CurrentProjectID() . 'rilievi_accessori_pratiche')) {
			$links .= "<li><a class=\"ewRowLink ewDetailView\" data-action=\"view\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailViewLink")) . "\" href=\"" . ew_HtmlEncode($this->GetViewUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_accessori_pratiche")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailViewLink")) . "</a></li>";
			if ($DetailViewTblVar <> "") $DetailViewTblVar .= ",";
			$DetailViewTblVar .= "rilievi_accessori_pratiche";
		}
		if ($GLOBALS["rilievi_accessori_pratiche_grid"] && $GLOBALS["rilievi_accessori_pratiche_grid"]->DetailEdit && $Security->CanEdit() && $Security->AllowEdit(CurrentProjectID() . 'rilievi_accessori_pratiche')) {
			$links .= "<li><a class=\"ewRowLink ewDetailEdit\" data-action=\"edit\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailEditLink")) . "\" href=\"" . ew_HtmlEncode($this->GetEditUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_accessori_pratiche")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailEditLink")) . "</a></li>";
			if ($DetailEditTblVar <> "") $DetailEditTblVar .= ",";
			$DetailEditTblVar .= "rilievi_accessori_pratiche";
		}
		if ($links <> "") {
			$body .= "<button class=\"dropdown-toggle btn btn-default btn-sm ewDetail\" data-toggle=\"dropdown\"><b class=\"caret\"></b></button>";
			$body .= "<ul class=\"dropdown-menu\">". $links . "</ul>";
		}
		$body = "<div class=\"btn-group\">" . $body . "</div>";
		$item->Body = $body;
		$item->Visible = $Security->AllowList(CurrentProjectID() . 'rilievi_accessori_pratiche');
		if ($item->Visible) {
			if ($DetailTableLink <> "") $DetailTableLink .= ",";
			$DetailTableLink .= "rilievi_accessori_pratiche";
		}
		if ($this->ShowMultipleDetails) $item->Visible = FALSE;

		// "detail_rilievi_sintesi_pratiche"
		$item = &$option->Add("detail_rilievi_sintesi_pratiche");
		$body = $Language->Phrase("ViewPageDetailLink") . $Language->TablePhrase("rilievi_sintesi_pratiche", "TblCaption");
		$body .= str_replace("%c", $this->rilievi_sintesi_pratiche_Count, $Language->Phrase("DetailCount"));
		$body = "<a class=\"btn btn-default btn-sm ewRowLink ewDetail\" data-action=\"list\" href=\"" . ew_HtmlEncode("rilievi_sintesi_pratichelist.php?" . EW_TABLE_SHOW_MASTER . "=pratiche&fk_id=" . urlencode(strval($this->id->CurrentValue)) . "") . "\">" . $body . "</a>";
		$links = "";
		if ($GLOBALS["rilievi_sintesi_pratiche_grid"] && $GLOBALS["rilievi_sintesi_pratiche_grid"]->DetailView && $Security->CanView() && $Security->AllowView(CurrentProjectID() . 'rilievi_sintesi_pratiche')) {
			$links .= "<li><a class=\"ewRowLink ewDetailView\" data-action=\"view\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailViewLink")) . "\" href=\"" . ew_HtmlEncode($this->GetViewUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_sintesi_pratiche")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailViewLink")) . "</a></li>";
			if ($DetailViewTblVar <> "") $DetailViewTblVar .= ",";
			$DetailViewTblVar .= "rilievi_sintesi_pratiche";
		}
		if ($GLOBALS["rilievi_sintesi_pratiche_grid"] && $GLOBALS["rilievi_sintesi_pratiche_grid"]->DetailEdit && $Security->CanEdit() && $Security->AllowEdit(CurrentProjectID() . 'rilievi_sintesi_pratiche')) {
			$links .= "<li><a class=\"ewRowLink ewDetailEdit\" data-action=\"edit\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailEditLink")) . "\" href=\"" . ew_HtmlEncode($this->GetEditUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_sintesi_pratiche")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailEditLink")) . "</a></li>";
			if ($DetailEditTblVar <> "") $DetailEditTblVar .= ",";
			$DetailEditTblVar .= "rilievi_sintesi_pratiche";
		}
		if ($links <> "") {
			$body .= "<button class=\"dropdown-toggle btn btn-default btn-sm ewDetail\" data-toggle=\"dropdown\"><b class=\"caret\"></b></button>";
			$body .= "<ul class=\"dropdown-menu\">". $links . "</ul>";
		}
		$body = "<div class=\"btn-group\">" . $body . "</div>";
		$item->Body = $body;
		$item->Visible = $Security->AllowList(CurrentProjectID() . 'rilievi_sintesi_pratiche');
		if ($item->Visible) {
			if ($DetailTableLink <> "") $DetailTableLink .= ",";
			$DetailTableLink .= "rilievi_sintesi_pratiche";
		}
		if ($this->ShowMultipleDetails) $item->Visible = FALSE;

		// Multiple details
		if ($this->ShowMultipleDetails) {
			$body = $Language->Phrase("MultipleMasterDetails");
			$body = "<div class=\"btn-group\">";
			$links = "";
			if ($DetailViewTblVar <> "") {
				$links .= "<li><a class=\"ewRowLink ewDetailView\" data-action=\"view\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailViewLink")) . "\" href=\"" . ew_HtmlEncode($this->GetViewUrl(EW_TABLE_SHOW_DETAIL . "=" . $DetailViewTblVar)) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailViewLink")) . "</a></li>";
			}
			if ($DetailEditTblVar <> "") {
				$links .= "<li><a class=\"ewRowLink ewDetailEdit\" data-action=\"edit\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailEditLink")) . "\" href=\"" . ew_HtmlEncode($this->GetEditUrl(EW_TABLE_SHOW_DETAIL . "=" . $DetailEditTblVar)) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailEditLink")) . "</a></li>";
			}
			if ($DetailCopyTblVar <> "") {
				$links .= "<li><a class=\"ewRowLink ewDetailCopy\" data-action=\"add\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailCopyLink")) . "\" href=\"" . ew_HtmlEncode($this->GetCopyUrl(EW_TABLE_SHOW_DETAIL . "=" . $DetailCopyTblVar)) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailCopyLink")) . "</a></li>";
			}
			if ($links <> "") {
				$body .= "<button class=\"dropdown-toggle btn btn-default btn-sm ewMasterDetail\" title=\"" . ew_HtmlTitle($Language->Phrase("MultipleMasterDetails")) . "\" data-toggle=\"dropdown\">" . $Language->Phrase("MultipleMasterDetails") . "<b class=\"caret\"></b></button>";
				$body .= "<ul class=\"dropdown-menu ewMenu\">". $links . "</ul>";
			}
			$body .= "</div>";

			// Multiple details
			//$oListOpt = &$option->Add("details");
			//$oListOpt->Body = $body;
		}

		// Set up detail default
		$option = &$options["detail"];
		$options["detail"]->DropDownButtonPhrase = $Language->Phrase("ButtonDetails");
		$option->UseImageAndText = TRUE;
		$ar = explode(",", $DetailTableLink);
		$cnt = count($ar);
		$option->UseDropDownButton = ($cnt > 1);
		$option->UseButtonGroup = TRUE;
		$item = &$option->Add($option->GroupOptionName);
		$item->Body = "";
		$item->Visible = FALSE;

		// Set up action default
		$option = &$options["action"];
		$option->DropDownButtonPhrase = $Language->Phrase("ButtonActions");
		$option->UseImageAndText = TRUE;
		$option->UseDropDownButton = FALSE;
		$option->UseButtonGroup = TRUE;
		$item = &$option->Add($option->GroupOptionName);
		$item->Body = "";
		$item->Visible = FALSE;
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

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {

		// Load List page SQL
		$sSql = $this->SelectSQL(true);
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

		$this->setSqlSelect("SELECT * FROM pratiche");

		// Load SQL based on filter
		$this->CurrentFilter = $sFilter;
		$sSql = $this->SQL(true);
		$conn = &$this->Connection();
		$res = FALSE;
		//die($sSql);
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
		if (!isset($GLOBALS["rilievi_pratiche_grid"])) $GLOBALS["rilievi_pratiche_grid"] = new crilievi_pratiche_grid;
		$sDetailFilter = $GLOBALS["rilievi_pratiche"]->SqlDetailFilter_pratiche();
		$sDetailFilter = str_replace("@pratiche_id@", ew_AdjustSql($this->id->DbValue, "DB"), $sDetailFilter);
		$GLOBALS["rilievi_pratiche"]->setCurrentMasterTable("pratiche");
		$sDetailFilter = $GLOBALS["rilievi_pratiche"]->ApplyUserIDFilters($sDetailFilter);
		$this->rilievi_pratiche_Count = $GLOBALS["rilievi_pratiche"]->LoadRecordCount($sDetailFilter);
		if (!isset($GLOBALS["documenti_grid"])) $GLOBALS["documenti_grid"] = new cdocumenti_grid;
		$sDetailFilter = $GLOBALS["documenti"]->SqlDetailFilter_pratiche();
		$sDetailFilter = str_replace("@pratiche_id@", ew_AdjustSql($this->id->DbValue, "DB"), $sDetailFilter);
		$GLOBALS["documenti"]->setCurrentMasterTable("pratiche");
		$sDetailFilter = $GLOBALS["documenti"]->ApplyUserIDFilters($sDetailFilter);
		$this->documenti_Count = $GLOBALS["documenti"]->LoadRecordCount($sDetailFilter);
		if (!isset($GLOBALS["rilievi_accessori_pratiche_grid"])) $GLOBALS["rilievi_accessori_pratiche_grid"] = new crilievi_accessori_pratiche_grid;
		$sDetailFilter = $GLOBALS["rilievi_accessori_pratiche"]->SqlDetailFilter_pratiche();
		$sDetailFilter = str_replace("@pratiche_id@", ew_AdjustSql($this->id->DbValue, "DB"), $sDetailFilter);
		$GLOBALS["rilievi_accessori_pratiche"]->setCurrentMasterTable("pratiche");
		$sDetailFilter = $GLOBALS["rilievi_accessori_pratiche"]->ApplyUserIDFilters($sDetailFilter);
		$this->rilievi_accessori_pratiche_Count = $GLOBALS["rilievi_accessori_pratiche"]->LoadRecordCount($sDetailFilter);
		if (!isset($GLOBALS["rilievi_sintesi_pratiche_grid"])) $GLOBALS["rilievi_sintesi_pratiche_grid"] = new crilievi_sintesi_pratiche_grid;
		$sDetailFilter = $GLOBALS["rilievi_sintesi_pratiche"]->SqlDetailFilter_pratiche();
		$sDetailFilter = str_replace("@pratiche_id@", ew_AdjustSql($this->id->DbValue, "DB"), $sDetailFilter);
		$GLOBALS["rilievi_sintesi_pratiche"]->setCurrentMasterTable("pratiche");
		$sDetailFilter = $GLOBALS["rilievi_sintesi_pratiche"]->ApplyUserIDFilters($sDetailFilter);
		$this->rilievi_sintesi_pratiche_Count = $GLOBALS["rilievi_sintesi_pratiche"]->LoadRecordCount($sDetailFilter);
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

	// Render row values based on field settings
	function RenderRow() {
		global $Security, $Language, $gsLanguage;

		// Initialize URLs
		$this->AddUrl = $this->GetAddUrl();
		$this->EditUrl = $this->GetEditUrl();
		$this->CopyUrl = $this->GetCopyUrl();
		$this->DeleteUrl = $this->GetDeleteUrl();
		$this->ListUrl = $this->GetListUrl();
		$this->SetupOtherOptions();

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
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk." AND cod_provincia = '".$this->cod_provincia->CurrentValue."'";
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
		$sSqlWrk = "SELECT `id`, `name` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp5Fld` FROM `users`";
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

			// id
			$this->id->LinkCustomAttributes = "";
			$this->id->HrefValue = "";
			$this->id->TooltipValue = "";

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
		}

		// Call Row Rendered event
		if ($this->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$this->Row_Rendered();
	}

	// Set up export options
	function SetupExportOptions() {
		global $Language;

		// Printer friendly
		$item = &$this->ExportOptions->Add("print");
		$item->Body = "<a href=\"" . $this->ExportPrintUrl . "\" class=\"ewExportLink ewPrint\" title=\"" . ew_HtmlEncode($Language->Phrase("PrinterFriendlyText")) . "\" data-caption=\"" . ew_HtmlEncode($Language->Phrase("PrinterFriendlyText")) . "\">" . $Language->Phrase("PrinterFriendly") . "</a>";
		$item->Visible = TRUE;

		// Export to Excel
		$item = &$this->ExportOptions->Add("excel");
		$item->Body = "<a href=\"" . $this->ExportExcelUrl . "\" class=\"ewExportLink ewExcel\" title=\"" . ew_HtmlEncode($Language->Phrase("ExportToExcelText")) . "\" data-caption=\"" . ew_HtmlEncode($Language->Phrase("ExportToExcelText")) . "\">" . $Language->Phrase("ExportToExcel") . "</a>";
		$item->Visible = FALSE;

		// Export to Word
		$item = &$this->ExportOptions->Add("word");
		$item->Body = "<a href=\"" . $this->ExportWordUrl . "\" class=\"ewExportLink ewWord\" title=\"" . ew_HtmlEncode($Language->Phrase("ExportToWordText")) . "\" data-caption=\"" . ew_HtmlEncode($Language->Phrase("ExportToWordText")) . "\">" . $Language->Phrase("ExportToWord") . "</a>";
		$item->Visible = FALSE;

		// Export to Html
		$item = &$this->ExportOptions->Add("html");
		$item->Body = "<a href=\"" . $this->ExportHtmlUrl . "\" class=\"ewExportLink ewHtml\" title=\"" . ew_HtmlEncode($Language->Phrase("ExportToHtmlText")) . "\" data-caption=\"" . ew_HtmlEncode($Language->Phrase("ExportToHtmlText")) . "\">" . $Language->Phrase("ExportToHtml") . "</a>";
		$item->Visible = FALSE;

		// Export to Xml
		$item = &$this->ExportOptions->Add("xml");
		$item->Body = "<a href=\"" . $this->ExportXmlUrl . "\" class=\"ewExportLink ewXml\" title=\"" . ew_HtmlEncode($Language->Phrase("ExportToXmlText")) . "\" data-caption=\"" . ew_HtmlEncode($Language->Phrase("ExportToXmlText")) . "\">" . $Language->Phrase("ExportToXml") . "</a>";
		$item->Visible = FALSE;

		// Export to Csv
		$item = &$this->ExportOptions->Add("csv");
		$item->Body = "<a href=\"" . $this->ExportCsvUrl . "\" class=\"ewExportLink ewCsv\" title=\"" . ew_HtmlEncode($Language->Phrase("ExportToCsvText")) . "\" data-caption=\"" . ew_HtmlEncode($Language->Phrase("ExportToCsvText")) . "\">" . $Language->Phrase("ExportToCsv") . "</a>";
		$item->Visible = FALSE;

		// Export to Pdf
		$item = &$this->ExportOptions->Add("pdf");
		$item->Body = "<a href=\"" . $this->ExportPdfUrl . "\" class=\"ewExportLink ewPdf\" title=\"" . ew_HtmlEncode($Language->Phrase("ExportToPDFText")) . "\" data-caption=\"" . ew_HtmlEncode($Language->Phrase("ExportToPDFText")) . "\">" . $Language->Phrase("ExportToPDF") . "</a>";
		$item->Visible = FALSE;

		// Export to Email
		$item = &$this->ExportOptions->Add("email");
		$url = "";
		$item->Body = "<button id=\"emf_pratiche\" class=\"ewExportLink ewEmail\" title=\"" . $Language->Phrase("ExportToEmailText") . "\" data-caption=\"" . $Language->Phrase("ExportToEmailText") . "\" onclick=\"ew_EmailDialogShow({lnk:'emf_pratiche',hdr:ewLanguage.Phrase('ExportToEmailText'),f:document.fpraticheview,key:" . ew_ArrayToJsonAttr($this->RecKey) . ",sel:false" . $url . "});\">" . $Language->Phrase("ExportToEmail") . "</button>";
		$item->Visible = FALSE;

		// Drop down button for export
		$this->ExportOptions->UseButtonGroup = TRUE;
		$this->ExportOptions->UseImageAndText = TRUE;
		$this->ExportOptions->UseDropDownButton = FALSE;
		if ($this->ExportOptions->UseButtonGroup && ew_IsMobile())
			$this->ExportOptions->UseDropDownButton = TRUE;
		$this->ExportOptions->DropDownButtonPhrase = $Language->Phrase("ButtonExport");

		// Add group option item
		$item = &$this->ExportOptions->Add($this->ExportOptions->GroupOptionName);
		$item->Body = "";
		$item->Visible = FALSE;

		// Hide options for export
		if ($this->Export <> "")
			$this->ExportOptions->HideAllOptions();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email/PDF format
	function ExportData() {
		$utf8 = (strtolower(EW_CHARSET) == "utf-8");
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->TotalRecs = $this->SelectRecordCount();
		} else {
			if (!$this->Recordset)
				$this->Recordset = $this->LoadRecordset();
			$rs = &$this->Recordset;
			if ($rs)
				$this->TotalRecs = $rs->RecordCount();
		}
		$this->StartRec = 1;
		$this->SetUpStartRec(); // Set up start record position

		// Set the last record to display
		if ($this->DisplayRecs <= 0) {
			$this->StopRec = $this->TotalRecs;
		} else {
			$this->StopRec = $this->StartRec + $this->DisplayRecs - 1;
		}
		if (!$rs) {
			header("Content-Type:"); // Remove header
			header("Content-Disposition:");
			$this->ShowMessage();
			return;
		}
		$this->ExportDoc = ew_ExportDocument($this, "v");
		$Doc = &$this->ExportDoc;
		if ($bSelectLimit) {
			$this->StartRec = 1;
			$this->StopRec = $this->DisplayRecs <= 0 ? $this->TotalRecs : $this->DisplayRecs;
		} else {

			//$this->StartRec = $this->StartRec;
			//$this->StopRec = $this->StopRec;

		}

		// Call Page Exporting server event
		$this->ExportDoc->ExportCustom = !$this->Page_Exporting();
		$ParentTable = "";
		$sHeader = $this->PageHeader;
		$this->Page_DataRendering($sHeader);
		$Doc->Text .= $sHeader;
		$this->ExportDocument($Doc, $rs, $this->StartRec, $this->StopRec, "view");

		// Export detail records (rilievi_pratiche)
		if (EW_EXPORT_DETAIL_RECORDS && in_array("rilievi_pratiche", explode(",", $this->getCurrentDetailTable()))) {
			global $rilievi_pratiche;
			if (!isset($rilievi_pratiche)) $rilievi_pratiche = new crilievi_pratiche;
			$rsdetail = $rilievi_pratiche->LoadRs($rilievi_pratiche->GetDetailFilter()); // Load detail records
			if ($rsdetail && !$rsdetail->EOF) {
				$ExportStyle = $Doc->Style;
				$Doc->SetStyle("h"); // Change to horizontal
				if ($this->Export <> "csv" || EW_EXPORT_DETAIL_RECORDS_FOR_CSV) {
					$Doc->ExportEmptyRow();
					$detailcnt = $rsdetail->RecordCount();
					$rilievi_pratiche->ExportDocument($Doc, $rsdetail, 1, $detailcnt);
				}
				$Doc->SetStyle($ExportStyle); // Restore
				$rsdetail->Close();
			}
		}

		// Export detail records (documenti)
		if (EW_EXPORT_DETAIL_RECORDS && in_array("documenti", explode(",", $this->getCurrentDetailTable()))) {
			global $documenti;
			if (!isset($documenti)) $documenti = new cdocumenti;
			$rsdetail = $documenti->LoadRs($documenti->GetDetailFilter()); // Load detail records
			if ($rsdetail && !$rsdetail->EOF) {
				$ExportStyle = $Doc->Style;
				$Doc->SetStyle("h"); // Change to horizontal
				if ($this->Export <> "csv" || EW_EXPORT_DETAIL_RECORDS_FOR_CSV) {
					$Doc->ExportEmptyRow();
					$detailcnt = $rsdetail->RecordCount();
					$documenti->ExportDocument($Doc, $rsdetail, 1, $detailcnt);
				}
				$Doc->SetStyle($ExportStyle); // Restore
				$rsdetail->Close();
			}
		}

		// Export detail records (rilievi_accessori_pratiche)
		if (EW_EXPORT_DETAIL_RECORDS && in_array("rilievi_accessori_pratiche", explode(",", $this->getCurrentDetailTable()))) {
			global $rilievi_accessori_pratiche;
			if (!isset($rilievi_accessori_pratiche)) $rilievi_accessori_pratiche = new crilievi_accessori_pratiche;
			$rsdetail = $rilievi_accessori_pratiche->LoadRs($rilievi_accessori_pratiche->GetDetailFilter()); // Load detail records
			if ($rsdetail && !$rsdetail->EOF) {
				$ExportStyle = $Doc->Style;
				$Doc->SetStyle("h"); // Change to horizontal
				if ($this->Export <> "csv" || EW_EXPORT_DETAIL_RECORDS_FOR_CSV) {
					$Doc->ExportEmptyRow();
					$detailcnt = $rsdetail->RecordCount();
					$rilievi_accessori_pratiche->ExportDocument($Doc, $rsdetail, 1, $detailcnt);
				}
				$Doc->SetStyle($ExportStyle); // Restore
				$rsdetail->Close();
			}
		}

		// Export detail records (rilievi_sintesi_pratiche)
		if (EW_EXPORT_DETAIL_RECORDS && in_array("rilievi_sintesi_pratiche", explode(",", $this->getCurrentDetailTable()))) {
			global $rilievi_sintesi_pratiche;
			if (!isset($rilievi_sintesi_pratiche)) $rilievi_sintesi_pratiche = new crilievi_sintesi_pratiche;
			$rsdetail = $rilievi_sintesi_pratiche->LoadRs($rilievi_sintesi_pratiche->GetDetailFilter()); // Load detail records
			if ($rsdetail && !$rsdetail->EOF) {
				$ExportStyle = $Doc->Style;
				$Doc->SetStyle("h"); // Change to horizontal
				if ($this->Export <> "csv" || EW_EXPORT_DETAIL_RECORDS_FOR_CSV) {
					$Doc->ExportEmptyRow();
					$detailcnt = $rsdetail->RecordCount();
					$rilievi_sintesi_pratiche->ExportDocument($Doc, $rsdetail, 1, $detailcnt);
				}
				$Doc->SetStyle($ExportStyle); // Restore
				$rsdetail->Close();
			}
		}
		$sFooter = $this->PageFooter;
		$this->Page_DataRendered($sFooter);
		$Doc->Text .= $sFooter;

		// Close recordset
		$rs->Close();

		// Call Page Exported server event
		$this->Page_Exported();

		// Export header and footer
		$Doc->ExportHeaderAndFooter();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED && $this->Export <> "pdf")
			echo ew_DebugMsg();

		// Output data
		$Doc->Export();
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
			$this->setSessionWhere($this->GetDetailFilter());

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
				if ($GLOBALS["rilievi_pratiche_grid"]->DetailView) {
					$GLOBALS["rilievi_pratiche_grid"]->CurrentMode = "view";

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
				if ($GLOBALS["documenti_grid"]->DetailView) {
					$GLOBALS["documenti_grid"]->CurrentMode = "view";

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
				if ($GLOBALS["rilievi_accessori_pratiche_grid"]->DetailView) {
					$GLOBALS["rilievi_accessori_pratiche_grid"]->CurrentMode = "view";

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
				if ($GLOBALS["rilievi_sintesi_pratiche_grid"]->DetailView) {
					$GLOBALS["rilievi_sintesi_pratiche_grid"]->CurrentMode = "view";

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
		$PageId = "view";
		$Breadcrumb->Add("view", $PageId, $url);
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

	// Page Exporting event
	// $this->ExportDoc = export document object
	function Page_Exporting() {

		//$this->ExportDoc->Text = "my header"; // Export header
		//return FALSE; // Return FALSE to skip default export and use Row_Export event

		return TRUE; // Return TRUE to use default export and skip Row_Export event
	}

	// Row Export event
	// $this->ExportDoc = export document object
	function Row_Export($rs) {

		//$this->ExportDoc->Text .= "my content"; // Build HTML with field value: $rs["MyField"] or $this->MyField->ViewValue
	}

	// Page Exported event
	// $this->ExportDoc = export document object
	function Page_Exported() {

		//$this->ExportDoc->Text .= "my footer"; // Export footer
		//echo $this->ExportDoc->Text;

	}
}
?>
<?php ew_Header(FALSE) ?>
<?php

// Create page object
if (!isset($pratiche_view)) $pratiche_view = new cpratiche_view();

// Page init
$pratiche_view->Page_Init();

// Page main
$pratiche_view->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$pratiche_view->Page_Render();
?>
<?php include_once "header.php" ?>
<?php if ($pratiche->Export == "") { ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "view";
var CurrentForm = fpraticheview = new ew_Form("fpraticheview", "view");

// Form_CustomValidate event
fpraticheview.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fpraticheview.ValidateRequired = true;
<?php } else { ?>
fpraticheview.ValidateRequired = false; 
<?php } ?>

// Multi-Page
fpraticheview.MultiPage = new ew_MultiPage("fpraticheview");

// Dynamic selection lists
fpraticheview.Lists["x_proprietari_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_nominativo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"proprietari"};
fpraticheview.Lists["x_stati_pratiche_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_titolo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"stati_pratiche"};
fpraticheview.Lists["x_agenzia_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_name","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"users"};
fpraticheview.Lists["x_cod_regione"] = {"LinkField":"x_cod_regione","Ajax":true,"AutoFill":false,"DisplayFields":["x_regione","","",""],"ParentFields":[],"ChildFields":["x_cod_provincia"],"FilterFields":[],"Options":[],"Template":"","LinkTable":"regioni"};
fpraticheview.Lists["x_cod_provincia"] = {"LinkField":"x_cod_provincia","Ajax":true,"AutoFill":false,"DisplayFields":["x_provincia","","",""],"ParentFields":[],"ChildFields":["x_cod_comune"],"FilterFields":[],"Options":[],"Template":"","LinkTable":"province"};
fpraticheview.Lists["x_cod_comune"] = {"LinkField":"x_cod_comune","Ajax":true,"AutoFill":false,"DisplayFields":["x_comune","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"comuni"};
fpraticheview.Lists["x_conformita_urbanistica"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpraticheview.Lists["x_conformita_urbanistica"].Options = <?php echo json_encode($pratiche->conformita_urbanistica->Options()) ?>;
fpraticheview.Lists["x_conformita_catastale"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpraticheview.Lists["x_conformita_catastale"].Options = <?php echo json_encode($pratiche->conformita_catastale->Options()) ?>;
fpraticheview.Lists["x_abitabilita"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpraticheview.Lists["x_abitabilita"].Options = <?php echo json_encode($pratiche->abitabilita->Options()) ?>;
fpraticheview.Lists["x_atto_provenienza"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpraticheview.Lists["x_atto_provenienza"].Options = <?php echo json_encode($pratiche->atto_provenienza->Options()) ?>;
fpraticheview.Lists["x_relazione_completa"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpraticheview.Lists["x_relazione_completa"].Options = <?php echo json_encode($pratiche->relazione_completa->Options()) ?>;
fpraticheview.Lists["x_user_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_denominazione","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"users"};
fpraticheview.Lists["x_divisioni_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_denominazione","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"divisioni"};

// Form object for search
</script>
<script type="text/javascript">

// Write your client script here, no need to add script tags.
</script>
<?php } ?>


<div class="row">
	<div class="col-xs-8">
		<h1 class="page-title"> Relazione tecnica <?=   ($pratiche->relazione_completa->CurrentValue=='1'?'DEFINITIVA':'PRELIMINARE') ?>
			<small><br>inserita da <?=  $pratiche->user_id->ViewValue ?></small>
		</h1>
	</div>
	<div class="col-xs-4 text-right">
		<img src="template/assets/pages/img/logo-big.png" alt="" />
	</div>
</div>




<?php if ($pratiche->Export == "") { ?>
<div class="ewToolbar hidden-print">
<?php if (!$pratiche_view->IsModal) { ?>
<?php if ($pratiche->Export == "") { ?>
<?php $Breadcrumb->Render(); ?>
<?php } ?>
<?php } ?>
<?php $pratiche_view->ExportOptions->Render("body") ?>
<?php
	foreach ($pratiche_view->OtherOptions as &$option)
		$option->Render("body");
?>
<?php if (!$pratiche_view->IsModal) { ?>
<?php if ($pratiche->Export == "") { ?>
<?php echo $Language->SelectionForm(); ?>
<?php } ?>
<?php } ?>
<div class="clearfix"></div>
</div>
<?php } ?>


<?php $pratiche_view->ShowPageHeader(); ?>
<?php
$pratiche_view->ShowMessage();
?>
<form name="fpraticheview" id="fpraticheview" class="form-inline ewForm ewViewForm" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($pratiche_view->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $pratiche_view->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="pratiche">
<?php if ($pratiche_view->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<?php if ($pratiche->Export == "") { ?>
<div class="ewMultiPage">
<div class="panel-group" id="pratiche_view">
<?php } ?>

	<div class="row">
	<div class="col-xs-12 col-sm-6 col-print-6">
	<div class="panel panel-default<?php echo $pratiche_view->MultiPages->PageStyle("1") ?>">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a  data-parent="#pratiche_view" href="#tab_pratiche1"><?php echo $pratiche->PageCaption(1) ?> - Cod. <?php echo $pratiche->id->ViewValue ?></a>
			</h4>
		</div>
		<div class="<?php echo $pratiche_view->MultiPages->PageStyle("1") ?>" id="tab_pratiche1">
			<div class="panel-body">
<table class="table ewViewTable">
	<?php if ($pratiche->stati_pratiche_id->Visible) { // stati_pratiche_id ?>
		<tr id="r_stati_pratiche_id">
			<td><span id="elh_pratiche_stati_pratiche_id"><?php echo $pratiche->stati_pratiche_id->FldCaption() ?></span></td>
			<td data-name="stati_pratiche_id"<?php echo $pratiche->stati_pratiche_id->CellAttributes() ?>>
<span id="el_pratiche_stati_pratiche_id" data-page="1">
<span<?php echo $pratiche->stati_pratiche_id->ViewAttributes() ?>>
<?php echo $pratiche->stati_pratiche_id->ViewValue ?></span>
</span>
			</td>
		</tr>
	<?php } ?>

	<?php if ($pratiche->user_id->Visible) { // created_at ?>
		<tr id="r_created_at">
			<td><span id="elh_pratiche_created_at"><?php echo $pratiche->user_id->FldCaption() ?></span></td>
			<td data-name="created_at"<?php echo $pratiche->user_id->CellAttributes() ?>>
<span id="el_pratiche_created_at" data-page="5">
<span<?php echo $pratiche->user_id->ViewAttributes() ?>>
<?php echo $pratiche->user_id->ViewValue ?></span>
</span>
			</td>
		</tr>
	<?php } ?>

	<?php if ($pratiche->created_at->Visible) { // created_at ?>
		<tr id="r_created_at">
			<td><span id="elh_pratiche_created_at"><?php echo $pratiche->created_at->FldCaption() ?></span></td>
			<td data-name="created_at"<?php echo $pratiche->created_at->CellAttributes() ?>>
<span id="el_pratiche_created_at" data-page="5">
<span<?php echo $pratiche->created_at->ViewAttributes() ?>>
<?php echo $pratiche->created_at->ViewValue ?></span>
</span>
			</td>
		</tr>
	<?php } ?>
<?php if ($pratiche->agenzia_id->Visible) { // agenzia_id ?>
	<tr id="r_agenzia_id">
		<td><span id="elh_pratiche_agenzia_id"><?php echo $pratiche->agenzia_id->FldCaption() ?></span></td>
		<td data-name="agenzia_id"<?php echo $pratiche->agenzia_id->CellAttributes() ?>>
<span id="el_pratiche_agenzia_id" data-page="1">
<span<?php echo $pratiche->agenzia_id->ViewAttributes() ?>>
<?php echo $pratiche->agenzia_id->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php /*if ($pratiche->data_scadenza_mandato->Visible) { // data_scadenza_mandato ?>
	<tr id="r_data_scadenza_mandato">
		<td><span id="elh_pratiche_data_scadenza_mandato"><?php echo $pratiche->data_scadenza_mandato->FldCaption() ?></span></td>
		<td data-name="data_scadenza_mandato"<?php echo $pratiche->data_scadenza_mandato->CellAttributes() ?>>
<span id="el_pratiche_data_scadenza_mandato" data-page="1">
<span<?php echo $pratiche->data_scadenza_mandato->ViewAttributes() ?>>
<?php echo $pratiche->data_scadenza_mandato->ViewValue ?></span>
</span>
</td>
	</tr>
<?php }*/ ?>
</table>
			</div>
		</div>
	</div>
	</div>

		<?

		$proprietaro = ew_ExecuteRow("SELECT * from proprietari WHERE id = '".$pratiche->proprietari_id->CurrentValue."'");

		?>

		<div class="col-xs-12 col-sm-6 col-print-6">
			<div class="panel panel-default">
				<div class="panel-heading">
					<h4 class="panel-title">
						Dati proprietario
					</h4>
				</div>
				<div class="<?php echo $pratiche_view->MultiPages->PageStyle("1") ?>" id="tab_pratiche1">
					<div class="panel-body">
						<table class="table ewViewTable">

							<?php if ($pratiche->proprietari_id->Visible) { // proprietari_id ?>
								<tr id="r_proprietari_id">
									<td><span id="elh_pratiche_proprietari_id">Nominativo</span></td>
									<td data-name="proprietari_id"<?php echo $pratiche->proprietari_id->CellAttributes() ?>>
<span id="el_pratiche_proprietari_id" data-page="1">
<span<?php echo $pratiche->proprietari_id->ViewAttributes() ?>>
<?php echo $pratiche->proprietari_id->ViewValue ?></span>
</span>
									</td>
								</tr>
							<?php } ?>
							<tr>
								<td><span>Luogo e data di nascita</span></td>
								<td><?= $proprietaro['tipo'] ?></td>
							</tr>
							<tr>
								<td><span>Residente in</span></td>
								<td><?= $proprietaro['comune'] ?>, <?= $proprietaro['indirizzo'] ?></td>
							</tr>
							<tr>
								<td><span>Cod. Fisc.</span></td>
								<td><?= $proprietaro['cf_piva'] ?></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>



	</div>
	<hr>


	<div class="row">
		<div class="col-xs-12 col-sm-6 col-print-6">
<?php //if ($pratiche->Export == "") { ?>
	<div class="panel panel-default<?php echo $pratiche_view->MultiPages->PageStyle("2") ?>">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a  data-parent="#pratiche_view" href="#tab_pratiche2"><?php echo $pratiche->PageCaption(2) ?></a>
			</h4>
		</div>
		<div class="<?php echo $pratiche_view->MultiPages->PageStyle("2") ?>" id="tab_pratiche2">
			<div class="panel-body">
<?php //} ?>
<table class="table ewViewTable">
<?php /*if ($pratiche->cod_regione->Visible) { // cod_regione ?>
	<tr id="r_cod_regione">
		<td><span id="elh_pratiche_cod_regione"><?php echo $pratiche->cod_regione->FldCaption() ?></span></td>
		<td data-name="cod_regione"<?php echo $pratiche->cod_regione->CellAttributes() ?>>
<span id="el_pratiche_cod_regione" data-page="2">
<span<?php echo $pratiche->cod_regione->ViewAttributes() ?>>
<?php echo $pratiche->cod_regione->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } */?>
<?php /*if ($pratiche->cod_provincia->Visible) { // cod_provincia ?>
	<tr id="r_cod_provincia">
		<td><span id="elh_pratiche_cod_provincia"><?php echo $pratiche->cod_provincia->FldCaption() ?></span></td>
		<td data-name="cod_provincia"<?php echo $pratiche->cod_provincia->CellAttributes() ?>>
<span id="el_pratiche_cod_provincia" data-page="2">
<span<?php echo $pratiche->cod_provincia->ViewAttributes() ?>>
<?php echo $pratiche->cod_provincia->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } */?>
<?php if ($pratiche->cod_comune->Visible) { // cod_comune ?>
	<tr id="r_cod_comune">
		<td><span id="elh_pratiche_cod_comune">Località</span></td>
		<td data-name="cod_comune"<?php echo $pratiche->cod_comune->CellAttributes() ?>>
<span id="el_pratiche_cod_comune" data-page="2">
<span<?php echo $pratiche->cod_comune->ViewAttributes() ?>>
<?php echo $pratiche->cod_comune->ViewValue ?> (<?php echo $pratiche->cod_provincia->ViewValue ?>)</span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->indirizzo->Visible) { // indirizzo ?>
	<tr id="r_indirizzo">
		<td><span id="elh_pratiche_indirizzo"><?php echo ucfirst($pratiche->indirizzo->FldCaption()) ?></span></td>
		<td data-name="indirizzo"<?php echo $pratiche->indirizzo->CellAttributes() ?>>
<span id="el_pratiche_indirizzo" data-page="2">
<span<?php echo $pratiche->indirizzo->ViewAttributes() ?>>
<?php echo $pratiche->indirizzo->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->conformita_urbanistica->Visible) { // conformita_urbanistica ?>
	<tr id="r_conformita_urbanistica">
		<td><span id="elh_pratiche_conformita_urbanistica"><?php echo $pratiche->conformita_urbanistica->FldCaption() ?></span></td>
		<td data-name="conformita_urbanistica"<?php echo $pratiche->conformita_urbanistica->CellAttributes() ?>>
<span id="el_pratiche_conformita_urbanistica" data-page="2">
<span<?php echo $pratiche->conformita_urbanistica->ViewAttributes() ?>>
<?php echo $pratiche->conformita_urbanistica->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->conformita_catastale->Visible) { // conformita_catastale ?>
	<tr id="r_conformita_catastale">
		<td><span id="elh_pratiche_conformita_catastale"><?php echo $pratiche->conformita_catastale->FldCaption() ?></span></td>
		<td data-name="conformita_catastale"<?php echo $pratiche->conformita_catastale->CellAttributes() ?>>
<span id="el_pratiche_conformita_catastale" data-page="2">
<span<?php echo $pratiche->conformita_catastale->ViewAttributes() ?>>
<?php echo $pratiche->conformita_catastale->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->abitabilita->Visible) { // abitabilita ?>
	<tr id="r_abitabilita">
		<td><span id="elh_pratiche_abitabilita"><?php echo $pratiche->abitabilita->FldCaption() ?></span></td>
		<td data-name="abitabilita"<?php echo $pratiche->abitabilita->CellAttributes() ?>>
<span id="el_pratiche_abitabilita" data-page="2">
<span<?php echo $pratiche->abitabilita->ViewAttributes() ?>>
<?php echo $pratiche->abitabilita->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->valore_rif_imposte->Visible) { // valore_rif_imposte ?>
	<tr id="r_valore_rif_imposte">
		<td><span id="elh_pratiche_valore_rif_imposte"><?php echo $pratiche->valore_rif_imposte->FldCaption() ?></span></td>
		<td data-name="valore_rif_imposte"<?php echo $pratiche->valore_rif_imposte->CellAttributes() ?>>
<span id="el_pratiche_valore_rif_imposte" data-page="2">
<span<?php echo $pratiche->valore_rif_imposte->ViewAttributes() ?>>
<?php echo $pratiche->valore_rif_imposte->ViewValue ?> &euro;</span>
</span>
</td>
	</tr>
<?php } ?>
</table>
<?php //if ($pratiche->Export == "") { ?>
			</div>
		</div>
	</div>
<?php //} ?>
			</div>
<?php /*if ($pratiche->Export == "") { ?>
	<div class="panel panel-default<?php echo $pratiche_view->MultiPages->PageStyle("3") ?>">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a  data-parent="#pratiche_view" href="#tab_pratiche3"><?php echo $pratiche->PageCaption(3) ?></a>
			</h4>
		</div>
		<div class="<?php echo $pratiche_view->MultiPages->PageStyle("3") ?>" id="tab_pratiche3">
			<div class="panel-body">
<?php } ?>
<table class="table table-bordered table-striped ewViewTable">
<?php if ($pratiche->mq_appartamento->Visible) { // mq_appartamento ?>
	<tr id="r_mq_appartamento">
		<td><span id="elh_pratiche_mq_appartamento"><?php echo $pratiche->mq_appartamento->FldCaption() ?></span></td>
		<td data-name="mq_appartamento"<?php echo $pratiche->mq_appartamento->CellAttributes() ?>>
<span id="el_pratiche_mq_appartamento" data-page="3">
<span<?php echo $pratiche->mq_appartamento->ViewAttributes() ?>>
<?php echo $pratiche->mq_appartamento->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_indipendente->Visible) { // mq_indipendente ?>
	<tr id="r_mq_indipendente">
		<td><span id="elh_pratiche_mq_indipendente"><?php echo $pratiche->mq_indipendente->FldCaption() ?></span></td>
		<td data-name="mq_indipendente"<?php echo $pratiche->mq_indipendente->CellAttributes() ?>>
<span id="el_pratiche_mq_indipendente" data-page="3">
<span<?php echo $pratiche->mq_indipendente->ViewAttributes() ?>>
<?php echo $pratiche->mq_indipendente->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_semi_indipendente->Visible) { // mq_semi_indipendente ?>
	<tr id="r_mq_semi_indipendente">
		<td><span id="elh_pratiche_mq_semi_indipendente"><?php echo $pratiche->mq_semi_indipendente->FldCaption() ?></span></td>
		<td data-name="mq_semi_indipendente"<?php echo $pratiche->mq_semi_indipendente->CellAttributes() ?>>
<span id="el_pratiche_mq_semi_indipendente" data-page="3">
<span<?php echo $pratiche->mq_semi_indipendente->ViewAttributes() ?>>
<?php echo $pratiche->mq_semi_indipendente->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_negozio->Visible) { // mq_negozio ?>
	<tr id="r_mq_negozio">
		<td><span id="elh_pratiche_mq_negozio"><?php echo $pratiche->mq_negozio->FldCaption() ?></span></td>
		<td data-name="mq_negozio"<?php echo $pratiche->mq_negozio->CellAttributes() ?>>
<span id="el_pratiche_mq_negozio" data-page="3">
<span<?php echo $pratiche->mq_negozio->ViewAttributes() ?>>
<?php echo $pratiche->mq_negozio->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_capannone->Visible) { // mq_capannone ?>
	<tr id="r_mq_capannone">
		<td><span id="elh_pratiche_mq_capannone"><?php echo $pratiche->mq_capannone->FldCaption() ?></span></td>
		<td data-name="mq_capannone"<?php echo $pratiche->mq_capannone->CellAttributes() ?>>
<span id="el_pratiche_mq_capannone" data-page="3">
<span<?php echo $pratiche->mq_capannone->ViewAttributes() ?>>
<?php echo $pratiche->mq_capannone->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_magazzino->Visible) { // mq_magazzino ?>
	<tr id="r_mq_magazzino">
		<td><span id="elh_pratiche_mq_magazzino"><?php echo $pratiche->mq_magazzino->FldCaption() ?></span></td>
		<td data-name="mq_magazzino"<?php echo $pratiche->mq_magazzino->CellAttributes() ?>>
<span id="el_pratiche_mq_magazzino" data-page="3">
<span<?php echo $pratiche->mq_magazzino->ViewAttributes() ?>>
<?php echo $pratiche->mq_magazzino->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_ufficio->Visible) { // mq_ufficio ?>
	<tr id="r_mq_ufficio">
		<td><span id="elh_pratiche_mq_ufficio"><?php echo $pratiche->mq_ufficio->FldCaption() ?></span></td>
		<td data-name="mq_ufficio"<?php echo $pratiche->mq_ufficio->CellAttributes() ?>>
<span id="el_pratiche_mq_ufficio" data-page="3">
<span<?php echo $pratiche->mq_ufficio->ViewAttributes() ?>>
<?php echo $pratiche->mq_ufficio->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_piano_terra->Visible) { // mq_piano_terra ?>
	<tr id="r_mq_piano_terra">
		<td><span id="elh_pratiche_mq_piano_terra"><?php echo $pratiche->mq_piano_terra->FldCaption() ?></span></td>
		<td data-name="mq_piano_terra"<?php echo $pratiche->mq_piano_terra->CellAttributes() ?>>
<span id="el_pratiche_mq_piano_terra" data-page="3">
<span<?php echo $pratiche->mq_piano_terra->ViewAttributes() ?>>
<?php echo $pratiche->mq_piano_terra->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_piano_primo->Visible) { // mq_piano_primo ?>
	<tr id="r_mq_piano_primo">
		<td><span id="elh_pratiche_mq_piano_primo"><?php echo $pratiche->mq_piano_primo->FldCaption() ?></span></td>
		<td data-name="mq_piano_primo"<?php echo $pratiche->mq_piano_primo->CellAttributes() ?>>
<span id="el_pratiche_mq_piano_primo" data-page="3">
<span<?php echo $pratiche->mq_piano_primo->ViewAttributes() ?>>
<?php echo $pratiche->mq_piano_primo->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_piano_secondo->Visible) { // mq_piano_secondo ?>
	<tr id="r_mq_piano_secondo">
		<td><span id="elh_pratiche_mq_piano_secondo"><?php echo $pratiche->mq_piano_secondo->FldCaption() ?></span></td>
		<td data-name="mq_piano_secondo"<?php echo $pratiche->mq_piano_secondo->CellAttributes() ?>>
<span id="el_pratiche_mq_piano_secondo" data-page="3">
<span<?php echo $pratiche->mq_piano_secondo->ViewAttributes() ?>>
<?php echo $pratiche->mq_piano_secondo->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_garage->Visible) { // mq_garage ?>
	<tr id="r_mq_garage">
		<td><span id="elh_pratiche_mq_garage"><?php echo $pratiche->mq_garage->FldCaption() ?></span></td>
		<td data-name="mq_garage"<?php echo $pratiche->mq_garage->CellAttributes() ?>>
<span id="el_pratiche_mq_garage" data-page="3">
<span<?php echo $pratiche->mq_garage->ViewAttributes() ?>>
<?php echo $pratiche->mq_garage->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_cantina->Visible) { // mq_cantina ?>
	<tr id="r_mq_cantina">
		<td><span id="elh_pratiche_mq_cantina"><?php echo $pratiche->mq_cantina->FldCaption() ?></span></td>
		<td data-name="mq_cantina"<?php echo $pratiche->mq_cantina->CellAttributes() ?>>
<span id="el_pratiche_mq_cantina" data-page="3">
<span<?php echo $pratiche->mq_cantina->ViewAttributes() ?>>
<?php echo $pratiche->mq_cantina->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_soffitta_mansarda->Visible) { // mq_soffitta_mansarda ?>
	<tr id="r_mq_soffitta_mansarda">
		<td><span id="elh_pratiche_mq_soffitta_mansarda"><?php echo $pratiche->mq_soffitta_mansarda->FldCaption() ?></span></td>
		<td data-name="mq_soffitta_mansarda"<?php echo $pratiche->mq_soffitta_mansarda->CellAttributes() ?>>
<span id="el_pratiche_mq_soffitta_mansarda" data-page="3">
<span<?php echo $pratiche->mq_soffitta_mansarda->ViewAttributes() ?>>
<?php echo $pratiche->mq_soffitta_mansarda->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_terreno_giardino->Visible) { // mq_terreno_giardino ?>
	<tr id="r_mq_terreno_giardino">
		<td><span id="elh_pratiche_mq_terreno_giardino"><?php echo $pratiche->mq_terreno_giardino->FldCaption() ?></span></td>
		<td data-name="mq_terreno_giardino"<?php echo $pratiche->mq_terreno_giardino->CellAttributes() ?>>
<span id="el_pratiche_mq_terreno_giardino" data-page="3">
<span<?php echo $pratiche->mq_terreno_giardino->ViewAttributes() ?>>
<?php echo $pratiche->mq_terreno_giardino->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_terrazzi_balconi->Visible) { // mq_terrazzi_balconi ?>
	<tr id="r_mq_terrazzi_balconi">
		<td><span id="elh_pratiche_mq_terrazzi_balconi"><?php echo $pratiche->mq_terrazzi_balconi->FldCaption() ?></span></td>
		<td data-name="mq_terrazzi_balconi"<?php echo $pratiche->mq_terrazzi_balconi->CellAttributes() ?>>
<span id="el_pratiche_mq_terrazzi_balconi" data-page="3">
<span<?php echo $pratiche->mq_terrazzi_balconi->ViewAttributes() ?>>
<?php echo $pratiche->mq_terrazzi_balconi->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_taverna->Visible) { // mq_taverna ?>
	<tr id="r_mq_taverna">
		<td><span id="elh_pratiche_mq_taverna"><?php echo $pratiche->mq_taverna->FldCaption() ?></span></td>
		<td data-name="mq_taverna"<?php echo $pratiche->mq_taverna->CellAttributes() ?>>
<span id="el_pratiche_mq_taverna" data-page="3">
<span<?php echo $pratiche->mq_taverna->ViewAttributes() ?>>
<?php echo $pratiche->mq_taverna->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_soppalco->Visible) { // mq_soppalco ?>
	<tr id="r_mq_soppalco">
		<td><span id="elh_pratiche_mq_soppalco"><?php echo $pratiche->mq_soppalco->FldCaption() ?></span></td>
		<td data-name="mq_soppalco"<?php echo $pratiche->mq_soppalco->CellAttributes() ?>>
<span id="el_pratiche_mq_soppalco" data-page="3">
<span<?php echo $pratiche->mq_soppalco->ViewAttributes() ?>>
<?php echo $pratiche->mq_soppalco->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_campo_libero_testo->Visible) { // mq_campo_libero_testo ?>
	<tr id="r_mq_campo_libero_testo">
		<td><span id="elh_pratiche_mq_campo_libero_testo"><?php echo $pratiche->mq_campo_libero_testo->FldCaption() ?></span></td>
		<td data-name="mq_campo_libero_testo"<?php echo $pratiche->mq_campo_libero_testo->CellAttributes() ?>>
<span id="el_pratiche_mq_campo_libero_testo" data-page="3">
<span<?php echo $pratiche->mq_campo_libero_testo->ViewAttributes() ?>>
<?php echo $pratiche->mq_campo_libero_testo->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->mq_campo_libero->Visible) { // mq_campo_libero ?>
	<tr id="r_mq_campo_libero">
		<td><span id="elh_pratiche_mq_campo_libero"><?php echo $pratiche->mq_campo_libero->FldCaption() ?></span></td>
		<td data-name="mq_campo_libero"<?php echo $pratiche->mq_campo_libero->CellAttributes() ?>>
<span id="el_pratiche_mq_campo_libero" data-page="3">
<span<?php echo $pratiche->mq_campo_libero->ViewAttributes() ?>>
<?php echo $pratiche->mq_campo_libero->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
<?php if ($pratiche->Export == "") { ?>
			</div>
		</div>
	</div>
<?php } */ ?>
			<div class="col-xs-12 col-sm-6 col-print-6">
	<?php
	$FirstActiveDetailTable = "";

	if (in_array("rilievi_sintesi_pratiche", explode(",", $pratiche->getCurrentDetailTable())) && $rilievi_sintesi_pratiche->DetailView) {
		if ($FirstActiveDetailTable == "" || $FirstActiveDetailTable == "rilievi_sintesi_pratiche") {
			$FirstActiveDetailTable = "rilievi_sintesi_pratiche";
		}
		?>
		<div class="panel panel-default<?php echo $pratiche_view->DetailPages->PageStyle("rilievi_sintesi_pratiche") ?>">
			<div class="panel-heading">
				<h4 class="panel-title">
					<a  data-parent="#pratiche_view_details" href="#tab_rilievi_sintesi_pratiche">Misure (approssimate al MQ - superfici al netto dei muri)</a>
				</h4>
			</div>
			<div class="<?php echo $pratiche_view->DetailPages->PageStyle("rilievi_sintesi_pratiche") ?>" id="tab_rilievi_sintesi_pratiche">
				<div class="panel-body">
					<?php include_once "rilievi_sintesi_pratichegrid_view.php" ?>
				</div>
			</div>
		</div>
	<?php } ?>


				</div>
		</div>
	<hr>


	<div class="row">
		<div class="col-xs-12 col-sm-8 col-print-6">


			<?php //if ($pratiche->Export == "") { ?>
			<div class="panel panel-default<?php echo $pratiche_view->MultiPages->PageStyle("4") ?>">
				<div class="panel-heading">
					<h4 class="panel-title">
						<a  data-parent="#pratiche_view" href="#tab_pratiche4"><?php echo $pratiche->PageCaption(4) ?></a>
					</h4>
				</div>
				<div class="<?php echo $pratiche_view->MultiPages->PageStyle("4") ?>" id="tab_pratiche4">
					<div class="panel-body">
						<?php //} ?>
						<table class="table  ewViewTable">
							<?php if ($pratiche->atto_provenienza->Visible) { // atto_provenienza ?>
								<tr id="r_atto_provenienza">
									<td><span id="elh_pratiche_atto_provenienza"><?php echo $pratiche->atto_provenienza->FldCaption() ?></span></td>
									<td data-name="atto_provenienza"<?php echo $pratiche->atto_provenienza->CellAttributes() ?>>
<span id="el_pratiche_atto_provenienza" data-page="4">
<span<?php echo $pratiche->atto_provenienza->ViewAttributes() ?>>
<?php echo $pratiche->atto_provenienza->ViewValue ?></span>
</span>
									</td>
								</tr>
							<?php } ?>
							<?php if ($pratiche->classe_energetica->Visible) { // classe_energetica ?>
								<tr id="r_classe_energetica">
									<td><span id="elh_pratiche_classe_energetica"><?php echo $pratiche->classe_energetica->FldCaption() ?></span></td>
									<td data-name="classe_energetica"<?php echo $pratiche->classe_energetica->CellAttributes() ?>>
<span id="el_pratiche_classe_energetica" data-page="4">
<span<?php echo $pratiche->classe_energetica->ViewAttributes() ?>>
<?php echo $pratiche->classe_energetica->ViewValue ?></span>
</span>
									</td>
								</tr>
							<?php } ?>
							<?php if ($pratiche->eventuali_difformita_rilevate->Visible) { // eventuali_difformita_rilevate ?>
								<tr id="r_eventuali_difformita_rilevate">
									<td><span id="elh_pratiche_eventuali_difformita_rilevate"><?php echo $pratiche->eventuali_difformita_rilevate->FldCaption() ?></span></td>
									<td data-name="eventuali_difformita_rilevate"<?php echo $pratiche->eventuali_difformita_rilevate->CellAttributes() ?>>
<span id="el_pratiche_eventuali_difformita_rilevate" data-page="4">
<span<?php echo $pratiche->eventuali_difformita_rilevate->ViewAttributes() ?>>
<?php echo $pratiche->eventuali_difformita_rilevate->ViewValue ?></span>
</span>
									</td>
								</tr>
							<?php } ?>
							<?php if ($pratiche->soluzioni_proposte->Visible) { // soluzioni_proposte ?>
								<tr id="r_soluzioni_proposte">
									<td><span id="elh_pratiche_soluzioni_proposte"><?php echo $pratiche->soluzioni_proposte->FldCaption() ?></span></td>
									<td data-name="soluzioni_proposte"<?php echo $pratiche->soluzioni_proposte->CellAttributes() ?>>
<span id="el_pratiche_soluzioni_proposte" data-page="4">
<span<?php echo $pratiche->soluzioni_proposte->ViewAttributes() ?>>
<?php echo nl2br($pratiche->soluzioni_proposte->ViewValue) ?></span>
</span>
									</td>
								</tr>
							<?php } ?>
							<?php if ($pratiche->note->Visible && $pratiche->note->ViewValue!="") { // note ?>
								<tr id="r_note">
									<td><span id="elh_pratiche_note"><?php echo $pratiche->note->FldCaption() ?></span></td>
									<td data-name="note"<?php echo $pratiche->note->CellAttributes() ?>>
<span id="el_pratiche_note" data-page="4">
<span<?php echo $pratiche->note->ViewAttributes() ?>>
<?php echo $pratiche->note->ViewValue ?></span>
</span>
									</td>
								</tr>
							<?php } ?>
							<?php if ($pratiche->tempo_stimato_rogito->Visible && $pratiche->tempo_stimato_rogito->ViewValue!="") { // tempo_stimato_rogito ?>
								<tr id="r_tempo_stimato_rogito">
									<td><span id="elh_pratiche_tempo_stimato_rogito"><?php echo $pratiche->tempo_stimato_rogito->FldCaption() ?></span></td>
									<td data-name="tempo_stimato_rogito"<?php echo $pratiche->tempo_stimato_rogito->CellAttributes() ?>>
<span id="el_pratiche_tempo_stimato_rogito" data-page="4">
<span<?php echo $pratiche->tempo_stimato_rogito->ViewAttributes() ?>>
<?php echo $pratiche->tempo_stimato_rogito->ViewValue ?></span>
</span>
									</td>
								</tr>
							<?php } ?>
							<?php if ($pratiche->relazione_completa->Visible) { // relazione_completa ?>
								<tr id="r_relazione_completa">
									<td><span id="elh_pratiche_relazione_completa"><?php echo $pratiche->relazione_completa->FldCaption() ?></span></td>
									<td data-name="relazione_completa"<?php echo $pratiche->relazione_completa->CellAttributes() ?>>
<span id="el_pratiche_relazione_completa" data-page="4">
<span<?php echo $pratiche->relazione_completa->ViewAttributes() ?>>
<?php echo $pratiche->relazione_completa->ViewValue ?></span>
</span>
									</td>
								</tr>
							<?php } ?>
							<?php if ($pratiche->data_completamento_relazione->Visible  && $pratiche->data_completamento_relazione->ViewValue!="") { // data_completamento_relazione ?>
								<tr id="r_data_completamento_relazione">
									<td><span id="elh_pratiche_data_completamento_relazione"><?php echo $pratiche->data_completamento_relazione->FldCaption() ?></span></td>
									<td data-name="data_completamento_relazione"<?php echo $pratiche->data_completamento_relazione->CellAttributes() ?>>
<span id="el_pratiche_data_completamento_relazione" data-page="4">
<span<?php echo $pratiche->data_completamento_relazione->ViewAttributes() ?>>
<?php echo $pratiche->data_completamento_relazione->ViewValue ?></span>
</span>
									</td>
								</tr>
							<?php } ?>
						</table>
						<?php //if ($pratiche->Export == "") { ?>
					</div>
				</div>
			</div>
			<?php //} ?>

		</div>

		<div class="col-xs-12 col-sm-4 col-print-6">
			<?php
			if (in_array("documenti", explode(",", $pratiche->getCurrentDetailTable())) && $documenti->DetailView) {
			if ($FirstActiveDetailTable == "" || $FirstActiveDetailTable == "documenti") {
				$FirstActiveDetailTable = "documenti";
			}
			?>
			<div class="panel panel-default<?php echo $pratiche_view->DetailPages->PageStyle("documenti") ?>">
				<div class="panel-heading">
					<h4 class="panel-title">
						<a  data-parent="#pratiche_view_details" href="#tab_documenti"><?php echo $Language->TablePhrase("documenti", "TblCaption") ?> allegati</a>
					</h4>
				</div>
				<div class="<?php echo $pratiche_view->DetailPages->PageStyle("documenti") ?>" id="tab_documenti">
					<div class="panel-body">
						<?php include_once "documentigrid_view.php" ?>
					</div>
				</div>
			</div>
			<?php } ?>
		</div>
	</div>
	<hr>



	<div class="row">
		<div class="col-xs-12 col-sm-6 col-print-6">
	<?php
	if (in_array("rilievi_pratiche", explode(",", $pratiche->getCurrentDetailTable())) && $rilievi_pratiche->DetailView) {
		if ($FirstActiveDetailTable == "" || $FirstActiveDetailTable == "rilievi_pratiche") {
			$FirstActiveDetailTable = "rilievi_pratiche";
		}
		?>
		<div class="panel panel-default<?php echo $pratiche_view->DetailPages->PageStyle("rilievi_pratiche") ?>">
			<div class="panel-heading">
				<h4 class="panel-title">
					<a  data-parent="#pratiche_view_details" href="#tab_rilievi_pratiche"><?php echo $Language->TablePhrase("rilievi_pratiche", "TblCaption") ?></a>
				</h4>
			</div>
			<div class="<?php echo $pratiche_view->DetailPages->PageStyle("rilievi_pratiche") ?>" id="tab_rilievi_pratiche">
				<div class="panel-body">
					<?php include_once "rilievi_pratichegrid_view.php" ?>
				</div>
			</div>
		</div>
	<?php } ?>

			</div>
			<div class="col-xs-12 col-sm-6 col-print-6">

	<?php
	if (in_array("rilievi_accessori_pratiche", explode(",", $pratiche->getCurrentDetailTable())) && $rilievi_accessori_pratiche->DetailView) {
		if ($FirstActiveDetailTable == "" || $FirstActiveDetailTable == "rilievi_accessori_pratiche") {
			$FirstActiveDetailTable = "rilievi_accessori_pratiche";
		}
		?>
		<div class="panel panel-default<?php echo $pratiche_view->DetailPages->PageStyle("rilievi_accessori_pratiche") ?>">
			<div class="panel-heading">
				<h4 class="panel-title">
					<a  data-parent="#pratiche_view_details" href="#tab_rilievi_accessori_pratiche"><?php echo $Language->TablePhrase("rilievi_accessori_pratiche", "TblCaption") ?></a>
				</h4>
			</div>
			<div class="<?php echo $pratiche_view->DetailPages->PageStyle("rilievi_accessori_pratiche") ?>" id="tab_rilievi_accessori_pratiche">
				<div class="panel-body">
					<?php include_once "rilievi_accessori_pratichegrid_view.php" ?>
				</div>
			</div>
		</div>
	<?php } ?>
</div></div>
	<hr>

<?php /* if ($pratiche->Export == "") { ?>
	<div class="panel panel-default<?php echo $pratiche_view->MultiPages->PageStyle("5") ?>">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a  data-parent="#pratiche_view" href="#tab_pratiche5"><?php echo $pratiche->PageCaption(5) ?></a>
			</h4>
		</div>
		<div class="<?php echo $pratiche_view->MultiPages->PageStyle("5") ?>" id="tab_pratiche5">
			<div class="panel-body">
<?php } ?>
<table class="table table-bordered table-striped ewViewTable">
<?php if ($pratiche->created_at->Visible) { // created_at ?>
	<tr id="r_created_at">
		<td><span id="elh_pratiche_created_at"><?php echo $pratiche->created_at->FldCaption() ?></span></td>
		<td data-name="created_at"<?php echo $pratiche->created_at->CellAttributes() ?>>
<span id="el_pratiche_created_at" data-page="5">
<span<?php echo $pratiche->created_at->ViewAttributes() ?>>
<?php echo $pratiche->created_at->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->user_id->Visible) { // user_id ?>
	<tr id="r_user_id">
		<td><span id="elh_pratiche_user_id"><?php echo $pratiche->user_id->FldCaption() ?></span></td>
		<td data-name="user_id"<?php echo $pratiche->user_id->CellAttributes() ?>>
<span id="el_pratiche_user_id" data-page="5">
<span<?php echo $pratiche->user_id->ViewAttributes() ?>>
<?php echo $pratiche->user_id->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->divisioni_id->Visible) { // divisioni_id ?>
	<tr id="r_divisioni_id">
		<td><span id="elh_pratiche_divisioni_id"><?php echo $pratiche->divisioni_id->FldCaption() ?></span></td>
		<td data-name="divisioni_id"<?php echo $pratiche->divisioni_id->CellAttributes() ?>>
<span id="el_pratiche_divisioni_id" data-page="5">
<span<?php echo $pratiche->divisioni_id->ViewAttributes() ?>>
<?php echo $pratiche->divisioni_id->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->updated_at->Visible) { // updated_at ?>
	<tr id="r_updated_at">
		<td><span id="elh_pratiche_updated_at"><?php echo $pratiche->updated_at->FldCaption() ?></span></td>
		<td data-name="updated_at"<?php echo $pratiche->updated_at->CellAttributes() ?>>
<span id="el_pratiche_updated_at" data-page="5">
<span<?php echo $pratiche->updated_at->ViewAttributes() ?>>
<?php echo $pratiche->updated_at->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($pratiche->deleted_at->Visible) { // deleted_at ?>
	<tr id="r_deleted_at">
		<td><span id="elh_pratiche_deleted_at"><?php echo $pratiche->deleted_at->FldCaption() ?></span></td>
		<td data-name="deleted_at"<?php echo $pratiche->deleted_at->CellAttributes() ?>>
<span id="el_pratiche_deleted_at" data-page="5">
<span<?php echo $pratiche->deleted_at->ViewAttributes() ?>>
<?php echo $pratiche->deleted_at->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
<?php if ($pratiche->Export == "") { ?>
			</div>
		</div>
	</div>
<?php } */ ?>
<?php if ($pratiche->Export == "") { ?>
</div>
</div>
<?php } ?>
<?php if ($pratiche->getCurrentDetailTable() <> "") { ?>
<?php
	$FirstActiveDetailTable = $pratiche_view->DetailPages->ActivePageIndex();
?>
<div class="ewDetailPages">
<div class="panel-group" id="pratiche_view_details">


</div>
</div>
<?php } ?>
</form>
<?php if ($pratiche->Export == "") { ?>
<script type="text/javascript">
fpraticheview.Init();
</script>
<?php } ?>
<?php
$pratiche_view->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<?php if ($pratiche->Export == "") { ?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php } ?>
<?php include_once "footer.php" ?>
<?php
$pratiche_view->Page_Terminate();
?>
