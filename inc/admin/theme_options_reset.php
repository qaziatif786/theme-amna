<div class="psection">
	<div class="psection-field">
		<div class="label">
			Reset Theme Options
			<span>Restore all Amna theme options to their default values. This action cannot be undone.</span>
		</div>
		<div class="fields">
			<button type="button" id="amna-reset-options-btn" class="button button-secondary">Reset All Theme Options</button>
			<div id="amna-reset-status" style="display:none; margin-top:12px;"></div>
		</div>
	</div>
</div>

<div id="amna-reset-confirm-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:99999; align-items:center; justify-content:center;">
	<div id="amna-reset-confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="amna-reset-modal-title" style="background:#fff; border-radius:8px; max-width:440px; width:90%; padding:24px 26px; box-shadow:0 12px 32px rgba(0,0,0,0.25); text-align:left;">
		<h2 id="amna-reset-modal-title" style="margin:0 0 10px; font-size:18px; color:#1d2327;">Reset All Theme Options?</h2>
		<p style="margin:0 0 20px; font-size:14px; line-height:1.5; color:#50575e;">Are you sure you want to reset all theme options? All customized settings will be replaced with the default theme data.</p>
		<div style="display:flex; justify-content:flex-end; gap:10px;">
			<button type="button" id="amna-reset-confirm-no" class="button button-secondary">No, Cancel</button>
			<button type="button" id="amna-reset-confirm-yes" class="button button-primary">Yes, Reset</button>
		</div>
	</div>
</div>
