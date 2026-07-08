<?php

// Global user functions
// Page Loading event
function Page_Loading() {

	//echo "Page Loading";
}

// Page Rendering event
function Page_Rendering() {

	//echo "Page Rendering";
}

// Page Unloaded event
function Page_Unloaded() {

	//echo "Page Unloaded";
}


function getCodiceAgenziaPratica($id){

    $id_agenzia = ew_ExecuteScalar("SELECT agenzia_id FROM pratiche WHERE id = '$id'");
    $tot = (ew_ExecuteScalar("SELECT COUNT(id) FROM pratiche WHERE agenzia_id = '$id_agenzia' AND id < '$id'") + 1);
    return $tot;


}
?>
