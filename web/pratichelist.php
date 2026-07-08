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

$pratiche_list = NULL; // Initialize page object first

class cpratiche_list extends cpratiche {

	// Page ID
	var $PageID = 'list';

	// Project ID
	var $ProjectID = "{F9143693-A079-4864-B202-E72B9CAF2AFA}";

	// Table name
	var $TableName = 'pratiche';

	// Page object name
	var $PageObjName = 'pratiche_list';

	// Grid form hidden field names
	var $FormName = 'fpratichelist';
	var $FormActionName = 'k_action';
	var $FormKeyName = 'k_key';
	var $FormOldKeyName = 'k_oldkey';
	var $FormBlankRowName = 'k_blankrow';
	var $FormKeyCountName = 'key_count';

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

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->ExportPdfUrl = $this->PageUrl() . "export=pdf";
		$this->AddUrl = "praticheadd.php?" . EW_TABLE_SHOW_DETAIL . "=";
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "pratichedelete.php";
		$this->MultiUpdateUrl = "praticheupdate.php";

		// Table object (divisioni)
		if (!isset($GLOBALS['divisioni'])) $GLOBALS['divisioni'] = new cdivisioni();

		// Table object (users)
		if (!isset($GLOBALS['users'])) $GLOBALS['users'] = new cusers();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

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

		// List options
		$this->ListOptions = new cListOptions();
		$this->ListOptions->TableVar = $this->TableVar;

		// Export options
		$this->ExportOptions = new cListOptions();
		$this->ExportOptions->Tag = "div";
		$this->ExportOptions->TagClassName = "ewExportOption";

		// Other options
		$this->OtherOptions['addedit'] = new cListOptions();
		$this->OtherOptions['addedit']->Tag = "div";
		$this->OtherOptions['addedit']->TagClassName = "ewAddEditOption";
		$this->OtherOptions['detail'] = new cListOptions();
		$this->OtherOptions['detail']->Tag = "div";
		$this->OtherOptions['detail']->TagClassName = "ewDetailOption";
		$this->OtherOptions['action'] = new cListOptions();
		$this->OtherOptions['action']->Tag = "div";
		$this->OtherOptions['action']->TagClassName = "ewActionOption";

		// Filter options
		$this->FilterOptions = new cListOptions();
		$this->FilterOptions->Tag = "div";
		$this->FilterOptions->TagClassName = "ewFilterOption fpratichelistsrch";

		// List actions
		$this->ListActions = new cListActions();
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
		if (!$Security->CanList()) {
			$Security->SaveLastUrl();
			$this->setFailureMessage(ew_DeniedMsg()); // Set no permission
			$this->Page_Terminate(ew_GetUrl("index.php"));
		}
		if ($Security->IsLoggedIn()) {
			$Security->UserID_Loading();
			$Security->LoadUserID();
			$Security->UserID_Loaded();
		}
		$this->CurrentAction = (@$_GET["a"] <> "") ? $_GET["a"] : @$_POST["a_list"]; // Set up current action

		// Get grid add count
		$gridaddcnt = @$_GET[EW_TABLE_GRID_ADD_ROW_COUNT];
		if (is_numeric($gridaddcnt) && $gridaddcnt > 0)
			$this->GridAddRowCount = $gridaddcnt;

		// Set up list options
		$this->SetupListOptions();
		$this->id->SetVisibility();
		$this->id->Visible = !$this->IsAdd() && !$this->IsCopy() && !$this->IsGridAdd();
		$this->proprietari_id->SetVisibility();
		$this->stati_pratiche_id->SetVisibility();
		$this->agenzia_id->SetVisibility();
		$this->created_at->SetVisibility();
		$this->relazione_completa->SetVisibility();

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

		// Set up master detail parameters
		$this->SetUpMasterParms();

		// Setup other options
		$this->SetupOtherOptions();

		// Set up custom action (compatible with old version)
		foreach ($this->CustomActions as $name => $action)
			$this->ListActions->Add($name, $action);

