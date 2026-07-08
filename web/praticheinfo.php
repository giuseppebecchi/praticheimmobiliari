<?php

// Global variable for table object
$pratiche = NULL;

//
// Table class for pratiche
//
class cpratiche extends cTable {
	var $id;
	var $proprietari_id;
	var $stati_pratiche_id;
	var $agenzia_id;
	var $data_scadenza_mandato;
	var $cod_regione;
	var $cod_provincia;
	var $cod_comune;
	var $indirizzo;
	var $conformita_urbanistica;
	var $conformita_catastale;
	var $abitabilita;
	var $valore_rif_imposte;
	var $mq_appartamento;
	var $mq_indipendente;
	var $mq_semi_indipendente;
	var $mq_negozio;
	var $mq_capannone;
	var $mq_magazzino;
	var $mq_ufficio;
	var $mq_piano_terra;
	var $mq_piano_primo;
	var $mq_piano_secondo;
	var $mq_garage;
	var $mq_cantina;
	var $mq_soffitta_mansarda;
	var $mq_terreno_giardino;
	var $mq_terrazzi_balconi;
	var $mq_taverna;
	var $mq_soppalco;
	var $mq_campo_libero_testo;
	var $mq_campo_libero;
	var $atto_provenienza;
	var $classe_energetica;
	var $eventuali_difformita_rilevate;
	var $soluzioni_proposte;
	var $note;
	var $tempo_stimato_rogito;
	var $created_at;
	var $relazione_completa;
	var $data_completamento_relazione;
	var $user_id;
	var $divisioni_id;
	var $updated_at;
	var $deleted_at;

