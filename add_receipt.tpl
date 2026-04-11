<?php echo $header; ?>
<div id="content">
	<div class="breadcrumb">
		<?php foreach ($breadcrumbs as $breadcrumb) { ?>
		<?php echo $breadcrumb['separator']; ?><a href="<?php echo $breadcrumb['href']; ?>"><?php echo $breadcrumb['text']; ?></a>
		<?php } ?>
	</div>
	<div class="warning" style="display:none"></div>
	<?php if ($error_warning) { ?>
	<div class="warning"><?php echo $error_warning; ?></div>
	<?php } ?>
	<?php if ($success) { ?>
	<div class="success"><?php echo $success; ?></div>
	<?php } ?>
	<div class="box">
		<div class="heading">
			<h1><img src="view/image/employee.png" alt="" /> <?php echo $heading_title; ?> 
				<?php //echo (isset($venu) && isset($date)) ? '-'.$venu.'-'.$date : ''; ?></h1>
			<div class="bfilter" style="margin-left:21px;font-size:11px;display: none;">
				<b> Membership Number: </b>
				<input type="text" name="filter_gym_id" id="filter_gym_id" size="20" value="<?php echo $filter_gym_id; ?>"/>
				<b> Receipt Date: </b>
				<input type="text" name="filter_date" id="date" size="20" value="<?php echo $filter_date; ?>" class = "date" />
				<b> Receipt Id: </b>
				<input type="text" name="filter_id" id="filter_id" size="20" value="<?php echo $filter_id; ?>"/>
				<a id="filter" onclick="filter();" class="button"><?php echo "Filter"; ?></a>
			</div>
			<div class="buttons" style="font-size:11px;">
				<?php  if($hidden_field == 0) { ?>
					<?php if($printbtn == 1 || $hidden_field == 1) { ?>
					<?php } else { ?>
						<?php /* ?>
							<a id="Calculate" onclick="calculateBox();" class="button"><?php echo 'Calculate'; ?></a>
						<?php */ ?>
						<a href='index.php?route=transaction/receipt&token=<?php echo $token; ?>' title="Point Distribution" class="button" >Cancel</a>
						<a id="saveBox" onclick="Save();" class="button"><?php echo "Save"; ?></a>
					<?php } ?>
				<?php }  ?>

				<?php if($printbtn == 1 || $hidden_field == 1) { ?>
					<a id="printbtn" class="button" onclick="printrec();" style=""><?php echo "Print Receipt"; ?></a>
					<?php /* if($this->user->getUserName() == 'admin') { ?>
						<a id="cancel" class="button" href="<?php echo $cancelrec;  ?>" style=""><?php echo "Cancel Receipt"; ?></a>
					<?php } */ ?>
					<a id="cancelbtn" class="button" href="<?php echo $cancel;  ?>" style=""><?php echo "Back"; ?></a>
				<?php } ?>
			</div>
		</div>
		<div class="content">
			<?php if($recdatas && $recdatas != '') { ?>
				<form action="<?php //echo $delete; ?>" method="post" enctype="multipart/form-data" id="form" name="myform">
					<table class="list">
						<thead>
							<tr>
								<td class="left"><?php echo 'Receipt ID'; ?></td>
								<td class="left"><?php echo 'Name'; ?></td>
								<td class="left"><?php echo 'Particular'; ?></td>
								<td class="left"><?php echo 'Pay'; ?></td>
								<td class="right"><?php echo 'Action'; ?></td>
							</tr>
						</thead>
						<tbody>
							<?php if ($recdatas) { ?>
							<?php foreach ($recdatas as $recdata) { ?>
							<tr>
								<td class="left"><?php echo $recdata['REC_ID']; ?></td>
								<td class="left"><?php echo $recdata['MEMBERNAME']; ?></td>
								<td class="left"><?php echo $recdata['PARTICULAR']; ?></td>
								<td class="left"><?php echo $recdata['PAY']; ?></td>
								<td class="right">
									<a href="<?php echo $recdata['href']; ?>"><?php echo 'View'; ?></a>
								</td>
							</tr>
							<?php } ?>
							<?php } else { ?>
							<tr>
								<td class="center" colspan="5"><?php echo 'No Data'; ?></td>
							</tr>
							<?php } ?>
						</tbody>
					</table>
				</form>
			<?php } else { ?>
				<div id="tabs" class="htabs"><a href="#tab-general"><?php echo $tab_general; ?></a></div>
				<form action="<?php echo $action; ?>" method="post" enctype="multipart/form-data" id="form">
					<div id="tab-general" style="font-size:10px;">
						<table class="form" id="addtable">
							<tr>
								<td colspan="4" id="error_msg" style="color:red;text-align:center;"></td>
							</tr>
							<tr>
								<td style=""><?php echo 'Rec Id Current'; ?></td>
								<td style="">
									<input type="text" name="rec_id_next" id="rec_id_next" value="<?php echo $rec_id_next; ?>" readonly="readonly" size="20" />
									<input type="hidden" name="rec_id_next_hidden" id="rec_id_next_hidden" value="<?php echo $rec_id_next_hidden; ?>" size="20" />
									<input type="hidden" name="month" id="month" value="<?php echo $MONTH; ?>" size="20" />
									<input type="hidden" name="year" id="year" value="<?php echo $YEAR; ?>" size="20" />
									<input type="hidden" name="REC_ID" id="REC_ID" value="<?php echo $REC_ID; ?>" size="20" />
									<?php /* if ($error_tchnumber) { ?>
									<span class="error"><?php echo $error_tchnumber; ?></span>
									<?php } */ ?>
								</td>
								<td></td>
								<td></td>
							</tr>
							<tr>
								<td><span class="required">*</span> <?php echo 'Members Name'; ?></td>
								<td><input type="text" name="membername" id="membername" value="<?php echo $membername; ?>" size="40" />
									<span id="clearbtn" style="cursor:pointer;color:red;">
										<b>clear</b>
									</span>
									<br />
									<span class="error nameexist"></span>
									<?php  if ($error_membername) { ?>
									<span class="error"><?php echo $error_membername; ?></span>
									<?php } ?>
								</td>
								<td style=""><span class="required">*</span><?php echo 'Membership Number'; ?></td>
								<td style=""><input type="text" name="gym_id" id="gym_id" value="<?php echo $gym_id; ?>" readonly="readonly" size="20" />
									
									<input type="hidden" name="membershipnumber" id="membershipnumber" value = "" >
									<input type="hidden" name="REC_ID1" id="REC_ID1" value = "<?php echo $REC_ID; ?>" >
									<input type="hidden" name="amount" id="amount" value = "" >
									<input type="hidden" name="tax" id="tax" value = "" >
									<input type="hidden" name="pay" id="pay" value = "" >
									<input type="hidden" name="active_status" id="active_status" value = "" >
									<input type="hidden" name="in_state" id="in_state" value = "" >
									<input type="hidden" name="location" id="location" value = "" >
									<input type="hidden" name="location_id" id="location_id" value = "" >
									<input type="hidden" name="dtxtid" id="dtxtid" value = "" >
									<input type="hidden" name="debit_bank_ledger" id="debit_bank_ledger" value = "" >
									<input type="hidden" name="debit_ledger_code" id="debit_ledger_code" value = "" >
									<input type="hidden" name="category" id="category" value = "" >
									<input type="hidden" name="hidden_field" id="hidden_field" value = "<?php echo $hidden_field; ?>" >
									<input type="hidden" name="narration2" id="narration2" value="" size="20" />
									<input type="hidden" name="partcnt" id="partcnt" value = "" >
									<?php  if ($error_gym_id) { ?>
									<span class="error"><?php echo $error_gym_id; ?></span>
									<?php }  ?>
								</td>
							</tr>
							<tr>
								<td><?php echo 'Address'; ?></td>
								<td>
									<textarea readonly="readonly" name="address" id="address" cols="42" rows="5"><?php echo $address; ?></textarea>
									<input type="hidden" name="loc" id="loc" value="" />
									<input type="hidden" name="city" id="city" value="" />
									
									<br />
									<span class="error part_no"></span>
								</td>
								<td><?php echo 'Pin/State'; ?></td>
								<td>
									<input readonly="readonly" type="text" name="pincode" id="pincode" value="<?php echo $pincode; ?>" />
									<input readonly="readonly" type="text" name="state" id="state" value="<?php echo $state; ?>" />
								</td>
							</tr>
							<tr>
								<td><?php echo 'Particular'; ?></td>
								<td colspan="3">
									<input type="text" name="particular[]" id="particular" value="" size="40" /> (Click on the Box and press Space Bar to check particulars)
									<br />
									<span class="error part_no"></span>
								</td>
							</tr>
							<tr id="particulartr">
								<td colspan="4">
									<table border="0">
										<thead>
											<tr>
												<td style='font-weight:bold;padding: 5px;width: 200px;'>Name</td>
												<td style='font-weight:bold;padding: 5px;width: 150px;'>GL</td>
												<td style='font-weight:bold;padding: 5px;width: 150px;display: none;'>To</td>
												<td style='font-weight:bold;padding: 5px;width: 150px;'>Amt</td>
												<td style='font-weight:bold;padding: 5px;width: 150px;display: none;'>Qty</td>
												<td style='font-weight:bold;padding: 5px;width: 150px;'>Total</td>
												<td style='font-weight:bold;padding: 5px;width: 150px;'>State Tax</td>
												<td style='font-weight:bold;padding: 5px;width: 150px;'>Central Tax</td>
												<td style='font-weight:bold;padding: 5px;width: 150px;'>Integrated Tax</td>
												<td style='font-weight:bold;padding: 5px;width: 150px;'>Grand Total</td>
												<td style='font-weight:bold;padding: 5px;width: 150px;'>Year/ Upto Year</td>
												<!-- <td style='font-weight:bold;padding: 5px;width: 120px;display: none;'>Remove</td> -->
											</tr>
										</thead>
										<tbody>

										</tbody>
									</table>
								</td>
							</tr>
							<?php /* ?>
							<?php if($particularss && $particularss != '') { ?>
								<?php $partcnt = 0; ?>
								<?php foreach($particularss as $pkey => $pvalue) { ?>
								<tr>
									<td colspan = "4">
										<div style='margin-left:40px; align:left'><b>Particular : </b><?php echo $pvalue['part_name'] ?></div>
										
										<input style='margin-left:28px;' type="text" name="particularss[<?php echo $partcnt; ?>]['datefrom']" id="datefrom" value="<?php echo $pvalue['datefrom']; ?>" size="20" class = "date" />
									
										<input style='margin-left:41px;' type="text" name="particularss[<?php echo $partcnt; ?>]['dateto']" id="dateto" value="<?php echo $pvalue['dateto']; ?>" size="20" class = "date" />
									
										<input style='margin-left:43px;' type="text" name="particularss[<?php echo $partcnt; ?>]['amount']" id="amount-<?php echo $partcnt ?>" value="<?php echo $pvalue['amount']; ?>" size="20" />
										
										<input style='margin-left:43px;display: none;' type="text" name="particularss[<?php echo $partcnt; ?>]['qty']" id="qty-<?php echo $partcnt ?>" class="qty" value="<?php echo $pvalue['qty']; ?>" size="20" />
									
										<input style='margin-left:43px;' type="text" name="particularss[<?php echo $partcnt; ?>]['total']" id="total-<?php echo $partcnt ?>" value="<?php echo $pvalue['total']; ?>" size="20" />
										
										<input style='margin-left:51px;' type="text" name="particularss[<?php echo $partcnt; ?>]['state_tax_value']" id="state_tax_value-<?php echo $partcnt ?>" value="<?php echo $pvalue['state_tax_value']; ?>" size="20" readonly />
										
										<input style='margin-left:51px;' type="text" name="particularss[<?php echo $partcnt; ?>]['central_tax_value']" id="central_tax_value-<?php echo $partcnt ?>" value="<?php echo $pvalue['central_tax_value']; ?>" size="20" readonly />
										
										<input style='margin-left:51px;' type="text" name="particularss[<?php echo $partcnt; ?>]['integrated_tax_value']" id="integrated_tax_value-<?php echo $partcnt ?>" value="<?php echo $pvalue['integrated_tax_value']; ?>" size="20" readonly />
									
										<input style='margin-left:48px;' type="text" name="particularss[<?php echo $partcnt; ?>]['pay']" id="pay" value="<?php echo $pvalue['pay']; ?>" size="20" readonly />
									</td>
								</tr>
								<?php $partcnt ++; ?>
								<?php } ?>
							<?php } ?>
							<?php */ ?>
							<tr>
								<td><b>Payable Total</b></td>
								<td><input type="text" id="grandtotal" name="grand_total" value="" readonly="readonly" /></td>

								<td><b>Sundry Amount</b></td>
								<td><input type="text" id="sundry_amount" name="sundry_amount" value="" /><div id="sundry_amount1"></div></td>
							</tr>
							<tr>
								<td><span class="required">*</span><?php echo 'Payment Method'; ?></td>
								<td>
									<select name="typeofpayment" id="typeofpayment" style="">
										<?php /* ?>
										<option value="0">Select</option>
										<?php */ ?>
										<?php if($payment_method == 'Cash') { ?>
											<option value="Cheque">Cheque</option>
											<option value="Cash" selected="selected">Cash</option>  
											<option value="RTGS">RTGS</option>
											<option value="Stud Book Acc">Stud Book Acc</option>
											<option value="TCH Account">TCH Account</option>
											<option value="Owner">Owner</option>
										<?php } elseif($payment_method == 'Cheque') { ?>
											<option value="Cheque" selected="selected">Cheque</option>
											<option value="Cash">Cash</option>
											<option value="RTGS">RTGS</option>
											<option value="Stud Book Acc">Stud Book Acc</option>
											<option value="TCH Account">TCH Account</option>
											<option value="Owner">Owner</option>
										<?php } else if($payment_method == 'RTGS') { ?>
											<option value="Cheque">Cheque</option>
											<option value="Cash">Cash</option>
											<option value="Stud Book Acc">Stud Book Acc</option>
											<option value="TCH Account">TCH Account</option>
											<option value="RTGS" selected="selected">RTGS</option>
											<option value="Owner">Owner</option>
										<?php } else if($payment_method == 'Owner') { ?>
											<option value="Cheque">Cheque</option>
											<option value="Cash">Cash</option>
											<option value="RTGS">RTGS</option>
											<option value="Stud Book Acc">Stud Book Acc</option>
											<option value="TCH Account">TCH Account</option>
											<option value="Owner" selected="selected">Owner</option>
										<?php } else if($payment_method == 'Stud Book Acc') { ?>
											<option value="Cheque">Cheque</option>
											<option value="Cash">Cash</option>
											<option value="RTGS">RTGS</option>
											<option value="Owner">Owner</option>
											<option value="TCH Account">TCH Account</option>
											<option value="Stud Book Acc" selected="selected">Stud Book Acc</option>
										<?php } else if($payment_method == 'TCH Account') { ?>
											<option value="Cheque">Cheque</option>
											<option value="Cash">Cash</option>
											<option value="RTGS">RTGS</option>
											<option value="Owner">Owner</option>
											<option value="Stud Book Acc">Stud Book Acc</option>
											<option value="TCH Account" selected="selected">TCH Account</option>
										<?php } else { ?>                    
											<option value="Cheque" selected="selected">Cheque</option>
											<option value="Cash">Cash</option>
											<option value="RTGS">RTGS</option>
											<option value="Owner">Owner</option>
											<option value="Stud Book Acc">Stud Book Acc</option>
											<option value="TCH Account">TCH Account</option>
										<?php } ?>
									</select>
									<?php if ($error_typeofpayment) { ?>
									<span class="error"><?php echo $error_typeofpayment; ?></span>
									<?php }  ?>
								</td>
								<td><span class="required">*</span><?php echo 'Date of Payment'; ?></td>
								<td><input type="text" name="dateofpayment" id="dateofpayment" value="<?php echo $dateofpayment; ?>" readonly size="20" />
									<?php  if ($error_dateofpayment) { ?>
									<span class="error"><?php echo $error_dateofpayment; ?></span>
									<?php } ?>
								</td>
							</tr>
							<tr class = "bankk">
								<td><span class="required">*</span><?php echo 'Cheque/Cash Amount '; ?></td>
								<td><input type="text" name="cheque_amount" id="cheque_amount" value="<?php echo $cheque_amount; ?>" size="20" />
									<?php  if ($error_cheque_amount) { ?>
									<span class="error"><?php echo $error_cheque_amount; ?></span>
									<?php } ?>
								</td>
								
							</tr>
							<tr class = "bank">
								<td><span class="required">*</span><?php echo 'Bank Name'; ?></td>
								<td><input type="text" name="bankname" id="bankname" value="<?php echo $bankname; ?>" size="20" />
								<?php if ($error_bankname) { ?>
									<span class="error"><?php echo $error_bankname; ?></span>
									<?php } ?>  
								</td>
								<td><span class="required">*</span><?php echo 'Cheque/RTGS Number'; ?></td>
								<td><input type="text" name="cheqno" id="cheqno" value="<?php echo $cheqno; ?>" size="20" />
									<?php  if ($error_cheqno) { ?>
									<span class="error"><?php echo $error_cheqno; ?></span>
									<?php } ?>
								</td>
								
							</tr>
							<tr class = "bank">
								<td><span class="required">*</span><?php echo 'Branch Name'; ?></td>
								<td>
									<select name="branchname" id="branchname" style="">
										<?php if($branchname == 'Mumbai') { ?>                   
											<option value="Mumbai" selected="selected">Mumbai</option>
											<option value="Pune">Pune</option>
											<option value="Other">Other</option>
										<?php } elseif($branchname == 'Pune') { ?>
											<option value="Mumbai">Mumbai</option>
											<option value="Pune" selected="selected">Pune</option>
											<option value="Other">Other</option>
										<?php } elseif($branchname == 'Other') { ?>
											<option value="Mumbai">Mumbai</option>
											<option value="Pune">Pune</option>
											<option value="Other" selected="selected">Other</option>
										<?php } else { ?>
											<option value="Mumbai">Mumbai</option>
											<option value="Pune">Pune</option>
											<option value="Other">Other</option>
										<?php } ?>
									</select>
									<?php  if ($error_branchname) { ?>
									<span class="error"><?php echo $error_branchname; ?></span>
									<?php } ?>
								</td>
								<td><span class="required">*</span><?php echo 'Cheque Date'; ?></td>
								<td><input type="text" name="cheqdate" id="cheqdate" value="<?php echo $cheqdate; ?>" class = "date" size="20" />
								<?php if ($error_cheqdate) { ?>
									<span class="error"><?php echo $error_cheqdate; ?></span>
									<?php } ?>  
								</td>
								
							</tr>
							<tr class = "bank" >
								<td><span class="required">*</span><?php echo 'Admin Bank Name'; ?></td>
								<td>
									<select name="adminbankname" id="adminbankname" style="">
										<?php if($adminbankname == 'BOI Saving') { ?>                   
											<option value="BOI SAVING" selected="selected">BOI SAVING</option>
											<option value="BOI CURRENT">BOI CURRENT</option>
											<option value="ICICI CURRENT">ICICI CURRENT</option>
										<?php } elseif($adminbankname == 'BOI CURRENT') { ?>
											<option value="BOI SAVING" >BOI SAVING</option>
											<option value="BOI CURRENT" selected="selected">BOI CURRENT</option>
											<option value="ICICI CURRENT">ICICI CURRENT</option>
										<?php } elseif($adminbankname == 'ICICI CURRENT') { ?>
											<option value="BOI SAVING" >BOI SAVING</option>
											<option value="BOI CURRENT">BOI CURRENT</option>
											<option value="ICICI CURRENT"  selected="selected">ICICI CURRENT</option>
										<?php } else { ?>
											<option value="BOI SAVING">BOI SAVING</option>
											<option value="BOI CURRENT">BOI CURRENT</option>
											<option value="ICICI CURRENT">ICICI CURRENT</option>
										<?php } ?>
									</select>
									<?php  if ($error_adminbankname) { ?>
									<span class="error"><?php echo $error_adminbankname; ?></span>
									<?php } ?>
								</td>
							</tr>
						 <!--  <tr class="bank">
								
							</tr> -->
							<tr>
								<td><span class="required">*</span><?php echo 'Narration'; ?></td>
								<td><input type="text" name="narration1" id="narration1" value="<?php echo $narration1; ?>" size="20" />
									<?php  if ($error_narration1) { ?>
									<span class="error"><?php echo $error_narration1; ?></span>
									<?php } ?>
								</td>
								<td style="display: none;">Advance Upto Years</td>
								<td style="display: none;">
									<select name="upto_year" id="upto_year" style="">
										<?php foreach($years as $ykey => $yvalue) { ?>
											<?php if($ykey == $upto_year){ ?>                   
												<option value="<?php echo $ykey; ?>" selected="selected"><?php echo $yvalue; ?></option>
											<?php } else { ?>
												<option value="<?php echo $ykey; ?>"><?php echo $yvalue; ?></option>
											<?php } ?>
										<?php } ?>
								</td>
							</tr>
							<tr style="display:none;">
								<td colspan='4' align='center' id="displayMsg">
									&nbsp;
								</td>
							</tr>
						</table>
					</div>
				</form>
			<?php } ?>
		</div>
	</div>
	<div id="loading" style="display:none;"></div>
