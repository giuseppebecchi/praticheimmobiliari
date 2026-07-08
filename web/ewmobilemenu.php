<!-- Begin Main Menu -->
<?php

// Generate all menu items
$RootMenu->IsRoot = TRUE;
$RootMenu->AddMenuItem(5, "mmi_pratiche", $Language->MenuPhrase("5", "MenuText"), "pratichelist.php?cmd=resetall", -1, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}pratiche'), FALSE, FALSE);
$RootMenu->AddMenuItem(6, "mmi_proprietari", $Language->MenuPhrase("6", "MenuText"), "proprietarilist.php", -1, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}proprietari'), FALSE, FALSE);
$RootMenu->AddMenuItem(12, "mmi_users", $Language->MenuPhrase("12", "MenuText"), "userslist.php", -1, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}users'), FALSE, FALSE);
$RootMenu->AddMenuItem(20, "mmci_Settings", $Language->MenuPhrase("20", "MenuText"), "", -1, "", IsLoggedIn(), FALSE, TRUE);
$RootMenu->AddMenuItem(2, "mmi_divisioni", $Language->MenuPhrase("2", "MenuText"), "divisionilist.php", 20, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}divisioni'), FALSE, FALSE);
$RootMenu->AddMenuItem(10, "mmi_stati_pratiche", $Language->MenuPhrase("10", "MenuText"), "stati_pratichelist.php", 20, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}stati_pratiche'), FALSE, FALSE);
$RootMenu->AddMenuItem(11, "mmi_tipologie_documenti", $Language->MenuPhrase("11", "MenuText"), "tipologie_documentilist.php", 20, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}tipologie_documenti'), FALSE, FALSE);
$RootMenu->AddMenuItem(15, "mmi_audittrail", $Language->MenuPhrase("15", "MenuText"), "audittraillist.php", 20, "", AllowListMenu('{F9143693-A079-4864-B202-E72B9CAF2AFA}audittrail'), FALSE, FALSE);
$RootMenu->AddMenuItem(21, "mmci_Crea_Pratica", $Language->MenuPhrase("21", "MenuText"), "praticheadd.php?showdetail=rilievi_pratiche,documenti", -1, "", TRUE, FALSE, TRUE);
$RootMenu->AddMenuItem(-1, "mmi_logout", $Language->Phrase("Logout"), "logout.php", -1, "", IsLoggedIn());
$RootMenu->AddMenuItem(-1, "mmi_login", $Language->Phrase("Login"), "login.php", -1, "", !IsLoggedIn() && substr(@$_SERVER["URL"], -1 * strlen("login.php")) <> "login.php");
$RootMenu->Render();
?>
<!-- End Main Menu -->
