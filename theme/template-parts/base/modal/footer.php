<?php extract($args);?>
<div class="modal-footer">
	<button type="button" type="submit" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
	<button class="btn btn-primary" type="submit"><?=!empty($button_text) ? $button_text : 'Submit'?></button>
</div>