</div>
<script type="text/javascript"><!--

$('#membername').autocomplete({
	delay: 500,
	source: function(request, response) {
		$.ajax({
			url: 'index.php?route=transaction/receipt/autocomplete&token=<?php echo $token; ?>&filter_name=' +  encodeURIComponent(request.term),
			dataType: 'json',
			success: function(json) {   
				response($.map(json, function(item) {
					return {
						label: item.search_name,
						value: item.employee_id,
						name : item.name,
						in_state : item.in_state,
						address : item.address,
						city : item.city,
						pincode : item.pincode,
						category : item.category,
						loc : item.loc,
						state : item.state,
						dtxtid : item.dtxtid,
						membershipnumber : item.membershipnumber,
					}
					//var location_name = json['location_name'];
					//var cat_name = json['cat_name'];
				}));
				if(json.errors != ''){
					$('.nameexist').html(json.errors);
				} else {
					$('.nameexist').html(json.errors);
				}
			}
		});
	}, 
	select: function(event, ui) {
		$('#membername').val(ui.item.name);
		$('#gym_id').val(ui.item.value);
		$('#address').val(ui.item.address);
		$('#city').val(ui.item.city);
		$('#pincode').val(ui.item.pincode);
		$('#state').val(ui.item.state);
		$('#dtxtid').val(ui.item.dtxtid);
		$('#category').val(ui.item.category);
		$('#membershipnumber').val(ui.item.membershipnumber);
		$('#loc').val(ui.item.loc);
		$('#in_state').val(ui.item.in_state);
		$('#membername').attr("readonly", true);
		$('#address').attr("readonly", true);
		$('#gym_id').attr("readonly", true);
		return false;
	},
	focus: function(event, ui) {
				return false;
		}
});


