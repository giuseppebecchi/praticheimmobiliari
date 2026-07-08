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
<?php include_once "userfn13.php" ?>
<?php

//
// Page class
//

$pratiche_delete = NULL; // Initialize page object first

class cpratiche_delete extends cpratiche {

	// Page ID
	var $PageID = 'delete';

	// Project ID
	var $ProjectID = "{F9143693-A079-4864-B202-E72B9CAF2AFA}";

	// Table name
	var $TableName = 'pratiche';

	// Page object name
	var $PageObjName = 'pratiche_delete';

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
			define("EW_PAGE_ID", 'delete', TRUE);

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
		if (!$Security->CanDelete()) {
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
		$this->CurrentAction = (@$_GET["a"] <> "") ? $_GET["a"] : @$_POST["a_list"]; // Set up current action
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

		// Set up master/detail parameters
		$this->SetUpMasterParms();

		// Set up Breadcrumb
		$this->SetupBreadcrumb();

		// Load key parameters
		$this->RecKeys = $this->GetRecordKeys(); // Load record keys
		$sFilter = $this->GetKeyFilter();
		if ($sFilter == "")
			$this->Page_Terminate("pratichelist.php"); // Prevent SQL injection, return to list

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in pratiche class, praticheinfo.php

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
				$this->Page_Terminate("pratichelist.php"); // Return to list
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

	// Set up Breadcrumb
	function SetupBreadcrumb() {
		global $Breadcrumb, $Language;
		$Breadcrumb = new cBreadcrumb();
		$url = substr(ew_CurrentUrl(), strrpos(ew_CurrentUrl(), "/")+1);
		$Breadcrumb->Add("list", $this->TableVar, $this->AddMasterUrl("pratichelist.php"), "", $this->TableVar, TRUE);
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
if (!isset($pratiche_delete)) $pratiche_delete = new cpratiche_delete();

// Page init
$pratiche_delete->Page_Init();

// Page main
$pratiche_delete->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$pratiche_delete->Page_Render();
?>
<?php include_once "header.php" ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "delete";
var CurrentForm = fpratichedelete = new ew_Form("fpratichedelete", "delete");

// Form_CustomValidate event
fpratichedelete.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fpratichedelete.ValidateRequired = true;
<?php } else { ?>
fpratichedelete.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
fpratichedelete.Lists["x_proprietari_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_nominativo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"proprietari"};
fpratichedelete.Lists["x_stati_pratiche_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_titolo","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"stati_pratiche"};
fpratichedelete.Lists["x_agenzia_id"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_name","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":"","LinkTable":"users"};
fpratichedelete.Lists["x_relazione_completa"] = {"LinkField":"","Ajax":null,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fpratichedelete.Lists["x_relazione_completa"].Options = <?php echo json_encode($pratiche->relazione_completa->Options()) ?>;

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
<?php $pratiche_delete->ShowPageHeader(); ?>
<?php
$pratiche_delete->ShowMessage();
?>
<form name="fpratichedelete" id="fpratichedelete" class="form-inline ewForm ewDeleteForm" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($pratiche_delete->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $pratiche_delete->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="pratiche">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($pratiche_delete->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode($EW_COMPOSITE_KEY_SEPARATOR, $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?php echo ew_HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="ewGrid">
<div class="<?php if (ew_IsResponsiveLayout()) { echo "table-responsive "; } ?>ewGridMiddlePanel">
<table class="table ewTable">
<?php echo $pratiche->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
<?php if ($pratiche->id->Visible) { // id ?>
		<th><span id="elh_pratiche_id" class="pratiche_id"><?php echo $pratiche->id->FldCaption() ?></span></th>
<?php } ?>
<?php if ($pratiche->proprietari_id->Visible) { // proprietari_id ?>
		<th><span id="elh_pratiche_proprietari_id" class="pratiche_proprietari_id"><?php echo $pratiche->proprietari_id->FldCaption() ?></span></th>
<?php } ?>
<?php if ($pratiche->stati_pratiche_id->Visible) { // stati_pratiche_id ?>
		<th><span id="elh_pratiche_stati_pratiche_id" class="pratiche_stati_pratiche_id"><?php echo $pratiche->stati_pratiche_id->FldCaption() ?></span></th>
<?php } ?>
<?php if ($pratiche->agenzia_id->Visible) { // agenzia_id ?>
		<th><span id="elh_pratiche_agenzia_id" class="pratiche_agenzia_id"><?php echo $pratiche->agenzia_id->FldCaption() ?></span></th>
<?php } ?>
<?php if ($pratiche->created_at->Visible) { // created_at ?>
		<th><span id="elh_pratiche_created_at" class="pratiche_created_at"><?php echo $pratiche->created_at->FldCaption() ?></span></th>
<?php } ?>
<?php if ($pratiche->relazione_completa->Visible) { // relazione_completa ?>
		<th><span id="elh_pratiche_relazione_completa" class="pratiche_relazione_completa"><?php echo $pratiche->relazione_completa->FldCaption() ?></span></th>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
$pratiche_delete->RecCnt = 0;
$i = 0;
while (!$pratiche_delete->Recordset->EOF) {
	$pratiche_delete->RecCnt++;
	$pratiche_delete->RowCnt++;

	// Set row properties
	$pratiche->ResetAttrs();
	$pratiche->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$pratiche_delete->LoadRowValues($pratiche_delete->Recordset);

	// Render row
	$pratiche_delete->RenderRow();
?>
	<tr<?php echo $pratiche->RowAttributes() ?>>
<?php if ($pratiche->id->Visible) { // id ?>
		<td<?php echo $pratiche->id->CellAttributes() ?>>
<span id="el<?php echo $pratiche_delete->RowCnt ?>_pratiche_id" class="pratiche_id">
<span<?php echo $pratiche->id->ViewAttributes() ?>>
<?php echo $pratiche->id->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($pratiche->proprietari_id->Visible) { // proprietari_id ?>
		<td<?php echo $pratiche->proprietari_id->CellAttributes() ?>>
<span id="el<?php echo $pratiche_delete->RowCnt ?>_pratiche_proprietari_id" class="pratiche_proprietari_id">
<span<?php echo $pratiche->proprietari_id->ViewAttributes() ?>>
<?php echo $pratiche->proprietari_id->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($pratiche->stati_pratiche_id->Visible) { // stati_pratiche_id ?>
		<td<?php echo $pratiche->stati_pratiche_id->CellAttributes() ?>>
<span id="el<?php echo $pratiche_delete->RowCnt ?>_pratiche_stati_pratiche_id" class="pratiche_stati_pratiche_id">
<span<?php echo $pratiche->stati_pratiche_id->ViewAttributes() ?>>
<?php echo $pratiche->stati_pratiche_id->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($pratiche->agenzia_id->Visible) { // agenzia_id ?>
		<td<?php echo $pratiche->agenzia_id->CellAttributes() ?>>
<span id="el<?php echo $pratiche_delete->RowCnt ?>_pratiche_agenzia_id" class="pratiche_agenzia_id">
<span<?php echo $pratiche->agenzia_id->ViewAttributes() ?>>
<?php echo $pratiche->agenzia_id->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($pratiche->created_at->Visible) { // created_at ?>
		<td<?php echo $pratiche->created_at->CellAttributes() ?>>
<span id="el<?php echo $pratiche_delete->RowCnt ?>_pratiche_created_at" class="pratiche_created_at">
<span<?php echo $pratiche->created_at->ViewAttributes() ?>>
<?php echo $pratiche->created_at->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($pratiche->relazione_completa->Visible) { // relazione_completa ?>
		<td<?php echo $pratiche->relazione_completa->CellAttributes() ?>>
<span id="el<?php echo $pratiche_delete->RowCnt ?>_pratiche_relazione_completa" class="pratiche_relazione_completa">
<span<?php echo $pratiche->relazione_completa->ViewAttributes() ?>>
<?php echo $pratiche->relazione_completa->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
	</tr>
<?php
	$pratiche_delete->Recordset->MoveNext();
}
$pratiche_delete->Recordset->Close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ewButton" name="btnAction" id="btnAction" type="submit"><?php echo $Language->Phrase("DeleteBtn") ?></button>
<button class="btn btn-default ewButton" name="btnCancel" id="btnCancel" type="button" data-href="<?php echo $pratiche_delete->getReturnUrl() ?>"><?php echo $Language->Phrase("CancelBtn") ?></button>
</div>
</form>
<script type="text/javascript">
fpratichedelete.Init();
</script>
<?php
$pratiche_delete->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php include_once "footer.php" ?>
<?php
$pratiche_delete->Page_Terminate();
?>
