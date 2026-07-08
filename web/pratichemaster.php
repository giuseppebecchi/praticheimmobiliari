<?php

// id
// proprietari_id
// stati_pratiche_id
// agenzia_id
// created_at
// relazione_completa

?>
<?php if ($pratiche->Visible) { ?>
<!-- <h4 class="ewMasterCaption"><?php echo $pratiche->TableCaption() ?></h4> -->
<table id="tbl_pratichemaster" class="table table-bordered table-striped ewViewTable">
<?php echo $pratiche->TableCustomInnerHtml ?>
	<tbody>
<?php if ($pratiche->id->Visible) { // id ?>
		<tr id="r_id">
			<td><?php echo $pratiche->id->FldCaption() ?></td>
			<td<?php echo $pratiche->id->CellAttributes() ?>>
<span id="el_pratiche_id">
<span<?php echo $pratiche->id->ViewAttributes() ?>>
<?php echo $pratiche->id->ListViewValue() ?></span>
</span>
</td>
		</tr>
<?php } ?>
<?php if ($pratiche->proprietari_id->Visible) { // proprietari_id ?>
		<tr id="r_proprietari_id">
			<td><?php echo $pratiche->proprietari_id->FldCaption() ?></td>
			<td<?php echo $pratiche->proprietari_id->CellAttributes() ?>>
<span id="el_pratiche_proprietari_id">
<span<?php echo $pratiche->proprietari_id->ViewAttributes() ?>>
<?php echo $pratiche->proprietari_id->ListViewValue() ?></span>
</span>
</td>
		</tr>
<?php } ?>
<?php if ($pratiche->stati_pratiche_id->Visible) { // stati_pratiche_id ?>
		<tr id="r_stati_pratiche_id">
			<td><?php echo $pratiche->stati_pratiche_id->FldCaption() ?></td>
			<td<?php echo $pratiche->stati_pratiche_id->CellAttributes() ?>>
<span id="el_pratiche_stati_pratiche_id">
<span<?php echo $pratiche->stati_pratiche_id->ViewAttributes() ?>>
<?php echo $pratiche->stati_pratiche_id->ListViewValue() ?></span>
</span>
</td>
		</tr>
<?php } ?>
<?php if ($pratiche->agenzia_id->Visible) { // agenzia_id ?>
		<tr id="r_agenzia_id">
			<td><?php echo $pratiche->agenzia_id->FldCaption() ?></td>
			<td<?php echo $pratiche->agenzia_id->CellAttributes() ?>>
<span id="el_pratiche_agenzia_id">
<span<?php echo $pratiche->agenzia_id->ViewAttributes() ?>>
<?php echo $pratiche->agenzia_id->ListViewValue() ?></span>
</span>
</td>
		</tr>
<?php } ?>
<?php if ($pratiche->created_at->Visible) { // created_at ?>
		<tr id="r_created_at">
			<td><?php echo $pratiche->created_at->FldCaption() ?></td>
			<td<?php echo $pratiche->created_at->CellAttributes() ?>>
<span id="el_pratiche_created_at">
<span<?php echo $pratiche->created_at->ViewAttributes() ?>>
<?php echo $pratiche->created_at->ListViewValue() ?></span>
</span>
</td>
		</tr>
<?php } ?>
<?php if ($pratiche->relazione_completa->Visible) { // relazione_completa ?>
		<tr id="r_relazione_completa">
			<td><?php echo $pratiche->relazione_completa->FldCaption() ?></td>
			<td<?php echo $pratiche->relazione_completa->CellAttributes() ?>>
<span id="el_pratiche_relazione_completa">
<span<?php echo $pratiche->relazione_completa->ViewAttributes() ?>>
<?php echo $pratiche->relazione_completa->ListViewValue() ?></span>
</span>
</td>
		</tr>
<?php } ?>
	</tbody>
</table>
<?php } ?>