$('#pincode').autocomplete({
	delay: 500,
	source: function(request, response) {
		$.ajax({
			url: 'index.php?route=transaction/receipt/getPincode&token=<?php echo $token; ?>&filter_code=' +  encodeURIComponent(request.term),
			dataType: 'json',
			success: function(json) {   
				response($.map(json, function(item) {
					$('#state').val(item.state);
					
				}));
				
			}
		});
	}, 
	select: function(event, ui) {
		$('#state').val(ui.item.state);
		return false;
	},
	focus: function(event, ui) {
				return false;
		}
});


$('#particular').autocomplete({
	source: function(request, response) {
		$.ajax({
			url: 'index.php?route=transaction/receipt/getparticular&token=<?php echo $token; ?>&filter_name=' +  encodeURIComponent(request.term) + '&cat_id=' + $('#category').val() + '&gym_id='+ $('#gym_id').val(),
			dataType: 'json',
			success: function(json) {   
				response($.map(json, function(item) {
					return {
						label: item.part_name,
						value: item.part_html,
						act_stat: item.active_status,
						error_msg: item.error_msg,
						partcnt: item.partcnt,
					}
				}));
				if(json.errors != ''){
					$('.part_no').html(json.errors);
				} else {
					$('.part_no').html(json.errors);
				}
			}
		});
	},
	minLength: 0, 
	select: function(event, ui) {
		$('#particular').val('');
		if(ui.item.act_stat == 1){
			$('#error_msg').html(ui.item.error_msg);
			$('#particulartr').next('tr');
		} else {
			$('#particulartr tbody').after(ui.item.value);
			$('#error_msg').html('');
		}
		$('#active_status').val(ui.item.act_stat);
		$('#partcnt').val(ui.item.partcnt);
		$('.date').datepicker({dateFormat: 'dd-mm-yy'});
		return false;
	},
	focus: function(event, ui) {
		return false;
	}

});