	//
	// Table class constructor
	//
	function __construct() {
		global $Language;

		// Language object
		if (!isset($Language)) $Language = new cLanguage();
		$this->TableVar = 'pratiche';
		$this->TableName = 'pratiche';
		$this->TableType = 'TABLE';

		// Update Table
		$this->UpdateTable = "`pratiche`";
		$this->DBID = 'DB';
		$this->ExportAll = TRUE;
		$this->ExportPageBreakCount = 0; // Page break per every n record (PDF only)
		$this->ExportPageOrientation = "portrait"; // Page orientation (PDF only)
		$this->ExportPageSize = "a4"; // Page size (PDF only)
		$this->ExportExcelPageOrientation = ""; // Page orientation (PHPExcel only)
		$this->ExportExcelPageSize = ""; // Page size (PHPExcel only)
		$this->DetailAdd = TRUE; // Allow detail add
		$this->DetailEdit = TRUE; // Allow detail edit
		$this->DetailView = FALSE; // Allow detail view
		$this->ShowMultipleDetails = FALSE; // Show multiple details
		$this->GridAddRowCount = 5;
		$this->AllowAddDeleteRow = ew_AllowAddDeleteRow(); // Allow add/delete row
		$this->UserIDAllowSecurity = 0; // User ID Allow
		$this->BasicSearch = new cBasicSearch($this->TableVar);

		// id
		$this->id = new cField('pratiche', 'pratiche', 'x_id', 'id', '`id`', '`id`', 19, -1, FALSE, '`id`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'NO');
		$this->id->Sortable = TRUE; // Allow sort
		$this->id->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['id'] = &$this->id;

		// proprietari_id
		$this->proprietari_id = new cField('pratiche', 'pratiche', 'x_proprietari_id', 'proprietari_id', '`proprietari_id`', '`proprietari_id`', 3, -1, FALSE, '`proprietari_id`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->proprietari_id->Sortable = TRUE; // Allow sort
		$this->proprietari_id->UsePleaseSelect = TRUE; // Use PleaseSelect by default
		$this->proprietari_id->PleaseSelectText = $Language->Phrase("PleaseSelect"); // PleaseSelect text
		$this->proprietari_id->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['proprietari_id'] = &$this->proprietari_id;

		// nominativo
		$this->nominativo = new cField('pratiche', 'pratiche', 'x_nominativo', 'nominativo', '`nominativo`', '`nominativo`', 200, -1, FALSE, '`proprietari_id`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->nominativo->Sortable = TRUE; // Allow sort
		$this->nominativo->UsePleaseSelect = TRUE; // Use PleaseSelect by default
		$this->fields['nominativo'] = &$this->nominativo;


		// classe_energetica
		$this->classe_energetica = new cField('pratiche', 'pratiche', 'x_classe_energetica', 'classe_energetica', '`classe_energetica`', '`classe_energetica`', 200, -1, FALSE, '`classe_energetica`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->classe_energetica->Sortable = TRUE; // Allow sort
		$this->fields['classe_energetica'] = &$this->classe_energetica;



		// stati_pratiche_id
		$this->stati_pratiche_id = new cField('pratiche', 'pratiche', 'x_stati_pratiche_id', 'stati_pratiche_id', '`stati_pratiche_id`', '`stati_pratiche_id`', 19, -1, FALSE, '`stati_pratiche_id`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->stati_pratiche_id->Sortable = TRUE; // Allow sort
		$this->stati_pratiche_id->UsePleaseSelect = TRUE; // Use PleaseSelect by default
		$this->stati_pratiche_id->PleaseSelectText = $Language->Phrase("PleaseSelect"); // PleaseSelect text
		$this->stati_pratiche_id->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['stati_pratiche_id'] = &$this->stati_pratiche_id;

		// agenzia_id
		$this->agenzia_id = new cField('pratiche', 'pratiche', 'x_agenzia_id', 'agenzia_id', '`agenzia_id`', '`agenzia_id`', 19, -1, FALSE, '`agenzia_id`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->agenzia_id->Sortable = TRUE; // Allow sort
		$this->agenzia_id->UsePleaseSelect = TRUE; // Use PleaseSelect by default
		$this->agenzia_id->PleaseSelectText = $Language->Phrase("PleaseSelect"); // PleaseSelect text
		$this->agenzia_id->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['agenzia_id'] = &$this->agenzia_id;

		// data_scadenza_mandato
		$this->data_scadenza_mandato = new cField('pratiche', 'pratiche', 'x_data_scadenza_mandato', 'data_scadenza_mandato', '`data_scadenza_mandato`', 'DATE_FORMAT(`data_scadenza_mandato`, \'\')', 133, 0, FALSE, '`data_scadenza_mandato`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->data_scadenza_mandato->Sortable = TRUE; // Allow sort
		$this->data_scadenza_mandato->FldDefaultErrMsg = str_replace("%s", $GLOBALS["EW_DATE_FORMAT"], $Language->Phrase("IncorrectDate"));
		$this->fields['data_scadenza_mandato'] = &$this->data_scadenza_mandato;

		// cod_regione
		$this->cod_regione = new cField('pratiche', 'pratiche', 'x_cod_regione', 'cod_regione', '`cod_regione`', '`cod_regione`', 200, -1, FALSE, '`cod_regione`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->cod_regione->Sortable = TRUE; // Allow sort
		$this->cod_regione->UsePleaseSelect = TRUE; // Use PleaseSelect by default
		$this->cod_regione->PleaseSelectText = $Language->Phrase("PleaseSelect"); // PleaseSelect text
		$this->cod_regione->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['cod_regione'] = &$this->cod_regione;

		// cod_provincia
		$this->cod_provincia = new cField('pratiche', 'pratiche', 'x_cod_provincia', 'cod_provincia', '`cod_provincia`', '`cod_provincia`', 200, -1, FALSE, '`cod_provincia`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->cod_provincia->Sortable = TRUE; // Allow sort
		$this->cod_provincia->UsePleaseSelect = TRUE; // Use PleaseSelect by default
		$this->cod_provincia->PleaseSelectText = $Language->Phrase("PleaseSelect"); // PleaseSelect text
		$this->cod_provincia->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['cod_provincia'] = &$this->cod_provincia;

		// cod_comune
		$this->cod_comune = new cField('pratiche', 'pratiche', 'x_cod_comune', 'cod_comune', '`cod_comune`', '`cod_comune`', 200, -1, FALSE, '`cod_comune`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->cod_comune->Sortable = TRUE; // Allow sort
		$this->cod_comune->UsePleaseSelect = TRUE; // Use PleaseSelect by default
		$this->cod_comune->PleaseSelectText = $Language->Phrase("PleaseSelect"); // PleaseSelect text
		$this->cod_comune->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['cod_comune'] = &$this->cod_comune;

		// indirizzo
		$this->indirizzo = new cField('pratiche', 'pratiche', 'x_indirizzo', 'indirizzo', '`indirizzo`', '`indirizzo`', 200, -1, FALSE, '`indirizzo`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->indirizzo->Sortable = TRUE; // Allow sort
		$this->fields['indirizzo'] = &$this->indirizzo;

		// conformita_urbanistica
		$this->conformita_urbanistica = new cField('pratiche', 'pratiche', 'x_conformita_urbanistica', 'conformita_urbanistica', '`conformita_urbanistica`', '`conformita_urbanistica`', 19, -1, FALSE, '`conformita_urbanistica`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'RADIO');
		$this->conformita_urbanistica->Sortable = TRUE; // Allow sort
		$this->conformita_urbanistica->OptionCount = 2;
		$this->conformita_urbanistica->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['conformita_urbanistica'] = &$this->conformita_urbanistica;

		// conformita_catastale
		$this->conformita_catastale = new cField('pratiche', 'pratiche', 'x_conformita_catastale', 'conformita_catastale', '`conformita_catastale`', '`conformita_catastale`', 19, -1, FALSE, '`conformita_catastale`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'RADIO');
		$this->conformita_catastale->Sortable = TRUE; // Allow sort
		$this->conformita_catastale->OptionCount = 2;
		$this->conformita_catastale->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['conformita_catastale'] = &$this->conformita_catastale;

		// abitabilita
		$this->abitabilita = new cField('pratiche', 'pratiche', 'x_abitabilita', 'abitabilita', '`abitabilita`', '`abitabilita`', 19, -1, FALSE, '`abitabilita`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'RADIO');
		$this->abitabilita->Sortable = TRUE; // Allow sort
		$this->abitabilita->OptionCount = 2;
		$this->abitabilita->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['abitabilita'] = &$this->abitabilita;

		// valore_rif_imposte
		$this->valore_rif_imposte = new cField('pratiche', 'pratiche', 'x_valore_rif_imposte', 'valore_rif_imposte', '`valore_rif_imposte`', '`valore_rif_imposte`', 200, -1, FALSE, '`valore_rif_imposte`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->valore_rif_imposte->Sortable = TRUE; // Allow sort
		$this->fields['valore_rif_imposte'] = &$this->valore_rif_imposte;

		// mq_appartamento
		$this->mq_appartamento = new cField('pratiche', 'pratiche', 'x_mq_appartamento', 'mq_appartamento', '`mq_appartamento`', '`mq_appartamento`', 2, -1, FALSE, '`mq_appartamento`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_appartamento->Sortable = TRUE; // Allow sort
		$this->mq_appartamento->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_appartamento'] = &$this->mq_appartamento;

		// mq_indipendente
		$this->mq_indipendente = new cField('pratiche', 'pratiche', 'x_mq_indipendente', 'mq_indipendente', '`mq_indipendente`', '`mq_indipendente`', 2, -1, FALSE, '`mq_indipendente`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_indipendente->Sortable = TRUE; // Allow sort
		$this->mq_indipendente->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_indipendente'] = &$this->mq_indipendente;

		// mq_semi_indipendente
		$this->mq_semi_indipendente = new cField('pratiche', 'pratiche', 'x_mq_semi_indipendente', 'mq_semi_indipendente', '`mq_semi_indipendente`', '`mq_semi_indipendente`', 2, -1, FALSE, '`mq_semi_indipendente`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_semi_indipendente->Sortable = TRUE; // Allow sort
		$this->mq_semi_indipendente->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_semi_indipendente'] = &$this->mq_semi_indipendente;

		// mq_negozio
		$this->mq_negozio = new cField('pratiche', 'pratiche', 'x_mq_negozio', 'mq_negozio', '`mq_negozio`', '`mq_negozio`', 2, -1, FALSE, '`mq_negozio`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_negozio->Sortable = TRUE; // Allow sort
		$this->mq_negozio->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_negozio'] = &$this->mq_negozio;

		// mq_capannone
		$this->mq_capannone = new cField('pratiche', 'pratiche', 'x_mq_capannone', 'mq_capannone', '`mq_capannone`', '`mq_capannone`', 2, -1, FALSE, '`mq_capannone`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_capannone->Sortable = TRUE; // Allow sort
		$this->mq_capannone->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_capannone'] = &$this->mq_capannone;

		// mq_magazzino
		$this->mq_magazzino = new cField('pratiche', 'pratiche', 'x_mq_magazzino', 'mq_magazzino', '`mq_magazzino`', '`mq_magazzino`', 2, -1, FALSE, '`mq_magazzino`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_magazzino->Sortable = TRUE; // Allow sort
		$this->mq_magazzino->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_magazzino'] = &$this->mq_magazzino;

		// mq_ufficio
		$this->mq_ufficio = new cField('pratiche', 'pratiche', 'x_mq_ufficio', 'mq_ufficio', '`mq_ufficio`', '`mq_ufficio`', 2, -1, FALSE, '`mq_ufficio`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_ufficio->Sortable = TRUE; // Allow sort
		$this->mq_ufficio->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_ufficio'] = &$this->mq_ufficio;

		// mq_piano_terra
		$this->mq_piano_terra = new cField('pratiche', 'pratiche', 'x_mq_piano_terra', 'mq_piano_terra', '`mq_piano_terra`', '`mq_piano_terra`', 2, -1, FALSE, '`mq_piano_terra`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_piano_terra->Sortable = TRUE; // Allow sort
		$this->mq_piano_terra->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_piano_terra'] = &$this->mq_piano_terra;

		// mq_piano_primo
		$this->mq_piano_primo = new cField('pratiche', 'pratiche', 'x_mq_piano_primo', 'mq_piano_primo', '`mq_piano_primo`', '`mq_piano_primo`', 2, -1, FALSE, '`mq_piano_primo`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_piano_primo->Sortable = TRUE; // Allow sort
		$this->mq_piano_primo->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_piano_primo'] = &$this->mq_piano_primo;

		// mq_piano_secondo
		$this->mq_piano_secondo = new cField('pratiche', 'pratiche', 'x_mq_piano_secondo', 'mq_piano_secondo', '`mq_piano_secondo`', '`mq_piano_secondo`', 2, -1, FALSE, '`mq_piano_secondo`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_piano_secondo->Sortable = TRUE; // Allow sort
		$this->mq_piano_secondo->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_piano_secondo'] = &$this->mq_piano_secondo;

		// mq_garage
		$this->mq_garage = new cField('pratiche', 'pratiche', 'x_mq_garage', 'mq_garage', '`mq_garage`', '`mq_garage`', 2, -1, FALSE, '`mq_garage`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_garage->Sortable = TRUE; // Allow sort
		$this->mq_garage->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_garage'] = &$this->mq_garage;

		// mq_cantina
		$this->mq_cantina = new cField('pratiche', 'pratiche', 'x_mq_cantina', 'mq_cantina', '`mq_cantina`', '`mq_cantina`', 2, -1, FALSE, '`mq_cantina`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_cantina->Sortable = TRUE; // Allow sort
		$this->mq_cantina->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_cantina'] = &$this->mq_cantina;

		// mq_soffitta_mansarda
		$this->mq_soffitta_mansarda = new cField('pratiche', 'pratiche', 'x_mq_soffitta_mansarda', 'mq_soffitta_mansarda', '`mq_soffitta_mansarda`', '`mq_soffitta_mansarda`', 2, -1, FALSE, '`mq_soffitta_mansarda`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_soffitta_mansarda->Sortable = TRUE; // Allow sort
		$this->mq_soffitta_mansarda->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_soffitta_mansarda'] = &$this->mq_soffitta_mansarda;

		// mq_terreno_giardino
		$this->mq_terreno_giardino = new cField('pratiche', 'pratiche', 'x_mq_terreno_giardino', 'mq_terreno_giardino', '`mq_terreno_giardino`', '`mq_terreno_giardino`', 2, -1, FALSE, '`mq_terreno_giardino`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_terreno_giardino->Sortable = TRUE; // Allow sort
		$this->mq_terreno_giardino->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_terreno_giardino'] = &$this->mq_terreno_giardino;

		// mq_terrazzi_balconi
		$this->mq_terrazzi_balconi = new cField('pratiche', 'pratiche', 'x_mq_terrazzi_balconi', 'mq_terrazzi_balconi', '`mq_terrazzi_balconi`', '`mq_terrazzi_balconi`', 2, -1, FALSE, '`mq_terrazzi_balconi`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_terrazzi_balconi->Sortable = TRUE; // Allow sort
		$this->mq_terrazzi_balconi->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_terrazzi_balconi'] = &$this->mq_terrazzi_balconi;

		// mq_taverna
		$this->mq_taverna = new cField('pratiche', 'pratiche', 'x_mq_taverna', 'mq_taverna', '`mq_taverna`', '`mq_taverna`', 2, -1, FALSE, '`mq_taverna`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_taverna->Sortable = TRUE; // Allow sort
		$this->mq_taverna->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_taverna'] = &$this->mq_taverna;

		// mq_soppalco
		$this->mq_soppalco = new cField('pratiche', 'pratiche', 'x_mq_soppalco', 'mq_soppalco', '`mq_soppalco`', '`mq_soppalco`', 2, -1, FALSE, '`mq_soppalco`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_soppalco->Sortable = TRUE; // Allow sort
		$this->mq_soppalco->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_soppalco'] = &$this->mq_soppalco;

		// mq_campo_libero_testo
		$this->mq_campo_libero_testo = new cField('pratiche', 'pratiche', 'x_mq_campo_libero_testo', 'mq_campo_libero_testo', '`mq_campo_libero_testo`', '`mq_campo_libero_testo`', 2, -1, FALSE, '`mq_campo_libero_testo`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_campo_libero_testo->Sortable = TRUE; // Allow sort
		$this->mq_campo_libero_testo->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_campo_libero_testo'] = &$this->mq_campo_libero_testo;

		// mq_campo_libero
		$this->mq_campo_libero = new cField('pratiche', 'pratiche', 'x_mq_campo_libero', 'mq_campo_libero', '`mq_campo_libero`', '`mq_campo_libero`', 2, -1, FALSE, '`mq_campo_libero`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->mq_campo_libero->Sortable = TRUE; // Allow sort
		$this->mq_campo_libero->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['mq_campo_libero'] = &$this->mq_campo_libero;

		// atto_provenienza
		$this->atto_provenienza = new cField('pratiche', 'pratiche', 'x_atto_provenienza', 'atto_provenienza', '`atto_provenienza`', '`atto_provenienza`', 16, -1, FALSE, '`atto_provenienza`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'RADIO');
		$this->atto_provenienza->Sortable = TRUE; // Allow sort
		$this->atto_provenienza->OptionCount = 2;
		$this->atto_provenienza->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['atto_provenienza'] = &$this->atto_provenienza;

		// classe_energetica
		$this->classe_energetica = new cField('pratiche', 'pratiche', 'x_classe_energetica', 'classe_energetica', '`classe_energetica`', '`classe_energetica`', 200, -1, FALSE, '`classe_energetica`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->classe_energetica->Sortable = TRUE; // Allow sort
		$this->fields['classe_energetica'] = &$this->classe_energetica;

		// eventuali_difformita_rilevate
		$this->eventuali_difformita_rilevate = new cField('pratiche', 'pratiche', 'x_eventuali_difformita_rilevate', 'eventuali_difformita_rilevate', '`eventuali_difformita_rilevate`', '`eventuali_difformita_rilevate`', 201, -1, FALSE, '`eventuali_difformita_rilevate`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXTAREA');
		$this->eventuali_difformita_rilevate->Sortable = TRUE; // Allow sort
		$this->fields['eventuali_difformita_rilevate'] = &$this->eventuali_difformita_rilevate;

		// soluzioni_proposte
		$this->soluzioni_proposte = new cField('pratiche', 'pratiche', 'x_soluzioni_proposte', 'soluzioni_proposte', '`soluzioni_proposte`', '`soluzioni_proposte`', 201, -1, FALSE, '`soluzioni_proposte`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXTAREA');
		$this->soluzioni_proposte->Sortable = TRUE; // Allow sort
		$this->fields['soluzioni_proposte'] = &$this->soluzioni_proposte;

		// note
		$this->note = new cField('pratiche', 'pratiche', 'x_note', 'note', '`note`', '`note`', 201, -1, FALSE, '`note`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXTAREA');
		$this->note->Sortable = TRUE; // Allow sort
		$this->fields['note'] = &$this->note;

		// tempo_stimato_rogito
		$this->tempo_stimato_rogito = new cField('pratiche', 'pratiche', 'x_tempo_stimato_rogito', 'tempo_stimato_rogito', '`tempo_stimato_rogito`', '`tempo_stimato_rogito`', 200, -1, FALSE, '`tempo_stimato_rogito`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->tempo_stimato_rogito->Sortable = TRUE; // Allow sort
		$this->fields['tempo_stimato_rogito'] = &$this->tempo_stimato_rogito;

		// created_at
		$this->created_at = new cField('pratiche', 'pratiche', 'x_created_at', 'created_at', '`created_at`', 'DATE_FORMAT(`created_at`, \'\')', 135, 2, FALSE, '`created_at`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->created_at->Sortable = TRUE; // Allow sort
		$this->created_at->FldDefaultErrMsg = str_replace("%s", $GLOBALS["EW_DATE_FORMAT"], $Language->Phrase("IncorrectDate"));
		$this->fields['created_at'] = &$this->created_at;

		// relazione_completa
		$this->relazione_completa = new cField('pratiche', 'pratiche', 'x_relazione_completa', 'relazione_completa', '`relazione_completa`', '`relazione_completa`', 19, -1, FALSE, '`relazione_completa`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'RADIO');
		$this->relazione_completa->Sortable = TRUE; // Allow sort
		$this->relazione_completa->OptionCount = 2;
		$this->relazione_completa->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['relazione_completa'] = &$this->relazione_completa;

		// data_completamento_relazione
		$this->data_completamento_relazione = new cField('pratiche', 'pratiche', 'x_data_completamento_relazione', 'data_completamento_relazione', '`data_completamento_relazione`', 'DATE_FORMAT(`data_completamento_relazione`, \'\')', 135, 0, FALSE, '`data_completamento_relazione`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->data_completamento_relazione->Sortable = TRUE; // Allow sort
		$this->data_completamento_relazione->FldDefaultErrMsg = str_replace("%s", $GLOBALS["EW_DATE_FORMAT"], $Language->Phrase("IncorrectDate"));
		$this->fields['data_completamento_relazione'] = &$this->data_completamento_relazione;

		// user_id
		$this->user_id = new cField('pratiche', 'pratiche', 'x_user_id', 'user_id', '`user_id`', '`user_id`', 19, -1, FALSE, '`user_id`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->user_id->Sortable = TRUE; // Allow sort
		$this->user_id->UsePleaseSelect = TRUE; // Use PleaseSelect by default
		$this->user_id->PleaseSelectText = $Language->Phrase("PleaseSelect"); // PleaseSelect text
		$this->user_id->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['user_id'] = &$this->user_id;

		// divisioni_id
		$this->divisioni_id = new cField('pratiche', 'pratiche', 'x_divisioni_id', 'divisioni_id', '`divisioni_id`', '`divisioni_id`', 19, -1, FALSE, '`divisioni_id`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->divisioni_id->Sortable = TRUE; // Allow sort
		$this->divisioni_id->UsePleaseSelect = TRUE; // Use PleaseSelect by default
		$this->divisioni_id->PleaseSelectText = $Language->Phrase("PleaseSelect"); // PleaseSelect text
		$this->divisioni_id->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['divisioni_id'] = &$this->divisioni_id;

		// updated_at
		$this->updated_at = new cField('pratiche', 'pratiche', 'x_updated_at', 'updated_at', '`updated_at`', 'DATE_FORMAT(`updated_at`, \'\')', 135, 0, FALSE, '`updated_at`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->updated_at->Sortable = TRUE; // Allow sort
		$this->updated_at->FldDefaultErrMsg = str_replace("%s", $GLOBALS["EW_DATE_FORMAT"], $Language->Phrase("IncorrectDate"));
		$this->fields['updated_at'] = &$this->updated_at;

		// deleted_at
		$this->deleted_at = new cField('pratiche', 'pratiche', 'x_deleted_at', 'deleted_at', '`deleted_at`', 'DATE_FORMAT(`deleted_at`, \'\')', 135, 0, FALSE, '`deleted_at`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->deleted_at->Sortable = TRUE; // Allow sort
		$this->deleted_at->FldDefaultErrMsg = str_replace("%s", $GLOBALS["EW_DATE_FORMAT"], $Language->Phrase("IncorrectDate"));
		$this->fields['deleted_at'] = &$this->deleted_at;
	}

	// Set Field Visibility
	function SetFieldVisibility($fldparm) {
		global $Security;
		return $this->$fldparm->Visible; // Returns original value
	}

	// Single column sort
	function UpdateSort(&$ofld) {
		if ($this->CurrentOrder == $ofld->FldName) {
			$sSortField = $ofld->FldExpression;
			$sLastSort = $ofld->getSort();
			if ($this->CurrentOrderType == "ASC" || $this->CurrentOrderType == "DESC") {
				$sThisSort = $this->CurrentOrderType;
			} else {
				$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			}
			$ofld->setSort($sThisSort);
			$this->setSessionOrderBy($sSortField . " " . $sThisSort); // Save to Session
		} else {
			$ofld->setSort("");
		}
	}

	// Current master table name
	function getCurrentMasterTable() {
		return @$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_MASTER_TABLE];
	}

	function setCurrentMasterTable($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_MASTER_TABLE] = $v;
	}

	// Session master WHERE clause
	function GetMasterFilter() {

		// Master filter
		$sMasterFilter = "";
		if ($this->getCurrentMasterTable() == "divisioni") {
			if ($this->divisioni_id->getSessionValue() <> "")
				$sMasterFilter .= "`id`=" . ew_QuotedValue($this->divisioni_id->getSessionValue(), EW_DATATYPE_NUMBER, "DB");
			else
				return "";
		}
		return $sMasterFilter;
	}

	// Session detail WHERE clause
	function GetDetailFilter() {

		// Detail filter
		$sDetailFilter = "";
		if ($this->getCurrentMasterTable() == "divisioni") {
			if ($this->divisioni_id->getSessionValue() <> "")
				$sDetailFilter .= "`divisioni_id`=" . ew_QuotedValue($this->divisioni_id->getSessionValue(), EW_DATATYPE_NUMBER, "DB");
			else
				return "";
		}
		return $sDetailFilter;
	}

	// Master filter
	function SqlMasterFilter_divisioni() {
		return "`id`=@id@";
	}

	// Detail filter
	function SqlDetailFilter_divisioni() {
		return "`divisioni_id`=@divisioni_id@";
	}

	// Current detail table name
	function getCurrentDetailTable() {
		return @$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_DETAIL_TABLE];
	}

	function setCurrentDetailTable($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_DETAIL_TABLE] = $v;
	}

	// Get detail url
	function GetDetailUrl() {

		// Detail url
		$sDetailUrl = "";
		if ($this->getCurrentDetailTable() == "rilievi_pratiche") {
			$sDetailUrl = $GLOBALS["rilievi_pratiche"]->GetListUrl() . "?" . EW_TABLE_SHOW_MASTER . "=" . $this->TableVar;
			$sDetailUrl .= "&fk_id=" . urlencode($this->id->CurrentValue);
		}
		if ($this->getCurrentDetailTable() == "documenti") {
			$sDetailUrl = $GLOBALS["documenti"]->GetListUrl() . "?" . EW_TABLE_SHOW_MASTER . "=" . $this->TableVar;
			$sDetailUrl .= "&fk_id=" . urlencode($this->id->CurrentValue);
		}
		if ($this->getCurrentDetailTable() == "documentiagenzie") {
			$sDetailUrl = "documentiagenzielist.php?" . EW_TABLE_SHOW_MASTER . "=" . $this->TableVar;
			$sDetailUrl .= "&fk_id=" . urlencode($this->id->CurrentValue);
		}
		if ($this->getCurrentDetailTable() == "rilievi_accessori_pratiche") {
			$sDetailUrl = $GLOBALS["rilievi_accessori_pratiche"]->GetListUrl() . "?" . EW_TABLE_SHOW_MASTER . "=" . $this->TableVar;
			$sDetailUrl .= "&fk_id=" . urlencode($this->id->CurrentValue);
		}
		if ($this->getCurrentDetailTable() == "rilievi_sintesi_pratiche") {
			$sDetailUrl = $GLOBALS["rilievi_sintesi_pratiche"]->GetListUrl() . "?" . EW_TABLE_SHOW_MASTER . "=" . $this->TableVar;
			$sDetailUrl .= "&fk_id=" . urlencode($this->id->CurrentValue);
		}
		if ($sDetailUrl == "") {
			$sDetailUrl = "pratichelist.php";
		}
		return $sDetailUrl;
	}

	// Table level SQL
	var $_SqlFrom = "";

	function getSqlFrom() { // From
		//return ($this->_SqlFrom <> "") ? $this->_SqlFrom : "`pratiche` LEFT JOIN proprietari as p ON (p.id=pratiche.proprietari_id)";
		return ($this->_SqlFrom <> "") ? $this->_SqlFrom : "`pratiche`";
	}

	function SqlFrom() { // For backward compatibility
		return $this->getSqlFrom();
	}

	function setSqlFrom($v) {
		$this->_SqlFrom = $v;
	}
	var $_SqlSelect = "";

	function getSqlSelect() { // Select
		//return ($this->_SqlSelect <> "") ? $this->_SqlSelect : "SELECT pratiche.*, p.nominativo as nominativo  FROM " . $this->getSqlFrom();
		return ($this->_SqlSelect <> "") ? $this->_SqlSelect : "SELECT *  FROM " . $this->getSqlFrom();
	}

	function SqlSelect() { // For backward compatibility
		return $this->getSqlSelect();
	}

	function setSqlSelect($v) {
		$this->_SqlSelect = $v;
	}
	var $_SqlWhere = "";

	function getSqlWhere()
	{ // Where
		$sWhere = ($this->_SqlWhere <> "") ? $this->_SqlWhere : "";
		if (CurrentUserLevel() == 3) {
			$this->TableFilter = (CurrentUserLevel() == 3 ? ' stati_pratiche_id = 1 AND agenzia_id = ' . CurrentUserId() : '');
			ew_AddFilter($sWhere, $this->TableFilter);
		} else {
			//aggiungo il filtro per ufficio
			$divisioni_id = ew_ExecuteScalar("SELECT divisioni_id FROM users WHERE id = '" . CurrentUserId() . "'");
			if ($divisioni_id != "") ew_AddFilter($sWhere, "pratiche.divisioni_id = '" . $divisioni_id . "'");
		}
		return $sWhere;
	}


	function SqlWhere() { // For backward compatibility
		return $this->getSqlWhere();
	}

	function setSqlWhere($v) {
		$this->_SqlWhere = $v;
	}
	var $_SqlGroupBy = "";

	function getSqlGroupBy() { // Group By
		return ($this->_SqlGroupBy <> "") ? $this->_SqlGroupBy : "";
	}

	function SqlGroupBy() { // For backward compatibility
		return $this->getSqlGroupBy();
	}

	function setSqlGroupBy($v) {
		$this->_SqlGroupBy = $v;
	}
	var $_SqlHaving = "";

	function getSqlHaving() { // Having
		return ($this->_SqlHaving <> "") ? $this->_SqlHaving : "";
	}

	function SqlHaving() { // For backward compatibility
		return $this->getSqlHaving();
	}

	function setSqlHaving($v) {
		$this->_SqlHaving = $v;
	}
	var $_SqlOrderBy = "";

	function getSqlOrderBy() { // Order By
		return ($this->_SqlOrderBy <> "") ? $this->_SqlOrderBy : "";
	}

	function SqlOrderBy() { // For backward compatibility
		return $this->getSqlOrderBy();
	}

	function setSqlOrderBy($v) {
		$this->_SqlOrderBy = $v;
	}

	// Apply User ID filters
	function ApplyUserIDFilters($sFilter) {
		return $sFilter;
	}

	// Check if User ID security allows view all
	function UserIDAllow($id = "") {
		$allow = EW_USER_ID_ALLOW;
		switch ($id) {
			case "add":
			case "copy":
			case "gridadd":
			case "register":
			case "addopt":
				return (($allow & 1) == 1);
			case "edit":
			case "gridedit":
			case "update":
			case "changepwd":
			case "forgotpwd":
				return (($allow & 4) == 4);
			case "delete":
				return (($allow & 2) == 2);
			case "view":
				return (($allow & 32) == 32);
			case "search":
				return (($allow & 64) == 64);
			default:
				return (($allow & 8) == 8);
		}
	}

	// Get SQL
	function GetSQL($where, $orderby) {
		return ew_BuildSelectSql($this->getSqlSelect(), $this->getSqlWhere(),
			$this->getSqlGroupBy(), $this->getSqlHaving(), $this->getSqlOrderBy(),
			$where, $orderby);
	}

	// Table SQL
	function SQL($disableOrderBy = false) {
		$sFilter = $this->CurrentFilter;
		$sFilter = $this->ApplyUserIDFilters($sFilter);
		$sSort = ($disableOrderBy? '' : $this->getSessionOrderBy());
		return ew_BuildSelectSql($this->getSqlSelect(), $this->getSqlWhere(),
			$this->getSqlGroupBy(), $this->getSqlHaving(), ($disableOrderBy? '' : $this->getSqlOrderBy()),
			$sFilter, $sSort);
	}

	// Table SQL with List page filter
	function SelectSQL() {
		$sFilter = $this->getSessionWhere();
		ew_AddFilter($sFilter, $this->CurrentFilter);
		$sFilter = $this->ApplyUserIDFilters($sFilter);
		$this->Recordset_Selecting($sFilter);
		$sSort = $this->getSessionOrderBy();
		return ew_BuildSelectSql($this->getSqlSelect(), $this->getSqlWhere(), $this->getSqlGroupBy(),
			$this->getSqlHaving(), $this->getSqlOrderBy(), $sFilter, $sSort);
	}

	// Get ORDER BY clause
	function GetOrderBy() {
		$sSort = $this->getSessionOrderBy();
		return ew_BuildSelectSql("", "", "", "", $this->getSqlOrderBy(), "", $sSort);
	}

	// Try to get record count
	function TryGetRecordCount($sSql) {
		$cnt = -1;
		if (($this->TableType == 'TABLE' || $this->TableType == 'VIEW' || $this->TableType == 'LINKTABLE') && preg_match("/^SELECT \* FROM/i", $sSql)) {
			$sSql = "SELECT COUNT(*) FROM" . preg_replace('/^SELECT\s([\s\S]+)?\*\sFROM/i', "", $sSql);
			$sOrderBy = $this->GetOrderBy();
			if (substr($sSql, strlen($sOrderBy) * -1) == $sOrderBy)
				$sSql = substr($sSql, 0, strlen($sSql) - strlen($sOrderBy)); // Remove ORDER BY clause
		} else {
			$sSql = "SELECT COUNT(*) FROM (" . $sSql . ") EW_COUNT_TABLE";
		}
		$conn = &$this->Connection();
		if ($rs = $conn->Execute($sSql)) {
			if (!$rs->EOF && $rs->FieldCount() > 0) {
				$cnt = $rs->fields[0];
				$rs->Close();
			}
		}
		return intval($cnt);
	}

	// Get record count based on filter (for detail record count in master table pages)
	function LoadRecordCount($sFilter) {
		$origFilter = $this->CurrentFilter;
		$this->CurrentFilter = $sFilter;
		$this->Recordset_Selecting($this->CurrentFilter);

		//$sSql = $this->SQL();
		$sSql = $this->GetSQL($this->CurrentFilter, "");
		$cnt = $this->TryGetRecordCount($sSql);
		if ($cnt == -1) {
			if ($rs = $this->LoadRs($this->CurrentFilter)) {
				$cnt = $rs->RecordCount();
				$rs->Close();
			}
		}
		$this->CurrentFilter = $origFilter;
		return intval($cnt);
	}

	// Get record count (for current List page)
	function SelectRecordCount() {
		$sSql = $this->SelectSQL();
		$cnt = $this->TryGetRecordCount($sSql);
		if ($cnt == -1) {
			$conn = &$this->Connection();
			if ($rs = $conn->Execute($sSql)) {
				$cnt = $rs->RecordCount();
				$rs->Close();
			}
		}
		return intval($cnt);
	}

	// INSERT statement
	function InsertSQL(&$rs) {
		$names = "";
		$values = "";
		foreach ($rs as $name => $value) {
			if (!isset($this->fields[$name]) || $this->fields[$name]->FldIsCustom)
				continue;
			$names .= $this->fields[$name]->FldExpression . ",";
			$values .= ew_QuotedValue($value, $this->fields[$name]->FldDataType, $this->DBID) . ",";
		}
		while (substr($names, -1) == ",")
			$names = substr($names, 0, -1);
		while (substr($values, -1) == ",")
			$values = substr($values, 0, -1);
		return "INSERT INTO " . $this->UpdateTable . " ($names) VALUES ($values)";
	}

	// Insert
	function Insert(&$rs) {
		$conn = &$this->Connection();
		return $conn->Execute($this->InsertSQL($rs));
	}

	// UPDATE statement
	function UpdateSQL(&$rs, $where = "", $curfilter = TRUE) {
		$sql = "UPDATE " . $this->UpdateTable . " SET ";
		foreach ($rs as $name => $value) {
			if (!isset($this->fields[$name]) || $this->fields[$name]->FldIsCustom)
				continue;
			$sql .= $this->fields[$name]->FldExpression . "=";
			$sql .= ew_QuotedValue($value, $this->fields[$name]->FldDataType, $this->DBID) . ",";
		}
		while (substr($sql, -1) == ",")
			$sql = substr($sql, 0, -1);
		$filter = ($curfilter) ? $this->CurrentFilter : "";
		if (is_array($where))
			$where = $this->ArrayToFilter($where);
		ew_AddFilter($filter, $where);
		if ($filter <> "")	$sql .= " WHERE " . $filter;
		return $sql;
	}

	// Update
	function Update(&$rs, $where = "", $rsold = NULL, $curfilter = TRUE) {
		$conn = &$this->Connection();

		// Cascade Update detail table 'rilievi_pratiche'
		$bCascadeUpdate = FALSE;
		$rscascade = array();
		if (!is_null($rsold) && (isset($rs['id']) && $rsold['id'] <> $rs['id'])) { // Update detail field 'pratiche_id'
			$bCascadeUpdate = TRUE;
			$rscascade['pratiche_id'] = $rs['id']; 
		}
		if ($bCascadeUpdate) {
			if (!isset($GLOBALS["rilievi_pratiche"])) $GLOBALS["rilievi_pratiche"] = new crilievi_pratiche();
			$rswrk = $GLOBALS["rilievi_pratiche"]->LoadRs("`pratiche_id` = " . ew_QuotedValue($rsold['id'], EW_DATATYPE_NUMBER, 'DB')); 
			while ($rswrk && !$rswrk->EOF) {
				$GLOBALS["rilievi_pratiche"]->Update($rscascade, "`pratiche_id` = " . ew_QuotedValue($rsold['id'], EW_DATATYPE_NUMBER, 'DB'), $rswrk->fields);
				$rswrk->MoveNext();
			}
		}

		// Cascade Update detail table 'documenti'
		$bCascadeUpdate = FALSE;
		$rscascade = array();
		if (!is_null($rsold) && (isset($rs['id']) && $rsold['id'] <> $rs['id'])) { // Update detail field 'pratiche_id'
			$bCascadeUpdate = TRUE;
			$rscascade['pratiche_id'] = $rs['id']; 
		}
		if ($bCascadeUpdate) {
			if (!isset($GLOBALS["documenti"])) $GLOBALS["documenti"] = new cdocumenti();
			$rswrk = $GLOBALS["documenti"]->LoadRs("`pratiche_id` = " . ew_QuotedValue($rsold['id'], EW_DATATYPE_NUMBER, 'DB')); 
			while ($rswrk && !$rswrk->EOF) {
				$GLOBALS["documenti"]->Update($rscascade, "`pratiche_id` = " . ew_QuotedValue($rsold['id'], EW_DATATYPE_NUMBER, 'DB'), $rswrk->fields);
				$rswrk->MoveNext();
			}
		}

		// Cascade Update detail table 'rilievi_accessori_pratiche'
		$bCascadeUpdate = FALSE;
		$rscascade = array();
		if (!is_null($rsold) && (isset($rs['id']) && $rsold['id'] <> $rs['id'])) { // Update detail field 'pratiche_id'
			$bCascadeUpdate = TRUE;
			$rscascade['pratiche_id'] = $rs['id']; 
		}
		if ($bCascadeUpdate) {
			if (!isset($GLOBALS["rilievi_accessori_pratiche"])) $GLOBALS["rilievi_accessori_pratiche"] = new crilievi_accessori_pratiche();
			$rswrk = $GLOBALS["rilievi_accessori_pratiche"]->LoadRs("`pratiche_id` = " . ew_QuotedValue($rsold['id'], EW_DATATYPE_NUMBER, 'DB')); 
			while ($rswrk && !$rswrk->EOF) {
				$GLOBALS["rilievi_accessori_pratiche"]->Update($rscascade, "`pratiche_id` = " . ew_QuotedValue($rsold['id'], EW_DATATYPE_NUMBER, 'DB'), $rswrk->fields);
				$rswrk->MoveNext();
			}
		}

		// Cascade Update detail table 'rilievi_sintesi_pratiche'
		$bCascadeUpdate = FALSE;
		$rscascade = array();
		if (!is_null($rsold) && (isset($rs['id']) && $rsold['id'] <> $rs['id'])) { // Update detail field 'pratiche_id'
			$bCascadeUpdate = TRUE;
			$rscascade['pratiche_id'] = $rs['id']; 
		}
		if ($bCascadeUpdate) {
			if (!isset($GLOBALS["rilievi_sintesi_pratiche"])) $GLOBALS["rilievi_sintesi_pratiche"] = new crilievi_sintesi_pratiche();
			$rswrk = $GLOBALS["rilievi_sintesi_pratiche"]->LoadRs("`pratiche_id` = " . ew_QuotedValue($rsold['id'], EW_DATATYPE_NUMBER, 'DB')); 
			while ($rswrk && !$rswrk->EOF) {
				$GLOBALS["rilievi_sintesi_pratiche"]->Update($rscascade, "`pratiche_id` = " . ew_QuotedValue($rsold['id'], EW_DATATYPE_NUMBER, 'DB'), $rswrk->fields);
				$rswrk->MoveNext();
			}
		}
		return $conn->Execute($this->UpdateSQL($rs, $where, $curfilter));
	}

	// DELETE statement
	function DeleteSQL(&$rs, $where = "", $curfilter = TRUE) {
		$sql = "DELETE FROM " . $this->UpdateTable . " WHERE ";
		if (is_array($where))
			$where = $this->ArrayToFilter($where);
		if ($rs) {
			if (array_key_exists('id', $rs))
				ew_AddFilter($where, ew_QuotedName('id', $this->DBID) . '=' . ew_QuotedValue($rs['id'], $this->id->FldDataType, $this->DBID));
		}
		$filter = ($curfilter) ? $this->CurrentFilter : "";
		ew_AddFilter($filter, $where);
		if ($filter <> "")
			$sql .= $filter;
		else
			$sql .= "0=1"; // Avoid delete
		return $sql;
	}

	// Delete
	function Delete(&$rs, $where = "", $curfilter = TRUE) {
		$conn = &$this->Connection();

		// Cascade delete detail table 'rilievi_pratiche'
		if (!isset($GLOBALS["rilievi_pratiche"])) $GLOBALS["rilievi_pratiche"] = new crilievi_pratiche();
		$rscascade = $GLOBALS["rilievi_pratiche"]->LoadRs("`pratiche_id` = " . ew_QuotedValue($rs['id'], EW_DATATYPE_NUMBER, "DB")); 
		while ($rscascade && !$rscascade->EOF) {
			$GLOBALS["rilievi_pratiche"]->Delete($rscascade->fields);
			$rscascade->MoveNext();
		}

		// Cascade delete detail table 'documenti'
		if (!isset($GLOBALS["documenti"])) $GLOBALS["documenti"] = new cdocumenti();
		$rscascade = $GLOBALS["documenti"]->LoadRs("`pratiche_id` = " . ew_QuotedValue($rs['id'], EW_DATATYPE_NUMBER, "DB")); 
		while ($rscascade && !$rscascade->EOF) {
			$GLOBALS["documenti"]->Delete($rscascade->fields);
			$rscascade->MoveNext();
		}

		// Cascade delete detail table 'rilievi_accessori_pratiche'
		if (!isset($GLOBALS["rilievi_accessori_pratiche"])) $GLOBALS["rilievi_accessori_pratiche"] = new crilievi_accessori_pratiche();
		$rscascade = $GLOBALS["rilievi_accessori_pratiche"]->LoadRs("`pratiche_id` = " . ew_QuotedValue($rs['id'], EW_DATATYPE_NUMBER, "DB")); 
		while ($rscascade && !$rscascade->EOF) {
			$GLOBALS["rilievi_accessori_pratiche"]->Delete($rscascade->fields);
			$rscascade->MoveNext();
		}

		// Cascade delete detail table 'rilievi_sintesi_pratiche'
		if (!isset($GLOBALS["rilievi_sintesi_pratiche"])) $GLOBALS["rilievi_sintesi_pratiche"] = new crilievi_sintesi_pratiche();
		$rscascade = $GLOBALS["rilievi_sintesi_pratiche"]->LoadRs("`pratiche_id` = " . ew_QuotedValue($rs['id'], EW_DATATYPE_NUMBER, "DB")); 
		while ($rscascade && !$rscascade->EOF) {
			$GLOBALS["rilievi_sintesi_pratiche"]->Delete($rscascade->fields);
			$rscascade->MoveNext();
		}
		return $conn->Execute($this->DeleteSQL($rs, $where, $curfilter));
	}

	// Key filter WHERE clause
	function SqlKeyFilter() {
		return " pratiche.id  = @id@";
	}

	// Key filter
	function KeyFilter() {
		$sKeyFilter = $this->SqlKeyFilter();
		if (!is_numeric($this->id->CurrentValue))
			$sKeyFilter = "0=1"; // Invalid key
		$sKeyFilter = str_replace("@id@", ew_AdjustSql($this->id->CurrentValue, $this->DBID), $sKeyFilter); // Replace key value
		return $sKeyFilter;
	}

	// Return page URL
	function getReturnUrl() {
		$name = EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_RETURN_URL;

		// Get referer URL automatically
		if (ew_ServerVar("HTTP_REFERER") <> "" && ew_ReferPage() <> ew_CurrentPage() && ew_ReferPage() <> "login.php") // Referer not same page or login page
			$_SESSION[$name] = ew_ServerVar("HTTP_REFERER"); // Save to Session
		if (@$_SESSION[$name] <> "") {
			return $_SESSION[$name];
		} else {
			return "pratichelist.php";
		}
	}

	function setReturnUrl($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_RETURN_URL] = $v;
	}

	// List URL
	function GetListUrl() {
		return "pratichelist.php";
	}

	// View URL
	function GetViewUrl($parm = "") {
		if ($parm <> "")
			$url = $this->KeyUrl("praticheview.php", $this->UrlParm($parm));
		else
			$url = $this->KeyUrl("praticheview.php", $this->UrlParm(EW_TABLE_SHOW_DETAIL . "="));
		return $this->AddMasterUrl($url);
	}

	// Add URL
	function GetAddUrl($parm = "") {
		if ($parm <> "")
			$url = "praticheadd.php?" . $this->UrlParm($parm);
		else
			$url = "praticheadd.php";
		return $this->AddMasterUrl($url);
	}

	// Edit URL
	function GetEditUrl($parm = "") {
		if ($parm <> "")
			$url = $this->KeyUrl("praticheedit.php", $this->UrlParm($parm));
		else
			$url = $this->KeyUrl("praticheedit.php", $this->UrlParm(EW_TABLE_SHOW_DETAIL . "="));
		return $this->AddMasterUrl($url);
	}

	// Inline edit URL
	function GetInlineEditUrl() {
		$url = $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=edit"));
		return $this->AddMasterUrl($url);
	}

	// Copy URL
	function GetCopyUrl($parm = "") {
		if ($parm <> "")
			$url = $this->KeyUrl("praticheadd.php", $this->UrlParm($parm));
		else
			$url = $this->KeyUrl("praticheadd.php", $this->UrlParm(EW_TABLE_SHOW_DETAIL . "="));
		return $this->AddMasterUrl($url);
	}

	// Inline copy URL
	function GetInlineCopyUrl() {
		$url = $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=copy"));
		return $this->AddMasterUrl($url);
	}

	// Delete URL
	function GetDeleteUrl() {
		return $this->KeyUrl("pratichedelete.php", $this->UrlParm());
	}

	// Add master url
	function AddMasterUrl($url) {
		if ($this->getCurrentMasterTable() == "divisioni" && strpos($url, EW_TABLE_SHOW_MASTER . "=") === FALSE) {
			$url .= (strpos($url, "?") !== FALSE ? "&" : "?") . EW_TABLE_SHOW_MASTER . "=" . $this->getCurrentMasterTable();
			$url .= "&fk_id=" . urlencode($this->divisioni_id->CurrentValue);
		}
		return $url;
	}

	function KeyToJson() {
		$json = "";
		$json .= "id:" . ew_VarToJson($this->id->CurrentValue, "number", "'");
		return "{" . $json . "}";
	}

	// Add key value to URL
	function KeyUrl($url, $parm = "") {
		$sUrl = $url . "?";
		if ($parm <> "") $sUrl .= $parm . "&";
		if (!is_null($this->id->CurrentValue)) {
			$sUrl .= "id=" . urlencode($this->id->CurrentValue);
		} else {
			return "javascript:ew_Alert(ewLanguage.Phrase('InvalidRecord'));";
		}
		return $sUrl;
	}

	// Sort URL
	function SortUrl(&$fld) {
		if ($this->CurrentAction <> "" || $this->Export <> "" ||
			in_array($fld->FldType, array(128, 204, 205))) { // Unsortable data type
				return "";
		} elseif ($fld->Sortable) {
			$sUrlParm = $this->UrlParm("order=" . urlencode($fld->FldName) . "&amp;ordertype=" . $fld->ReverseSort());
			return $this->AddMasterUrl(ew_CurrentPage() . "?" . $sUrlParm);
		} else {
			return "";
		}
	}

	// Get record keys from $_POST/$_GET/$_SESSION
	function GetRecordKeys() {
		global $EW_COMPOSITE_KEY_SEPARATOR;
		$arKeys = array();
		$arKey = array();
		if (isset($_POST["key_m"])) {
			$arKeys = ew_StripSlashes($_POST["key_m"]);
			$cnt = count($arKeys);
		} elseif (isset($_GET["key_m"])) {
			$arKeys = ew_StripSlashes($_GET["key_m"]);
			$cnt = count($arKeys);
		} elseif (!empty($_GET) || !empty($_POST)) {
			$isPost = ew_IsHttpPost();
			if ($isPost && isset($_POST["id"]))
				$arKeys[] = ew_StripSlashes($_POST["id"]);
			elseif (isset($_GET["id"]))
				$arKeys[] = ew_StripSlashes($_GET["id"]);
			else
				$arKeys = NULL; // Do not setup

			//return $arKeys; // Do not return yet, so the values will also be checked by the following code
		}

		// Check keys
		$ar = array();
		if (is_array($arKeys)) {
			foreach ($arKeys as $key) {
				if (!is_numeric($key))
					continue;
				$ar[] = $key;
			}
		}
		return $ar;
	}

	// Get key filter
	function GetKeyFilter() {
		$arKeys = $this->GetRecordKeys();
		$sKeyFilter = "";
		foreach ($arKeys as $key) {
			if ($sKeyFilter <> "") $sKeyFilter .= " OR ";
			$this->id->CurrentValue = $key;
			$sKeyFilter .= "(" . $this->KeyFilter() . ")";
		}
		return $sKeyFilter;
	}

	// Load rows based on filter
	function &LoadRs($sFilter) {

		// Set up filter (SQL WHERE clause) and get return SQL
		//$this->CurrentFilter = $sFilter;
		//$sSql = $this->SQL();

		$sSql = $this->GetSQL($sFilter, "");
		$conn = &$this->Connection();
		$rs = $conn->Execute($sSql);
		return $rs;
	}

	// Load row values from recordset
	function LoadListRowValues(&$rs) {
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

	// Render list row values
	function RenderListRow() {
		global $Security, $gsLanguage, $Language;

		// Call Row Rendering event
		$this->Row_Rendering();

   // Common render codes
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

		// Call Row Rendered event
		$this->Row_Rendered();
	}

	// Render edit row values
	function RenderEditRow() {
		global $Security, $gsLanguage, $Language;

		// Call Row Rendering event
		$this->Row_Rendering();

		// id
		$this->id->EditAttrs["class"] = "form-control";
		$this->id->EditCustomAttributes = "";
		$this->id->EditValue = $this->id->CurrentValue;
		$this->id->ViewCustomAttributes = "";

		// proprietari_id
		$this->proprietari_id->EditAttrs["class"] = "form-control";
		$this->proprietari_id->EditCustomAttributes = "";

		// stati_pratiche_id
		$this->stati_pratiche_id->EditAttrs["class"] = "form-control";
		$this->stati_pratiche_id->EditCustomAttributes = "";

		// agenzia_id
		$this->agenzia_id->EditAttrs["class"] = "form-control";
		$this->agenzia_id->EditCustomAttributes = "";

		// data_scadenza_mandato
		$this->data_scadenza_mandato->EditAttrs["class"] = "form-control";
		$this->data_scadenza_mandato->EditCustomAttributes = "";
		$this->data_scadenza_mandato->EditValue = ew_FormatDateTime($this->data_scadenza_mandato->CurrentValue, 8);
		$this->data_scadenza_mandato->PlaceHolder = ew_RemoveHtml($this->data_scadenza_mandato->FldCaption());

		// cod_regione
		$this->cod_regione->EditAttrs["class"] = "form-control";
		$this->cod_regione->EditCustomAttributes = "";

		// cod_provincia
		$this->cod_provincia->EditAttrs["class"] = "form-control";
		$this->cod_provincia->EditCustomAttributes = "";

		// cod_comune
		$this->cod_comune->EditAttrs["class"] = "form-control";
		$this->cod_comune->EditCustomAttributes = "";

		// indirizzo
		$this->indirizzo->EditAttrs["class"] = "form-control";
		$this->indirizzo->EditCustomAttributes = "";
		$this->indirizzo->EditValue = $this->indirizzo->CurrentValue;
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
		$this->valore_rif_imposte->EditValue = $this->valore_rif_imposte->CurrentValue;
		$this->valore_rif_imposte->PlaceHolder = ew_RemoveHtml($this->valore_rif_imposte->FldCaption());

		// mq_appartamento
		$this->mq_appartamento->EditAttrs["class"] = "form-control";
		$this->mq_appartamento->EditCustomAttributes = "";
		$this->mq_appartamento->EditValue = $this->mq_appartamento->CurrentValue;
		$this->mq_appartamento->PlaceHolder = ew_RemoveHtml($this->mq_appartamento->FldCaption());

		// mq_indipendente
		$this->mq_indipendente->EditAttrs["class"] = "form-control";
		$this->mq_indipendente->EditCustomAttributes = "";
		$this->mq_indipendente->EditValue = $this->mq_indipendente->CurrentValue;
		$this->mq_indipendente->PlaceHolder = ew_RemoveHtml($this->mq_indipendente->FldCaption());

		// mq_semi_indipendente
		$this->mq_semi_indipendente->EditAttrs["class"] = "form-control";
		$this->mq_semi_indipendente->EditCustomAttributes = "";
		$this->mq_semi_indipendente->EditValue = $this->mq_semi_indipendente->CurrentValue;
		$this->mq_semi_indipendente->PlaceHolder = ew_RemoveHtml($this->mq_semi_indipendente->FldCaption());

		// mq_negozio
		$this->mq_negozio->EditAttrs["class"] = "form-control";
		$this->mq_negozio->EditCustomAttributes = "";
		$this->mq_negozio->EditValue = $this->mq_negozio->CurrentValue;
		$this->mq_negozio->PlaceHolder = ew_RemoveHtml($this->mq_negozio->FldCaption());

		// mq_capannone
		$this->mq_capannone->EditAttrs["class"] = "form-control";
		$this->mq_capannone->EditCustomAttributes = "";
		$this->mq_capannone->EditValue = $this->mq_capannone->CurrentValue;
		$this->mq_capannone->PlaceHolder = ew_RemoveHtml($this->mq_capannone->FldCaption());

		// mq_magazzino
		$this->mq_magazzino->EditAttrs["class"] = "form-control";
		$this->mq_magazzino->EditCustomAttributes = "";
		$this->mq_magazzino->EditValue = $this->mq_magazzino->CurrentValue;
		$this->mq_magazzino->PlaceHolder = ew_RemoveHtml($this->mq_magazzino->FldCaption());

		// mq_ufficio
		$this->mq_ufficio->EditAttrs["class"] = "form-control";
		$this->mq_ufficio->EditCustomAttributes = "";
		$this->mq_ufficio->EditValue = $this->mq_ufficio->CurrentValue;
		$this->mq_ufficio->PlaceHolder = ew_RemoveHtml($this->mq_ufficio->FldCaption());

		// mq_piano_terra
		$this->mq_piano_terra->EditAttrs["class"] = "form-control";
		$this->mq_piano_terra->EditCustomAttributes = "";
		$this->mq_piano_terra->EditValue = $this->mq_piano_terra->CurrentValue;
		$this->mq_piano_terra->PlaceHolder = ew_RemoveHtml($this->mq_piano_terra->FldCaption());

		// mq_piano_primo
		$this->mq_piano_primo->EditAttrs["class"] = "form-control";
		$this->mq_piano_primo->EditCustomAttributes = "";
		$this->mq_piano_primo->EditValue = $this->mq_piano_primo->CurrentValue;
		$this->mq_piano_primo->PlaceHolder = ew_RemoveHtml($this->mq_piano_primo->FldCaption());

		// mq_piano_secondo
		$this->mq_piano_secondo->EditAttrs["class"] = "form-control";
		$this->mq_piano_secondo->EditCustomAttributes = "";
		$this->mq_piano_secondo->EditValue = $this->mq_piano_secondo->CurrentValue;
		$this->mq_piano_secondo->PlaceHolder = ew_RemoveHtml($this->mq_piano_secondo->FldCaption());

		// mq_garage
		$this->mq_garage->EditAttrs["class"] = "form-control";
		$this->mq_garage->EditCustomAttributes = "";
		$this->mq_garage->EditValue = $this->mq_garage->CurrentValue;
		$this->mq_garage->PlaceHolder = ew_RemoveHtml($this->mq_garage->FldCaption());

		// mq_cantina
		$this->mq_cantina->EditAttrs["class"] = "form-control";
		$this->mq_cantina->EditCustomAttributes = "";
		$this->mq_cantina->EditValue = $this->mq_cantina->CurrentValue;
		$this->mq_cantina->PlaceHolder = ew_RemoveHtml($this->mq_cantina->FldCaption());

		// mq_soffitta_mansarda
		$this->mq_soffitta_mansarda->EditAttrs["class"] = "form-control";
		$this->mq_soffitta_mansarda->EditCustomAttributes = "";
		$this->mq_soffitta_mansarda->EditValue = $this->mq_soffitta_mansarda->CurrentValue;
		$this->mq_soffitta_mansarda->PlaceHolder = ew_RemoveHtml($this->mq_soffitta_mansarda->FldCaption());

		// mq_terreno_giardino
		$this->mq_terreno_giardino->EditAttrs["class"] = "form-control";
		$this->mq_terreno_giardino->EditCustomAttributes = "";
		$this->mq_terreno_giardino->EditValue = $this->mq_terreno_giardino->CurrentValue;
		$this->mq_terreno_giardino->PlaceHolder = ew_RemoveHtml($this->mq_terreno_giardino->FldCaption());

		// mq_terrazzi_balconi
		$this->mq_terrazzi_balconi->EditAttrs["class"] = "form-control";
		$this->mq_terrazzi_balconi->EditCustomAttributes = "";
		$this->mq_terrazzi_balconi->EditValue = $this->mq_terrazzi_balconi->CurrentValue;
		$this->mq_terrazzi_balconi->PlaceHolder = ew_RemoveHtml($this->mq_terrazzi_balconi->FldCaption());

		// mq_taverna
		$this->mq_taverna->EditAttrs["class"] = "form-control";
		$this->mq_taverna->EditCustomAttributes = "";
		$this->mq_taverna->EditValue = $this->mq_taverna->CurrentValue;
		$this->mq_taverna->PlaceHolder = ew_RemoveHtml($this->mq_taverna->FldCaption());

		// mq_soppalco
		$this->mq_soppalco->EditAttrs["class"] = "form-control";
		$this->mq_soppalco->EditCustomAttributes = "";
		$this->mq_soppalco->EditValue = $this->mq_soppalco->CurrentValue;
		$this->mq_soppalco->PlaceHolder = ew_RemoveHtml($this->mq_soppalco->FldCaption());

		// mq_campo_libero_testo
		$this->mq_campo_libero_testo->EditAttrs["class"] = "form-control";
		$this->mq_campo_libero_testo->EditCustomAttributes = "";
		$this->mq_campo_libero_testo->EditValue = $this->mq_campo_libero_testo->CurrentValue;
		$this->mq_campo_libero_testo->PlaceHolder = ew_RemoveHtml($this->mq_campo_libero_testo->FldCaption());

		// mq_campo_libero
		$this->mq_campo_libero->EditAttrs["class"] = "form-control";
		$this->mq_campo_libero->EditCustomAttributes = "";
		$this->mq_campo_libero->EditValue = $this->mq_campo_libero->CurrentValue;
		$this->mq_campo_libero->PlaceHolder = ew_RemoveHtml($this->mq_campo_libero->FldCaption());

		// atto_provenienza
		$this->atto_provenienza->EditCustomAttributes = "";
		$this->atto_provenienza->EditValue = $this->atto_provenienza->Options(FALSE);

		// classe_energetica
		$this->classe_energetica->EditAttrs["class"] = "form-control";
		$this->classe_energetica->EditCustomAttributes = "";
		$this->classe_energetica->EditValue = $this->classe_energetica->CurrentValue;
		$this->classe_energetica->PlaceHolder = ew_RemoveHtml($this->classe_energetica->FldCaption());

		// eventuali_difformita_rilevate
		$this->eventuali_difformita_rilevate->EditAttrs["class"] = "form-control";
		$this->eventuali_difformita_rilevate->EditCustomAttributes = "";
		$this->eventuali_difformita_rilevate->EditValue = $this->eventuali_difformita_rilevate->CurrentValue;
		$this->eventuali_difformita_rilevate->PlaceHolder = ew_RemoveHtml($this->eventuali_difformita_rilevate->FldCaption());

		// soluzioni_proposte
		$this->soluzioni_proposte->EditAttrs["class"] = "form-control";
		$this->soluzioni_proposte->EditCustomAttributes = "";
		$this->soluzioni_proposte->EditValue = $this->soluzioni_proposte->CurrentValue;
		$this->soluzioni_proposte->PlaceHolder = ew_RemoveHtml($this->soluzioni_proposte->FldCaption());

		// note
		$this->note->EditAttrs["class"] = "form-control";
		$this->note->EditCustomAttributes = "";
		$this->note->EditValue = $this->note->CurrentValue;
		$this->note->PlaceHolder = ew_RemoveHtml($this->note->FldCaption());

		// tempo_stimato_rogito
		$this->tempo_stimato_rogito->EditAttrs["class"] = "form-control";
		$this->tempo_stimato_rogito->EditCustomAttributes = "";
		$this->tempo_stimato_rogito->EditValue = $this->tempo_stimato_rogito->CurrentValue;
		$this->tempo_stimato_rogito->PlaceHolder = ew_RemoveHtml($this->tempo_stimato_rogito->FldCaption());

		// created_at
		$this->created_at->EditAttrs["class"] = "form-control";
		$this->created_at->EditCustomAttributes = "";
		$this->created_at->EditValue = ew_FormatDateTime($this->created_at->CurrentValue, 2);
		$this->created_at->PlaceHolder = ew_RemoveHtml($this->created_at->FldCaption());

		// relazione_completa
		$this->relazione_completa->EditCustomAttributes = "";
		$this->relazione_completa->EditValue = $this->relazione_completa->Options(FALSE);

		// data_completamento_relazione
		$this->data_completamento_relazione->EditAttrs["class"] = "form-control";
		$this->data_completamento_relazione->EditCustomAttributes = "";
		$this->data_completamento_relazione->EditValue = ew_FormatDateTime($this->data_completamento_relazione->CurrentValue, 8);
		$this->data_completamento_relazione->PlaceHolder = ew_RemoveHtml($this->data_completamento_relazione->FldCaption());

		// user_id
		$this->user_id->EditAttrs["class"] = "form-control";
		$this->user_id->EditCustomAttributes = "";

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
		}

		// updated_at
		$this->updated_at->EditAttrs["class"] = "form-control";
		$this->updated_at->EditCustomAttributes = "";
		$this->updated_at->EditValue = ew_FormatDateTime($this->updated_at->CurrentValue, 8);
		$this->updated_at->PlaceHolder = ew_RemoveHtml($this->updated_at->FldCaption());

		// deleted_at
		$this->deleted_at->EditAttrs["class"] = "form-control";
		$this->deleted_at->EditCustomAttributes = "";
		$this->deleted_at->EditValue = ew_FormatDateTime($this->deleted_at->CurrentValue, 8);
		$this->deleted_at->PlaceHolder = ew_RemoveHtml($this->deleted_at->FldCaption());

		// Call Row Rendered event
		$this->Row_Rendered();
	}

	// Aggregate list row values
	function AggregateListRowValues() {
	}

	// Aggregate list row (for rendering)
	function AggregateListRow() {

		// Call Row Rendered event
		$this->Row_Rendered();
	}
	var $ExportDoc;

	// Export data in HTML/CSV/Word/Excel/Email/PDF format
	function ExportDocument(&$Doc, &$Recordset, $StartRec, $StopRec, $ExportPageType = "") {
		if (!$Recordset || !$Doc)
			return;
		if (!$Doc->ExportCustom) {

			// Write header
			$Doc->ExportTableHeader();
			if ($Doc->Horizontal) { // Horizontal format, write header
				$Doc->BeginExportRow();
				if ($ExportPageType == "view") {
					if ($this->id->Exportable) $Doc->ExportCaption($this->id);
					if ($this->proprietari_id->Exportable) $Doc->ExportCaption($this->proprietari_id);
					if ($this->stati_pratiche_id->Exportable) $Doc->ExportCaption($this->stati_pratiche_id);
					if ($this->agenzia_id->Exportable) $Doc->ExportCaption($this->agenzia_id);
					if ($this->data_scadenza_mandato->Exportable) $Doc->ExportCaption($this->data_scadenza_mandato);
					if ($this->cod_regione->Exportable) $Doc->ExportCaption($this->cod_regione);
					if ($this->cod_provincia->Exportable) $Doc->ExportCaption($this->cod_provincia);
					if ($this->cod_comune->Exportable) $Doc->ExportCaption($this->cod_comune);
					if ($this->indirizzo->Exportable) $Doc->ExportCaption($this->indirizzo);
					if ($this->conformita_urbanistica->Exportable) $Doc->ExportCaption($this->conformita_urbanistica);
					if ($this->conformita_catastale->Exportable) $Doc->ExportCaption($this->conformita_catastale);
					if ($this->abitabilita->Exportable) $Doc->ExportCaption($this->abitabilita);
					if ($this->valore_rif_imposte->Exportable) $Doc->ExportCaption($this->valore_rif_imposte);
					if ($this->mq_appartamento->Exportable) $Doc->ExportCaption($this->mq_appartamento);
					if ($this->mq_indipendente->Exportable) $Doc->ExportCaption($this->mq_indipendente);
					if ($this->mq_semi_indipendente->Exportable) $Doc->ExportCaption($this->mq_semi_indipendente);
					if ($this->mq_negozio->Exportable) $Doc->ExportCaption($this->mq_negozio);
					if ($this->mq_capannone->Exportable) $Doc->ExportCaption($this->mq_capannone);
					if ($this->mq_magazzino->Exportable) $Doc->ExportCaption($this->mq_magazzino);
					if ($this->mq_ufficio->Exportable) $Doc->ExportCaption($this->mq_ufficio);
					if ($this->mq_piano_terra->Exportable) $Doc->ExportCaption($this->mq_piano_terra);
					if ($this->mq_piano_primo->Exportable) $Doc->ExportCaption($this->mq_piano_primo);
					if ($this->mq_piano_secondo->Exportable) $Doc->ExportCaption($this->mq_piano_secondo);
					if ($this->mq_garage->Exportable) $Doc->ExportCaption($this->mq_garage);
					if ($this->mq_cantina->Exportable) $Doc->ExportCaption($this->mq_cantina);
					if ($this->mq_soffitta_mansarda->Exportable) $Doc->ExportCaption($this->mq_soffitta_mansarda);
					if ($this->mq_terreno_giardino->Exportable) $Doc->ExportCaption($this->mq_terreno_giardino);
					if ($this->mq_terrazzi_balconi->Exportable) $Doc->ExportCaption($this->mq_terrazzi_balconi);
					if ($this->mq_taverna->Exportable) $Doc->ExportCaption($this->mq_taverna);
					if ($this->mq_soppalco->Exportable) $Doc->ExportCaption($this->mq_soppalco);
					if ($this->mq_campo_libero_testo->Exportable) $Doc->ExportCaption($this->mq_campo_libero_testo);
					if ($this->mq_campo_libero->Exportable) $Doc->ExportCaption($this->mq_campo_libero);
					if ($this->atto_provenienza->Exportable) $Doc->ExportCaption($this->atto_provenienza);
					if ($this->classe_energetica->Exportable) $Doc->ExportCaption($this->classe_energetica);
					if ($this->eventuali_difformita_rilevate->Exportable) $Doc->ExportCaption($this->eventuali_difformita_rilevate);
					if ($this->soluzioni_proposte->Exportable) $Doc->ExportCaption($this->soluzioni_proposte);
					if ($this->note->Exportable) $Doc->ExportCaption($this->note);
					if ($this->tempo_stimato_rogito->Exportable) $Doc->ExportCaption($this->tempo_stimato_rogito);
					if ($this->created_at->Exportable) $Doc->ExportCaption($this->created_at);
					if ($this->relazione_completa->Exportable) $Doc->ExportCaption($this->relazione_completa);
					if ($this->data_completamento_relazione->Exportable) $Doc->ExportCaption($this->data_completamento_relazione);
					if ($this->user_id->Exportable) $Doc->ExportCaption($this->user_id);
					if ($this->divisioni_id->Exportable) $Doc->ExportCaption($this->divisioni_id);
					if ($this->updated_at->Exportable) $Doc->ExportCaption($this->updated_at);
					if ($this->deleted_at->Exportable) $Doc->ExportCaption($this->deleted_at);
				} else {
					if ($this->id->Exportable) $Doc->ExportCaption($this->id);
					if ($this->proprietari_id->Exportable) $Doc->ExportCaption($this->proprietari_id);
					if ($this->stati_pratiche_id->Exportable) $Doc->ExportCaption($this->stati_pratiche_id);
					if ($this->agenzia_id->Exportable) $Doc->ExportCaption($this->agenzia_id);
					if ($this->data_scadenza_mandato->Exportable) $Doc->ExportCaption($this->data_scadenza_mandato);
					if ($this->cod_regione->Exportable) $Doc->ExportCaption($this->cod_regione);
					if ($this->cod_provincia->Exportable) $Doc->ExportCaption($this->cod_provincia);
					if ($this->cod_comune->Exportable) $Doc->ExportCaption($this->cod_comune);
					if ($this->indirizzo->Exportable) $Doc->ExportCaption($this->indirizzo);
					if ($this->conformita_urbanistica->Exportable) $Doc->ExportCaption($this->conformita_urbanistica);
					if ($this->conformita_catastale->Exportable) $Doc->ExportCaption($this->conformita_catastale);
					if ($this->abitabilita->Exportable) $Doc->ExportCaption($this->abitabilita);
					if ($this->valore_rif_imposte->Exportable) $Doc->ExportCaption($this->valore_rif_imposte);
					if ($this->mq_appartamento->Exportable) $Doc->ExportCaption($this->mq_appartamento);
					if ($this->mq_indipendente->Exportable) $Doc->ExportCaption($this->mq_indipendente);
					if ($this->mq_semi_indipendente->Exportable) $Doc->ExportCaption($this->mq_semi_indipendente);
					if ($this->mq_negozio->Exportable) $Doc->ExportCaption($this->mq_negozio);
					if ($this->mq_capannone->Exportable) $Doc->ExportCaption($this->mq_capannone);
					if ($this->mq_magazzino->Exportable) $Doc->ExportCaption($this->mq_magazzino);
					if ($this->mq_ufficio->Exportable) $Doc->ExportCaption($this->mq_ufficio);
					if ($this->mq_piano_terra->Exportable) $Doc->ExportCaption($this->mq_piano_terra);
					if ($this->mq_piano_primo->Exportable) $Doc->ExportCaption($this->mq_piano_primo);
					if ($this->mq_piano_secondo->Exportable) $Doc->ExportCaption($this->mq_piano_secondo);
					if ($this->mq_garage->Exportable) $Doc->ExportCaption($this->mq_garage);
					if ($this->mq_cantina->Exportable) $Doc->ExportCaption($this->mq_cantina);
					if ($this->mq_soffitta_mansarda->Exportable) $Doc->ExportCaption($this->mq_soffitta_mansarda);
					if ($this->mq_terreno_giardino->Exportable) $Doc->ExportCaption($this->mq_terreno_giardino);
					if ($this->mq_terrazzi_balconi->Exportable) $Doc->ExportCaption($this->mq_terrazzi_balconi);
					if ($this->mq_taverna->Exportable) $Doc->ExportCaption($this->mq_taverna);
					if ($this->mq_soppalco->Exportable) $Doc->ExportCaption($this->mq_soppalco);
					if ($this->mq_campo_libero_testo->Exportable) $Doc->ExportCaption($this->mq_campo_libero_testo);
					if ($this->mq_campo_libero->Exportable) $Doc->ExportCaption($this->mq_campo_libero);
					if ($this->atto_provenienza->Exportable) $Doc->ExportCaption($this->atto_provenienza);
					if ($this->classe_energetica->Exportable) $Doc->ExportCaption($this->classe_energetica);
					if ($this->tempo_stimato_rogito->Exportable) $Doc->ExportCaption($this->tempo_stimato_rogito);
					if ($this->created_at->Exportable) $Doc->ExportCaption($this->created_at);
					if ($this->relazione_completa->Exportable) $Doc->ExportCaption($this->relazione_completa);
					if ($this->data_completamento_relazione->Exportable) $Doc->ExportCaption($this->data_completamento_relazione);
					if ($this->user_id->Exportable) $Doc->ExportCaption($this->user_id);
					if ($this->divisioni_id->Exportable) $Doc->ExportCaption($this->divisioni_id);
					if ($this->updated_at->Exportable) $Doc->ExportCaption($this->updated_at);
					if ($this->deleted_at->Exportable) $Doc->ExportCaption($this->deleted_at);
				}
				$Doc->EndExportRow();
			}
		}

		// Move to first record
		$RecCnt = $StartRec - 1;
		if (!$Recordset->EOF) {
			$Recordset->MoveFirst();
			if ($StartRec > 1)
				$Recordset->Move($StartRec - 1);
		}
		while (!$Recordset->EOF && $RecCnt < $StopRec) {
			$RecCnt++;
			if (intval($RecCnt) >= intval($StartRec)) {
				$RowCnt = intval($RecCnt) - intval($StartRec) + 1;

				// Page break
				if ($this->ExportPageBreakCount > 0) {
					if ($RowCnt > 1 && ($RowCnt - 1) % $this->ExportPageBreakCount == 0)
						$Doc->ExportPageBreak();
				}
				$this->LoadListRowValues($Recordset);

				// Render row
				$this->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->ResetAttrs();
				$this->RenderListRow();
				if (!$Doc->ExportCustom) {
					$Doc->BeginExportRow($RowCnt); // Allow CSS styles if enabled
					if ($ExportPageType == "view") {
						if ($this->id->Exportable) $Doc->ExportField($this->id);
						if ($this->proprietari_id->Exportable) $Doc->ExportField($this->proprietari_id);
						if ($this->stati_pratiche_id->Exportable) $Doc->ExportField($this->stati_pratiche_id);
						if ($this->agenzia_id->Exportable) $Doc->ExportField($this->agenzia_id);
						if ($this->data_scadenza_mandato->Exportable) $Doc->ExportField($this->data_scadenza_mandato);
						if ($this->cod_regione->Exportable) $Doc->ExportField($this->cod_regione);
						if ($this->cod_provincia->Exportable) $Doc->ExportField($this->cod_provincia);
						if ($this->cod_comune->Exportable) $Doc->ExportField($this->cod_comune);
						if ($this->indirizzo->Exportable) $Doc->ExportField($this->indirizzo);
						if ($this->conformita_urbanistica->Exportable) $Doc->ExportField($this->conformita_urbanistica);
						if ($this->conformita_catastale->Exportable) $Doc->ExportField($this->conformita_catastale);
						if ($this->abitabilita->Exportable) $Doc->ExportField($this->abitabilita);
						if ($this->valore_rif_imposte->Exportable) $Doc->ExportField($this->valore_rif_imposte);
						if ($this->mq_appartamento->Exportable) $Doc->ExportField($this->mq_appartamento);
						if ($this->mq_indipendente->Exportable) $Doc->ExportField($this->mq_indipendente);
						if ($this->mq_semi_indipendente->Exportable) $Doc->ExportField($this->mq_semi_indipendente);
						if ($this->mq_negozio->Exportable) $Doc->ExportField($this->mq_negozio);
						if ($this->mq_capannone->Exportable) $Doc->ExportField($this->mq_capannone);
						if ($this->mq_magazzino->Exportable) $Doc->ExportField($this->mq_magazzino);
						if ($this->mq_ufficio->Exportable) $Doc->ExportField($this->mq_ufficio);
						if ($this->mq_piano_terra->Exportable) $Doc->ExportField($this->mq_piano_terra);
						if ($this->mq_piano_primo->Exportable) $Doc->ExportField($this->mq_piano_primo);
						if ($this->mq_piano_secondo->Exportable) $Doc->ExportField($this->mq_piano_secondo);
						if ($this->mq_garage->Exportable) $Doc->ExportField($this->mq_garage);
						if ($this->mq_cantina->Exportable) $Doc->ExportField($this->mq_cantina);
						if ($this->mq_soffitta_mansarda->Exportable) $Doc->ExportField($this->mq_soffitta_mansarda);
						if ($this->mq_terreno_giardino->Exportable) $Doc->ExportField($this->mq_terreno_giardino);
						if ($this->mq_terrazzi_balconi->Exportable) $Doc->ExportField($this->mq_terrazzi_balconi);
						if ($this->mq_taverna->Exportable) $Doc->ExportField($this->mq_taverna);
						if ($this->mq_soppalco->Exportable) $Doc->ExportField($this->mq_soppalco);
						if ($this->mq_campo_libero_testo->Exportable) $Doc->ExportField($this->mq_campo_libero_testo);
						if ($this->mq_campo_libero->Exportable) $Doc->ExportField($this->mq_campo_libero);
						if ($this->atto_provenienza->Exportable) $Doc->ExportField($this->atto_provenienza);
						if ($this->classe_energetica->Exportable) $Doc->ExportField($this->classe_energetica);
						if ($this->eventuali_difformita_rilevate->Exportable) $Doc->ExportField($this->eventuali_difformita_rilevate);
						if ($this->soluzioni_proposte->Exportable) $Doc->ExportField($this->soluzioni_proposte);
						if ($this->note->Exportable) $Doc->ExportField($this->note);
						if ($this->tempo_stimato_rogito->Exportable) $Doc->ExportField($this->tempo_stimato_rogito);
						if ($this->created_at->Exportable) $Doc->ExportField($this->created_at);
						if ($this->relazione_completa->Exportable) $Doc->ExportField($this->relazione_completa);
						if ($this->data_completamento_relazione->Exportable) $Doc->ExportField($this->data_completamento_relazione);
						if ($this->user_id->Exportable) $Doc->ExportField($this->user_id);
						if ($this->divisioni_id->Exportable) $Doc->ExportField($this->divisioni_id);
						if ($this->updated_at->Exportable) $Doc->ExportField($this->updated_at);
						if ($this->deleted_at->Exportable) $Doc->ExportField($this->deleted_at);
					} else {
						if ($this->id->Exportable) $Doc->ExportField($this->id);
						if ($this->proprietari_id->Exportable) $Doc->ExportField($this->proprietari_id);
						if ($this->stati_pratiche_id->Exportable) $Doc->ExportField($this->stati_pratiche_id);
						if ($this->agenzia_id->Exportable) $Doc->ExportField($this->agenzia_id);
						if ($this->data_scadenza_mandato->Exportable) $Doc->ExportField($this->data_scadenza_mandato);
						if ($this->cod_regione->Exportable) $Doc->ExportField($this->cod_regione);
						if ($this->cod_provincia->Exportable) $Doc->ExportField($this->cod_provincia);
						if ($this->cod_comune->Exportable) $Doc->ExportField($this->cod_comune);
						if ($this->indirizzo->Exportable) $Doc->ExportField($this->indirizzo);
						if ($this->conformita_urbanistica->Exportable) $Doc->ExportField($this->conformita_urbanistica);
						if ($this->conformita_catastale->Exportable) $Doc->ExportField($this->conformita_catastale);
						if ($this->abitabilita->Exportable) $Doc->ExportField($this->abitabilita);
						if ($this->valore_rif_imposte->Exportable) $Doc->ExportField($this->valore_rif_imposte);
						if ($this->mq_appartamento->Exportable) $Doc->ExportField($this->mq_appartamento);
						if ($this->mq_indipendente->Exportable) $Doc->ExportField($this->mq_indipendente);
						if ($this->mq_semi_indipendente->Exportable) $Doc->ExportField($this->mq_semi_indipendente);
						if ($this->mq_negozio->Exportable) $Doc->ExportField($this->mq_negozio);
						if ($this->mq_capannone->Exportable) $Doc->ExportField($this->mq_capannone);
						if ($this->mq_magazzino->Exportable) $Doc->ExportField($this->mq_magazzino);
						if ($this->mq_ufficio->Exportable) $Doc->ExportField($this->mq_ufficio);
						if ($this->mq_piano_terra->Exportable) $Doc->ExportField($this->mq_piano_terra);
						if ($this->mq_piano_primo->Exportable) $Doc->ExportField($this->mq_piano_primo);
						if ($this->mq_piano_secondo->Exportable) $Doc->ExportField($this->mq_piano_secondo);
						if ($this->mq_garage->Exportable) $Doc->ExportField($this->mq_garage);
						if ($this->mq_cantina->Exportable) $Doc->ExportField($this->mq_cantina);
						if ($this->mq_soffitta_mansarda->Exportable) $Doc->ExportField($this->mq_soffitta_mansarda);
						if ($this->mq_terreno_giardino->Exportable) $Doc->ExportField($this->mq_terreno_giardino);
						if ($this->mq_terrazzi_balconi->Exportable) $Doc->ExportField($this->mq_terrazzi_balconi);
						if ($this->mq_taverna->Exportable) $Doc->ExportField($this->mq_taverna);
						if ($this->mq_soppalco->Exportable) $Doc->ExportField($this->mq_soppalco);
						if ($this->mq_campo_libero_testo->Exportable) $Doc->ExportField($this->mq_campo_libero_testo);
						if ($this->mq_campo_libero->Exportable) $Doc->ExportField($this->mq_campo_libero);
						if ($this->atto_provenienza->Exportable) $Doc->ExportField($this->atto_provenienza);
						if ($this->classe_energetica->Exportable) $Doc->ExportField($this->classe_energetica);
						if ($this->tempo_stimato_rogito->Exportable) $Doc->ExportField($this->tempo_stimato_rogito);
						if ($this->created_at->Exportable) $Doc->ExportField($this->created_at);
						if ($this->relazione_completa->Exportable) $Doc->ExportField($this->relazione_completa);
						if ($this->data_completamento_relazione->Exportable) $Doc->ExportField($this->data_completamento_relazione);
						if ($this->user_id->Exportable) $Doc->ExportField($this->user_id);
						if ($this->divisioni_id->Exportable) $Doc->ExportField($this->divisioni_id);
						if ($this->updated_at->Exportable) $Doc->ExportField($this->updated_at);
						if ($this->deleted_at->Exportable) $Doc->ExportField($this->deleted_at);
					}
					$Doc->EndExportRow();
				}
			}

			// Call Row Export server event
			if ($Doc->ExportCustom)
				$this->Row_Export($Recordset->fields);
			$Recordset->MoveNext();
		}
		if (!$Doc->ExportCustom) {
			$Doc->ExportTableFooter();
		}
	}

	// Get auto fill value
	function GetAutoFill($id, $val) {
		$rsarr = array();
		$rowcnt = 0;

		// Output
		if (is_array($rsarr) && $rowcnt > 0) {
			$fldcnt = count($rsarr[0]);
			for ($i = 0; $i < $rowcnt; $i++) {
				for ($j = 0; $j < $fldcnt; $j++) {
					$str = strval($rsarr[$i][$j]);
					$str = ew_ConvertToUtf8($str);
					if (isset($post["keepCRLF"])) {
						$str = str_replace(array("\r", "\n"), array("\\r", "\\n"), $str);
					} else {
						$str = str_replace(array("\r", "\n"), array(" ", " "), $str);
					}
					$rsarr[$i][$j] = $str;
				}
			}
			return ew_ArrayToJson($rsarr);
		} else {
			return FALSE;
		}
	}

	// Table level events
	// Recordset Selecting event
	function Recordset_Selecting(&$filter) {

		// Enter your code here	
	}

	// Recordset Selected event
	function Recordset_Selected(&$rs) {

		//echo "Recordset Selected";
	}

	// Recordset Search Validated event
	function Recordset_SearchValidated() {

		// Example:
		//$this->MyField1->AdvancedSearch->SearchValue = "your search criteria"; // Search value

	}

	// Recordset Searching event
	function Recordset_Searching(&$filter) {

		// Enter your code here	
	}

	// Row_Selecting event
	function Row_Selecting(&$filter) {

		// Enter your code here	
	}

	// Row Selected event
	function Row_Selected(&$rs) {

		//echo "Row Selected";
	}

	// Row Inserting event
	function Row_Inserting($rsold, &$rsnew) {

		// Enter your code here
		// To cancel, set return value to FALSE

		return TRUE;
	}

	// Row Inserted event
	function Row_Inserted($rsold, &$rsnew) {

		//echo "Row Inserted"
	}

	// Row Updating event
	function Row_Updating($rsold, &$rsnew) {

		// Enter your code here
		// To cancel, set return value to FALSE

		return TRUE;
	}

	// Row Updated event
	function Row_Updated($rsold, &$rsnew) {

		//echo "Row Updated";
	}

	// Row Update Conflict event
	function Row_UpdateConflict($rsold, &$rsnew) {

		// Enter your code here
		// To ignore conflict, set return value to FALSE

		return TRUE;
	}

	// Grid Inserting event
	function Grid_Inserting() {

		// Enter your code here
		// To reject grid insert, set return value to FALSE

		return TRUE;
	}

	// Grid Inserted event
	function Grid_Inserted($rsnew) {

		//echo "Grid Inserted";
	}

	// Grid Updating event
	function Grid_Updating($rsold) {

		// Enter your code here
		// To reject grid update, set return value to FALSE

		return TRUE;
	}

	// Grid Updated event
	function Grid_Updated($rsold, $rsnew) {

		//echo "Grid Updated";
	}

	// Row Deleting event
	function Row_Deleting(&$rs) {

		// Enter your code here
		// To cancel, set return value to False

		return TRUE;
	}

	// Row Deleted event
	function Row_Deleted(&$rs) {

		//echo "Row Deleted";
	}

	// Email Sending event
	function Email_Sending(&$Email, &$Args) {

		//var_dump($Email); var_dump($Args); exit();
		return TRUE;
	}

	// Lookup Selecting event
	function Lookup_Selecting($fld, &$filter) {

		//var_dump($fld->FldName, $fld->LookupFilters, $filter); // Uncomment to view the filter
		// Enter your code here

	}

	// Row Rendering event
	function Row_Rendering() {

		// Enter your code here	
	}

	// Row Rendered event
	function Row_Rendered() {

		// To view properties of field class, use:
		//var_dump($this-><FieldName>); 

	}

	// User ID Filtering event
	function UserID_Filtering(&$filter) {

		// Enter your code here
	}
}
?>
