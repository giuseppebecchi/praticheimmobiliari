<?php
if (session_id() == "") session_start(); // Init session data
ob_start(); // Turn on output buffering

define("DISABLE_PHPMAKER_CALENDAR", TRUE, TRUE); // Check post token

define("CUSTOM_CALENDAR", TRUE, TRUE); // Check post token


?>
<?php include_once "ewcfg13.php" ?>
<?php include_once ((EW_USE_ADODB) ? "adodb5/adodb.inc.php" : "ewmysql13.php") ?>
<?php include_once "phpfn13.php" ?>
<?php include_once "usersinfo.php" ?>
<?php include_once "userfn13.php" ?>
<?php



$conn = ew_Connect();

// User table object (users)
if (!isset($UserTable)) {
	$UserTable = new cusers();
	$UserTableConn = Conn($UserTable->DBID);
}

$Security = new cAdvancedSecurity();

//die();
//
// Page class
//

$eventi_list = NULL; // Initialize page object first

?>
<?php ew_Header(FALSE) ?>

<?php include_once "header.php" ?>

<div class="row">
	<div class="col-md-12">
		<div class="portlet light portlet-fit  calendar">
			<div class="portlet-title">
				<div class="caption">
					<i class=" icon-layers font-green"></i>
					<span class="caption-subject font-green sbold uppercase">Calendario</span>
				</div>
			</div>
			<div class="portlet-body">
				<div class="row">
					<!-- <div class="col-md-3 col-sm-12">
						<h3 class="event-form-title margin-bottom-20">Inserisci eventi</h3>
						<div id="external-events">
							<form class="inline-form">
								<input type="text" value="" class="form-control" placeholder="Descrizione..." id="event_title" />
								<br/>
								<input type="text" value="" class="form-control" placeholder="Descrizione..." id="event_title" />
								<br/>
								<a href="javascript:;" id="event_add" class="btn green"> Aggiungi </a>
							</form>
							<hr/>
							<div id="event_box" class="margin-bottom-10"></div>

							<hr class="visible-xs" /> </div>
						<h3 class="event-form-title margin-bottom-20">Elimina eventi</h3>

						<p>

							<span href="javascript:;" id="trash" class="btn red"> Trascina qui gli eventi da eliminare </span>
						</p>

					</div> -->
					<div class="col-md-12 col-sm-12">
						<div id="calendar" class="has-toolbar"> </div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="fullCalModal" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span> <span class="sr-only">close</span></button>
				<h4 id="modalTitle" class="modal-title"></h4>
			</div>
			<div id="modalBody" class="modal-body"></div>

			<form class="form-horizontal" id="modalBodyEdit">
				<div class="form-group">
					<label class="control-label col-sm-2" for="email">Descrizione:</label>
					<div class="col-sm-10">

						<textarea class="form-control" id="ModalTitleEdit" rows="5"   placeholder="Inserisci la descrizione dell'appuntamento"></textarea>
					</div>
				</div>
			</form>


			<div class="modal-footer">
				<input type="hidden" id="ModalId"/>
				<button type="button" class="btn blue Save ">Salva Modifiche</button>
				<button type="button" class="btn red-intense Remove">Elimina</button>
				<button type="button" class="btn blue Edit">Modifica</button>
				<button type="button" class="btn btn-default" data-dismiss="modal">Chiudi</button>
			</div>
		</div>
	</div>
</div>

	<div id="createEventModal" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 id="myModalLabel1">Crea appuntamento</h3>
				</div>
				<div class="modal-body">


					<form class="form-horizontal">
						<div class="form-group">
							<label class="control-label col-sm-2" for="email">Quando:</label>
							<div class="col-sm-10">
								<span class="bold" id="startDateLabel">Oggi</span>
								<input type="hidden" id="startDate" name="startDate" >

							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-2" for="email">Descrizione:</label>
							<div class="col-sm-10">

								<textarea class="form-control" id="title" rows="5"   placeholder="Inserisci la descrizione dell'appuntamento"></textarea>
							</div>
						</div>





					</form>
				</div>
				<div class="modal-footer">
					<button class="btn" data-dismiss="modal" aria-hidden="true">Annulla</button>
					<button type="submit" class="btn btn-primary" id="saveButton">Salva</button>
				</div>
			</div>
		</div>
</div>

<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<?php include_once "footer.php" ?>
