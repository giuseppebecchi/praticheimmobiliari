<?php

// id
// codice
// denominazione

?>
<?php if ($divisioni->Visible) { ?>
<!-- <h4 class="ewMasterCaption"><?php echo $divisioni->TableCaption() ?></h4> -->
<table id="tbl_divisionimaster" class="table table-bordered table-striped ewViewTable">
<?php echo $divisioni->TableCustomInnerHtml ?>
	<tbody>
<?php if ($divisioni->id->Visible) { // id ?>
		<tr id="r_id">
			<td><?php echo $divisioni->id->FldCaption() ?></td>
			<td<?php echo $divisioni->id->CellAttributes() ?>>
<span id="el_divisioni_id">
<span<?php echo $divisioni->id->ViewAttributes() ?>>
<?php echo $divisioni->id->ListViewValue() ?></span>
</span>
</td>
		</tr>
<?php } ?>
<?php if ($divisioni->codice->Visible) { // codice ?>
		<tr id="r_codice">
			<td><?php echo $divisioni->codice->FldCaption() ?></td>
			<td<?php echo $divisioni->codice->CellAttributes() ?>>
<span id="el_divisioni_codice">
<span<?php echo $divisioni->codice->ViewAttributes() ?>>
<?php echo $divisioni->codice->ListViewValue() ?></span>
</span>
</td>
		</tr>
<?php } ?>
<?php if ($divisioni->denominazione->Visible) { // denominazione ?>
		<tr id="r_denominazione">
			<td><?php echo $divisioni->denominazione->FldCaption() ?></td>
			<td<?php echo $divisioni->denominazione->CellAttributes() ?>>
<span id="el_divisioni_denominazione">
<span<?php echo $divisioni->denominazione->ViewAttributes() ?>>
<?php echo $divisioni->denominazione->ListViewValue() ?></span>
</span>
</td>
		</tr>
<?php } ?>
	</tbody>
</table>
<?php } ?>
