<!-- Begin Main Menu -->
<?php $RootMenu = new cMenu(EW_MENUBAR_ID) ?>
<?php

// Generate all menu items
$RootMenu->IsRoot = TRUE;

$id_divisioni = ew_ExecuteScalar("SELECT divisioni_id FROM users WHERE id = '".CurrentUserId()."'");
if($id_divisioni!= ""){
$RootMenu->AddMenuItem(130, "mi_div", "UFF. ".ew_ExecuteScalar("SELECT denominazione FROM divisioni WHERE id = '".$id_divisioni."'"), "#", -1, "", TRUE, FALSE, FALSE,'icon-home');
}

$RootMenu->AddMenuItem(5, "mi_pratiche", $Language->MenuPhrase("5", "MenuText"), "pratichelist.php?cmd=resetall", -1, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}pratiche'), FALSE, FALSE,'icon-docs');
$RootMenu->AddMenuItem(105, "mi_pratiche", 'Tutte', "pratichelist.php?cmd=resetall", 5, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}pratiche'), FALSE, FALSE,'icon-docs');
$RootMenu->AddMenuItem(106, "mi_pratiche", 'Aperte', "pratichelist.php?cmd=search&t=pratiche&z_proprietari_id=%3D&x_proprietari_id=&z_stati_pratiche_id=%3D&x_stati_pratiche_id=1&z_agenzia_id=%3D&x_agenzia_id=&psearch=&psearchtype=", 5, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}pratiche'), FALSE, FALSE,'icon-docs');
$RootMenu->AddMenuItem(107, "mi_pratiche", 'Scadute', "pratichelist.php?cmd=search&t=pratiche&z_proprietari_id=%3D&x_proprietari_id=&z_stati_pratiche_id=%3D&x_stati_pratiche_id=3&z_agenzia_id=%3D&x_agenzia_id=&psearch=&psearchtype=", 5, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}pratiche'), FALSE, FALSE,'icon-docs');
$RootMenu->AddMenuItem(108, "mi_pratiche", 'Vendute (NO SUN-PROJECT)', "pratichelist.php?cmd=search&t=pratiche&z_proprietari_id=%3D&x_proprietari_id=&z_stati_pratiche_id=%3D&x_stati_pratiche_id=4&z_agenzia_id=%3D&x_agenzia_id=&psearch=&psearchtype=", 5, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}pratiche'), FALSE, FALSE,'icon-docs');
$RootMenu->AddMenuItem(109, "mi_pratiche", 'Vendute', "pratichelist.php?cmd=search&t=pratiche&z_proprietari_id=%3D&x_proprietari_id=&z_stati_pratiche_id=%3D&x_stati_pratiche_id=5&z_agenzia_id=%3D&x_agenzia_id=&psearch=&psearchtype=", 5, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}pratiche'), FALSE, FALSE,'icon-docs');


//$RootMenu->AddMenuItem(21, "mci_Crea_Pratica", $Language->MenuPhrase("21", "MenuText"), "praticheadd.php?showdetail=rilievi_pratiche,documenti", -1, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}pratiche'), FALSE, FALSE);
$RootMenu->AddMenuItem(6, "mi_proprietari", $Language->MenuPhrase("6", "MenuText"), "proprietarilist.php", -1, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}proprietari'), FALSE, FALSE,'icon-notebook');
$RootMenu->AddMenuItem(12, "mi_users", $Language->MenuPhrase("12", "MenuText"), "userslist.php", -1, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}users'), FALSE, FALSE,'icon-users');
$RootMenu->AddMenuItem(112, "mi_users", 'Tutti', "userslist.php", 12, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}users'), FALSE, FALSE,'icon-users');
$RootMenu->AddMenuItem(113, "mi_users", 'Geometri', "userslist.php", 12, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}users'), FALSE, FALSE,'icon-users');
$RootMenu->AddMenuItem(114, "mi_users", 'Agenzie', "userslist.php", 12, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}users'), FALSE, FALSE,'icon-users');

$RootMenu->AddMenuItem(130, "mi_faq", 'Faq/help', "*", -1, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}pratiche'), FALSE, FALSE,'icon-wrench');
if(CurrentUserLevel() <> 3)
    $RootMenu->AddMenuItem(115, "mi_eventi", 'Calendario', "calendar.php", -1, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}pratiche'), FALSE, FALSE,'icon-calendar');


$RootMenu->AddMenuItem(20, "mci_Settings", $Language->MenuPhrase("20", "MenuText"), "", -1, "", IsLoggedIn(), FALSE, TRUE,'icon-settings');
$RootMenu->AddMenuItem(2, "mi_divisioni", $Language->MenuPhrase("2", "MenuText"), "divisionilist.php", 20, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}divisioni'), FALSE, FALSE,'icon-grid');
$RootMenu->AddMenuItem(10, "mi_stati_pratiche", $Language->MenuPhrase("10", "MenuText"), "stati_pratichelist.php", 20, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}stati_pratiche'), FALSE, FALSE,'icon-settings');
$RootMenu->AddMenuItem(11, "mi_tipologie_documenti", $Language->MenuPhrase("11", "MenuText"), "tipologie_documentilist.php", 20, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}tipologie_documenti'), FALSE, FALSE,'icon-settings');
$RootMenu->AddMenuItem(15, "mi_audittrail", $Language->MenuPhrase("15", "MenuText"), "audittraillist.php", 20, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}audittrail'), FALSE, FALSE,'icon-settings');
$RootMenu->AddMenuItem(-1, "mi_logout", $Language->Phrase("Logout"), "logout.php", -1, "", IsLoggedIn(),FALSE,FALSE,'icon-logout');
$RootMenu->AddMenuItem(-1, "mi_login", $Language->Phrase("Login"), "login.php", -1, "", !IsLoggedIn() && substr(@$_SERVER["URL"], -1 * strlen("login.php")) <> "login.php");
$RootMenu->Render();
?>
<!-- End Main Menu -->