		// Show checkbox column if multiple action
		foreach ($this->ListActions->Items as $listaction) {
			if ($listaction->Select == EW_ACTION_MULTIPLE && $listaction->Allow) {
				$this->ListOptions->Items["checkbox"]->Visible = TRUE;
				break;
			}
		}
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
			header("Location: " . $url);
		}
		exit();
	}

	// Class variables
	var $ListOptions; // List options
	var $ExportOptions; // Export options
	var $SearchOptions; // Search options
	var $OtherOptions = array(); // Other options
	var $FilterOptions; // Filter options
	var $ListActions; // List actions
	var $SelectedCount = 0;
	var $SelectedIndex = 0;
	var $DisplayRecs = 20;
	var $StartRec;
	var $StopRec;
	var $TotalRecs = 0;
	var $RecRange = 10;
	var $Pager;
	var $DefaultSearchWhere = ""; // Default search WHERE clause
	var $SearchWhere = ""; // Search WHERE clause
	var $RecCnt = 0; // Record count
	var $EditRowCnt;
	var $StartRowCnt = 1;
	var $RowCnt = 0;
	var $Attrs = array(); // Row attributes and cell attributes
	var $RowIndex = 0; // Row index
	var $KeyCount = 0; // Key count
	var $RowAction = ""; // Row action
	var $RowOldKey = ""; // Row old key (for copy)
	var $RecPerRow = 0;
	var $MultiColumnClass;
	var $MultiColumnEditClass = "col-sm-12";
	var $MultiColumnCnt = 12;
	var $MultiColumnEditCnt = 12;
	var $GridCnt = 0;
	var $ColCnt = 0;
	var $DbMasterFilter = ""; // Master filter
	var $DbDetailFilter = ""; // Detail filter
	var $MasterRecordExists;	
	var $MultiSelectKey;
	var $Command;
	var $RestoreSearch = FALSE;
	var $rilievi_pratiche_Count;
	var $documenti_Count;
	var $rilievi_accessori_pratiche_Count;
	var $rilievi_sintesi_pratiche_Count;
	var $DetailPages;
	var $Recordset;
	var $OldRecordset;

	//
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $gsSearchError, $Security;

		// Search filters
		$sSrchAdvanced = ""; // Advanced search filter
		$sSrchBasic = ""; // Basic search filter
		$sFilter = "";

		$this->setSqlFrom("`pratiche` LEFT JOIN proprietari as p ON (p.id=pratiche.proprietari_id)");
		$this->setSqlSelect("SELECT pratiche.*, p.nominativo as nominativo  FROM " . $this->getSqlFrom());

		// Get command
		$this->Command = strtolower(@$_GET["cmd"]);
		if ($this->IsPageRequest()) { // Validate request

			// Process list action first
			if ($this->ProcessListAction()) // Ajax request
				$this->Page_Terminate();

			// Handle reset command
			$this->ResetCmd();

			// Set up Breadcrumb
			if ($this->Export == "")
				$this->SetupBreadcrumb();

			// Hide list options
			if ($this->Export <> "") {
				$this->ListOptions->HideAllOptions(array("sequence"));
				$this->ListOptions->UseDropDownButton = FALSE; // Disable drop down button
				$this->ListOptions->UseButtonGroup = FALSE; // Disable button group
			} elseif ($this->CurrentAction == "gridadd" || $this->CurrentAction == "gridedit") {
				$this->ListOptions->HideAllOptions();
				$this->ListOptions->UseDropDownButton = FALSE; // Disable drop down button
				$this->ListOptions->UseButtonGroup = FALSE; // Disable button group
			}

			// Hide options
			if ($this->Export <> "" || $this->CurrentAction <> "") {
				$this->ExportOptions->HideAllOptions();
				$this->FilterOptions->HideAllOptions();
			}

			// Hide other options
			if ($this->Export <> "") {
				foreach ($this->OtherOptions as &$option)
					$option->HideAllOptions();
			}

			// Get default search criteria
			ew_AddFilter($this->DefaultSearchWhere, $this->BasicSearchWhere(TRUE));
			ew_AddFilter($this->DefaultSearchWhere, $this->AdvancedSearchWhere(TRUE));

			// Get basic search values
			$this->LoadBasicSearchValues();

			// Get and validate search values for advanced search
			$this->LoadSearchValues(); // Get search values

			// Process filter list
			$this->ProcessFilterList();
			if (!$this->ValidateSearch())
				$this->setFailureMessage($gsSearchError);

			// Restore search parms from Session if not searching / reset / export
			if (($this->Export <> "" || $this->Command <> "search" && $this->Command <> "reset" && $this->Command <> "resetall") && $this->CheckSearchParms())
				$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$this->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();

			// Get search criteria for advanced search
			if ($gsSearchError == "")
				$sSrchAdvanced = $this->AdvancedSearchWhere();
		}

		// Restore display records
		if ($this->getRecordsPerPage() <> "") {
			$this->DisplayRecs = $this->getRecordsPerPage(); // Restore from Session
		} else {
			$this->DisplayRecs = 20; // Load default
		}

		// Load Sorting Order
		$this->LoadSortOrder();

		// Load search default if no existing search criteria
		if (!$this->CheckSearchParms()) {

			// Load basic search from default
			$this->BasicSearch->LoadDefault();
			if ($this->BasicSearch->Keyword != "")
				$sSrchBasic = $this->BasicSearchWhere();

			// Load advanced search from default
			if ($this->LoadAdvancedSearchDefault()) {
				$sSrchAdvanced = $this->AdvancedSearchWhere();
			}
		}

		// Build search criteria
		ew_AddFilter($this->SearchWhere, $sSrchAdvanced);
		ew_AddFilter($this->SearchWhere, $sSrchBasic);

		// Call Recordset_Searching event
		$this->Recordset_Searching($this->SearchWhere);

		// Save search criteria
		if ($this->Command == "search" && !$this->RestoreSearch) {
			$this->setSearchWhere($this->SearchWhere); // Save to Session
			$this->StartRec = 1; // Reset start record counter
			$this->setStartRecordNumber($this->StartRec);
		} else {
			$this->SearchWhere = $this->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if (!$Security->CanList())
			$sFilter = "(0=1)"; // Filter all records

		// Restore master/detail filter
		$this->DbMasterFilter = $this->GetMasterFilter(); // Restore master filter
		$this->DbDetailFilter = $this->GetDetailFilter(); // Restore detail filter
		ew_AddFilter($sFilter, $this->DbDetailFilter);
		ew_AddFilter($sFilter, $this->SearchWhere);

		// Load master record
		if ($this->CurrentMode <> "add" && $this->GetMasterFilter() <> "" && $this->getCurrentMasterTable() == "divisioni") {
			global $divisioni;
			$rsmaster = $divisioni->LoadRs($this->DbMasterFilter);
			$this->MasterRecordExists = ($rsmaster && !$rsmaster->EOF);
			if (!$this->MasterRecordExists) {
				$this->setFailureMessage($Language->Phrase("NoRecord")); // Set no record found
				$this->Page_Terminate("divisionilist.php"); // Return to master page
			} else {
				$divisioni->LoadListRowValues($rsmaster);
				$divisioni->RowType = EW_ROWTYPE_MASTER; // Master row
				$divisioni->RenderListRow();
				$rsmaster->Close();
			}
		}

		// Set up filter in session
		$this->setSessionWhere($sFilter);
		$this->CurrentFilter = "";

		// Load record count first
		if (!$this->IsAddOrEdit()) {
			$bSelectLimit = $this->UseSelectLimit;
			if ($bSelectLimit) {
				$this->TotalRecs = $this->SelectRecordCount();
			} else {
				if ($this->Recordset = $this->LoadRecordset())
					$this->TotalRecs = $this->Recordset->RecordCount();
			}
		}

		// Search options
		$this->SetupSearchOptions();
	}

	// Build filter for all keys
	function BuildKeyFilter() {
		global $objForm;
		$sWrkFilter = "";

		// Update row index and get row key
		$rowindex = 1;
		$objForm->Index = $rowindex;
		$sThisKey = strval($objForm->GetValue($this->FormKeyName));
		while ($sThisKey <> "") {
			if ($this->SetupKeyValues($sThisKey)) {
				$sFilter = $this->KeyFilter();
				if ($sWrkFilter <> "") $sWrkFilter .= " OR ";
				$sWrkFilter .= $sFilter;
			} else {
				$sWrkFilter = "0=1";
				break;
			}

			// Update row index and get row key
			$rowindex++; // Next row
			$objForm->Index = $rowindex;
			$sThisKey = strval($objForm->GetValue($this->FormKeyName));
		}
		return $sWrkFilter;
	}

	// Set up key values
	function SetupKeyValues($key) {
		$arrKeyFlds = explode($GLOBALS["EW_COMPOSITE_KEY_SEPARATOR"], $key);
		if (count($arrKeyFlds) >= 1) {
			$this->id->setFormValue($arrKeyFlds[0]);
			if (!is_numeric($this->id->FormValue))
				return FALSE;
		}
		return TRUE;
	}

	// Get list of filters
	function GetFilterList() {
		global $UserProfile;

		// Load server side filters
		if (EW_SEARCH_FILTER_OPTION == "Server") {
			$sSavedFilterList = $UserProfile->GetSearchFilters(CurrentUserName(), "fpratichelistsrch");
		} else {
			$sSavedFilterList = "";
		}

		// Initialize
		$sFilterList = "";
		$sFilterList = ew_Concat($sFilterList, $this->id->AdvancedSearch->ToJSON(), ","); // Field id
		$sFilterList = ew_Concat($sFilterList, $this->proprietari_id->AdvancedSearch->ToJSON(), ","); // Field proprietari_id
		$sFilterList = ew_Concat($sFilterList, $this->stati_pratiche_id->AdvancedSearch->ToJSON(), ","); // Field stati_pratiche_id
		$sFilterList = ew_Concat($sFilterList, $this->agenzia_id->AdvancedSearch->ToJSON(), ","); // Field agenzia_id
		$sFilterList = ew_Concat($sFilterList, $this->data_scadenza_mandato->AdvancedSearch->ToJSON(), ","); // Field data_scadenza_mandato
		$sFilterList = ew_Concat($sFilterList, $this->cod_regione->AdvancedSearch->ToJSON(), ","); // Field cod_regione
		$sFilterList = ew_Concat($sFilterList, $this->cod_provincia->AdvancedSearch->ToJSON(), ","); // Field cod_provincia
		$sFilterList = ew_Concat($sFilterList, $this->cod_comune->AdvancedSearch->ToJSON(), ","); // Field cod_comune
		$sFilterList = ew_Concat($sFilterList, $this->indirizzo->AdvancedSearch->ToJSON(), ","); // Field indirizzo
		$sFilterList = ew_Concat($sFilterList, $this->conformita_urbanistica->AdvancedSearch->ToJSON(), ","); // Field conformita_urbanistica
		$sFilterList = ew_Concat($sFilterList, $this->conformita_catastale->AdvancedSearch->ToJSON(), ","); // Field conformita_catastale
		$sFilterList = ew_Concat($sFilterList, $this->abitabilita->AdvancedSearch->ToJSON(), ","); // Field abitabilita
		$sFilterList = ew_Concat($sFilterList, $this->valore_rif_imposte->AdvancedSearch->ToJSON(), ","); // Field valore_rif_imposte
		$sFilterList = ew_Concat($sFilterList, $this->mq_appartamento->AdvancedSearch->ToJSON(), ","); // Field mq_appartamento
		$sFilterList = ew_Concat($sFilterList, $this->mq_indipendente->AdvancedSearch->ToJSON(), ","); // Field mq_indipendente
		$sFilterList = ew_Concat($sFilterList, $this->mq_semi_indipendente->AdvancedSearch->ToJSON(), ","); // Field mq_semi_indipendente
		$sFilterList = ew_Concat($sFilterList, $this->mq_negozio->AdvancedSearch->ToJSON(), ","); // Field mq_negozio
		$sFilterList = ew_Concat($sFilterList, $this->mq_capannone->AdvancedSearch->ToJSON(), ","); // Field mq_capannone
		$sFilterList = ew_Concat($sFilterList, $this->mq_magazzino->AdvancedSearch->ToJSON(), ","); // Field mq_magazzino
		$sFilterList = ew_Concat($sFilterList, $this->mq_ufficio->AdvancedSearch->ToJSON(), ","); // Field mq_ufficio
		$sFilterList = ew_Concat($sFilterList, $this->mq_piano_terra->AdvancedSearch->ToJSON(), ","); // Field mq_piano_terra
		$sFilterList = ew_Concat($sFilterList, $this->mq_piano_primo->AdvancedSearch->ToJSON(), ","); // Field mq_piano_primo
		$sFilterList = ew_Concat($sFilterList, $this->mq_piano_secondo->AdvancedSearch->ToJSON(), ","); // Field mq_piano_secondo
		$sFilterList = ew_Concat($sFilterList, $this->mq_garage->AdvancedSearch->ToJSON(), ","); // Field mq_garage
		$sFilterList = ew_Concat($sFilterList, $this->mq_cantina->AdvancedSearch->ToJSON(), ","); // Field mq_cantina
		$sFilterList = ew_Concat($sFilterList, $this->mq_soffitta_mansarda->AdvancedSearch->ToJSON(), ","); // Field mq_soffitta_mansarda
		$sFilterList = ew_Concat($sFilterList, $this->mq_terreno_giardino->AdvancedSearch->ToJSON(), ","); // Field mq_terreno_giardino
		$sFilterList = ew_Concat($sFilterList, $this->mq_terrazzi_balconi->AdvancedSearch->ToJSON(), ","); // Field mq_terrazzi_balconi
		$sFilterList = ew_Concat($sFilterList, $this->mq_taverna->AdvancedSearch->ToJSON(), ","); // Field mq_taverna
		$sFilterList = ew_Concat($sFilterList, $this->mq_soppalco->AdvancedSearch->ToJSON(), ","); // Field mq_soppalco
		$sFilterList = ew_Concat($sFilterList, $this->mq_campo_libero_testo->AdvancedSearch->ToJSON(), ","); // Field mq_campo_libero_testo
		$sFilterList = ew_Concat($sFilterList, $this->mq_campo_libero->AdvancedSearch->ToJSON(), ","); // Field mq_campo_libero
		$sFilterList = ew_Concat($sFilterList, $this->atto_provenienza->AdvancedSearch->ToJSON(), ","); // Field atto_provenienza
		$sFilterList = ew_Concat($sFilterList, $this->nominativo->AdvancedSearch->ToJSON(), ","); // Field nominativo
		$sFilterList = ew_Concat($sFilterList, $this->eventuali_difformita_rilevate->AdvancedSearch->ToJSON(), ","); // Field eventuali_difformita_rilevate
		$sFilterList = ew_Concat($sFilterList, $this->soluzioni_proposte->AdvancedSearch->ToJSON(), ","); // Field soluzioni_proposte
		$sFilterList = ew_Concat($sFilterList, $this->note->AdvancedSearch->ToJSON(), ","); // Field note
		$sFilterList = ew_Concat($sFilterList, $this->tempo_stimato_rogito->AdvancedSearch->ToJSON(), ","); // Field tempo_stimato_rogito
		$sFilterList = ew_Concat($sFilterList, $this->created_at->AdvancedSearch->ToJSON(), ","); // Field created_at
		$sFilterList = ew_Concat($sFilterList, $this->relazione_completa->AdvancedSearch->ToJSON(), ","); // Field relazione_completa
		$sFilterList = ew_Concat($sFilterList, $this->data_completamento_relazione->AdvancedSearch->ToJSON(), ","); // Field data_completamento_relazione
		$sFilterList = ew_Concat($sFilterList, $this->user_id->AdvancedSearch->ToJSON(), ","); // Field user_id
		$sFilterList = ew_Concat($sFilterList, $this->divisioni_id->AdvancedSearch->ToJSON(), ","); // Field divisioni_id
		$sFilterList = ew_Concat($sFilterList, $this->updated_at->AdvancedSearch->ToJSON(), ","); // Field updated_at
		$sFilterList = ew_Concat($sFilterList, $this->deleted_at->AdvancedSearch->ToJSON(), ","); // Field deleted_at
		if ($this->BasicSearch->Keyword <> "") {
			$sWrk = "\"" . EW_TABLE_BASIC_SEARCH . "\":\"" . ew_JsEncode2($this->BasicSearch->Keyword) . "\",\"" . EW_TABLE_BASIC_SEARCH_TYPE . "\":\"" . ew_JsEncode2($this->BasicSearch->Type) . "\"";
			$sFilterList = ew_Concat($sFilterList, $sWrk, ",");
		}
		$sFilterList = preg_replace('/,$/', "", $sFilterList);

		// Return filter list in json
		if ($sFilterList <> "")
			$sFilterList = "\"data\":{" . $sFilterList . "}";
		if ($sSavedFilterList <> "") {
			if ($sFilterList <> "")
				$sFilterList .= ",";
			$sFilterList .= "\"filters\":" . $sSavedFilterList;
		}
		return ($sFilterList <> "") ? "{" . $sFilterList . "}" : "null";
	}

	// Process filter list
	function ProcessFilterList() {
		global $UserProfile;
		if (@$_POST["cmd"] == "savefilters") {
			$filters = ew_StripSlashes(@$_POST["filters"]);
			$UserProfile->SetSearchFilters(CurrentUserName(), "fpratichelistsrch", $filters);
		} elseif (@$_POST["cmd"] == "resetfilter") {
			$this->RestoreFilterList();
		}
	}

	// Restore list of filters
	function RestoreFilterList() {

		// Return if not reset filter
		if (@$_POST["cmd"] <> "resetfilter")
			return FALSE;
		$filter = json_decode(ew_StripSlashes(@$_POST["filter"]), TRUE);
		$this->Command = "search";

		// Field id
		$this->id->AdvancedSearch->SearchValue = @$filter["x_id"];
		$this->id->AdvancedSearch->SearchOperator = @$filter["z_id"];
		$this->id->AdvancedSearch->SearchCondition = @$filter["v_id"];
		$this->id->AdvancedSearch->SearchValue2 = @$filter["y_id"];
		$this->id->AdvancedSearch->SearchOperator2 = @$filter["w_id"];
		$this->id->AdvancedSearch->Save();

		// Field proprietari_id
		$this->proprietari_id->AdvancedSearch->SearchValue = @$filter["x_proprietari_id"];
		$this->proprietari_id->AdvancedSearch->SearchOperator = @$filter["z_proprietari_id"];
		$this->proprietari_id->AdvancedSearch->SearchCondition = @$filter["v_proprietari_id"];
		$this->proprietari_id->AdvancedSearch->SearchValue2 = @$filter["y_proprietari_id"];
		$this->proprietari_id->AdvancedSearch->SearchOperator2 = @$filter["w_proprietari_id"];
		$this->proprietari_id->AdvancedSearch->Save();

		// Field stati_pratiche_id
		$this->stati_pratiche_id->AdvancedSearch->SearchValue = @$filter["x_stati_pratiche_id"];
		$this->stati_pratiche_id->AdvancedSearch->SearchOperator = @$filter["z_stati_pratiche_id"];
		$this->stati_pratiche_id->AdvancedSearch->SearchCondition = @$filter["v_stati_pratiche_id"];
		$this->stati_pratiche_id->AdvancedSearch->SearchValue2 = @$filter["y_stati_pratiche_id"];
		$this->stati_pratiche_id->AdvancedSearch->SearchOperator2 = @$filter["w_stati_pratiche_id"];
		$this->stati_pratiche_id->AdvancedSearch->Save();

		// Field agenzia_id
		$this->agenzia_id->AdvancedSearch->SearchValue = @$filter["x_agenzia_id"];
		$this->agenzia_id->AdvancedSearch->SearchOperator = @$filter["z_agenzia_id"];
		$this->agenzia_id->AdvancedSearch->SearchCondition = @$filter["v_agenzia_id"];
		$this->agenzia_id->AdvancedSearch->SearchValue2 = @$filter["y_agenzia_id"];
		$this->agenzia_id->AdvancedSearch->SearchOperator2 = @$filter["w_agenzia_id"];
		$this->agenzia_id->AdvancedSearch->Save();

		// Field data_scadenza_mandato
		$this->data_scadenza_mandato->AdvancedSearch->SearchValue = @$filter["x_data_scadenza_mandato"];
		$this->data_scadenza_mandato->AdvancedSearch->SearchOperator = @$filter["z_data_scadenza_mandato"];
		$this->data_scadenza_mandato->AdvancedSearch->SearchCondition = @$filter["v_data_scadenza_mandato"];
		$this->data_scadenza_mandato->AdvancedSearch->SearchValue2 = @$filter["y_data_scadenza_mandato"];
		$this->data_scadenza_mandato->AdvancedSearch->SearchOperator2 = @$filter["w_data_scadenza_mandato"];
		$this->data_scadenza_mandato->AdvancedSearch->Save();

		// Field cod_regione
		$this->cod_regione->AdvancedSearch->SearchValue = @$filter["x_cod_regione"];
		$this->cod_regione->AdvancedSearch->SearchOperator = @$filter["z_cod_regione"];
		$this->cod_regione->AdvancedSearch->SearchCondition = @$filter["v_cod_regione"];
		$this->cod_regione->AdvancedSearch->SearchValue2 = @$filter["y_cod_regione"];
		$this->cod_regione->AdvancedSearch->SearchOperator2 = @$filter["w_cod_regione"];
		$this->cod_regione->AdvancedSearch->Save();

		// Field cod_provincia
		$this->cod_provincia->AdvancedSearch->SearchValue = @$filter["x_cod_provincia"];
		$this->cod_provincia->AdvancedSearch->SearchOperator = @$filter["z_cod_provincia"];
		$this->cod_provincia->AdvancedSearch->SearchCondition = @$filter["v_cod_provincia"];
		$this->cod_provincia->AdvancedSearch->SearchValue2 = @$filter["y_cod_provincia"];
		$this->cod_provincia->AdvancedSearch->SearchOperator2 = @$filter["w_cod_provincia"];
		$this->cod_provincia->AdvancedSearch->Save();

		// Field cod_comune
		$this->cod_comune->AdvancedSearch->SearchValue = @$filter["x_cod_comune"];
		$this->cod_comune->AdvancedSearch->SearchOperator = @$filter["z_cod_comune"];
		$this->cod_comune->AdvancedSearch->SearchCondition = @$filter["v_cod_comune"];
		$this->cod_comune->AdvancedSearch->SearchValue2 = @$filter["y_cod_comune"];
		$this->cod_comune->AdvancedSearch->SearchOperator2 = @$filter["w_cod_comune"];
		$this->cod_comune->AdvancedSearch->Save();

		// Field indirizzo
		$this->indirizzo->AdvancedSearch->SearchValue = @$filter["x_indirizzo"];
		$this->indirizzo->AdvancedSearch->SearchOperator = @$filter["z_indirizzo"];
		$this->indirizzo->AdvancedSearch->SearchCondition = @$filter["v_indirizzo"];
		$this->indirizzo->AdvancedSearch->SearchValue2 = @$filter["y_indirizzo"];
		$this->indirizzo->AdvancedSearch->SearchOperator2 = @$filter["w_indirizzo"];
		$this->indirizzo->AdvancedSearch->Save();

		// Field conformita_urbanistica
		$this->conformita_urbanistica->AdvancedSearch->SearchValue = @$filter["x_conformita_urbanistica"];
		$this->conformita_urbanistica->AdvancedSearch->SearchOperator = @$filter["z_conformita_urbanistica"];
		$this->conformita_urbanistica->AdvancedSearch->SearchCondition = @$filter["v_conformita_urbanistica"];
		$this->conformita_urbanistica->AdvancedSearch->SearchValue2 = @$filter["y_conformita_urbanistica"];
		$this->conformita_urbanistica->AdvancedSearch->SearchOperator2 = @$filter["w_conformita_urbanistica"];
		$this->conformita_urbanistica->AdvancedSearch->Save();

		// Field conformita_catastale
		$this->conformita_catastale->AdvancedSearch->SearchValue = @$filter["x_conformita_catastale"];
		$this->conformita_catastale->AdvancedSearch->SearchOperator = @$filter["z_conformita_catastale"];
		$this->conformita_catastale->AdvancedSearch->SearchCondition = @$filter["v_conformita_catastale"];
		$this->conformita_catastale->AdvancedSearch->SearchValue2 = @$filter["y_conformita_catastale"];
		$this->conformita_catastale->AdvancedSearch->SearchOperator2 = @$filter["w_conformita_catastale"];
		$this->conformita_catastale->AdvancedSearch->Save();

		// Field abitabilita
		$this->abitabilita->AdvancedSearch->SearchValue = @$filter["x_abitabilita"];
		$this->abitabilita->AdvancedSearch->SearchOperator = @$filter["z_abitabilita"];
		$this->abitabilita->AdvancedSearch->SearchCondition = @$filter["v_abitabilita"];
		$this->abitabilita->AdvancedSearch->SearchValue2 = @$filter["y_abitabilita"];
		$this->abitabilita->AdvancedSearch->SearchOperator2 = @$filter["w_abitabilita"];
		$this->abitabilita->AdvancedSearch->Save();

		// Field valore_rif_imposte
		$this->valore_rif_imposte->AdvancedSearch->SearchValue = @$filter["x_valore_rif_imposte"];
		$this->valore_rif_imposte->AdvancedSearch->SearchOperator = @$filter["z_valore_rif_imposte"];
		$this->valore_rif_imposte->AdvancedSearch->SearchCondition = @$filter["v_valore_rif_imposte"];
		$this->valore_rif_imposte->AdvancedSearch->SearchValue2 = @$filter["y_valore_rif_imposte"];
		$this->valore_rif_imposte->AdvancedSearch->SearchOperator2 = @$filter["w_valore_rif_imposte"];
		$this->valore_rif_imposte->AdvancedSearch->Save();

		// Field mq_appartamento
		$this->mq_appartamento->AdvancedSearch->SearchValue = @$filter["x_mq_appartamento"];
		$this->mq_appartamento->AdvancedSearch->SearchOperator = @$filter["z_mq_appartamento"];
		$this->mq_appartamento->AdvancedSearch->SearchCondition = @$filter["v_mq_appartamento"];
		$this->mq_appartamento->AdvancedSearch->SearchValue2 = @$filter["y_mq_appartamento"];
		$this->mq_appartamento->AdvancedSearch->SearchOperator2 = @$filter["w_mq_appartamento"];
		$this->mq_appartamento->AdvancedSearch->Save();

		// Field mq_indipendente
		$this->mq_indipendente->AdvancedSearch->SearchValue = @$filter["x_mq_indipendente"];
		$this->mq_indipendente->AdvancedSearch->SearchOperator = @$filter["z_mq_indipendente"];
		$this->mq_indipendente->AdvancedSearch->SearchCondition = @$filter["v_mq_indipendente"];
		$this->mq_indipendente->AdvancedSearch->SearchValue2 = @$filter["y_mq_indipendente"];
		$this->mq_indipendente->AdvancedSearch->SearchOperator2 = @$filter["w_mq_indipendente"];
		$this->mq_indipendente->AdvancedSearch->Save();

		// Field mq_semi_indipendente
		$this->mq_semi_indipendente->AdvancedSearch->SearchValue = @$filter["x_mq_semi_indipendente"];
		$this->mq_semi_indipendente->AdvancedSearch->SearchOperator = @$filter["z_mq_semi_indipendente"];
		$this->mq_semi_indipendente->AdvancedSearch->SearchCondition = @$filter["v_mq_semi_indipendente"];
		$this->mq_semi_indipendente->AdvancedSearch->SearchValue2 = @$filter["y_mq_semi_indipendente"];
		$this->mq_semi_indipendente->AdvancedSearch->SearchOperator2 = @$filter["w_mq_semi_indipendente"];
		$this->mq_semi_indipendente->AdvancedSearch->Save();

		// Field mq_negozio
		$this->mq_negozio->AdvancedSearch->SearchValue = @$filter["x_mq_negozio"];
		$this->mq_negozio->AdvancedSearch->SearchOperator = @$filter["z_mq_negozio"];
		$this->mq_negozio->AdvancedSearch->SearchCondition = @$filter["v_mq_negozio"];
		$this->mq_negozio->AdvancedSearch->SearchValue2 = @$filter["y_mq_negozio"];
		$this->mq_negozio->AdvancedSearch->SearchOperator2 = @$filter["w_mq_negozio"];
		$this->mq_negozio->AdvancedSearch->Save();

		// Field mq_capannone
		$this->mq_capannone->AdvancedSearch->SearchValue = @$filter["x_mq_capannone"];
		$this->mq_capannone->AdvancedSearch->SearchOperator = @$filter["z_mq_capannone"];
		$this->mq_capannone->AdvancedSearch->SearchCondition = @$filter["v_mq_capannone"];
		$this->mq_capannone->AdvancedSearch->SearchValue2 = @$filter["y_mq_capannone"];
		$this->mq_capannone->AdvancedSearch->SearchOperator2 = @$filter["w_mq_capannone"];
		$this->mq_capannone->AdvancedSearch->Save();

		// Field mq_magazzino
		$this->mq_magazzino->AdvancedSearch->SearchValue = @$filter["x_mq_magazzino"];
		$this->mq_magazzino->AdvancedSearch->SearchOperator = @$filter["z_mq_magazzino"];
		$this->mq_magazzino->AdvancedSearch->SearchCondition = @$filter["v_mq_magazzino"];
		$this->mq_magazzino->AdvancedSearch->SearchValue2 = @$filter["y_mq_magazzino"];
		$this->mq_magazzino->AdvancedSearch->SearchOperator2 = @$filter["w_mq_magazzino"];
		$this->mq_magazzino->AdvancedSearch->Save();

		// Field mq_ufficio
		$this->mq_ufficio->AdvancedSearch->SearchValue = @$filter["x_mq_ufficio"];
		$this->mq_ufficio->AdvancedSearch->SearchOperator = @$filter["z_mq_ufficio"];
		$this->mq_ufficio->AdvancedSearch->SearchCondition = @$filter["v_mq_ufficio"];
		$this->mq_ufficio->AdvancedSearch->SearchValue2 = @$filter["y_mq_ufficio"];
		$this->mq_ufficio->AdvancedSearch->SearchOperator2 = @$filter["w_mq_ufficio"];
		$this->mq_ufficio->AdvancedSearch->Save();

		// Field mq_piano_terra
		$this->mq_piano_terra->AdvancedSearch->SearchValue = @$filter["x_mq_piano_terra"];
		$this->mq_piano_terra->AdvancedSearch->SearchOperator = @$filter["z_mq_piano_terra"];
		$this->mq_piano_terra->AdvancedSearch->SearchCondition = @$filter["v_mq_piano_terra"];
		$this->mq_piano_terra->AdvancedSearch->SearchValue2 = @$filter["y_mq_piano_terra"];
		$this->mq_piano_terra->AdvancedSearch->SearchOperator2 = @$filter["w_mq_piano_terra"];
		$this->mq_piano_terra->AdvancedSearch->Save();

		// Field mq_piano_primo
		$this->mq_piano_primo->AdvancedSearch->SearchValue = @$filter["x_mq_piano_primo"];
		$this->mq_piano_primo->AdvancedSearch->SearchOperator = @$filter["z_mq_piano_primo"];
		$this->mq_piano_primo->AdvancedSearch->SearchCondition = @$filter["v_mq_piano_primo"];
		$this->mq_piano_primo->AdvancedSearch->SearchValue2 = @$filter["y_mq_piano_primo"];
		$this->mq_piano_primo->AdvancedSearch->SearchOperator2 = @$filter["w_mq_piano_primo"];
		$this->mq_piano_primo->AdvancedSearch->Save();

		// Field mq_piano_secondo
		$this->mq_piano_secondo->AdvancedSearch->SearchValue = @$filter["x_mq_piano_secondo"];
		$this->mq_piano_secondo->AdvancedSearch->SearchOperator = @$filter["z_mq_piano_secondo"];
		$this->mq_piano_secondo->AdvancedSearch->SearchCondition = @$filter["v_mq_piano_secondo"];
		$this->mq_piano_secondo->AdvancedSearch->SearchValue2 = @$filter["y_mq_piano_secondo"];
		$this->mq_piano_secondo->AdvancedSearch->SearchOperator2 = @$filter["w_mq_piano_secondo"];
		$this->mq_piano_secondo->AdvancedSearch->Save();

		// Field mq_garage
		$this->mq_garage->AdvancedSearch->SearchValue = @$filter["x_mq_garage"];
		$this->mq_garage->AdvancedSearch->SearchOperator = @$filter["z_mq_garage"];
		$this->mq_garage->AdvancedSearch->SearchCondition = @$filter["v_mq_garage"];
		$this->mq_garage->AdvancedSearch->SearchValue2 = @$filter["y_mq_garage"];
		$this->mq_garage->AdvancedSearch->SearchOperator2 = @$filter["w_mq_garage"];
		$this->mq_garage->AdvancedSearch->Save();

		// Field mq_cantina
		$this->mq_cantina->AdvancedSearch->SearchValue = @$filter["x_mq_cantina"];
		$this->mq_cantina->AdvancedSearch->SearchOperator = @$filter["z_mq_cantina"];
		$this->mq_cantina->AdvancedSearch->SearchCondition = @$filter["v_mq_cantina"];
		$this->mq_cantina->AdvancedSearch->SearchValue2 = @$filter["y_mq_cantina"];
		$this->mq_cantina->AdvancedSearch->SearchOperator2 = @$filter["w_mq_cantina"];
		$this->mq_cantina->AdvancedSearch->Save();

		// Field mq_soffitta_mansarda
		$this->mq_soffitta_mansarda->AdvancedSearch->SearchValue = @$filter["x_mq_soffitta_mansarda"];
		$this->mq_soffitta_mansarda->AdvancedSearch->SearchOperator = @$filter["z_mq_soffitta_mansarda"];
		$this->mq_soffitta_mansarda->AdvancedSearch->SearchCondition = @$filter["v_mq_soffitta_mansarda"];
		$this->mq_soffitta_mansarda->AdvancedSearch->SearchValue2 = @$filter["y_mq_soffitta_mansarda"];
		$this->mq_soffitta_mansarda->AdvancedSearch->SearchOperator2 = @$filter["w_mq_soffitta_mansarda"];
		$this->mq_soffitta_mansarda->AdvancedSearch->Save();

		// Field mq_terreno_giardino
		$this->mq_terreno_giardino->AdvancedSearch->SearchValue = @$filter["x_mq_terreno_giardino"];
		$this->mq_terreno_giardino->AdvancedSearch->SearchOperator = @$filter["z_mq_terreno_giardino"];
		$this->mq_terreno_giardino->AdvancedSearch->SearchCondition = @$filter["v_mq_terreno_giardino"];
		$this->mq_terreno_giardino->AdvancedSearch->SearchValue2 = @$filter["y_mq_terreno_giardino"];
		$this->mq_terreno_giardino->AdvancedSearch->SearchOperator2 = @$filter["w_mq_terreno_giardino"];
		$this->mq_terreno_giardino->AdvancedSearch->Save();

		// Field mq_terrazzi_balconi
		$this->mq_terrazzi_balconi->AdvancedSearch->SearchValue = @$filter["x_mq_terrazzi_balconi"];
		$this->mq_terrazzi_balconi->AdvancedSearch->SearchOperator = @$filter["z_mq_terrazzi_balconi"];
		$this->mq_terrazzi_balconi->AdvancedSearch->SearchCondition = @$filter["v_mq_terrazzi_balconi"];
		$this->mq_terrazzi_balconi->AdvancedSearch->SearchValue2 = @$filter["y_mq_terrazzi_balconi"];
		$this->mq_terrazzi_balconi->AdvancedSearch->SearchOperator2 = @$filter["w_mq_terrazzi_balconi"];
		$this->mq_terrazzi_balconi->AdvancedSearch->Save();

		// Field mq_taverna
		$this->mq_taverna->AdvancedSearch->SearchValue = @$filter["x_mq_taverna"];
		$this->mq_taverna->AdvancedSearch->SearchOperator = @$filter["z_mq_taverna"];
		$this->mq_taverna->AdvancedSearch->SearchCondition = @$filter["v_mq_taverna"];
		$this->mq_taverna->AdvancedSearch->SearchValue2 = @$filter["y_mq_taverna"];
		$this->mq_taverna->AdvancedSearch->SearchOperator2 = @$filter["w_mq_taverna"];
		$this->mq_taverna->AdvancedSearch->Save();

		// Field mq_soppalco
		$this->mq_soppalco->AdvancedSearch->SearchValue = @$filter["x_mq_soppalco"];
		$this->mq_soppalco->AdvancedSearch->SearchOperator = @$filter["z_mq_soppalco"];
		$this->mq_soppalco->AdvancedSearch->SearchCondition = @$filter["v_mq_soppalco"];
		$this->mq_soppalco->AdvancedSearch->SearchValue2 = @$filter["y_mq_soppalco"];
		$this->mq_soppalco->AdvancedSearch->SearchOperator2 = @$filter["w_mq_soppalco"];
		$this->mq_soppalco->AdvancedSearch->Save();

		// Field mq_campo_libero_testo
		$this->mq_campo_libero_testo->AdvancedSearch->SearchValue = @$filter["x_mq_campo_libero_testo"];
		$this->mq_campo_libero_testo->AdvancedSearch->SearchOperator = @$filter["z_mq_campo_libero_testo"];
		$this->mq_campo_libero_testo->AdvancedSearch->SearchCondition = @$filter["v_mq_campo_libero_testo"];
		$this->mq_campo_libero_testo->AdvancedSearch->SearchValue2 = @$filter["y_mq_campo_libero_testo"];
		$this->mq_campo_libero_testo->AdvancedSearch->SearchOperator2 = @$filter["w_mq_campo_libero_testo"];
		$this->mq_campo_libero_testo->AdvancedSearch->Save();

		// Field mq_campo_libero
		$this->mq_campo_libero->AdvancedSearch->SearchValue = @$filter["x_mq_campo_libero"];
		$this->mq_campo_libero->AdvancedSearch->SearchOperator = @$filter["z_mq_campo_libero"];
		$this->mq_campo_libero->AdvancedSearch->SearchCondition = @$filter["v_mq_campo_libero"];
		$this->mq_campo_libero->AdvancedSearch->SearchValue2 = @$filter["y_mq_campo_libero"];
		$this->mq_campo_libero->AdvancedSearch->SearchOperator2 = @$filter["w_mq_campo_libero"];
		$this->mq_campo_libero->AdvancedSearch->Save();

		// Field atto_provenienza
		$this->atto_provenienza->AdvancedSearch->SearchValue = @$filter["x_atto_provenienza"];
		$this->atto_provenienza->AdvancedSearch->SearchOperator = @$filter["z_atto_provenienza"];
		$this->atto_provenienza->AdvancedSearch->SearchCondition = @$filter["v_atto_provenienza"];
		$this->atto_provenienza->AdvancedSearch->SearchValue2 = @$filter["y_atto_provenienza"];
		$this->atto_provenienza->AdvancedSearch->SearchOperator2 = @$filter["w_atto_provenienza"];
		$this->atto_provenienza->AdvancedSearch->Save();

		// Field nominativo
		$this->nominativo->AdvancedSearch->SearchValue = @$filter["x_nominativo"];
		$this->nominativo->AdvancedSearch->SearchOperator = @$filter["z_nominativo"];
		$this->nominativo->AdvancedSearch->SearchCondition = @$filter["v_nominativo"];
		$this->nominativo->AdvancedSearch->SearchValue2 = @$filter["y_nominativo"];
		$this->nominativo->AdvancedSearch->SearchOperator2 = @$filter["w_nominativo"];
		$this->nominativo->AdvancedSearch->Save();

		// Field eventuali_difformita_rilevate
		$this->eventuali_difformita_rilevate->AdvancedSearch->SearchValue = @$filter["x_eventuali_difformita_rilevate"];
		$this->eventuali_difformita_rilevate->AdvancedSearch->SearchOperator = @$filter["z_eventuali_difformita_rilevate"];
		$this->eventuali_difformita_rilevate->AdvancedSearch->SearchCondition = @$filter["v_eventuali_difformita_rilevate"];
		$this->eventuali_difformita_rilevate->AdvancedSearch->SearchValue2 = @$filter["y_eventuali_difformita_rilevate"];
		$this->eventuali_difformita_rilevate->AdvancedSearch->SearchOperator2 = @$filter["w_eventuali_difformita_rilevate"];
		$this->eventuali_difformita_rilevate->AdvancedSearch->Save();

		// Field soluzioni_proposte
		$this->soluzioni_proposte->AdvancedSearch->SearchValue = @$filter["x_soluzioni_proposte"];
		$this->soluzioni_proposte->AdvancedSearch->SearchOperator = @$filter["z_soluzioni_proposte"];
		$this->soluzioni_proposte->AdvancedSearch->SearchCondition = @$filter["v_soluzioni_proposte"];
		$this->soluzioni_proposte->AdvancedSearch->SearchValue2 = @$filter["y_soluzioni_proposte"];
		$this->soluzioni_proposte->AdvancedSearch->SearchOperator2 = @$filter["w_soluzioni_proposte"];
		$this->soluzioni_proposte->AdvancedSearch->Save();

		// Field note
		$this->note->AdvancedSearch->SearchValue = @$filter["x_note"];
		$this->note->AdvancedSearch->SearchOperator = @$filter["z_note"];
		$this->note->AdvancedSearch->SearchCondition = @$filter["v_note"];
		$this->note->AdvancedSearch->SearchValue2 = @$filter["y_note"];
		$this->note->AdvancedSearch->SearchOperator2 = @$filter["w_note"];
		$this->note->AdvancedSearch->Save();

		// Field tempo_stimato_rogito
		$this->tempo_stimato_rogito->AdvancedSearch->SearchValue = @$filter["x_tempo_stimato_rogito"];
		$this->tempo_stimato_rogito->AdvancedSearch->SearchOperator = @$filter["z_tempo_stimato_rogito"];
		$this->tempo_stimato_rogito->AdvancedSearch->SearchCondition = @$filter["v_tempo_stimato_rogito"];
		$this->tempo_stimato_rogito->AdvancedSearch->SearchValue2 = @$filter["y_tempo_stimato_rogito"];
		$this->tempo_stimato_rogito->AdvancedSearch->SearchOperator2 = @$filter["w_tempo_stimato_rogito"];
		$this->tempo_stimato_rogito->AdvancedSearch->Save();

		// Field created_at
		$this->created_at->AdvancedSearch->SearchValue = @$filter["x_created_at"];
		$this->created_at->AdvancedSearch->SearchOperator = @$filter["z_created_at"];
		$this->created_at->AdvancedSearch->SearchCondition = @$filter["v_created_at"];
		$this->created_at->AdvancedSearch->SearchValue2 = @$filter["y_created_at"];
		$this->created_at->AdvancedSearch->SearchOperator2 = @$filter["w_created_at"];
		$this->created_at->AdvancedSearch->Save();

		// Field relazione_completa
		$this->relazione_completa->AdvancedSearch->SearchValue = @$filter["x_relazione_completa"];
		$this->relazione_completa->AdvancedSearch->SearchOperator = @$filter["z_relazione_completa"];
		$this->relazione_completa->AdvancedSearch->SearchCondition = @$filter["v_relazione_completa"];
		$this->relazione_completa->AdvancedSearch->SearchValue2 = @$filter["y_relazione_completa"];
		$this->relazione_completa->AdvancedSearch->SearchOperator2 = @$filter["w_relazione_completa"];
		$this->relazione_completa->AdvancedSearch->Save();

		// Field data_completamento_relazione
		$this->data_completamento_relazione->AdvancedSearch->SearchValue = @$filter["x_data_completamento_relazione"];
		$this->data_completamento_relazione->AdvancedSearch->SearchOperator = @$filter["z_data_completamento_relazione"];
		$this->data_completamento_relazione->AdvancedSearch->SearchCondition = @$filter["v_data_completamento_relazione"];
		$this->data_completamento_relazione->AdvancedSearch->SearchValue2 = @$filter["y_data_completamento_relazione"];
		$this->data_completamento_relazione->AdvancedSearch->SearchOperator2 = @$filter["w_data_completamento_relazione"];
		$this->data_completamento_relazione->AdvancedSearch->Save();

		// Field user_id
		$this->user_id->AdvancedSearch->SearchValue = @$filter["x_user_id"];
		$this->user_id->AdvancedSearch->SearchOperator = @$filter["z_user_id"];
		$this->user_id->AdvancedSearch->SearchCondition = @$filter["v_user_id"];
		$this->user_id->AdvancedSearch->SearchValue2 = @$filter["y_user_id"];
		$this->user_id->AdvancedSearch->SearchOperator2 = @$filter["w_user_id"];
		$this->user_id->AdvancedSearch->Save();

		// Field divisioni_id
		$this->divisioni_id->AdvancedSearch->SearchValue = @$filter["x_divisioni_id"];
		$this->divisioni_id->AdvancedSearch->SearchOperator = @$filter["z_divisioni_id"];
		$this->divisioni_id->AdvancedSearch->SearchCondition = @$filter["v_divisioni_id"];
		$this->divisioni_id->AdvancedSearch->SearchValue2 = @$filter["y_divisioni_id"];
		$this->divisioni_id->AdvancedSearch->SearchOperator2 = @$filter["w_divisioni_id"];
		$this->divisioni_id->AdvancedSearch->Save();

		// Field updated_at
		$this->updated_at->AdvancedSearch->SearchValue = @$filter["x_updated_at"];
		$this->updated_at->AdvancedSearch->SearchOperator = @$filter["z_updated_at"];
		$this->updated_at->AdvancedSearch->SearchCondition = @$filter["v_updated_at"];
		$this->updated_at->AdvancedSearch->SearchValue2 = @$filter["y_updated_at"];
		$this->updated_at->AdvancedSearch->SearchOperator2 = @$filter["w_updated_at"];
		$this->updated_at->AdvancedSearch->Save();

		// Field deleted_at
		$this->deleted_at->AdvancedSearch->SearchValue = @$filter["x_deleted_at"];
		$this->deleted_at->AdvancedSearch->SearchOperator = @$filter["z_deleted_at"];
		$this->deleted_at->AdvancedSearch->SearchCondition = @$filter["v_deleted_at"];
		$this->deleted_at->AdvancedSearch->SearchValue2 = @$filter["y_deleted_at"];
		$this->deleted_at->AdvancedSearch->SearchOperator2 = @$filter["w_deleted_at"];
		$this->deleted_at->AdvancedSearch->Save();
		$this->BasicSearch->setKeyword(@$filter[EW_TABLE_BASIC_SEARCH]);
		$this->BasicSearch->setType(@$filter[EW_TABLE_BASIC_SEARCH_TYPE]);
	}

	// Advanced search WHERE clause based on QueryString
	function AdvancedSearchWhere($Default = FALSE) {
		global $Security;
		$sWhere = "";
		if (!$Security->CanSearch()) return "";
		$this->BuildSearchSql($sWhere, $this->id, $Default, FALSE); // id
		$this->BuildSearchSql($sWhere, $this->proprietari_id, $Default, FALSE); // proprietari_id
		$this->BuildSearchSql($sWhere, $this->stati_pratiche_id, $Default, FALSE); // stati_pratiche_id
		$this->BuildSearchSql($sWhere, $this->agenzia_id, $Default, FALSE); // agenzia_id
		$this->BuildSearchSql($sWhere, $this->data_scadenza_mandato, $Default, FALSE); // data_scadenza_mandato
		$this->BuildSearchSql($sWhere, $this->cod_regione, $Default, FALSE); // cod_regione
		$this->BuildSearchSql($sWhere, $this->cod_provincia, $Default, FALSE); // cod_provincia
		$this->BuildSearchSql($sWhere, $this->cod_comune, $Default, FALSE); // cod_comune
		$this->BuildSearchSql($sWhere, $this->indirizzo, $Default, FALSE); // indirizzo
		$this->BuildSearchSql($sWhere, $this->conformita_urbanistica, $Default, FALSE); // conformita_urbanistica
		$this->BuildSearchSql($sWhere, $this->conformita_catastale, $Default, FALSE); // conformita_catastale
		$this->BuildSearchSql($sWhere, $this->abitabilita, $Default, FALSE); // abitabilita
		$this->BuildSearchSql($sWhere, $this->valore_rif_imposte, $Default, FALSE); // valore_rif_imposte
		$this->BuildSearchSql($sWhere, $this->mq_appartamento, $Default, FALSE); // mq_appartamento
		$this->BuildSearchSql($sWhere, $this->mq_indipendente, $Default, FALSE); // mq_indipendente
		$this->BuildSearchSql($sWhere, $this->mq_semi_indipendente, $Default, FALSE); // mq_semi_indipendente
		$this->BuildSearchSql($sWhere, $this->mq_negozio, $Default, FALSE); // mq_negozio
		$this->BuildSearchSql($sWhere, $this->mq_capannone, $Default, FALSE); // mq_capannone
		$this->BuildSearchSql($sWhere, $this->mq_magazzino, $Default, FALSE); // mq_magazzino
		$this->BuildSearchSql($sWhere, $this->mq_ufficio, $Default, FALSE); // mq_ufficio
		$this->BuildSearchSql($sWhere, $this->mq_piano_terra, $Default, FALSE); // mq_piano_terra
		$this->BuildSearchSql($sWhere, $this->mq_piano_primo, $Default, FALSE); // mq_piano_primo
		$this->BuildSearchSql($sWhere, $this->mq_piano_secondo, $Default, FALSE); // mq_piano_secondo
		$this->BuildSearchSql($sWhere, $this->mq_garage, $Default, FALSE); // mq_garage
		$this->BuildSearchSql($sWhere, $this->mq_cantina, $Default, FALSE); // mq_cantina
		$this->BuildSearchSql($sWhere, $this->mq_soffitta_mansarda, $Default, FALSE); // mq_soffitta_mansarda
		$this->BuildSearchSql($sWhere, $this->mq_terreno_giardino, $Default, FALSE); // mq_terreno_giardino
		$this->BuildSearchSql($sWhere, $this->mq_terrazzi_balconi, $Default, FALSE); // mq_terrazzi_balconi
		$this->BuildSearchSql($sWhere, $this->mq_taverna, $Default, FALSE); // mq_taverna
		$this->BuildSearchSql($sWhere, $this->mq_soppalco, $Default, FALSE); // mq_soppalco
		$this->BuildSearchSql($sWhere, $this->mq_campo_libero_testo, $Default, FALSE); // mq_campo_libero_testo
		$this->BuildSearchSql($sWhere, $this->mq_campo_libero, $Default, FALSE); // mq_campo_libero
		$this->BuildSearchSql($sWhere, $this->atto_provenienza, $Default, FALSE); // atto_provenienza
		$this->BuildSearchSql($sWhere, $this->nominativo, $Default, FALSE); // nominativo
		$this->BuildSearchSql($sWhere, $this->eventuali_difformita_rilevate, $Default, FALSE); // eventuali_difformita_rilevate
		$this->BuildSearchSql($sWhere, $this->soluzioni_proposte, $Default, FALSE); // soluzioni_proposte
		$this->BuildSearchSql($sWhere, $this->note, $Default, FALSE); // note
		$this->BuildSearchSql($sWhere, $this->tempo_stimato_rogito, $Default, FALSE); // tempo_stimato_rogito
		$this->BuildSearchSql($sWhere, $this->created_at, $Default, FALSE); // created_at
		$this->BuildSearchSql($sWhere, $this->relazione_completa, $Default, FALSE); // relazione_completa
		$this->BuildSearchSql($sWhere, $this->data_completamento_relazione, $Default, FALSE); // data_completamento_relazione
		$this->BuildSearchSql($sWhere, $this->user_id, $Default, FALSE); // user_id
		$this->BuildSearchSql($sWhere, $this->divisioni_id, $Default, FALSE); // divisioni_id
		$this->BuildSearchSql($sWhere, $this->updated_at, $Default, FALSE); // updated_at
		$this->BuildSearchSql($sWhere, $this->deleted_at, $Default, FALSE); // deleted_at

		// Set up search parm
		if (!$Default && $sWhere <> "") {
			$this->Command = "search";
		}
		if (!$Default && $this->Command == "search") {
			$this->id->AdvancedSearch->Save(); // id
			$this->proprietari_id->AdvancedSearch->Save(); // proprietari_id
			$this->stati_pratiche_id->AdvancedSearch->Save(); // stati_pratiche_id
			$this->agenzia_id->AdvancedSearch->Save(); // agenzia_id
			$this->data_scadenza_mandato->AdvancedSearch->Save(); // data_scadenza_mandato
			$this->cod_regione->AdvancedSearch->Save(); // cod_regione
			$this->cod_provincia->AdvancedSearch->Save(); // cod_provincia
			$this->cod_comune->AdvancedSearch->Save(); // cod_comune
			$this->indirizzo->AdvancedSearch->Save(); // indirizzo
			$this->conformita_urbanistica->AdvancedSearch->Save(); // conformita_urbanistica
			$this->conformita_catastale->AdvancedSearch->Save(); // conformita_catastale
			$this->abitabilita->AdvancedSearch->Save(); // abitabilita
			$this->valore_rif_imposte->AdvancedSearch->Save(); // valore_rif_imposte
			$this->mq_appartamento->AdvancedSearch->Save(); // mq_appartamento
			$this->mq_indipendente->AdvancedSearch->Save(); // mq_indipendente
			$this->mq_semi_indipendente->AdvancedSearch->Save(); // mq_semi_indipendente
			$this->mq_negozio->AdvancedSearch->Save(); // mq_negozio
			$this->mq_capannone->AdvancedSearch->Save(); // mq_capannone
			$this->mq_magazzino->AdvancedSearch->Save(); // mq_magazzino
			$this->mq_ufficio->AdvancedSearch->Save(); // mq_ufficio
			$this->mq_piano_terra->AdvancedSearch->Save(); // mq_piano_terra
			$this->mq_piano_primo->AdvancedSearch->Save(); // mq_piano_primo
			$this->mq_piano_secondo->AdvancedSearch->Save(); // mq_piano_secondo
			$this->mq_garage->AdvancedSearch->Save(); // mq_garage
			$this->mq_cantina->AdvancedSearch->Save(); // mq_cantina
			$this->mq_soffitta_mansarda->AdvancedSearch->Save(); // mq_soffitta_mansarda
			$this->mq_terreno_giardino->AdvancedSearch->Save(); // mq_terreno_giardino
			$this->mq_terrazzi_balconi->AdvancedSearch->Save(); // mq_terrazzi_balconi
			$this->mq_taverna->AdvancedSearch->Save(); // mq_taverna
			$this->mq_soppalco->AdvancedSearch->Save(); // mq_soppalco
			$this->mq_campo_libero_testo->AdvancedSearch->Save(); // mq_campo_libero_testo
			$this->mq_campo_libero->AdvancedSearch->Save(); // mq_campo_libero
			$this->atto_provenienza->AdvancedSearch->Save(); // atto_provenienza
			$this->nominativo->AdvancedSearch->Save(); // nominativo
			$this->eventuali_difformita_rilevate->AdvancedSearch->Save(); // eventuali_difformita_rilevate
			$this->soluzioni_proposte->AdvancedSearch->Save(); // soluzioni_proposte
			$this->note->AdvancedSearch->Save(); // note
			$this->tempo_stimato_rogito->AdvancedSearch->Save(); // tempo_stimato_rogito
			$this->created_at->AdvancedSearch->Save(); // created_at
			$this->relazione_completa->AdvancedSearch->Save(); // relazione_completa
			$this->data_completamento_relazione->AdvancedSearch->Save(); // data_completamento_relazione
			$this->user_id->AdvancedSearch->Save(); // user_id
			$this->divisioni_id->AdvancedSearch->Save(); // divisioni_id
			$this->updated_at->AdvancedSearch->Save(); // updated_at
			$this->deleted_at->AdvancedSearch->Save(); // deleted_at
		}
		return $sWhere;
	}

	// Build search SQL
	function BuildSearchSql(&$Where, &$Fld, $Default, $MultiValue) {
		$FldParm = substr($Fld->FldVar, 2);
		$FldVal = ($Default) ? $Fld->AdvancedSearch->SearchValueDefault : $Fld->AdvancedSearch->SearchValue; // @$_GET["x_$FldParm"]
		$FldOpr = ($Default) ? $Fld->AdvancedSearch->SearchOperatorDefault : $Fld->AdvancedSearch->SearchOperator; // @$_GET["z_$FldParm"]
		$FldCond = ($Default) ? $Fld->AdvancedSearch->SearchConditionDefault : $Fld->AdvancedSearch->SearchCondition; // @$_GET["v_$FldParm"]
		$FldVal2 = ($Default) ? $Fld->AdvancedSearch->SearchValue2Default : $Fld->AdvancedSearch->SearchValue2; // @$_GET["y_$FldParm"]
		$FldOpr2 = ($Default) ? $Fld->AdvancedSearch->SearchOperator2Default : $Fld->AdvancedSearch->SearchOperator2; // @$_GET["w_$FldParm"]
		$sWrk = "";

		//$FldVal = ew_StripSlashes($FldVal);
		if (is_array($FldVal)) $FldVal = implode(",", $FldVal);

		//$FldVal2 = ew_StripSlashes($FldVal2);
		if (is_array($FldVal2)) $FldVal2 = implode(",", $FldVal2);
		$FldOpr = strtoupper(trim($FldOpr));
		if ($FldOpr == "") $FldOpr = "=";
		$FldOpr2 = strtoupper(trim($FldOpr2));
		if ($FldOpr2 == "") $FldOpr2 = "=";
		if (EW_SEARCH_MULTI_VALUE_OPTION == 1 || $FldOpr <> "LIKE" ||
			($FldOpr2 <> "LIKE" && $FldVal2 <> ""))
			$MultiValue = FALSE;
		if ($MultiValue) {
			$sWrk1 = ($FldVal <> "") ? ew_GetMultiSearchSql($Fld, $FldOpr, $FldVal, $this->DBID) : ""; // Field value 1
			$sWrk2 = ($FldVal2 <> "") ? ew_GetMultiSearchSql($Fld, $FldOpr2, $FldVal2, $this->DBID) : ""; // Field value 2
			$sWrk = $sWrk1; // Build final SQL
			if ($sWrk2 <> "")
				$sWrk = ($sWrk <> "") ? "($sWrk) $FldCond ($sWrk2)" : $sWrk2;
		} else {
			$FldVal = $this->ConvertSearchValue($Fld, $FldVal);
			$FldVal2 = $this->ConvertSearchValue($Fld, $FldVal2);
			$sWrk = ew_GetSearchSql($Fld, $FldVal, $FldOpr, $FldCond, $FldVal2, $FldOpr2, $this->DBID);
		}
		ew_AddFilter($Where, $sWrk);
	}

	// Convert search value
	function ConvertSearchValue(&$Fld, $FldVal) {
		if ($FldVal == EW_NULL_VALUE || $FldVal == EW_NOT_NULL_VALUE)
			return $FldVal;
		$Value = $FldVal;
		if ($Fld->FldDataType == EW_DATATYPE_BOOLEAN) {
			if ($FldVal <> "") $Value = ($FldVal == "1" || strtolower(strval($FldVal)) == "y" || strtolower(strval($FldVal)) == "t") ? $Fld->TrueValue : $Fld->FalseValue;
		} elseif ($Fld->FldDataType == EW_DATATYPE_DATE || $Fld->FldDataType == EW_DATATYPE_TIME) {
			if ($FldVal <> "") $Value = ew_UnFormatDateTime($FldVal, $Fld->FldDateTimeFormat);
		}
		return $Value;
	}

	// Return basic search SQL
	function BasicSearchSQL($arKeywords, $type) {
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $this->stati_pratiche_id, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->nominativo, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->eventuali_difformita_rilevate, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->soluzioni_proposte, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->note, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->tempo_stimato_rogito, $arKeywords, $type);
		return $sWhere;
	}

	// Build basic search SQL
	function BuildBasicSearchSql(&$Where, &$Fld, $arKeywords, $type) {
		$sDefCond = ($type == "OR") ? "OR" : "AND";
		$arSQL = array(); // Array for SQL parts
		$arCond = array(); // Array for search conditions
		$cnt = count($arKeywords);
		$j = 0; // Number of SQL parts
		for ($i = 0; $i < $cnt; $i++) {
			$Keyword = $arKeywords[$i];
			$Keyword = trim($Keyword);
			if (EW_BASIC_SEARCH_IGNORE_PATTERN <> "") {
				$Keyword = preg_replace(EW_BASIC_SEARCH_IGNORE_PATTERN, "\\", $Keyword);
				$ar = explode("\\", $Keyword);
			} else {
				$ar = array($Keyword);
			}
			foreach ($ar as $Keyword) {
				if ($Keyword <> "") {
					$sWrk = "";
					if ($Keyword == "OR" && $type == "") {
						if ($j > 0)
							$arCond[$j-1] = "OR";
					} elseif ($Keyword == EW_NULL_VALUE) {
						$sWrk = $Fld->FldExpression . " IS NULL";
					} elseif ($Keyword == EW_NOT_NULL_VALUE) {
						$sWrk = $Fld->FldExpression . " IS NOT NULL";
					} elseif ($Fld->FldIsVirtual && $Fld->FldVirtualSearch) {
						$sWrk = $Fld->FldVirtualExpression . ew_Like(ew_QuotedValue("%" . $Keyword . "%", EW_DATATYPE_STRING, $this->DBID), $this->DBID);
					} elseif ($Fld->FldDataType != EW_DATATYPE_NUMBER || is_numeric($Keyword)) {
						$sWrk = $Fld->FldBasicSearchExpression . ew_Like(ew_QuotedValue("%" . $Keyword . "%", EW_DATATYPE_STRING, $this->DBID), $this->DBID);
					}
					if ($sWrk <> "") {
						$arSQL[$j] = $sWrk;
						$arCond[$j] = $sDefCond;
						$j += 1;
					}
				}
			}
		}
		$cnt = count($arSQL);
		$bQuoted = FALSE;
		$sSql = "";
		if ($cnt > 0) {
			for ($i = 0; $i < $cnt-1; $i++) {
				if ($arCond[$i] == "OR") {
					if (!$bQuoted) $sSql .= "(";
					$bQuoted = TRUE;
				}
				$sSql .= $arSQL[$i];
				if ($bQuoted && $arCond[$i] <> "OR") {
					$sSql .= ")";
					$bQuoted = FALSE;
				}
				$sSql .= " " . $arCond[$i] . " ";
			}
			$sSql .= $arSQL[$cnt-1];
			if ($bQuoted)
				$sSql .= ")";
		}
		if ($sSql <> "") {
			if ($Where <> "") $Where .= " OR ";
			$Where .=  "(" . $sSql . ")";
		}
	}

	// Return basic search WHERE clause based on search keyword and type
	function BasicSearchWhere($Default = FALSE) {
		global $Security;
		$sSearchStr = "";
		if (!$Security->CanSearch()) return "";
		$sSearchKeyword = ($Default) ? $this->BasicSearch->KeywordDefault : $this->BasicSearch->Keyword;
		$sSearchType = ($Default) ? $this->BasicSearch->TypeDefault : $this->BasicSearch->Type;
		if ($sSearchKeyword <> "") {
			$sSearch = trim($sSearchKeyword);
			if ($sSearchType <> "=") {
				$ar = array();

				// Match quoted keywords (i.e.: "...")
				if (preg_match_all('/"([^"]*)"/i', $sSearch, $matches, PREG_SET_ORDER)) {
					foreach ($matches as $match) {
						$p = strpos($sSearch, $match[0]);
						$str = substr($sSearch, 0, $p);
						$sSearch = substr($sSearch, $p + strlen($match[0]));
						if (strlen(trim($str)) > 0)
							$ar = array_merge($ar, explode(" ", trim($str)));
						$ar[] = $match[1]; // Save quoted keyword
					}
				}

				// Match individual keywords
				if (strlen(trim($sSearch)) > 0)
					$ar = array_merge($ar, explode(" ", trim($sSearch)));

				// Search keyword in any fields
				if (($sSearchType == "OR" || $sSearchType == "AND") && $this->BasicSearch->BasicSearchAnyFields) {
					foreach ($ar as $sKeyword) {
						if ($sKeyword <> "") {
							if ($sSearchStr <> "") $sSearchStr .= " " . $sSearchType . " ";
							$sSearchStr .= "(" . $this->BasicSearchSQL(array($sKeyword), $sSearchType) . ")";
						}
					}
				} else {
					$sSearchStr = $this->BasicSearchSQL($ar, $sSearchType);
				}
			} else {
				$sSearchStr = $this->BasicSearchSQL(array($sSearch), $sSearchType);
			}
			if (!$Default) $this->Command = "search";
		}
		if (!$Default && $this->Command == "search") {
			$this->BasicSearch->setKeyword($sSearchKeyword);
			$this->BasicSearch->setType($sSearchType);
		}
		return $sSearchStr;
	}

	// Check if search parm exists
	function CheckSearchParms() {

		// Check basic search
		if ($this->BasicSearch->IssetSession())
			return TRUE;
		if ($this->id->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->proprietari_id->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->stati_pratiche_id->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->agenzia_id->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->data_scadenza_mandato->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->cod_regione->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->cod_provincia->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->cod_comune->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->indirizzo->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->conformita_urbanistica->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->conformita_catastale->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->abitabilita->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->valore_rif_imposte->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_appartamento->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_indipendente->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_semi_indipendente->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_negozio->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_capannone->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_magazzino->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_ufficio->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_piano_terra->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_piano_primo->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_piano_secondo->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_garage->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_cantina->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_soffitta_mansarda->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_terreno_giardino->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_terrazzi_balconi->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_taverna->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_soppalco->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_campo_libero_testo->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->mq_campo_libero->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->atto_provenienza->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->nominativo->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->eventuali_difformita_rilevate->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->soluzioni_proposte->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->note->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->tempo_stimato_rogito->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->created_at->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->relazione_completa->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->data_completamento_relazione->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->user_id->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->divisioni_id->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->updated_at->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->deleted_at->AdvancedSearch->IssetSession())
			return TRUE;
		return FALSE;
	}

	// Clear all search parameters
	function ResetSearchParms() {

		// Clear search WHERE clause
		$this->SearchWhere = "";
		$this->setSearchWhere($this->SearchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();

		// Clear advanced search parameters
		$this->ResetAdvancedSearchParms();
	}

	// Load advanced search default values
	function LoadAdvancedSearchDefault() {
		return FALSE;
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		$this->BasicSearch->UnsetSession();
	}

	// Clear all advanced search parameters
	function ResetAdvancedSearchParms() {
		$this->id->AdvancedSearch->UnsetSession();
		$this->proprietari_id->AdvancedSearch->UnsetSession();
		$this->stati_pratiche_id->AdvancedSearch->UnsetSession();
		$this->agenzia_id->AdvancedSearch->UnsetSession();
		$this->data_scadenza_mandato->AdvancedSearch->UnsetSession();
		$this->cod_regione->AdvancedSearch->UnsetSession();
		$this->cod_provincia->AdvancedSearch->UnsetSession();
		$this->cod_comune->AdvancedSearch->UnsetSession();
		$this->indirizzo->AdvancedSearch->UnsetSession();
		$this->conformita_urbanistica->AdvancedSearch->UnsetSession();
		$this->conformita_catastale->AdvancedSearch->UnsetSession();
		$this->abitabilita->AdvancedSearch->UnsetSession();
		$this->valore_rif_imposte->AdvancedSearch->UnsetSession();
		$this->mq_appartamento->AdvancedSearch->UnsetSession();
		$this->mq_indipendente->AdvancedSearch->UnsetSession();
		$this->mq_semi_indipendente->AdvancedSearch->UnsetSession();
		$this->mq_negozio->AdvancedSearch->UnsetSession();
		$this->mq_capannone->AdvancedSearch->UnsetSession();
		$this->mq_magazzino->AdvancedSearch->UnsetSession();
		$this->mq_ufficio->AdvancedSearch->UnsetSession();
		$this->mq_piano_terra->AdvancedSearch->UnsetSession();
		$this->mq_piano_primo->AdvancedSearch->UnsetSession();
		$this->mq_piano_secondo->AdvancedSearch->UnsetSession();
		$this->mq_garage->AdvancedSearch->UnsetSession();
		$this->mq_cantina->AdvancedSearch->UnsetSession();
		$this->mq_soffitta_mansarda->AdvancedSearch->UnsetSession();
		$this->mq_terreno_giardino->AdvancedSearch->UnsetSession();
		$this->mq_terrazzi_balconi->AdvancedSearch->UnsetSession();
		$this->mq_taverna->AdvancedSearch->UnsetSession();
		$this->mq_soppalco->AdvancedSearch->UnsetSession();
		$this->mq_campo_libero_testo->AdvancedSearch->UnsetSession();
		$this->mq_campo_libero->AdvancedSearch->UnsetSession();
		$this->atto_provenienza->AdvancedSearch->UnsetSession();
		$this->nominativo->AdvancedSearch->UnsetSession();
		$this->eventuali_difformita_rilevate->AdvancedSearch->UnsetSession();
		$this->soluzioni_proposte->AdvancedSearch->UnsetSession();
		$this->note->AdvancedSearch->UnsetSession();
		$this->tempo_stimato_rogito->AdvancedSearch->UnsetSession();
		$this->created_at->AdvancedSearch->UnsetSession();
		$this->relazione_completa->AdvancedSearch->UnsetSession();
		$this->data_completamento_relazione->AdvancedSearch->UnsetSession();
		$this->user_id->AdvancedSearch->UnsetSession();
		$this->divisioni_id->AdvancedSearch->UnsetSession();
		$this->updated_at->AdvancedSearch->UnsetSession();
		$this->deleted_at->AdvancedSearch->UnsetSession();
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		$this->RestoreSearch = TRUE;

		// Restore basic search values
		$this->BasicSearch->Load();

		// Restore advanced search values
		$this->id->AdvancedSearch->Load();
		$this->proprietari_id->AdvancedSearch->Load();
		$this->stati_pratiche_id->AdvancedSearch->Load();
		$this->agenzia_id->AdvancedSearch->Load();
		$this->data_scadenza_mandato->AdvancedSearch->Load();
		$this->cod_regione->AdvancedSearch->Load();
		$this->cod_provincia->AdvancedSearch->Load();
		$this->cod_comune->AdvancedSearch->Load();
		$this->indirizzo->AdvancedSearch->Load();
		$this->conformita_urbanistica->AdvancedSearch->Load();
		$this->conformita_catastale->AdvancedSearch->Load();
		$this->abitabilita->AdvancedSearch->Load();
		$this->valore_rif_imposte->AdvancedSearch->Load();
		$this->mq_appartamento->AdvancedSearch->Load();
		$this->mq_indipendente->AdvancedSearch->Load();
		$this->mq_semi_indipendente->AdvancedSearch->Load();
		$this->mq_negozio->AdvancedSearch->Load();
		$this->mq_capannone->AdvancedSearch->Load();
		$this->mq_magazzino->AdvancedSearch->Load();
		$this->mq_ufficio->AdvancedSearch->Load();
		$this->mq_piano_terra->AdvancedSearch->Load();
		$this->mq_piano_primo->AdvancedSearch->Load();
		$this->mq_piano_secondo->AdvancedSearch->Load();
		$this->mq_garage->AdvancedSearch->Load();
		$this->mq_cantina->AdvancedSearch->Load();
		$this->mq_soffitta_mansarda->AdvancedSearch->Load();
		$this->mq_terreno_giardino->AdvancedSearch->Load();
		$this->mq_terrazzi_balconi->AdvancedSearch->Load();
		$this->mq_taverna->AdvancedSearch->Load();
		$this->mq_soppalco->AdvancedSearch->Load();
		$this->mq_campo_libero_testo->AdvancedSearch->Load();
		$this->mq_campo_libero->AdvancedSearch->Load();
		$this->atto_provenienza->AdvancedSearch->Load();
		$this->nominativo->AdvancedSearch->Load();
		$this->eventuali_difformita_rilevate->AdvancedSearch->Load();
		$this->soluzioni_proposte->AdvancedSearch->Load();
		$this->note->AdvancedSearch->Load();
		$this->tempo_stimato_rogito->AdvancedSearch->Load();
		$this->created_at->AdvancedSearch->Load();
		$this->relazione_completa->AdvancedSearch->Load();
		$this->data_completamento_relazione->AdvancedSearch->Load();
		$this->user_id->AdvancedSearch->Load();
		$this->divisioni_id->AdvancedSearch->Load();
		$this->updated_at->AdvancedSearch->Load();
		$this->deleted_at->AdvancedSearch->Load();
	}

	// Set up sort parameters
	function SetUpSortOrder() {

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$this->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$this->CurrentOrderType = @$_GET["ordertype"];
			$this->UpdateSort($this->id); // id
			$this->UpdateSort($this->proprietari_id); // proprietari_id
			$this->UpdateSort($this->nominativo); // nominativo
			$this->UpdateSort($this->stati_pratiche_id); // stati_pratiche_id
			$this->UpdateSort($this->agenzia_id); // agenzia_id
			$this->UpdateSort($this->created_at); // created_at
			$this->UpdateSort($this->relazione_completa); // relazione_completa
			$this->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		$sOrderBy = $this->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($this->getSqlOrderBy() <> "") {
				$sOrderBy = $this->getSqlOrderBy();
				$this->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// - cmd=reset (Reset search parameters)
	// - cmd=resetall (Reset search and master/detail parameters)
	// - cmd=resetsort (Reset sort parameters)
	function ResetCmd() {

		// Check if reset command
		if (substr($this->Command,0,5) == "reset") {

			// Reset search criteria
			if ($this->Command == "reset" || $this->Command == "resetall")
				$this->ResetSearchParms();

			// Reset master/detail keys
			if ($this->Command == "resetall") {
				$this->setCurrentMasterTable(""); // Clear master table
				$this->DbMasterFilter = "";
				$this->DbDetailFilter = "";
				$this->divisioni_id->setSessionValue("");
			}

			// Reset sorting order
			if ($this->Command == "resetsort") {
				$sOrderBy = "";
				$this->setSessionOrderBy($sOrderBy);
				$this->id->setSort("");
				$this->proprietari_id->setSort("");
				$this->nominativo->setSort("");
				$this->stati_pratiche_id->setSort("");
				$this->agenzia_id->setSort("");
				$this->created_at->setSort("");
				$this->relazione_completa->setSort("");
			}

			// Reset start position
			$this->StartRec = 1;
			$this->setStartRecordNumber($this->StartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $Language;

		// Add group option item
		$item = &$this->ListOptions->Add($this->ListOptions->GroupOptionName);
		$item->Body = "";
		$item->OnLeft = FALSE;
		$item->Visible = FALSE;

		// "view"
		$item = &$this->ListOptions->Add("view");
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = $Security->CanView();
		$item->OnLeft = FALSE;

		// "edit"
		$item = &$this->ListOptions->Add("edit");
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = $Security->CanEdit();
		$item->OnLeft = FALSE;

		// "delete"
		$item = &$this->ListOptions->Add("delete");
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = $Security->CanDelete();
		$item->OnLeft = FALSE;



		// "detail_documenti"
		$item = &$this->ListOptions->Add("detail_documentiagenzie");
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;
		//if (!isset($GLOBALS["documenti_grid"])) $GLOBALS["documenti_grid"] = new cdocumenti_grid;

		// "detail_rilievi_pratiche"
		$item = &$this->ListOptions->Add("detail_rilievi_pratiche");
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = FALSE;
		$item->OnLeft = FALSE;
		$item->ShowInButtonGroup = FALSE;
		if (!isset($GLOBALS["rilievi_pratiche_grid"])) $GLOBALS["rilievi_pratiche_grid"] = new crilievi_pratiche_grid;

		// "detail_documenti"
		$item = &$this->ListOptions->Add("detail_documenti");
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = FALSE;
		$item->OnLeft = FALSE;
		$item->ShowInButtonGroup = TRUE;
		if (!isset($GLOBALS["documenti_grid"])) $GLOBALS["documenti_grid"] = new cdocumenti_grid;




		// "detail_rilievi_accessori_pratiche"
		$item = &$this->ListOptions->Add("detail_rilievi_accessori_pratiche");
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = FALSE;
		$item->OnLeft = FALSE;
		$item->ShowInButtonGroup = FALSE;
		if (!isset($GLOBALS["rilievi_accessori_pratiche_grid"])) $GLOBALS["rilievi_accessori_pratiche_grid"] = new crilievi_accessori_pratiche_grid;

		// "detail_rilievi_sintesi_pratiche"
		$item = &$this->ListOptions->Add("detail_rilievi_sintesi_pratiche");
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = FALSE;
		$item->OnLeft = FALSE;
		$item->ShowInButtonGroup = FALSE;
		if (!isset($GLOBALS["rilievi_sintesi_pratiche_grid"])) $GLOBALS["rilievi_sintesi_pratiche_grid"] = new crilievi_sintesi_pratiche_grid;

		// Multiple details
		if ($this->ShowMultipleDetails) {
			$item = &$this->ListOptions->Add("details");
			$item->CssStyle = "white-space: nowrap;";
			$item->Visible = $this->ShowMultipleDetails;
			$item->OnLeft = FALSE;
			$item->ShowInButtonGroup = FALSE;
		}

		// Set up detail pages
		$pages = new cSubPages();
		$pages->Add("rilievi_pratiche");
		$pages->Add("documenti");
		$pages->Add("rilievi_accessori_pratiche");
		$pages->Add("rilievi_sintesi_pratiche");
		$this->DetailPages = $pages;

		// List actions
		$item = &$this->ListOptions->Add("listactions");
		$item->CssStyle = "white-space: nowrap;";
		$item->OnLeft = FALSE;
		$item->Visible = FALSE;
		$item->ShowInButtonGroup = FALSE;
		$item->ShowInDropDown = FALSE;

		// "checkbox"
		$item = &$this->ListOptions->Add("checkbox");
		$item->Visible = FALSE;
		$item->OnLeft = FALSE;
		$item->Header = "<input type=\"checkbox\" name=\"key\" id=\"key\" onclick=\"ew_SelectAllKey(this);\">";
		$item->ShowInDropDown = FALSE;
		$item->ShowInButtonGroup = FALSE;

		// Drop down button for ListOptions
		$this->ListOptions->UseImageAndText = TRUE;
		$this->ListOptions->UseDropDownButton = FALSE;
		$this->ListOptions->DropDownButtonPhrase = $Language->Phrase("ButtonListOptions");
		$this->ListOptions->UseButtonGroup = FALSE;
		if ($this->ListOptions->UseButtonGroup && ew_IsMobile())
			$this->ListOptions->UseDropDownButton = TRUE;
		$this->ListOptions->ButtonClass = "btn-sm"; // Class for button group

		// Call ListOptions_Load event
		$this->ListOptions_Load();
		$this->SetupListOptionsExt();
		$item = &$this->ListOptions->GetItem($this->ListOptions->GroupOptionName);
		$item->Visible = $this->ListOptions->GroupOptionVisible();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $objForm;
		$this->ListOptions->LoadDefault();

		// "view"
		$oListOpt = &$this->ListOptions->Items["view"];
		$viewcaption = ew_HtmlTitle($Language->Phrase("ViewLink"));
		if ($Security->CanView()) {
			$oListOpt->Body = "<a class=\"ewRowLink ewView\" title=\"" . $viewcaption . "\" data-caption=\"" . $viewcaption . "\" href=\"" . ew_HtmlEncode($this->GetViewUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_pratiche,documenti,rilievi_accessori_pratiche,rilievi_sintesi_pratiche" )) . "\">" . $Language->Phrase("ViewLink") . "</a>";
		} else {
			$oListOpt->Body = "";
		}

		// "edit"
		$oListOpt = &$this->ListOptions->Items["edit"];
		$editcaption = ew_HtmlTitle($Language->Phrase("EditLink"));
		if ($Security->CanEdit()) {
			$oListOpt->Body = "<a class=\"ewRowLink ewEdit\" title=\"" . ew_HtmlTitle($Language->Phrase("EditLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("EditLink")) . "\" href=\"" . ew_HtmlEncode($this->GetEditUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_pratiche,documenti,rilievi_accessori_pratiche,rilievi_sintesi_pratiche" )) . "\">" . $Language->Phrase("EditLink") . "</a>";
		} else {
			$oListOpt->Body = "";
		}

		// "delete"
		$oListOpt = &$this->ListOptions->Items["delete"];
		if ($Security->CanDelete())
			$oListOpt->Body = "<a class=\"ewRowLink ewDelete\"" . "" . " title=\"" . ew_HtmlTitle($Language->Phrase("DeleteLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("DeleteLink")) . "\" href=\"" . ew_HtmlEncode($this->DeleteUrl) . "\">" . $Language->Phrase("DeleteLink") . "</a>";
		else
			$oListOpt->Body = "";

		// Set up list action buttons
		$oListOpt = &$this->ListOptions->GetItem("listactions");
		if ($oListOpt && $this->Export == "" && $this->CurrentAction == "") {
			$body = "";
			$links = array();
			foreach ($this->ListActions->Items as $listaction) {
				if ($listaction->Select == EW_ACTION_SINGLE && $listaction->Allow) {
					$action = $listaction->Action;
					$caption = $listaction->Caption;
					$icon = ($listaction->Icon <> "") ? "<span class=\"" . ew_HtmlEncode(str_replace(" ewIcon", "", $listaction->Icon)) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\"></span> " : "";
					$links[] = "<li><a class=\"ewAction ewListAction\" data-action=\"" . ew_HtmlEncode($action) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\" href=\"\" onclick=\"ew_SubmitAction(event,jQuery.extend({key:" . $this->KeyToJson() . "}," . $listaction->ToJson(TRUE) . "));return false;\">" . $icon . $listaction->Caption . "</a></li>";
					if (count($links) == 1) // Single button
						$body = "<a class=\"ewAction ewListAction\" data-action=\"" . ew_HtmlEncode($action) . "\" title=\"" . ew_HtmlTitle($caption) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\" href=\"\" onclick=\"ew_SubmitAction(event,jQuery.extend({key:" . $this->KeyToJson() . "}," . $listaction->ToJson(TRUE) . "));return false;\">" . $Language->Phrase("ListActionButton") . "</a>";
				}
			}
			if (count($links) > 1) { // More than one buttons, use dropdown
				$body = "<button class=\"dropdown-toggle btn btn-default btn-sm ewActions\" title=\"" . ew_HtmlTitle($Language->Phrase("ListActionButton")) . "\" data-toggle=\"dropdown\">" . $Language->Phrase("ListActionButton") . "<b class=\"caret\"></b></button>";
				$content = "";
				foreach ($links as $link)
					$content .= "<li>" . $link . "</li>";
				$body .= "<ul class=\"dropdown-menu" . ($oListOpt->OnLeft ? "" : " dropdown-menu-right") . "\">". $content . "</ul>";
				$body = "<div class=\"btn-group\">" . $body . "</div>";
			}
			if (count($links) > 0) {
				$oListOpt->Body = $body;
				$oListOpt->Visible = TRUE;
			}
		}
		$DetailViewTblVar = "";
		$DetailCopyTblVar = "";
		$DetailEditTblVar = "";

		// "detail_rilievi_pratiche"
		$oListOpt = &$this->ListOptions->Items["detail_rilievi_pratiche"];
		if ($Security->AllowList(CurrentProjectID() . 'rilievi_pratiche')) {
			$body = $Language->Phrase("DetailLink") . $Language->TablePhrase("rilievi_pratiche", "TblCaption");
			$body .= str_replace("%c", $this->rilievi_pratiche_Count, $Language->Phrase("DetailCount"));
			$body = "<a class=\"btn btn-default btn-sm ewRowLink ewDetail\" data-action=\"list\" href=\"" . ew_HtmlEncode("rilievi_pratichelist.php?" . EW_TABLE_SHOW_MASTER . "=pratiche&fk_id=" . urlencode(strval($this->id->CurrentValue)) . "") . "\">" . $body . "</a>";
			$links = "";
			if ($GLOBALS["rilievi_pratiche_grid"]->DetailView && $Security->CanView() && $Security->AllowView(CurrentProjectID() . 'rilievi_pratiche')) {
				$links .= "<li><a class=\"ewRowLink ewDetailView\" data-action=\"view\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailViewLink")) . "\" href=\"" . ew_HtmlEncode($this->GetViewUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_pratiche")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailViewLink")) . "</a></li>";
				if ($DetailViewTblVar <> "") $DetailViewTblVar .= ",";
				$DetailViewTblVar .= "rilievi_pratiche";
			}
			if ($GLOBALS["rilievi_pratiche_grid"]->DetailEdit && $Security->CanEdit() && $Security->AllowEdit(CurrentProjectID() . 'rilievi_pratiche')) {
				$links .= "<li><a class=\"ewRowLink ewDetailEdit\" data-action=\"edit\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailEditLink")) . "\" href=\"" . ew_HtmlEncode($this->GetEditUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_pratiche")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailEditLink")) . "</a></li>";
				if ($DetailEditTblVar <> "") $DetailEditTblVar .= ",";
				$DetailEditTblVar .= "rilievi_pratiche";
			}
			if ($links <> "") {
				$body .= "<button class=\"dropdown-toggle btn btn-default btn-sm ewDetail\" data-toggle=\"dropdown\"><b class=\"caret\"></b></button>";
				$body .= "<ul class=\"dropdown-menu\">". $links . "</ul>";
			}
			$body = "<div class=\"btn-group\">" . $body . "</div>";
			$oListOpt->Body = $body;
			if ($this->ShowMultipleDetails) $oListOpt->Visible = FALSE;
		}

		// "detail_documenti"
		$oListOpt = &$this->ListOptions->Items["detail_documenti"];
		if ($Security->AllowList(CurrentProjectID() . 'documenti')) {
			$body = $Language->Phrase("DetailLink") . $Language->TablePhrase("documenti", "TblCaption");
			$body .= str_replace("%c", $this->documenti_Count, $Language->Phrase("DetailCount"));
			$body = "<a class=\"btn btn-default btn-sm ewRowLink ewDetail\" data-action=\"list\" href=\"" . ew_HtmlEncode("documentilist.php?" . EW_TABLE_SHOW_MASTER . "=pratiche&fk_id=" . urlencode(strval($this->id->CurrentValue)) . "") . "\">" . $body . "</a>";
			$links = "";
			if ($GLOBALS["documenti_grid"]->DetailView && $Security->CanView() && $Security->AllowView(CurrentProjectID() . 'documenti')) {
				$links .= "<li><a class=\"ewRowLink ewDetailView\" data-action=\"view\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailViewLink")) . "\" href=\"" . ew_HtmlEncode($this->GetViewUrl(EW_TABLE_SHOW_DETAIL . "=documenti")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailViewLink")) . "</a></li>";
				if ($DetailViewTblVar <> "") $DetailViewTblVar .= ",";
				$DetailViewTblVar .= "documenti";
			}
			if ($GLOBALS["documenti_grid"]->DetailEdit && $Security->CanEdit() && $Security->AllowEdit(CurrentProjectID() . 'documenti')) {
				$links .= "<li><a class=\"ewRowLink ewDetailEdit\" data-action=\"edit\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailEditLink")) . "\" href=\"" . ew_HtmlEncode($this->GetEditUrl(EW_TABLE_SHOW_DETAIL . "=documenti")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailEditLink")) . "</a></li>";
				if ($DetailEditTblVar <> "") $DetailEditTblVar .= ",";
				$DetailEditTblVar .= "documenti";
			}
			if ($links <> "") {
				$body .= "<button class=\"dropdown-toggle btn btn-default btn-sm ewDetail\" data-toggle=\"dropdown\"><b class=\"caret\"></b></button>";
				$body .= "<ul class=\"dropdown-menu\">". $links . "</ul>";
			}
			$body = "<div class=\"btn-group\">" . $body . "</div>";
			$oListOpt->Body = $body;
			if ($this->ShowMultipleDetails) $oListOpt->Visible = FALSE;
		}



		// "detail_documentiagenzie"
		$oListOpt = &$this->ListOptions->Items["detail_documentiagenzie"];
		if ($Security->AllowList(CurrentProjectID() . 'documentiagenzie')) {
			$body = $Language->Phrase("DetailLink") . $Language->TablePhrase("documentiagenzie", "TblCaption");
			//$body .= str_replace("%c", $this->documentiagenzie_Count, $Language->Phrase("DetailCount"));
			$body = "<a class=\"btn btn-default btn-sm ewRowLink ewDetail\" data-action=\"list\" href=\"" . ew_HtmlEncode("documentiagenzielist.php?" . EW_TABLE_SHOW_MASTER . "=pratiche&fk_id=" . urlencode(strval($this->id->CurrentValue)) . "") . "\">" . $body . "</a>";
			$links = "";
			if ($GLOBALS["documentiagenzie_grid"]->DetailView && $Security->CanView() && $Security->AllowView(CurrentProjectID() . 'documentiagenzie')) {
				$links .= "<li><a class=\"ewRowLink ewDetailView\" data-action=\"view\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailViewLink")) . "\" href=\"" . ew_HtmlEncode($this->GetViewUrl(EW_TABLE_SHOW_DETAIL . "=documentiagenzie")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailViewLink")) . "</a></li>";
				if ($DetailViewTblVar <> "") $DetailViewTblVar .= ",";
				$DetailViewTblVar .= "documentiagenzie";
			}
			if ($GLOBALS["documentiagenzie_grid"]->DetailEdit && $Security->CanEdit() && $Security->AllowEdit(CurrentProjectID() . 'documentiagenzie')) {
				$links .= "<li><a class=\"ewRowLink ewDetailEdit\" data-action=\"edit\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailEditLink")) . "\" href=\"" . ew_HtmlEncode($this->GetEditUrl(EW_TABLE_SHOW_DETAIL . "=documentiagenzie")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailEditLink")) . "</a></li>";
				if ($DetailEditTblVar <> "") $DetailEditTblVar .= ",";
				$DetailEditTblVar .= "documentiagenzie";
			}
			if ($links <> "") {
				$body .= "<button class=\"dropdown-toggle btn btn-default btn-sm ewDetail\" data-toggle=\"dropdown\"><b class=\"caret\"></b></button>";
				$body .= "<ul class=\"dropdown-menu\">". $links . "</ul>";
			}
			$body = "<div class=\"btn-group\">" . $body . "</div>";
			$oListOpt->Body = $body;
			if ($this->ShowMultipleDetails) $oListOpt->Visible = FALSE;
		}



		// "detail_rilievi_accessori_pratiche"
		$oListOpt = &$this->ListOptions->Items["detail_rilievi_accessori_pratiche"];
		if ($Security->AllowList(CurrentProjectID() . 'rilievi_accessori_pratiche')) {
			$body = $Language->Phrase("DetailLink") . $Language->TablePhrase("rilievi_accessori_pratiche", "TblCaption");
			$body .= str_replace("%c", $this->rilievi_accessori_pratiche_Count, $Language->Phrase("DetailCount"));
			$body = "<a class=\"btn btn-default btn-sm ewRowLink ewDetail\" data-action=\"list\" href=\"" . ew_HtmlEncode("rilievi_accessori_pratichelist.php?" . EW_TABLE_SHOW_MASTER . "=pratiche&fk_id=" . urlencode(strval($this->id->CurrentValue)) . "") . "\">" . $body . "</a>";
			$links = "";
			if ($GLOBALS["rilievi_accessori_pratiche_grid"]->DetailView && $Security->CanView() && $Security->AllowView(CurrentProjectID() . 'rilievi_accessori_pratiche')) {
				$links .= "<li><a class=\"ewRowLink ewDetailView\" data-action=\"view\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailViewLink")) . "\" href=\"" . ew_HtmlEncode($this->GetViewUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_accessori_pratiche")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailViewLink")) . "</a></li>";
				if ($DetailViewTblVar <> "") $DetailViewTblVar .= ",";
				$DetailViewTblVar .= "rilievi_accessori_pratiche";
			}
			if ($GLOBALS["rilievi_accessori_pratiche_grid"]->DetailEdit && $Security->CanEdit() && $Security->AllowEdit(CurrentProjectID() . 'rilievi_accessori_pratiche')) {
				$links .= "<li><a class=\"ewRowLink ewDetailEdit\" data-action=\"edit\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailEditLink")) . "\" href=\"" . ew_HtmlEncode($this->GetEditUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_accessori_pratiche")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailEditLink")) . "</a></li>";
				if ($DetailEditTblVar <> "") $DetailEditTblVar .= ",";
				$DetailEditTblVar .= "rilievi_accessori_pratiche";
			}
			if ($links <> "") {
				$body .= "<button class=\"dropdown-toggle btn btn-default btn-sm ewDetail\" data-toggle=\"dropdown\"><b class=\"caret\"></b></button>";
				$body .= "<ul class=\"dropdown-menu\">". $links . "</ul>";
			}
			$body = "<div class=\"btn-group\">" . $body . "</div>";
			$oListOpt->Body = $body;
			if ($this->ShowMultipleDetails) $oListOpt->Visible = FALSE;
		}

		// "detail_rilievi_sintesi_pratiche"
		$oListOpt = &$this->ListOptions->Items["detail_rilievi_sintesi_pratiche"];
		if ($Security->AllowList(CurrentProjectID() . 'rilievi_sintesi_pratiche')) {
			$body = $Language->Phrase("DetailLink") . $Language->TablePhrase("rilievi_sintesi_pratiche", "TblCaption");
			$body .= str_replace("%c", $this->rilievi_sintesi_pratiche_Count, $Language->Phrase("DetailCount"));
			$body = "<a class=\"btn btn-default btn-sm ewRowLink ewDetail\" data-action=\"list\" href=\"" . ew_HtmlEncode("rilievi_sintesi_pratichelist.php?" . EW_TABLE_SHOW_MASTER . "=pratiche&fk_id=" . urlencode(strval($this->id->CurrentValue)) . "") . "\">" . $body . "</a>";
			$links = "";
			if ($GLOBALS["rilievi_sintesi_pratiche_grid"]->DetailView && $Security->CanView() && $Security->AllowView(CurrentProjectID() . 'rilievi_sintesi_pratiche')) {
				$links .= "<li><a class=\"ewRowLink ewDetailView\" data-action=\"view\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailViewLink")) . "\" href=\"" . ew_HtmlEncode($this->GetViewUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_sintesi_pratiche")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailViewLink")) . "</a></li>";
				if ($DetailViewTblVar <> "") $DetailViewTblVar .= ",";
				$DetailViewTblVar .= "rilievi_sintesi_pratiche";
			}
			if ($GLOBALS["rilievi_sintesi_pratiche_grid"]->DetailEdit && $Security->CanEdit() && $Security->AllowEdit(CurrentProjectID() . 'rilievi_sintesi_pratiche')) {
				$links .= "<li><a class=\"ewRowLink ewDetailEdit\" data-action=\"edit\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("MasterDetailEditLink")) . "\" href=\"" . ew_HtmlEncode($this->GetEditUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_sintesi_pratiche")) . "\">" . ew_HtmlImageAndText($Language->Phrase("MasterDetailEditLink")) . "</a></li>";
				if ($DetailEditTblVar <> "") $DetailEditTblVar .= ",";
				$DetailEditTblVar .= "rilievi_sintesi_pratiche";
			}
			if ($links <> "") {
				$body .= "<button class=\"dropdown-toggle btn btn-default btn-sm ewDetail\" data-toggle=\"dropdown\"><b class=\"caret\"></b></button>";
				$body .= "<ul class=\"dropdown-menu\">". $links . "</ul>";
			}
			$body = "<div class=\"btn-group\">" . $body . "</div>";
			$oListOpt->Body = $body;
			if ($this->ShowMultipleDetails) $oListOpt->Visible = FALSE;
		}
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
			$oListOpt = &$this->ListOptions->Items["details"];
			$oListOpt->Body = $body;
		}

		// "checkbox"
		$oListOpt = &$this->ListOptions->Items["checkbox"];
		$oListOpt->Body = "<input type=\"checkbox\" name=\"key_m[]\" value=\"" . ew_HtmlEncode($this->id->CurrentValue) . "\" onclick='ew_ClickMultiCheckbox(event);'>";
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	// Set up other options
	function SetupOtherOptions() {
		global $Language, $Security;
		$options = &$this->OtherOptions;
		$option = $options["addedit"];

		// Add
		$item = &$option->Add("add");
		$addcaption = ew_HtmlTitle($Language->Phrase("AddLink"));
		$item->Body = "<a class=\"ewAddEdit ewAdd\" title=\"" . $addcaption . "\" data-caption=\"" . $addcaption . "\" href=\"" . $this->GetAddUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_pratiche,documenti,rilievi_accessori_pratiche,rilievi_sintesi_pratiche" ) . "\">" . $Language->Phrase("AddLink") . "</a>";
		$item->Visible = ($this->AddUrl <> "" && $Security->CanAdd());
		$option = $options["detail"];
		$DetailTableLink = "";
		$item = &$option->Add("detailadd_rilievi_pratiche");
		$url = $this->GetAddUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_pratiche");
		$caption = $Language->Phrase("Add") . "&nbsp;" . $this->TableCaption() . "/" . $GLOBALS["rilievi_pratiche"]->TableCaption();
		$item->Body = "<a class=\"ewDetailAddGroup ewDetailAdd\" title=\"" . ew_HtmlTitle($caption) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\" href=\"" . ew_HtmlEncode($url) . "\">" . $caption . "</a>";
		$item->Visible = ($GLOBALS["rilievi_pratiche"]->DetailAdd && $Security->AllowAdd(CurrentProjectID() . 'rilievi_pratiche') && $Security->CanAdd());
		if ($item->Visible) {
			if ($DetailTableLink <> "") $DetailTableLink .= ",";
			$DetailTableLink .= "rilievi_pratiche";
		}
		$item = &$option->Add("detailadd_documenti");
		$url = $this->GetAddUrl(EW_TABLE_SHOW_DETAIL . "=documenti");
		$caption = $Language->Phrase("Add") . "&nbsp;" . $this->TableCaption() . "/" . $GLOBALS["documenti"]->TableCaption();
		$item->Body = "<a class=\"ewDetailAddGroup ewDetailAdd\" title=\"" . ew_HtmlTitle($caption) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\" href=\"" . ew_HtmlEncode($url) . "\">" . $caption . "</a>";
		$item->Visible = ($GLOBALS["documenti"]->DetailAdd && $Security->AllowAdd(CurrentProjectID() . 'documenti') && $Security->CanAdd());
		if ($item->Visible) {
			if ($DetailTableLink <> "") $DetailTableLink .= ",";
			$DetailTableLink .= "documenti";
		}
		$item = &$option->Add("detailadd_rilievi_accessori_pratiche");
		$url = $this->GetAddUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_accessori_pratiche");
		$caption = $Language->Phrase("Add") . "&nbsp;" . $this->TableCaption() . "/" . $GLOBALS["rilievi_accessori_pratiche"]->TableCaption();
		$item->Body = "<a class=\"ewDetailAddGroup ewDetailAdd\" title=\"" . ew_HtmlTitle($caption) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\" href=\"" . ew_HtmlEncode($url) . "\">" . $caption . "</a>";
		$item->Visible = ($GLOBALS["rilievi_accessori_pratiche"]->DetailAdd && $Security->AllowAdd(CurrentProjectID() . 'rilievi_accessori_pratiche') && $Security->CanAdd());
		if ($item->Visible) {
			if ($DetailTableLink <> "") $DetailTableLink .= ",";
			$DetailTableLink .= "rilievi_accessori_pratiche";
		}
		$item = &$option->Add("detailadd_rilievi_sintesi_pratiche");
		$url = $this->GetAddUrl(EW_TABLE_SHOW_DETAIL . "=rilievi_sintesi_pratiche");
		$caption = $Language->Phrase("Add") . "&nbsp;" . $this->TableCaption() . "/" . $GLOBALS["rilievi_sintesi_pratiche"]->TableCaption();
		$item->Body = "<a class=\"ewDetailAddGroup ewDetailAdd\" title=\"" . ew_HtmlTitle($caption) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\" href=\"" . ew_HtmlEncode($url) . "\">" . $caption . "</a>";
		$item->Visible = ($GLOBALS["rilievi_sintesi_pratiche"]->DetailAdd && $Security->AllowAdd(CurrentProjectID() . 'rilievi_sintesi_pratiche') && $Security->CanAdd());
		if ($item->Visible) {
			if ($DetailTableLink <> "") $DetailTableLink .= ",";
			$DetailTableLink .= "rilievi_sintesi_pratiche";
		}


		// Add multiple details
		if ($this->ShowMultipleDetails) {
			/*$item = &$option->Add("detailsadd");
			$url = $this->GetAddUrl(EW_TABLE_SHOW_DETAIL . "=" . $DetailTableLink);
			$item->Body = "<a class=\"ewDetailAddGroup ewDetailAdd\" title=\"" . ew_HtmlTitle($Language->Phrase("AddMasterDetailLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("AddMasterDetailLink")) . "\" href=\"" . ew_HtmlEncode($url) . "\">" . $Language->Phrase("AddMasterDetailLink") . "</a>";
			$item->Visible = ($DetailTableLink <> "" && $Security->CanAdd());
*/
			// Hide single master/detail items
			$ar = explode(",", $DetailTableLink);
			$cnt = count($ar);
			for ($i = 0; $i < $cnt; $i++) {
				if ($item = &$option->GetItem("detailadd_" . $ar[$i]))
					$item->Visible = FALSE;
			}
		}
		$option = $options["action"];

		// Set up options default
		foreach ($options as &$option) {
			$option->UseImageAndText = TRUE;
			$option->UseDropDownButton = FALSE;
			$option->UseButtonGroup = TRUE;
			$option->ButtonClass = "btn-sm"; // Class for button group
			$item = &$option->Add($option->GroupOptionName);
			$item->Body = "";
			$item->Visible = FALSE;
		}
		$options["addedit"]->DropDownButtonPhrase = $Language->Phrase("ButtonAddEdit");
		$options["detail"]->DropDownButtonPhrase = $Language->Phrase("ButtonDetails");
		$options["action"]->DropDownButtonPhrase = $Language->Phrase("ButtonActions");

		// Filter button
		$item = &$this->FilterOptions->Add("savecurrentfilter");
		$item->Body = "<a class=\"ewSaveFilter\" data-form=\"fpratichelistsrch\" href=\"#\">" . $Language->Phrase("SaveCurrentFilter") . "</a>";
		$item->Visible = TRUE;
		$item = &$this->FilterOptions->Add("deletefilter");
		$item->Body = "<a class=\"ewDeleteFilter\" data-form=\"fpratichelistsrch\" href=\"#\">" . $Language->Phrase("DeleteFilter") . "</a>";
		$item->Visible = TRUE;
		$this->FilterOptions->UseDropDownButton = TRUE;
		$this->FilterOptions->UseButtonGroup = !$this->FilterOptions->UseDropDownButton;
		$this->FilterOptions->DropDownButtonPhrase = $Language->Phrase("Filters");

		// Add group option item
		$item = &$this->FilterOptions->Add($this->FilterOptions->GroupOptionName);
		$item->Body = "";
		$item->Visible = FALSE;
	}

	// Render other options
	function RenderOtherOptions() {
		global $Language, $Security;
		$options = &$this->OtherOptions;
			$option = &$options["action"];

			// Set up list action buttons
			foreach ($this->ListActions->Items as $listaction) {
				if ($listaction->Select == EW_ACTION_MULTIPLE) {
					$item = &$option->Add("custom_" . $listaction->Action);
					$caption = $listaction->Caption;
					$icon = ($listaction->Icon <> "") ? "<span class=\"" . ew_HtmlEncode($listaction->Icon) . "\" data-caption=\"" . ew_HtmlEncode($caption) . "\"></span> " : $caption;
					$item->Body = "<a class=\"ewAction ewListAction\" title=\"" . ew_HtmlEncode($caption) . "\" data-caption=\"" . ew_HtmlEncode($caption) . "\" href=\"\" onclick=\"ew_SubmitAction(event,jQuery.extend({f:document.fpratichelist}," . $listaction->ToJson(TRUE) . "));return false;\">" . $icon . "</a>";
					$item->Visible = $listaction->Allow;
				}
			}

			// Hide grid edit and other options
			if ($this->TotalRecs <= 0) {
				$option = &$options["addedit"];
				$item = &$option->GetItem("gridedit");
				if ($item) $item->Visible = FALSE;
				$option = &$options["action"];
				$option->HideAllOptions();
			}
	}

	// Process list action
	function ProcessListAction() {
		global $Language, $Security;
		$userlist = "";
		$user = "";
		$sFilter = $this->GetKeyFilter();
		$UserAction = @$_POST["useraction"];
		if ($sFilter <> "" && $UserAction <> "") {

			// Check permission first
			$ActionCaption = $UserAction;
			if (array_key_exists($UserAction, $this->ListActions->Items)) {
				$ActionCaption = $this->ListActions->Items[$UserAction]->Caption;
				if (!$this->ListActions->Items[$UserAction]->Allow) {
					$errmsg = str_replace('%s', $ActionCaption, $Language->Phrase("CustomActionNotAllowed"));
					if (@$_POST["ajax"] == $UserAction) // Ajax
						echo "<p class=\"text-danger\">" . $errmsg . "</p>";
					else
						$this->setFailureMessage($errmsg);
					return FALSE;
				}
			}
			$this->CurrentFilter = $sFilter;
			$sSql = $this->SQL();
			$conn = &$this->Connection();
			$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
			$rs = $conn->Execute($sSql);
			$conn->raiseErrorFn = '';
			$this->CurrentAction = $UserAction;

			// Call row action event
			if ($rs && !$rs->EOF) {
				$conn->BeginTrans();
				$this->SelectedCount = $rs->RecordCount();
				$this->SelectedIndex = 0;
				while (!$rs->EOF) {
					$this->SelectedIndex++;
					$row = $rs->fields;
					$Processed = $this->Row_CustomAction($UserAction, $row);
					if (!$Processed) break;
					$rs->MoveNext();
				}
				if ($Processed) {
					$conn->CommitTrans(); // Commit the changes
					if ($this->getSuccessMessage() == "")
						$this->setSuccessMessage(str_replace('%s', $ActionCaption, $Language->Phrase("CustomActionCompleted"))); // Set up success message
				} else {
					$conn->RollbackTrans(); // Rollback changes

					// Set up error message
					if ($this->getSuccessMessage() <> "" || $this->getFailureMessage() <> "") {

						// Use the message, do nothing
					} elseif ($this->CancelMessage <> "") {
						$this->setFailureMessage($this->CancelMessage);
						$this->CancelMessage = "";
					} else {
						$this->setFailureMessage(str_replace('%s', $ActionCaption, $Language->Phrase("CustomActionFailed")));
					}
				}
			}
			if ($rs)
				$rs->Close();
			$this->CurrentAction = ""; // Clear action
			if (@$_POST["ajax"] == $UserAction) { // Ajax
				if ($this->getSuccessMessage() <> "") {
					echo "<p class=\"text-success\">" . $this->getSuccessMessage() . "</p>";
					$this->ClearSuccessMessage(); // Clear message
				}
				if ($this->getFailureMessage() <> "") {
					echo "<p class=\"text-danger\">" . $this->getFailureMessage() . "</p>";
					$this->ClearFailureMessage(); // Clear message
				}
				return TRUE;
			}
		}
		return FALSE; // Not ajax request
	}

	// Set up search options
	function SetupSearchOptions() {
		global $Language;
		$this->SearchOptions = new cListOptions();
		$this->SearchOptions->Tag = "div";
		$this->SearchOptions->TagClassName = "ewSearchOption";

		// Search button
		$item = &$this->SearchOptions->Add("searchtoggle");
		$SearchToggleClass = ($this->SearchWhere <> "") ? " active" : " active";
		$item->Body = "<button type=\"button\" class=\"btn btn-default ewSearchToggle" . $SearchToggleClass . "\" title=\"" . $Language->Phrase("SearchPanel") . "\" data-caption=\"" . $Language->Phrase("SearchPanel") . "\" data-toggle=\"button\" data-form=\"fpratichelistsrch\">" . $Language->Phrase("SearchBtn") . "</button>";
		$item->Visible = TRUE;

		// Show all button
		$item = &$this->SearchOptions->Add("showall");
		$item->Body = "<a class=\"btn btn-default ewShowAll\" title=\"" . $Language->Phrase("ShowAll") . "\" data-caption=\"" . $Language->Phrase("ShowAll") . "\" href=\"" . $this->PageUrl() . "cmd=reset\">" . $Language->Phrase("ShowAllBtn") . "</a>";
		$item->Visible = ($this->SearchWhere <> $this->DefaultSearchWhere && $this->SearchWhere <> "0=101");

		// Button group for search
		$this->SearchOptions->UseDropDownButton = FALSE;
		$this->SearchOptions->UseImageAndText = TRUE;
		$this->SearchOptions->UseButtonGroup = TRUE;
		$this->SearchOptions->DropDownButtonPhrase = $Language->Phrase("ButtonSearch");

		// Add group option item
		$item = &$this->SearchOptions->Add($this->SearchOptions->GroupOptionName);
		$item->Body = "";
		$item->Visible = FALSE;

		// Hide search options
		if ($this->Export <> "" || $this->CurrentAction <> "")
			$this->SearchOptions->HideAllOptions();
		global $Security;
		if (!$Security->CanSearch()) {
			$this->SearchOptions->HideAllOptions();
			$this->FilterOptions->HideAllOptions();
		}
	}

	function SetupListOptionsExt() {
		global $Security, $Language;
	}

	function RenderListOptionsExt() {
		global $Security, $Language;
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

	// Load basic search values
	function LoadBasicSearchValues() {
		$this->BasicSearch->Keyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		if ($this->BasicSearch->Keyword <> "") $this->Command = "search";
		$this->BasicSearch->Type = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load search values for validation
	function LoadSearchValues() {
		global $objForm;

		// Load search values
		// id

		$this->id->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_id"]);
		if ($this->id->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->id->AdvancedSearch->SearchOperator = @$_GET["z_id"];

		// proprietari_id
		$this->proprietari_id->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_proprietari_id"]);
		if ($this->proprietari_id->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->proprietari_id->AdvancedSearch->SearchOperator = @$_GET["z_proprietari_id"];

		// stati_pratiche_id
		$this->stati_pratiche_id->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_stati_pratiche_id"]);
		if ($this->stati_pratiche_id->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->stati_pratiche_id->AdvancedSearch->SearchOperator = @$_GET["z_stati_pratiche_id"];

		// agenzia_id
		$this->agenzia_id->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_agenzia_id"]);
		if ($this->agenzia_id->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->agenzia_id->AdvancedSearch->SearchOperator = @$_GET["z_agenzia_id"];

		// data_scadenza_mandato
		$this->data_scadenza_mandato->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_data_scadenza_mandato"]);
		if ($this->data_scadenza_mandato->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->data_scadenza_mandato->AdvancedSearch->SearchOperator = @$_GET["z_data_scadenza_mandato"];

		// cod_regione
		$this->cod_regione->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_cod_regione"]);
		if ($this->cod_regione->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->cod_regione->AdvancedSearch->SearchOperator = @$_GET["z_cod_regione"];

		// cod_provincia
		$this->cod_provincia->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_cod_provincia"]);
		if ($this->cod_provincia->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->cod_provincia->AdvancedSearch->SearchOperator = @$_GET["z_cod_provincia"];

		// cod_comune
		$this->cod_comune->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_cod_comune"]);
		if ($this->cod_comune->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->cod_comune->AdvancedSearch->SearchOperator = @$_GET["z_cod_comune"];

		// indirizzo
		$this->indirizzo->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_indirizzo"]);
		if ($this->indirizzo->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->indirizzo->AdvancedSearch->SearchOperator = @$_GET["z_indirizzo"];

		// conformita_urbanistica
		$this->conformita_urbanistica->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_conformita_urbanistica"]);
		if ($this->conformita_urbanistica->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->conformita_urbanistica->AdvancedSearch->SearchOperator = @$_GET["z_conformita_urbanistica"];

		// conformita_catastale
		$this->conformita_catastale->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_conformita_catastale"]);
		if ($this->conformita_catastale->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->conformita_catastale->AdvancedSearch->SearchOperator = @$_GET["z_conformita_catastale"];

		// abitabilita
		$this->abitabilita->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_abitabilita"]);
		if ($this->abitabilita->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->abitabilita->AdvancedSearch->SearchOperator = @$_GET["z_abitabilita"];

		// valore_rif_imposte
		$this->valore_rif_imposte->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_valore_rif_imposte"]);
		if ($this->valore_rif_imposte->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->valore_rif_imposte->AdvancedSearch->SearchOperator = @$_GET["z_valore_rif_imposte"];

		// mq_appartamento
		$this->mq_appartamento->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_appartamento"]);
		if ($this->mq_appartamento->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_appartamento->AdvancedSearch->SearchOperator = @$_GET["z_mq_appartamento"];

		// mq_indipendente
		$this->mq_indipendente->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_indipendente"]);
		if ($this->mq_indipendente->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_indipendente->AdvancedSearch->SearchOperator = @$_GET["z_mq_indipendente"];

		// mq_semi_indipendente
		$this->mq_semi_indipendente->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_semi_indipendente"]);
		if ($this->mq_semi_indipendente->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_semi_indipendente->AdvancedSearch->SearchOperator = @$_GET["z_mq_semi_indipendente"];

		// mq_negozio
		$this->mq_negozio->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_negozio"]);
		if ($this->mq_negozio->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_negozio->AdvancedSearch->SearchOperator = @$_GET["z_mq_negozio"];

		// mq_capannone
		$this->mq_capannone->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_capannone"]);
		if ($this->mq_capannone->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_capannone->AdvancedSearch->SearchOperator = @$_GET["z_mq_capannone"];

		// mq_magazzino
		$this->mq_magazzino->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_magazzino"]);
		if ($this->mq_magazzino->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_magazzino->AdvancedSearch->SearchOperator = @$_GET["z_mq_magazzino"];

		// mq_ufficio
		$this->mq_ufficio->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_ufficio"]);
		if ($this->mq_ufficio->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_ufficio->AdvancedSearch->SearchOperator = @$_GET["z_mq_ufficio"];

		// mq_piano_terra
		$this->mq_piano_terra->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_piano_terra"]);
		if ($this->mq_piano_terra->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_piano_terra->AdvancedSearch->SearchOperator = @$_GET["z_mq_piano_terra"];

		// mq_piano_primo
		$this->mq_piano_primo->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_piano_primo"]);
		if ($this->mq_piano_primo->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_piano_primo->AdvancedSearch->SearchOperator = @$_GET["z_mq_piano_primo"];

		// mq_piano_secondo
		$this->mq_piano_secondo->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_piano_secondo"]);
		if ($this->mq_piano_secondo->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_piano_secondo->AdvancedSearch->SearchOperator = @$_GET["z_mq_piano_secondo"];

		// mq_garage
		$this->mq_garage->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_garage"]);
		if ($this->mq_garage->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_garage->AdvancedSearch->SearchOperator = @$_GET["z_mq_garage"];

		// mq_cantina
		$this->mq_cantina->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_cantina"]);
		if ($this->mq_cantina->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_cantina->AdvancedSearch->SearchOperator = @$_GET["z_mq_cantina"];

		// mq_soffitta_mansarda
		$this->mq_soffitta_mansarda->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_soffitta_mansarda"]);
		if ($this->mq_soffitta_mansarda->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_soffitta_mansarda->AdvancedSearch->SearchOperator = @$_GET["z_mq_soffitta_mansarda"];

		// mq_terreno_giardino
		$this->mq_terreno_giardino->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_terreno_giardino"]);
		if ($this->mq_terreno_giardino->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_terreno_giardino->AdvancedSearch->SearchOperator = @$_GET["z_mq_terreno_giardino"];

		// mq_terrazzi_balconi
		$this->mq_terrazzi_balconi->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_terrazzi_balconi"]);
		if ($this->mq_terrazzi_balconi->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_terrazzi_balconi->AdvancedSearch->SearchOperator = @$_GET["z_mq_terrazzi_balconi"];

		// mq_taverna
		$this->mq_taverna->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_taverna"]);
		if ($this->mq_taverna->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_taverna->AdvancedSearch->SearchOperator = @$_GET["z_mq_taverna"];

		// mq_soppalco
		$this->mq_soppalco->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_soppalco"]);
		if ($this->mq_soppalco->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_soppalco->AdvancedSearch->SearchOperator = @$_GET["z_mq_soppalco"];

		// mq_campo_libero_testo
		$this->mq_campo_libero_testo->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_campo_libero_testo"]);
		if ($this->mq_campo_libero_testo->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_campo_libero_testo->AdvancedSearch->SearchOperator = @$_GET["z_mq_campo_libero_testo"];

		// mq_campo_libero
		$this->mq_campo_libero->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_mq_campo_libero"]);
		if ($this->mq_campo_libero->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->mq_campo_libero->AdvancedSearch->SearchOperator = @$_GET["z_mq_campo_libero"];

		// atto_provenienza
		$this->atto_provenienza->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_atto_provenienza"]);
		if ($this->atto_provenienza->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->atto_provenienza->AdvancedSearch->SearchOperator = @$_GET["z_atto_provenienza"];

		// nominativo
		$this->nominativo->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_nominativo"]);
		if ($this->nominativo->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->nominativo->AdvancedSearch->SearchOperator = @$_GET["z_nominativo"];

		// eventuali_difformita_rilevate
		$this->eventuali_difformita_rilevate->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eventuali_difformita_rilevate"]);
		if ($this->eventuali_difformita_rilevate->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->eventuali_difformita_rilevate->AdvancedSearch->SearchOperator = @$_GET["z_eventuali_difformita_rilevate"];

		// soluzioni_proposte
		$this->soluzioni_proposte->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_soluzioni_proposte"]);
		if ($this->soluzioni_proposte->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->soluzioni_proposte->AdvancedSearch->SearchOperator = @$_GET["z_soluzioni_proposte"];

		// note
		$this->note->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_note"]);
		if ($this->note->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->note->AdvancedSearch->SearchOperator = @$_GET["z_note"];

		// tempo_stimato_rogito
		$this->tempo_stimato_rogito->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_tempo_stimato_rogito"]);
		if ($this->tempo_stimato_rogito->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->tempo_stimato_rogito->AdvancedSearch->SearchOperator = @$_GET["z_tempo_stimato_rogito"];

		// created_at
		$this->created_at->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_created_at"]);
		if ($this->created_at->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->created_at->AdvancedSearch->SearchOperator = @$_GET["z_created_at"];

		// relazione_completa
		$this->relazione_completa->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_relazione_completa"]);
		if ($this->relazione_completa->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->relazione_completa->AdvancedSearch->SearchOperator = @$_GET["z_relazione_completa"];

		// data_completamento_relazione
		$this->data_completamento_relazione->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_data_completamento_relazione"]);
		if ($this->data_completamento_relazione->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->data_completamento_relazione->AdvancedSearch->SearchOperator = @$_GET["z_data_completamento_relazione"];

		// user_id
		$this->user_id->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_user_id"]);
		if ($this->user_id->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->user_id->AdvancedSearch->SearchOperator = @$_GET["z_user_id"];

		// divisioni_id
		$this->divisioni_id->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_divisioni_id"]);
		if ($this->divisioni_id->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->divisioni_id->AdvancedSearch->SearchOperator = @$_GET["z_divisioni_id"];

		// updated_at
		$this->updated_at->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_updated_at"]);
		if ($this->updated_at->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->updated_at->AdvancedSearch->SearchOperator = @$_GET["z_updated_at"];

		// deleted_at
		$this->deleted_at->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_deleted_at"]);
		if ($this->deleted_at->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->deleted_at->AdvancedSearch->SearchOperator = @$_GET["z_deleted_at"];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {

		// Load List page SQL



		$sSql = $this->SelectSQL();
		$conn = &$this->Connection();

		//die($sSql);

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
		$this->ViewUrl = $this->GetViewUrl();
		$this->EditUrl = $this->GetEditUrl();
		$this->InlineEditUrl = $this->GetInlineEditUrl();
		$this->CopyUrl = $this->GetCopyUrl();
		$this->InlineCopyUrl = $this->GetInlineCopyUrl();
		$this->DeleteUrl = $this->GetDeleteUrl();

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
			$this->id->ViewValue = getCodiceAgenziaPratica($this->id->CurrentValue);
			if (CurrentUserLevel() <> 3)
				$this->id->ViewValue .= " [ST-".$this->id->CurrentValue."]";
		$this->id->ViewCustomAttributes = "nowrap";

			$viewUrl = "praticheview.php?showdetail=rilievi_pratiche,documenti,rilievi_accessori_pratiche,rilievi_sintesi_pratiche&id=".$this->id->CurrentValue;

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
		$sSqlWrk = "SELECT `id`, `titolo` AS `DispFld`,`class` , '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `stati_pratiche`";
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
				$this->stati_pratiche_id->ViewValue = '<a href="'.$viewUrl.'"  class="btn '.$rswrk->fields('class').'">'.$this->stati_pratiche_id->DisplayValue($arwrk).'</a>';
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

		// tempo_stimato_rogito
		$this->tempo_stimato_rogito->ViewValue = $this->tempo_stimato_rogito->CurrentValue;
		$this->tempo_stimato_rogito->ViewCustomAttributes = "";

		// created_at
		$this->created_at->ViewValue = $this->created_at->CurrentValue;
		$this->created_at->ViewValue = ew_FormatDateTime($this->created_at->ViewValue, 2);
		$this->created_at->ViewCustomAttributes = "";

		// relazione_completa
		if (strval($this->relazione_completa->CurrentValue) <> "") {
			$this->relazione_completa->ViewValue =
				($this->relazione_completa->CurrentValue=='1'?
					'<a href="'.$viewUrl.'" class="btn green-jungle">DEFINITIVA</a>':
					'<a href="'.$viewUrl.'" class="btn red">PRELIMINARE</a>'
				);


			$this->relazione_completa->OptionCaption($this->relazione_completa->CurrentValue);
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
		$sSqlWrk = "SELECT `id`, `denominazione` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `users`";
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

			// created_at
			$this->created_at->LinkCustomAttributes = "";
			$this->created_at->HrefValue = "";
			$this->created_at->TooltipValue = "";

			// relazione_completa
			$this->relazione_completa->LinkCustomAttributes = "";
			$this->relazione_completa->HrefValue = "";
			$this->relazione_completa->TooltipValue = "";
		} elseif ($this->RowType == EW_ROWTYPE_SEARCH) { // Search row

			// id
			$this->id->EditAttrs["class"] = "form-control";
			$this->id->EditCustomAttributes = "";
			$this->id->EditValue = ew_HtmlEncode($this->id->AdvancedSearch->SearchValue);
			$this->id->PlaceHolder = ew_RemoveHtml($this->id->FldCaption());

			// proprietari_id
			$this->proprietari_id->EditAttrs["class"] = "form-control";
			$this->proprietari_id->EditCustomAttributes = "";
			if (trim(strval($this->proprietari_id->AdvancedSearch->SearchValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->proprietari_id->AdvancedSearch->SearchValue, EW_DATATYPE_NUMBER, "");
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
			if (trim(strval($this->stati_pratiche_id->AdvancedSearch->SearchValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->stati_pratiche_id->AdvancedSearch->SearchValue, EW_DATATYPE_NUMBER, "");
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
			if (trim(strval($this->agenzia_id->AdvancedSearch->SearchValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->agenzia_id->AdvancedSearch->SearchValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `name` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `users`";
			$sWhereWrk = "";
			$this->agenzia_id->LookupFilters = array();
			$lookuptblfilter = "`group_id` = 3";
			ew_AddFilter($sWhereWrk, $lookuptblfilter);
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			if (!$GLOBALS["pratiche"]->UserIDAllow($GLOBALS["pratiche"]->CurrentAction)) $sWhereWrk = $GLOBALS["users"]->AddUserIDFilter($sWhereWrk);
			$this->Lookup_Selecting($this->agenzia_id, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			$this->agenzia_id->EditValue = $arwrk;

			// created_at
			$this->created_at->EditAttrs["class"] = "form-control";
			$this->created_at->EditCustomAttributes = "";
			$this->created_at->EditValue = ew_HtmlEncode(ew_FormatDateTime(ew_UnFormatDateTime($this->created_at->AdvancedSearch->SearchValue, 2), 2));
			$this->created_at->PlaceHolder = ew_RemoveHtml($this->created_at->FldCaption());

			// relazione_completa
			$this->relazione_completa->EditCustomAttributes = "";
			$this->relazione_completa->EditValue = $this->relazione_completa->Options(FALSE);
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

	// Validate search
	function ValidateSearch() {
		global $gsSearchError;

		// Initialize
		$gsSearchError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return TRUE;

		// Return validate result
		$ValidateSearch = ($gsSearchError == "");

		// Call Form_CustomValidate event
		$sFormCustomError = "";
		$ValidateSearch = $ValidateSearch && $this->Form_CustomValidate($sFormCustomError);
		if ($sFormCustomError <> "") {
			ew_AddMessage($gsSearchError, $sFormCustomError);
		}
		return $ValidateSearch;
	}

	// Load advanced search
	function LoadAdvancedSearch() {
		$this->id->AdvancedSearch->Load();
		$this->proprietari_id->AdvancedSearch->Load();
		$this->stati_pratiche_id->AdvancedSearch->Load();
		$this->agenzia_id->AdvancedSearch->Load();
		$this->data_scadenza_mandato->AdvancedSearch->Load();
		$this->cod_regione->AdvancedSearch->Load();
		$this->cod_provincia->AdvancedSearch->Load();
		$this->cod_comune->AdvancedSearch->Load();
		$this->indirizzo->AdvancedSearch->Load();
		$this->conformita_urbanistica->AdvancedSearch->Load();
		$this->conformita_catastale->AdvancedSearch->Load();
		$this->abitabilita->AdvancedSearch->Load();
		$this->valore_rif_imposte->AdvancedSearch->Load();
		$this->mq_appartamento->AdvancedSearch->Load();
		$this->mq_indipendente->AdvancedSearch->Load();
		$this->mq_semi_indipendente->AdvancedSearch->Load();
		$this->mq_negozio->AdvancedSearch->Load();
		$this->mq_capannone->AdvancedSearch->Load();
		$this->mq_magazzino->AdvancedSearch->Load();
		$this->mq_ufficio->AdvancedSearch->Load();
		$this->mq_piano_terra->AdvancedSearch->Load();
		$this->mq_piano_primo->AdvancedSearch->Load();
		$this->mq_piano_secondo->AdvancedSearch->Load();
		$this->mq_garage->AdvancedSearch->Load();
		$this->mq_cantina->AdvancedSearch->Load();
		$this->mq_soffitta_mansarda->AdvancedSearch->Load();
		$this->mq_terreno_giardino->AdvancedSearch->Load();
		$this->mq_terrazzi_balconi->AdvancedSearch->Load();
		$this->mq_taverna->AdvancedSearch->Load();
		$this->mq_soppalco->AdvancedSearch->Load();
		$this->mq_campo_libero_testo->AdvancedSearch->Load();
		$this->mq_campo_libero->AdvancedSearch->Load();
		$this->atto_provenienza->AdvancedSearch->Load();
		$this->nominativo->AdvancedSearch->Load();
		$this->eventuali_difformita_rilevate->AdvancedSearch->Load();
		$this->soluzioni_proposte->AdvancedSearch->Load();
		$this->note->AdvancedSearch->Load();
		$this->tempo_stimato_rogito->AdvancedSearch->Load();
		$this->created_at->AdvancedSearch->Load();
		$this->relazione_completa->AdvancedSearch->Load();
		$this->data_completamento_relazione->AdvancedSearch->Load();
		$this->user_id->AdvancedSearch->Load();
		$this->divisioni_id->AdvancedSearch->Load();
		$this->updated_at->AdvancedSearch->Load();
		$this->deleted_at->AdvancedSearch->Load();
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

			// Update URL
			$this->AddUrl = $this->AddMasterUrl($this->AddUrl);
			$this->InlineAddUrl = $this->AddMasterUrl($this->InlineAddUrl);
			$this->GridAddUrl = $this->AddMasterUrl($this->GridAddUrl);
			$this->GridEditUrl = $this->AddMasterUrl($this->GridEditUrl);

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

	// Set up Breadcrumb
	function SetupBreadcrumb() {
		global $Breadcrumb, $Language;
		$Breadcrumb = new cBreadcrumb();
		$url = substr(ew_CurrentUrl(), strrpos(ew_CurrentUrl(), "/")+1);
		$url = preg_replace('/\?cmd=reset(all){0,1}$/i', '', $url); // Remove cmd=reset / cmd=resetall
		$Breadcrumb->Add("list", $this->TableVar, $url, "", $this->TableVar, TRUE);
	}

	// Setup lookup filters of a field
	function SetupLookupFilters($fld, $pageId = null) {
		$pageId = $pageId ?: $this->PageID;

		$divisioni_id = ew_ExecuteScalar("SELECT divisioni_id FROM users WHERE id = '".CurrentUserId()."'");


		if ($pageId == "list") {
			switch ($fld->FldVar) {
			}
		} elseif ($pageId == "extbs") {
			switch ($fld->FldVar) {
		case "x_proprietari_id":
			$sSqlWrk = "";
			$sSqlWrk = "SELECT `id` AS `LinkFld`, `nominativo` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `proprietari`";
			$sWhereWrk = "";
			$this->proprietari_id->LookupFilters = array();

			//metto il filtro per divisioni
			if($divisioni_id != "") ew_AddFilter($sWhereWrk, "divisioni_id = '".$divisioni_id."'");

			//in caso di agenzia li filtro solamente per le pratiche di loro
			if(CurrentUserLevel() == 3) ew_AddFilter($sWhereWrk, "id IN (SELECT proprietari_id from pratiche WHERE agenzia_id = '".CurrentUserID()."')");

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
			$lookuptblfilter = "`group_id` = 3";
			ew_AddFilter($sWhereWrk, $lookuptblfilter);

			$divisioni_id = ew_ExecuteScalar("SELECT divisioni_id FROM users WHERE id = '".CurrentUserId()."'");
			if($divisioni_id != "") ew_AddFilter($sWhereWrk, "divisioni_id = '".$divisioni_id."'");



			if (!$GLOBALS["pratiche"]->UserIDAllow($GLOBALS["pratiche"]->CurrentAction)) $sWhereWrk = $GLOBALS["users"]->AddUserIDFilter($sWhereWrk);
			$fld->LookupFilters += array("s" => $sSqlWrk, "d" => "", "f0" => "`id` = {filter_value}", "t0" => "19", "fn0" => "");
			$sSqlWrk = "";
			$this->Lookup_Selecting($this->agenzia_id, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			if ($sSqlWrk <> "")
				$fld->LookupFilters["s"] .= $sSqlWrk;
			break;
			}
		} 
	}

	// Setup AutoSuggest filters of a field
	function SetupAutoSuggestFilters($fld, $pageId = null) {
		$pageId = $pageId ?: $this->PageID;
		if ($pageId == "list") {
			switch ($fld->FldVar) {
			}
		} elseif ($pageId == "extbs") {
			switch ($fld->FldVar) {
			}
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

	// ListOptions Load event
	function ListOptions_Load() {

		// Example:
		//$opt = &$this->ListOptions->Add("new");
		//$opt->Header = "xxx";
		//$opt->OnLeft = TRUE; // Link on left
		//$opt->MoveTo(0); // Move to first column

	}

	// ListOptions Rendered event
	function ListOptions_Rendered() {

		// Example: 
		//$this->ListOptions->Items["new"]->Body = "xxx";

	}

	// Row Custom Action event
	function Row_CustomAction($action, $row) {

		// Return FALSE to abort
		return TRUE;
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
if (!isset($pratiche_list)) $pratiche_list = new cpratiche_list();

// Page init
$pratiche_list->Page_Init();

// Page main
$pratiche_list->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$pratiche_list->Page_Render();
?>
<?php include_once "header.php" ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "list";
var CurrentForm = fpratichelist = new ew_Form("fpratichelist", "list");
fpratichelist.FormKeyCountName = '<?php echo $pratiche_list->FormKeyCountName ?>';

// Form_CustomValidate event
fpratichelist.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fpratichelist.ValidateRequired = true;
<?php } else { ?>
fpratichelist.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
fpratichelist.Lists["x_proprietari_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_nominativo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"proprietari"};
fpratichelist.Lists["x_stati_pratiche_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_titolo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"stati_pratiche"};
fpratichelist.Lists["x_agenzia_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_name","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"users"};
fpratichelist.Lists["x_relazione_completa"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpratichelist.Lists["x_relazione_completa"].Options = <?php echo json_encode($pratiche->relazione_completa->Options()) ?>;

// Form object for search
var CurrentSearchForm = fpratichelistsrch = new ew_Form("fpratichelistsrch");

// Validate function for search
fpratichelistsrch.Validate = function(fobj) {
	if (!this.ValidateRequired)
		return true; // Ignore validation
	fobj = fobj || this.Form;
	var infix = "";

	// Fire Form_CustomValidate event
	if (!this.Form_CustomValidate(fobj))
		return false;
	return true;
}

// Form_CustomValidate event
fpratichelistsrch.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fpratichelistsrch.ValidateRequired = true; // Use JavaScript validation
<?php } else { ?>
fpratichelistsrch.ValidateRequired = false; // No JavaScript validation
<?php } ?>

// Dynamic selection lists
fpratichelistsrch.Lists["x_proprietari_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_nominativo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"proprietari"};
fpratichelistsrch.Lists["x_stati_pratiche_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_titolo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"stati_pratiche"};
fpratichelistsrch.Lists["x_agenzia_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_name","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"users"};
</script>
<script type="text/javascript">

// Write your client script here, no need to add script tags.
</script>
<div class="ewToolbar">
<?php $Breadcrumb->Render(); ?>
<?php if ($pratiche_list->TotalRecs > 0 && $pratiche_list->ExportOptions->Visible()) { ?>
<?php $pratiche_list->ExportOptions->Render("body") ?>
<?php } ?>
<?php if ($pratiche_list->SearchOptions->Visible()) { ?>
<?php $pratiche_list->SearchOptions->Render("body") ?>
<?php } ?>
<?php if ($pratiche_list->FilterOptions->Visible()) { ?>
<?php $pratiche_list->FilterOptions->Render("body") ?>
<?php } ?>
<?php echo $Language->SelectionForm(); ?>
<div class="clearfix"></div>
</div>
<?php if (($pratiche->Export == "") || (EW_EXPORT_MASTER_RECORD && $pratiche->Export == "print")) { ?>
<?php
if ($pratiche_list->DbMasterFilter <> "" && $pratiche->getCurrentMasterTable() == "divisioni") {
	if ($pratiche_list->MasterRecordExists) {
?>
<?php include_once "divisionimaster.php" ?>
<?php
	}
}
?>
<?php } ?>
<?php
	$bSelectLimit = $pratiche_list->UseSelectLimit;
	if ($bSelectLimit) {
		if ($pratiche_list->TotalRecs <= 0)
			$pratiche_list->TotalRecs = $pratiche->SelectRecordCount();
	} else {
		if (!$pratiche_list->Recordset && ($pratiche_list->Recordset = $pratiche_list->LoadRecordset()))
			$pratiche_list->TotalRecs = $pratiche_list->Recordset->RecordCount();
	}
	$pratiche_list->StartRec = 1;
	if ($pratiche_list->DisplayRecs <= 0 || ($pratiche->Export <> "" && $pratiche->ExportAll)) // Display all records
		$pratiche_list->DisplayRecs = $pratiche_list->TotalRecs;
	if (!($pratiche->Export <> "" && $pratiche->ExportAll))
		$pratiche_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$pratiche_list->Recordset = $pratiche_list->LoadRecordset($pratiche_list->StartRec-1, $pratiche_list->DisplayRecs);

	// Set no record found message
	if ($pratiche->CurrentAction == "" && $pratiche_list->TotalRecs == 0) {
		if (!$Security->CanList())
			$pratiche_list->setWarningMessage(ew_DeniedMsg());
		if ($pratiche_list->SearchWhere == "0=101")
			$pratiche_list->setWarningMessage($Language->Phrase("EnterSearchCriteria"));
		else
			$pratiche_list->setWarningMessage($Language->Phrase("NoRecord"));
	}
$pratiche_list->RenderOtherOptions();
?>
<?php if ($Security->CanSearch()) { ?>
<?php if ($pratiche->Export == "" && $pratiche->CurrentAction == "") { ?>
<form name="fpratichelistsrch" id="fpratichelistsrch" class="form-inline ewForm" action="<?php echo ew_CurrentPage() ?>">
<?php $SearchPanelClass = ($pratiche_list->SearchWhere <> "") ? " in" : " in"; ?>
<div id="fpratichelistsrch_SearchPanel" class="ewSearchPanel collapse<?php echo $SearchPanelClass ?>">
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="pratiche">
	<div class="ewBasicSearch">
<?php
if ($gsSearchError == "")
	$pratiche_list->LoadAdvancedSearch(); // Load advanced search

// Render for search
$pratiche->RowType = EW_ROWTYPE_SEARCH;

// Render row
$pratiche->ResetAttrs();
$pratiche_list->RenderRow();
?>
<div id="xsr_1" class="ewRow">
<?php if ($pratiche->proprietari_id->Visible) { // proprietari_id ?>
	<div id="xsc_proprietari_id" class="ewCell form-group">
		<label for="x_proprietari_id" class="ewSearchCaption ewLabel"><?php echo $pratiche->proprietari_id->FldCaption() ?></label>
		<span class="ewSearchOperator"><?php echo $Language->Phrase("=") ?><input type="hidden" name="z_proprietari_id" id="z_proprietari_id" value="="></span>
		<span class="ewSearchField">
<select data-table="pratiche" data-field="x_proprietari_id" data-value-separator="<?php echo $pratiche->proprietari_id->DisplayValueSeparatorAttribute() ?>" id="x_proprietari_id" name="x_proprietari_id"<?php echo $pratiche->proprietari_id->EditAttributes() ?>>
<?php echo $pratiche->proprietari_id->SelectOptionListHtml("x_proprietari_id") ?>
</select>
<input type="hidden" name="s_x_proprietari_id" id="s_x_proprietari_id" value="<?php echo $pratiche->proprietari_id->LookupFilterQuery(false, "extbs") ?>">
</span>
	</div>
<?php } ?>
</div>
<div id="xsr_2" class="ewRow">
<?php if ($pratiche->stati_pratiche_id->Visible) { // stati_pratiche_id ?>
	<div id="xsc_stati_pratiche_id" class="ewCell form-group">
		<label for="x_stati_pratiche_id" class="ewSearchCaption ewLabel"><?php echo $pratiche->stati_pratiche_id->FldCaption() ?></label>
		<span class="ewSearchOperator"><?php echo $Language->Phrase("=") ?><input type="hidden" name="z_stati_pratiche_id" id="z_stati_pratiche_id" value="="></span>
		<span class="ewSearchField">
<select data-table="pratiche" data-field="x_stati_pratiche_id" data-value-separator="<?php echo $pratiche->stati_pratiche_id->DisplayValueSeparatorAttribute() ?>" id="x_stati_pratiche_id" name="x_stati_pratiche_id"<?php echo $pratiche->stati_pratiche_id->EditAttributes() ?>>
<?php echo $pratiche->stati_pratiche_id->SelectOptionListHtml("x_stati_pratiche_id") ?>
</select>
<input type="hidden" name="s_x_stati_pratiche_id" id="s_x_stati_pratiche_id" value="<?php echo $pratiche->stati_pratiche_id->LookupFilterQuery(false, "extbs") ?>">
</span>
	</div>
<?php } ?>
</div>

<div id="xsr_3" class="ewRow">
<?php if ($pratiche->agenzia_id->Visible && (CurrentUserLevel() <> 3)) { // agenzia_id ?>
	<div id="xsc_agenzia_id" class="ewCell form-group">
		<label for="x_agenzia_id" class="ewSearchCaption ewLabel"><?php echo $pratiche->agenzia_id->FldCaption() ?></label>
		<span class="ewSearchOperator"><?php echo $Language->Phrase("=") ?><input type="hidden" name="z_agenzia_id" id="z_agenzia_id" value="="></span>
		<span class="ewSearchField">
<select data-table="pratiche" data-field="x_agenzia_id" data-value-separator="<?php echo $pratiche->agenzia_id->DisplayValueSeparatorAttribute() ?>" id="x_agenzia_id" name="x_agenzia_id"<?php echo $pratiche->agenzia_id->EditAttributes() ?>>
<?php echo $pratiche->agenzia_id->SelectOptionListHtml("x_agenzia_id") ?>
</select>
<input type="hidden" name="s_x_agenzia_id" id="s_x_agenzia_id" value="<?php echo $pratiche->agenzia_id->LookupFilterQuery(false, "extbs") ?>">
</span>
	</div>
<?php } ?>
</div>
<div id="xsr_4" class="ewRow">
	<div class="ewQuickSearch input-group">
	<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" class="form-control" value="<?php echo ew_HtmlEncode($pratiche_list->BasicSearch->getKeyword()) ?>" placeholder="<?php echo ew_HtmlEncode($Language->Phrase("Search")) ?>">
	<input type="hidden" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="<?php echo ew_HtmlEncode($pratiche_list->BasicSearch->getType()) ?>">
	<div class="input-group-btn">
		<button type="button" data-toggle="dropdown" class="btn btn-default"><span id="searchtype"><?php echo $pratiche_list->BasicSearch->getTypeNameShort() ?></span><span class="caret"></span></button>
		<ul class="dropdown-menu pull-right" role="menu">
			<li<?php if ($pratiche_list->BasicSearch->getType() == "") echo " class=\"active\""; ?>><a href="javascript:void(0);" onclick="ew_SetSearchType(this)"><?php echo $Language->Phrase("QuickSearchAuto") ?></a></li>
			<li<?php if ($pratiche_list->BasicSearch->getType() == "=") echo " class=\"active\""; ?>><a href="javascript:void(0);" onclick="ew_SetSearchType(this,'=')"><?php echo $Language->Phrase("QuickSearchExact") ?></a></li>
			<li<?php if ($pratiche_list->BasicSearch->getType() == "AND") echo " class=\"active\""; ?>><a href="javascript:void(0);" onclick="ew_SetSearchType(this,'AND')"><?php echo $Language->Phrase("QuickSearchAll") ?></a></li>
			<li<?php if ($pratiche_list->BasicSearch->getType() == "OR") echo " class=\"active\""; ?>><a href="javascript:void(0);" onclick="ew_SetSearchType(this,'OR')"><?php echo $Language->Phrase("QuickSearchAny") ?></a></li>
		</ul>
	<button class="btn btn-primary ewButton" name="btnsubmit" id="btnsubmit" type="submit"><?php echo $Language->Phrase("QuickSearchBtn") ?></button>
	</div>
	</div>
</div>
	</div>
</div>
</form>
<?php } ?>
<?php } ?>
<?php $pratiche_list->ShowPageHeader(); ?>
<?php
$pratiche_list->ShowMessage();
?>
<?php if ($pratiche_list->TotalRecs > 0 || $pratiche->CurrentAction <> "") { ?>
<div class="panel panel-default ewGrid pratiche">
<form name="fpratichelist" id="fpratichelist" class="form-inline ewForm ewListForm" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($pratiche_list->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $pratiche_list->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="pratiche">
<?php if ($pratiche->getCurrentMasterTable() == "divisioni" && $pratiche->CurrentAction <> "") { ?>
<input type="hidden" name="<?php echo EW_TABLE_SHOW_MASTER ?>" value="divisioni">
<input type="hidden" name="fk_id" value="<?php echo $pratiche->divisioni_id->getSessionValue() ?>">
<?php } ?>
<div id="gmp_pratiche" class="<?php if (ew_IsResponsiveLayout()) { echo "table-responsive "; } ?>ewGridMiddlePanel">
<?php if ($pratiche_list->TotalRecs > 0) { ?>
<table id="tbl_pratichelist" class="table ewTable">
<?php echo $pratiche->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Header row
$pratiche_list->RowType = EW_ROWTYPE_HEADER;

// Render list options
$pratiche_list->RenderListOptions();

// Render list options (header, left)
$pratiche_list->ListOptions->Render("header", "left");
?>
<?php if ($pratiche->id->Visible) { // id ?>
	<?php if ($pratiche->SortUrl($pratiche->id) == "") { ?>
		<th data-name="id"><div id="elh_pratiche_id" class="pratiche_id"><div class="ewTableHeaderCaption"><?php echo $pratiche->id->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="id"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $pratiche->SortUrl($pratiche->id) ?>',1);"><div id="elh_pratiche_id" class="pratiche_id">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $pratiche->id->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($pratiche->id->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->id->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>
		<?php /*if ($pratiche->proprietari_id->Visible) { // proprietari_id ?>
			<?php if ($pratiche->SortUrl($pratiche->proprietari_id) == "") { ?>
				<th data-name="proprietari_id"><div id="elh_pratiche_proprietari_id" class="pratiche_proprietari_id"><div class="ewTableHeaderCaption"><?php echo $pratiche->proprietari_id->FldCaption() ?></div></div></th>
			<?php } else { ?>
				<th data-name="proprietari_id"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $pratiche->SortUrl($pratiche->proprietari_id) ?>',1);"><div id="elh_pratiche_proprietari_id" class="pratiche_proprietari_id">
							<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $pratiche->proprietari_id->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($pratiche->proprietari_id->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->proprietari_id->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
						</div></div></th>
			<?php } ?>
		<?php } */?>
		<?php if ($pratiche->proprietari_id->Visible) { // proprietari_id ?>
			<?php if ($pratiche->SortUrl($pratiche->nominativo) == "") { ?>
				<th data-name="proprietari_id"><div id="elh_pratiche_proprietari_id" class="pratiche_proprietari_id"><div class="ewTableHeaderCaption"><?php echo $pratiche->proprietari_id->FldCaption() ?></div></div></th>
			<?php } else { ?>
				<th data-name="proprietari_id"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $pratiche->SortUrl($pratiche->nominativo) ?>',1);"><div id="elh_pratiche_proprietari_id" class="pratiche_proprietari_id">
							<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $pratiche->proprietari_id->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($pratiche->nominativo->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->nominativo->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
						</div></div></th>
			<?php } ?>
		<?php } ?>
		<?php if ($pratiche->stati_pratiche_id->Visible) { // stati_pratiche_id ?>
	<?php if ($pratiche->SortUrl($pratiche->stati_pratiche_id) == "") { ?>
		<th data-name="stati_pratiche_id"><div id="elh_pratiche_stati_pratiche_id" class="pratiche_stati_pratiche_id"><div class="ewTableHeaderCaption"><?php echo $pratiche->stati_pratiche_id->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="stati_pratiche_id"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $pratiche->SortUrl($pratiche->stati_pratiche_id) ?>',1);"><div id="elh_pratiche_stati_pratiche_id" class="pratiche_stati_pratiche_id">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $pratiche->stati_pratiche_id->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($pratiche->stati_pratiche_id->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->stati_pratiche_id->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($pratiche->agenzia_id->Visible) { // agenzia_id ?>
	<?php if ($pratiche->SortUrl($pratiche->agenzia_id) == "") { ?>
		<th data-name="agenzia_id"><div id="elh_pratiche_agenzia_id" class="pratiche_agenzia_id"><div class="ewTableHeaderCaption"><?php echo $pratiche->agenzia_id->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="agenzia_id"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $pratiche->SortUrl($pratiche->agenzia_id) ?>',1);"><div id="elh_pratiche_agenzia_id" class="pratiche_agenzia_id">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $pratiche->agenzia_id->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($pratiche->agenzia_id->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->agenzia_id->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($pratiche->created_at->Visible) { // created_at ?>
	<?php if ($pratiche->SortUrl($pratiche->created_at) == "") { ?>
		<th data-name="created_at"><div id="elh_pratiche_created_at" class="pratiche_created_at"><div class="ewTableHeaderCaption"><?php echo $pratiche->created_at->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="created_at"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $pratiche->SortUrl($pratiche->created_at) ?>',1);"><div id="elh_pratiche_created_at" class="pratiche_created_at">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $pratiche->created_at->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($pratiche->created_at->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->created_at->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		

		<?
		$query = "SELECT * from tipologie_documenti ";
		$rs_tipologie = $conn->Execute($query);
		while (!$rs_tipologie->EOF()) {
			$tipologia = $rs_tipologie->fields;
			?><th ><span class="ewTableHeaderCaption" title="<?=  $tipologia['titolo'] ?>"><?=  $tipologia['codice'] ?></span></th><?
			$rs_tipologie->MoveNext();
		}
		?>


		<?php if ($pratiche->relazione_completa->Visible) { // relazione_completa ?>
			<?php if ($pratiche->SortUrl($pratiche->relazione_completa) == "") { ?>
				<th data-name="relazione_completa"><div id="elh_pratiche_relazione_completa" class="pratiche_relazione_completa"><div class="ewTableHeaderCaption"><?php echo $pratiche->relazione_completa->FldCaption() ?></div></div></th>
			<?php } else { ?>
				<th data-name="relazione_completa"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $pratiche->SortUrl($pratiche->relazione_completa) ?>',1);"><div id="elh_pratiche_relazione_completa" class="pratiche_relazione_completa">
							<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption">relazione</span><span class="ewTableHeaderSort"><?php if ($pratiche->relazione_completa->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($pratiche->relazione_completa->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
						</div></div></th>
			<?php } ?>
		<?php } ?>

		<?php

// Render list options (header, right)
$pratiche_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
if ($pratiche->ExportAll && $pratiche->Export <> "") {
	$pratiche_list->StopRec = $pratiche_list->TotalRecs;
} else {

	// Set the last record to display
	if ($pratiche_list->TotalRecs > $pratiche_list->StartRec + $pratiche_list->DisplayRecs - 1)
		$pratiche_list->StopRec = $pratiche_list->StartRec + $pratiche_list->DisplayRecs - 1;
	else
		$pratiche_list->StopRec = $pratiche_list->TotalRecs;
}
$pratiche_list->RecCnt = $pratiche_list->StartRec - 1;
if ($pratiche_list->Recordset && !$pratiche_list->Recordset->EOF) {
	$pratiche_list->Recordset->MoveFirst();
	$bSelectLimit = $pratiche_list->UseSelectLimit;
	if (!$bSelectLimit && $pratiche_list->StartRec > 1)
		$pratiche_list->Recordset->Move($pratiche_list->StartRec - 1);
} elseif (!$pratiche->AllowAddDeleteRow && $pratiche_list->StopRec == 0) {
	$pratiche_list->StopRec = $pratiche->GridAddRowCount;
}

// Initialize aggregate
$pratiche->RowType = EW_ROWTYPE_AGGREGATEINIT;
$pratiche->ResetAttrs();
$pratiche_list->RenderRow();
while ($pratiche_list->RecCnt < $pratiche_list->StopRec) {
	$pratiche_list->RecCnt++;
	if (intval($pratiche_list->RecCnt) >= intval($pratiche_list->StartRec)) {
		$pratiche_list->RowCnt++;

		// Set up key count
		$pratiche_list->KeyCount = $pratiche_list->RowIndex;

		// Init row class and style
		$pratiche->ResetAttrs();
		$pratiche->CssClass = "";
		if ($pratiche->CurrentAction == "gridadd") {
		} else {
			$pratiche_list->LoadRowValues($pratiche_list->Recordset); // Load row values
		}
		$pratiche->RowType = EW_ROWTYPE_VIEW; // Render view

		// Set up row id / data-rowindex
		$pratiche->RowAttrs = array_merge($pratiche->RowAttrs, array('data-rowindex'=>$pratiche_list->RowCnt, 'id'=>'r' . $pratiche_list->RowCnt . '_pratiche', 'data-rowtype'=>$pratiche->RowType));

		// Render row
		$pratiche_list->RenderRow();

		// Render list options
		$pratiche_list->RenderListOptions();
?>
	<tr<?php echo $pratiche->RowAttributes() ?>>
<?php

// Render list options (body, left)
$pratiche_list->ListOptions->Render("body", "left", $pratiche_list->RowCnt);
?>
	<?php if ($pratiche->id->Visible) { // id ?>
		<td data-name="id"<?php echo $pratiche->id->CellAttributes() ?> nowrap>
<span id="el<?php echo $pratiche_list->RowCnt ?>_pratiche_id" class="pratiche_id">
<span<?php echo $pratiche->id->ViewAttributes() ?>>
<?php echo $pratiche->id->ListViewValue() ?></span>
</span>
<a id="<?php echo $pratiche_list->PageObjName . "_row_" . $pratiche_list->RowCnt ?>"></a></td>
	<?php } ?>
	<?php if ($pratiche->proprietari_id->Visible) { // proprietari_id ?>
		<td data-name="proprietari_id"<?php echo $pratiche->proprietari_id->CellAttributes() ?>>
<span id="el<?php echo $pratiche_list->RowCnt ?>_pratiche_proprietari_id" class="pratiche_proprietari_id">
<span<?php echo $pratiche->proprietari_id->ViewAttributes() ?>>
<?php echo $pratiche->proprietari_id->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($pratiche->stati_pratiche_id->Visible) { // stati_pratiche_id ?>
		<td data-name="stati_pratiche_id"<?php echo $pratiche->stati_pratiche_id->CellAttributes() ?>>
<span id="el<?php echo $pratiche_list->RowCnt ?>_pratiche_stati_pratiche_id" class="pratiche_stati_pratiche_id">
<span<?php echo $pratiche->stati_pratiche_id->ViewAttributes() ?>>
<?php echo $pratiche->stati_pratiche_id->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($pratiche->agenzia_id->Visible) { // agenzia_id ?>
		<td data-name="agenzia_id"<?php echo $pratiche->agenzia_id->CellAttributes() ?>>
<span id="el<?php echo $pratiche_list->RowCnt ?>_pratiche_agenzia_id" class="pratiche_agenzia_id">
<span<?php echo $pratiche->agenzia_id->ViewAttributes() ?>>
<?php echo $pratiche->agenzia_id->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($pratiche->created_at->Visible) { // created_at ?>
		<td data-name="created_at"<?php echo $pratiche->created_at->CellAttributes() ?>>
<span id="el<?php echo $pratiche_list->RowCnt ?>_pratiche_created_at" class="pratiche_created_at">
<span<?php echo $pratiche->created_at->ViewAttributes() ?>>
<?php echo $pratiche->created_at->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>




		<?


		$query = "SELECT * from tipologie_documenti ";
		$rs_tipologie = $conn->Execute($query);
		while (!$rs_tipologie->EOF()) {
			$tipologia = $rs_tipologie->fields;
			?>

			<td >

				<?


				$query = "SELECT * from documenti WHERE tipologie_documenti_id = '".$tipologia['id']."' AND pratiche_id = ".$pratiche->id->CurrentValue;
				//echo $query;
				$rs_docs = $conn->Execute($query);

				if($rs_docs->RecordCount()){
					?>

					<div class="btn-group">
						<button type="button" class="btn btn-default sbold uppercase dropdown-toggle <?=  $tipologia['class'] ?>-stripe" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							<? echo $rs_docs->RecordCount() ?>  Doc <span class="caret"></span>
						</button>
						<ul class="dropdown-menu">
							<?
							$i=0;
							while (!$rs_docs->EOF()) {
								$i++;
								$doc = $rs_docs->fields;
								?>


								<li><a href="./upload/<?=  $doc['file'] ?>" target="_blank"><?=  $tipologia['codice'] ?> <?= $i ?> - <?= $doc['descrizione'] ?></a></li>
								<?
								$rs_docs->MoveNext();
							}
							?>


						</ul>
					</div>
				<? } else  { ?>
				<button type="button" class="btn btn-default sbold uppercase grey-steel"  aria-haspopup="true" >0 Doc</button>

				<? } ?>
			</td>

			<?


			$rs_tipologie->MoveNext();
		}
		?>


		<?php if ($pratiche->relazione_completa->Visible) { // relazione_completa ?>
			<td data-name="relazione_completa"<?php echo $pratiche->relazione_completa->CellAttributes() ?>>
<span id="el<?php echo $pratiche_list->RowCnt ?>_pratiche_relazione_completa" class="pratiche_relazione_completa">
<span<?php echo $pratiche->relazione_completa->ViewAttributes() ?>>
<?php echo $pratiche->relazione_completa->ListViewValue() ?></span>
</span>
			</td>
		<?php } ?>

		<?php

// Render list options (body, right)
$pratiche_list->ListOptions->Render("body", "right", $pratiche_list->RowCnt);
?>
	</tr>
<?php
	}
	if ($pratiche->CurrentAction <> "gridadd")
		$pratiche_list->Recordset->MoveNext();
}
?>
</tbody>
</table>
<?php } ?>
<?php if ($pratiche->CurrentAction == "") { ?>
<input type="hidden" name="a_list" id="a_list" value="">
<?php } ?>
</div>
</form>
<?php

// Close recordset
if ($pratiche_list->Recordset)
	$pratiche_list->Recordset->Close();
?>
<div class="panel-footer ewGridLowerPanel">
<?php if ($pratiche->CurrentAction <> "gridadd" && $pratiche->CurrentAction <> "gridedit") { ?>
<form name="ewPagerForm" class="ewForm form-inline ewPagerForm" action="<?php echo ew_CurrentPage() ?>">
<?php if (!isset($pratiche_list->Pager)) $pratiche_list->Pager = new cNumericPager($pratiche_list->StartRec, $pratiche_list->DisplayRecs, $pratiche_list->TotalRecs, $pratiche_list->RecRange) ?>
<?php if ($pratiche_list->Pager->RecordCount > 0 && $pratiche_list->Pager->Visible) { ?>
<div class="ewPager">
<div class="ewNumericPage"><ul class="pagination">
	<?php if ($pratiche_list->Pager->FirstButton->Enabled) { ?>
	<li><a href="<?php echo $pratiche_list->PageUrl() ?>start=<?php echo $pratiche_list->Pager->FirstButton->Start ?>"><?php echo $Language->Phrase("PagerFirst") ?></a></li>
	<?php } ?>
	<?php if ($pratiche_list->Pager->PrevButton->Enabled) { ?>
	<li><a href="<?php echo $pratiche_list->PageUrl() ?>start=<?php echo $pratiche_list->Pager->PrevButton->Start ?>"><?php echo $Language->Phrase("PagerPrevious") ?></a></li>
	<?php } ?>
	<?php foreach ($pratiche_list->Pager->Items as $PagerItem) { ?>
		<li<?php if (!$PagerItem->Enabled) { echo " class=\" active\""; } ?>><a href="<?php if ($PagerItem->Enabled) { echo $pratiche_list->PageUrl() . "start=" . $PagerItem->Start; } else { echo "#"; } ?>"><?php echo $PagerItem->Text ?></a></li>
	<?php } ?>
	<?php if ($pratiche_list->Pager->NextButton->Enabled) { ?>
	<li><a href="<?php echo $pratiche_list->PageUrl() ?>start=<?php echo $pratiche_list->Pager->NextButton->Start ?>"><?php echo $Language->Phrase("PagerNext") ?></a></li>
	<?php } ?>
	<?php if ($pratiche_list->Pager->LastButton->Enabled) { ?>
	<li><a href="<?php echo $pratiche_list->PageUrl() ?>start=<?php echo $pratiche_list->Pager->LastButton->Start ?>"><?php echo $Language->Phrase("PagerLast") ?></a></li>
	<?php } ?>
</ul></div>
</div>
<div class="ewPager ewRec">
	<span><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $pratiche_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $pratiche_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $pratiche_list->Pager->RecordCount ?></span>
</div>
<?php } ?>
</form>
<?php } ?>
<div class="ewListOtherOptions">
<?php
	foreach ($pratiche_list->OtherOptions as &$option)
		$option->Render("body", "bottom");
?>
</div>
<div class="clearfix"></div>
</div>
</div>
<?php } ?>
<?php if ($pratiche_list->TotalRecs == 0 && $pratiche->CurrentAction == "") { // Show other options ?>
<div class="ewListOtherOptions">
<?php
	foreach ($pratiche_list->OtherOptions as &$option) {
		$option->ButtonClass = "";
		$option->Render("body", "");
	}
?>
</div>
<div class="clearfix"></div>
<?php } ?>
<script type="text/javascript">
fpratichelistsrch.FilterList = <?php echo $pratiche_list->GetFilterList() ?>;
fpratichelistsrch.Init();
fpratichelist.Init();
</script>
<?php
$pratiche_list->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php include_once "footer.php" ?>
<?php
$pratiche_list->Page_Terminate();
?>