function calculateBox() {
	var amount =  $("#amount").val();
	var tax =  $("#tax").val();
	var pay =  $("#pay").val();
	

	if(amount == '') {
			alert('Please Select the Particular');
			$("#particular").focus();
		return false;
		}

	$.ajax(
	{
		type: "POST",
		dataType:"json",
		url: 'index.php?route=transaction/receipt/calculate&token=<?php echo $token; ?>',
		data:    "amount="+amount+"&tax="+tax+"&pay="+pay,
		success: function(json)
		{
			if(json){
				$('#displayMsg').html(json.htmlbox);
				//$('#pay').val(json.total_amt);
				$('#saveBox').css('display','');
				$('#Calculate').css('display','');
			} 
		}
	});

}

// function removetd(partcnt){
//   $('#par'+partcnt).remove();
// }


function Save() {
	active_status = $('#active_status').val();
	if(active_status == 1){
		alert('Employee is Inactive');
		return false;
	}
	var par = $('.par').length;
	if(par == 0){
		alert('Please Select atleast one particular');
		return false;
	} else {
		var parlen = $('#partcnt').val();
		for(i=0; i <= parlen; i++){
			var fromlength = $('#datefrom_'+i).length;
			if(fromlength > 0){
				from_date = $('#datefrom_'+i).val();
				to_date = $('#dateto_'+i).val();
			}    
		}
	}
	$('#form').submit();
}

function printrec(){
	var rec_id = $.trim($("#REC_ID").val());
	var hidden_field = $.trim($("#hidden_field").val());
	var token = '<?php echo $token; ?>'
	window.location.href = 'index.php?route=transaction/receipt/print_receipt&rec_id='+rec_id+'&token='+token+'&duplicate='+hidden_field;
}


$(document).ready(function()
{
	var editable = '<?php echo $editable; ?>';
	if(editable == 1){
		$('#gym_id, #amount, #pay, #dateofpayment, #bankname, #cheqno, #cheque_amount, #membername, #category, .multiselect').attr('readonly',true);
		$('#particular, #typeofpayment').attr('disabled', 'disabled');
		$('#datefrom, #dateto, #dateofpayment, #cheqdate').datepicker('destroy');
	}

	if($('#typeofpayment').find('option:selected').val() == "Cheque" || $('#typeofpayment').find('option:selected').val() == "RTGS" ){
		$('tr.bank').show();
	}else{
		$('tr.bank').hide();
	}

	$('#typeofpayment').change(function() {
		if($('#typeofpayment').find('option:selected').val() == "Cheque" || $('#typeofpayment').find('option:selected').val() == "RTGS"){
			$('tr.bank').show();
		}else{
			$('tr.bank').hide();
		}

	});

	$(document).on('focusout', '#cheque_amount', function() {
		cheque_amount = parseFloat($('#cheque_amount').val());
		total_grand = 0;
		$(".grand").each(function () {                  
			grand = $(this).val(); 
			total_grand = parseFloat(total_grand) + parseFloat(grand);
		});
		console.log(cheque_amount);
		console.log(total_grand);
		sundry_amount = cheque_amount - total_grand;
		console.log(sundry_amount);
		//$('#sundry_amount').val(sundry_amount);
		$('#sundry_amount1').html(sundry_amount);
	});
	

	$(document).on('change', '.qty', function() {
		idss = $(this).attr('id');
		s_id = idss.split('-'); 
		id = s_id[1];
		in_state = $('#in_state').val();
		qty = parseFloat($(this).val());
		rate = parseFloat($('#amount-'+id).val());
		total = qty * rate;
		central_tax_value = 0;
		state_tax_value = 0;
		integrated_tax_value = 0;
		if(in_state == 1){
			state_tax_rate = parseFloat($('#state_tax_rate-'+id).val());
			state_tax_value = (total * state_tax_rate) / 100;
			state_tax_value = state_tax_value.toFixed();

			central_tax_rate = parseFloat($('#central_tax_rate-'+id).val());
			central_tax_value = (total * central_tax_rate) / 100;
			central_tax_value = central_tax_value.toFixed();

			$('#state_tax_value-'+id).val(state_tax_value);
			$('#central_tax_value-'+id).val(central_tax_value);
		} else {
			integrated_tax_rate = parseFloat($('#integrated_tax_rate-'+id).val());
			integrated_tax_value = (total * integrated_tax_rate) / 100;
			integrated_tax_value = integrated_tax_value.toFixed();

			$('#integrated_tax_value-'+id).val(integrated_tax_value);
		}
		$('#total-'+id).val(total);
		grand_total = parseFloat(total) + parseFloat(central_tax_value) + parseFloat(state_tax_value) + parseFloat(integrated_tax_value);
		$('#pay-'+id).val(grand_total);
	});

	$(document).on('change', '.amt', function() {
		idss = $(this).attr('id');
		s_id = idss.split('-'); 
		id = s_id[1];
		in_state = $('#in_state').val();
		rate = parseFloat($(this).val());
		qty = parseFloat($('#qty-'+id).val());
		total = qty * rate;
		central_tax_value = 0;
		state_tax_value = 0;
		integrated_tax_value = 0;
		//if(in_state == 1){
			state_tax_rate = parseFloat($('#state_tax_rate-'+id).val());
			state_tax_value = (total * state_tax_rate) / 100;
			state_tax_value = state_tax_value.toFixed();

			central_tax_rate = parseFloat($('#central_tax_rate-'+id).val());
			central_tax_value = (total * central_tax_rate) / 100;
			central_tax_value = central_tax_value.toFixed();

			$('#state_tax_value-'+id).val(state_tax_value);
			$('#central_tax_value-'+id).val(central_tax_value);
		//} else {
			//integrated_tax_rate = parseFloat($('#integrated_tax_rate-'+id).val());
			//integrated_tax_value = (total * integrated_tax_rate) / 100;
			//integrated_tax_value = integrated_tax_value.toFixed();
			
			//$('#integrated_tax_value-'+id).val(integrated_tax_value);
		//}
		$('#total-'+id).val(total.toFixed());
		grand_total = parseFloat(total) + parseFloat(central_tax_value) + parseFloat(state_tax_value) + parseFloat(integrated_tax_value);
		$('#pay-'+id).val(grand_total);
		calculate_totals();
		
	});

	function calculate_totals() {
		total_grand = 0;
		$(".grand").each(function () {                  
			grand = $(this).val(); 
			total_grand = parseFloat(total_grand) + parseFloat(grand);
		});
		$('#grandtotal').val(total_grand);
		
	}
	/*
	var oldselopt = new Array();
	var once = 0;
	$('#particular').change(function() {
		$('#loading').css('display', '');
		$('#loading').html('<img src="view/image/loading.gif" style="width:50px;height:50px;" />');

		var particular = $('#particular').val();
		var chklen = $('#particular > option:checked').length;
		var length = $('#particular > option').length;
		var optVals = new Array();
		$('#particular option').each(function(){
			optVals.push( $(this).attr('value'));
		});
		allopt = optVals.toString().split(',');
		
		if(particular != null && particular != ''){
			selopt = new Array();
			$('#particular option:checked').each(function(){
				selopt.push( $(this).attr('value'));
			});
			//selopt = particular.toString().split(',');
		} else {
			selopt = new Array();
			oldselopt = new Array();
		}

		for(k=0; k<particular.length;k++){
			if(oldselopt && oldselopt != ''){
				if(inArray(particular[k], oldselopt)){
				} else {
					selnow = particular[k];
				}
			} else {
				selnow = particular[k];
			}  
		}

		remove = 0;
		if(once == 0){
			once = 1;
			oldparticular = particular;
		} else {
			if(selopt.length <= oldselopt.length){
				remove = 1;
			}
		}

		removedopt = '';
		for (var i=0; i<=length; i++) {
			if(selopt){
				if(inArray(allopt[i], selopt)){
				} else {
					if(inArray(allopt[i], oldselopt)){
						removedopt = allopt[i];
					}  
					$('#'+allopt[i]).remove();      
				}
			} else {
				$('#'+allopt[i]).remove();
			}
		}
		oldselopt = selopt;

		var datefrom = $('#datefrom').val();
		var amount = $('#amount').val();
		var tax = $('#tax').val();
		var pay = $('#pay').val();

		if(remove == 0){
			$.ajax(
			{
				type: "POST",
				dataType:"json",
				url: 'index.php?route=transaction/receipt/getparticular&token=<?php echo $token; ?>',
				data: "particular="+selnow+"&datefrom="+datefrom+"&amount="+amount+"&tax="+tax+"&pay="+pay,
				asyn: false,
				success: function(json)
				{
					if(json){
						$('#particulartr').after(json.html);
						$('#amount').val(json.amt);
						$('#tax').val(json.tax);
						$('#pay').val(json.pay);
						$('#dateto').val(json.dateto);

						$('.date').datepicker({dateFormat: 'yy-mm-dd'});
					} 
				}
			});
		} else {
			$.ajax(
			{
				type: "POST",
				dataType:"json",
				url: 'index.php?route=transaction/receipt/removetotals&token=<?php echo $token; ?>',
				data: "particular="+removedopt+"&datefrom="+datefrom+"&amount="+amount+"&tax="+tax+"&pay="+pay,
				asyn: false,
				success: function(json)
				{
					if(json){
						$('#amount').val(json.amt);
						$('#tax').val(json.tax);
						$('#pay').val(json.pay);
					} 
				}
			});
		}
		$('#loading').css('display', 'none');      
	});

	$('#particular').multiselect({
		includeSelectAllOption: false
	});
	*/

});

function inArray(needle, haystack) {
		var length = haystack.length;
		for(var i = 0; i <= length; i++) {
				if(haystack[i] == needle) return true;
		}
		return false;
}


function filter() {
	url = 'index.php?route=transaction/receipt&token=<?php echo $token; ?>';
	
	var filter_date = $('input[name=\'filter_date\']').attr('value');

	var filter_id = $('input[name=\'filter_id\']').attr('value');

	var filter_gym_id = $('input[name=\'filter_gym_id\']').attr('value');
	
	if (filter_date) {
		url += '&filter_date=' + encodeURIComponent(filter_date);
	}

	if (filter_id) {
		url += '&filter_id=' + encodeURIComponent(filter_id);
	}

	if (filter_gym_id) {
		url += '&filter_gym_id=' + encodeURIComponent(filter_gym_id);
	}

	location = url;
	return false;
}

$('#clearbtn').click(function() {
	$('#membername').attr("readonly", false);
	$('#membername').val('');
	$('#gym_id').val('');
	$('#category').val('');
	$('#address').val('');
	$('#pincode').val('');
	$('#state').val('');
});
// });
//--></script> 
<script type="text/javascript"><!--
$('.date').datepicker({dateFormat: 'dd-mm-yy'});
$('#tabs a').tabs();
</script>
<?php echo $footer; ?>