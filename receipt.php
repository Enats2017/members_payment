<?php    
class ControllerTransactionReceipt extends Controller { 
  private $error = array();
  
	public function index() {
	//echo '<h2> Sorry,the page you are looking for is currently unavailable. Under Maintenance <h2>';exit;
	$this->language->load('transaction/receipt');
	  
	$this->document->setTitle($this->language->get('heading_title')); 
	unset($this->session->data['partcnt']);
	//$this->load->model('transaction/receipt');

	// $date1 = new DateTime("2014-04-01");
	// $date2 = new DateTime("2014-04-01");
	// $interval = $date1->diff($date2);
	// $year = $interval->y;
	// $month = $interval->m;
	// $day = $interval->d;
	// echo $year;
	// echo '<br />';
	// echo $month;
	// echo '<br />';
	// echo $day;
	// echo '<br />';
	// $duration = '';
	// if($year > 0){
	//   $duration = 'YEARLY';
	// } elseif ($month >= 0) {
	//     if($month >= 0 && $month <= 2 && $day > 31){
	//       $duration = 'QUATERLY';
	//     } elseif($month >= 3 && $month <= 5){
	//       $duration = 'HALF YEARLY';
	//     } elseif($month >= 6){
	//       $duration = 'YEARLY';
	//     } elseif($day >= 27) {
	//       $duration = 'MONTHLY';
	//     } elseif ($day < 27) {
	//       $duration = 'DAILY';
	//     } 
	// } elseif($day >= 27){
	//   $duration = 'MONTHLY';
	// } elseif($day < 28){
	//   $duration = 'DAILY';
	// }

	// echo $duration;exit;
  //   echo "difference " . $interval->y . " years, " . $interval->m." months, ".$interval->d." days ";
	// exit;


	$this->getList();
	}

	protected function getList() {  
	  
	  // echo '<pre>';
	  // print_r($this->request->get);
	  // exit;
	if (isset($this->request->get['filter_date'])) {
	  $filter_date = $this->request->get['filter_date'];
	} else {
	  $filter_date = null;
	}

	if (isset($this->request->get['filter_gym_id'])) {
	  $filter_gym_id = $this->request->get['filter_gym_id'];
	} else {
	  $filter_gym_id = null;
	}

	if (isset($this->request->get['filter_id'])) {
	  $filter_id = $this->request->get['filter_id'];
	} else {
	  $filter_id = null;
	}

	$url = '';
			
	if (isset($filter_date) && $filter_date != null) {
	  $url .= '&filter_date=' . $filter_date;
	}

	if (isset($filter_id) && $filter_id != null) {
	  $url .= '&filter_id=' . $filter_id;
	}

	if (isset($filter_gym_id) && $filter_gym_id != null) {
	  $url .= '&filter_gym_id=' . $filter_gym_id;
	}

	

	$this->data['breadcrumbs'] = array();

	$this->data['breadcrumbs'][] = array(
		'text'      => $this->language->get('text_home'),
		 'href'     => $this->url->link('common/home', 'token=' . $this->session->data['token'], 'SSL'),
		'separator' => false
	);

	$this->data['breadcrumbs'][] = array(
		'text'      => $this->language->get('heading_title'),
		'href'      => $this->url->link('transactionn/receipt', 'token=' . $this->session->data['token'], 'SSL'),           
		'separator' => ' :: '
	);

	$this->load->model('transaction/receipt');
	

	$data1 = array(
	  'filter_date' => $filter_date,
	  'filter_id'   => $filter_id,
	  'filter_gym_id' => $filter_gym_id 
	);

	$recdatas = array();
	if ( (isset($this->request->get['filter_date']) && $this->request->get['filter_date'] != null || isset($this->request->get['filter_id']) && $this->request->get['filter_id'] != null || isset($this->request->get['filter_gym_id']) && $this->request->get['filter_gym_id'] != null) && !isset($this->request->get['rec_id']) ) {
	  $recdatas = $this->model_transaction_receipt->getrecdata($data1);
	  foreach ($recdatas as $rkey => $rvalue) {
		$recdatas[$rkey]['href'] = $this->url->link('transaction/receipt', 'token=' . $this->session->data['token'].'&rec_id='.$rvalue['REC_ID'].$url, 'SSL');
	  }
	}

	$this->data['recdatas'] = $recdatas;
	$this->data['hidden_field'] = 0;
	$this->data['editable'] = 0;
	$rec_id = 0;
	if(isset($this->request->get['rec_id']) && $this->request->get['rec_id'] != 0){
	  $rec_id = $this->request->get['rec_id'];
	  $rec_det = $this->model_transaction_receipt->get_rec($rec_id);
	  
	  if ( (isset($this->request->get['filter_date']) && $this->request->get['filter_date'] != null) || (isset($this->request->get['filter_id']) && $this->request->get['filter_id'] != null) || (isset($this->request->get['filter_gym_id']) && $this->request->get['filter_gym_id'] != null) ){
		$this->data['hidden_field'] = 1;
	  }
	  $this->data['editable'] = 1; 
	}

	if (isset($this->error['membername'])) {
	  $this->data['error_membername'] = $this->error['membername'];
	} else {
	  $this->data['error_membername'] = '';
	}

	if (isset($this->error['gym_id'])) {
	  $this->data['error_gym_id'] = $this->error['gym_id'];
	} else {
	  $this->data['error_gym_id'] = '';
	}

	if (isset($this->error['dateofpayment'])) {
	  $this->data['error_dateofpayment'] = $this->error['dateofpayment'];
	} else {
	  $this->data['error_dateofpayment'] = '';
	}
	
	if (isset($this->error['bankname'])) {
	  $this->data['error_bankname'] = $this->error['bankname'];
	} else {
	  $this->data['error_bankname'] = '';
	}

	if (isset($this->error['branchname'])) {
	  $this->data['error_branchname'] = $this->error['branchname'];
	} else {
	  $this->data['error_branchname'] = '';
	}

	if (isset($this->error['adminbankname'])) {
	  $this->data['error_adminbankname'] = $this->error['adminbankname'];
	} else {
	  $this->data['error_adminbankname'] = '';
	}

	if (isset($this->error['cheqno'])) {
	  $this->data['error_cheqno'] = $this->error['cheqno'];
	} else {
	  $this->data['error_cheqno'] = '';
	}
	
	if (isset($this->error['cheqdate'])) {
	  $this->data['error_cheqdate'] = $this->error['cheqdate'];
	} else {
	  $this->data['error_cheqdate'] = '';
	}

	if (isset($this->error['typeofpayment'])) {
	  $this->data['error_typeofpayment'] = $this->error['typeofpayment'];
	} else {
	  $this->data['error_typeofpayment'] = '';
	}

	if (isset($this->error['cheque_amount'])) {
	  $this->data['error_cheque_amount'] = $this->error['cheque_amount'];
	} else {
	  $this->data['error_cheque_amount'] = '';
	}

	if (isset($this->error['narration1'])) {
	  $this->data['error_narration1'] = $this->error['narration1'];
	} else {
	  $this->data['error_narration1'] = '';
	}

	if (isset($this->request->post['membername'])) {
		  $this->data['membername'] = $this->request->post['membername'];
	  } elseif(isset($rec_det['MEMBERNAME']) && $rec_det['MEMBERNAME'] != '') {
		  $this->data['membername'] = $rec_det['MEMBERNAME'];
	  } else {
		$this->data['membername'] = '';
	  }

	if (isset($this->request->post['address'])) {
		  $this->data['address'] = $this->request->post['address'];
	  } elseif(isset($rec_det['address']) && $rec_det['address'] != '') {
		  $this->data['address'] = $rec_det['address'];
	  } else {
		$this->data['address'] = '';
	  }

	if (isset($this->request->post['pincode'])) {
		  $this->data['pincode'] = $this->request->post['pincode'];
	  } elseif(isset($rec_det['pin']) && $rec_det['pin'] != '') {
		  $this->data['pincode'] = $rec_det['pin'];
	  } else {
		$this->data['pincode'] = '';
	  }

	if (isset($this->request->post['state'])) {
		  $this->data['state'] = $this->request->post['state'];
	  } elseif(isset($rec_det['state']) && $rec_det['state'] != '') {
		  $this->data['state'] = $rec_det['state'];
	  } else {
		$this->data['state'] = '';
	  }

	  if (isset($this->request->post['location'])) {
		  $this->data['location'] = $this->request->post['location'];
	  } elseif(isset($rec_det['LOC']) && $rec_det['LOC'] != '') {
		  $this->data['location'] = $rec_det['LOC'];
	  } else {
		  $this->data['location'] = '';
	  }

	  if (isset($this->request->post['location_id'])) {
		  $this->data['location_id'] = $this->request->post['location_id'];
	  } elseif(isset($rec_det['LOC_ID']) && $rec_det['LOC_ID'] != '') {
		  $this->data['location_id'] = $rec_det['LOC_ID'];
	  } else {
		  $this->data['location_id'] = '';
	  }

	  if (isset($this->request->post['debit_bank_ledger'])) {
		  $this->data['debit_bank_ledger'] = $this->request->post['debit_bank_ledger'];
	  } elseif(isset($rec_det['DEBIT_BANK_LEDGER']) && $rec_det['DEBIT_BANK_LEDGER'] != '') {
		  $this->data['debit_bank_ledger'] = $rec_det['DEBIT_BANK_LEDGER'];
	  } else {
		  $this->data['debit_bank_ledger'] = '';
	  }

	  if (isset($this->request->post['debit_ledger_code'])) {
		  $this->data['debit_ledger_code'] = $this->request->post['debit_ledger_code'];
	  } elseif(isset($rec_det['DEBIT_LEDGER_CODE']) && $rec_det['DEBIT_LEDGER_CODE'] != '') {
		  $this->data['debit_ledger_code'] = $rec_det['DEBIT_LEDGER_CODE'];
	  } else {
		  $this->data['debit_ledger_code'] = '';
	  }

	  if (isset($this->request->post['category'])) {
		  $this->data['category'] = $this->request->post['category'];
	  } elseif(isset($rec_det['CATEGORY']) && $rec_det['CATEGORY'] != '') {
			//$category = $this->model_transaction_receipt->getcatname($rec_det['CATEGORY']); 
		  	$this->data['category'] = $rec_det['CATEGORY'];
	  } else {
		  $this->data['category'] = '';
	  }

	  if (isset($this->request->post['gym_id'])) {
		  $this->data['gym_id'] = $this->request->post['gym_id'];
	  } elseif(isset($rec_det['GYM_ID']) && $rec_det['GYM_ID'] != '') {
		  $this->data['gym_id'] = $rec_det['GYM_ID'];
	  } else {
		  $this->data['gym_id'] = '';
	  }

	  if (isset($this->request->post['REC_ID'])) {
		  $this->data['REC_ID'] = $this->request->post['REC_ID'];
	  } elseif(isset($rec_det['REC_ID']) && $rec_det['REC_ID'] != '') {
		  $this->data['REC_ID'] = $rec_det['REC_ID'];
	  } else {
		  $this->data['REC_ID'] = 0;
	  }

	  if (isset($this->request->post['GST_REC_ID'])) {
		  $this->data['GST_REC_ID'] = $this->request->post['GST_REC_ID'];
	  } elseif(isset($rec_det['GST_REC_ID']) && $rec_det['GST_REC_ID'] != '') {
		  $this->data['GST_REC_ID'] = $rec_det['GST_REC_ID'];
	  } elseif(isset($this->request->get['filter_id']) && $this->request->get['filter_id'] != 0) {
		  $this->data['GST_REC_ID'] = $this->request->get['filter_id'];
	  } else {
		  $this->data['GST_REC_ID'] = '';
	  }

	  if (isset($this->request->post['YEAR'])) {
		  $this->data['YEAR'] = $this->request->post['YEAR'];
	  } elseif(isset($rec_det['YEAR']) && $rec_det['YEAR'] != '0') {
		  $this->data['YEAR'] = $rec_det['YEAR'];
	  } else {
		  if(date('n') <= 3){
			$year = date('Y',strtotime("-1 year"));
		  } else {
			$year = date('Y');
		  }
		  $this->data['YEAR'] = $year;//date('Y');
	  }

	  if (isset($this->request->post['MONTH'])) {
		  $this->data['MONTH'] = $this->request->post['MONTH'];
	  } elseif(isset($rec_det['MONTH']) && $rec_det['MONTH'] != '0') {
		  $this->data['MONTH'] = $rec_det['MONTH'];
	  } else {
		  $this->data['MONTH'] = date('n');
	  }


	  $particular_list = $this->model_transaction_receipt->getparticulars();
	  $this->data['particulars'] = $particular_list;
	  // echo '<pre>';
	  // print_r($this->request->post);
	  // exit;

	  // if (isset($this->request->post['particularss'])) {
	  //     $this->data['particularss'] = $this->request->post['particularss'];
	  // } elseif(isset($rec_det) && $rec_det != '') {
	  //     $part_details = $this->model_transaction_receipt->getpartdetails($this->data['REC_ID']);
	  //     $this->data['particularss'] = $part_details;
	  // } else {
	  //     $this->data['particularss'] = array();
	  // }

	  if (isset($this->request->post['particular'])) {
		  	$this->data['particular'] = $this->request->post['particular'];
	  } elseif(isset($rec_det) && $rec_det != '') {
	  		$filter_data['filter_particular'] = '';
		  	$part_details = $this->model_transaction_receipt->getpartdetails($this->data['REC_ID'], $filter_data);
		  	$this->data['particular'] = array();
	  } else {
		  	$this->data['particular'] = array();
	  }

	  // echo '<pre>';
	  // print_r($this->data['particular']);
	  // exit;

	  if (isset($this->request->post['typeofpayment'])) {
		  $this->data['payment_method'] = $this->request->post['typeofpayment'];
	  } elseif(isset($rec_det['PAYMENTMETHOD']) && $rec_det['PAYMENTMETHOD'] != '') {
		  $this->data['payment_method'] = $rec_det['PAYMENTMETHOD'];
	  } else {
		  $this->data['payment_method'] = '';
	  }

	  if (isset($this->request->post['dateofpayment'])) {
		  $this->data['dateofpayment'] = $this->request->post['dateofpayment'];
	  } elseif(isset($rec_det['DATEOFPAYMENT']) && $rec_det['DATEOFPAYMENT'] != '') {
		  $this->data['dateofpayment'] = $rec_det['DATEOFPAYMENT'];
	  } else {
		  $this->data['dateofpayment'] = date('d-m-Y');
	  }

	  if (isset($this->request->post['cheque_amount'])) {
		  $this->data['cheque_amount'] = $this->request->post['cheque_amount'];
	  } elseif(isset($rec_det['CHQAMT']) && $rec_det['CHQAMT'] != '') {
		  $this->data['cheque_amount'] = $rec_det['CHQAMT'];
	  } else {
		  $this->data['cheque_amount'] = '';
	  }

	  if (isset($this->request->post['bankname'])) {
		  $this->data['bankname'] = $this->request->post['bankname'];
	  } elseif(isset($rec_det['BKNAME']) && $rec_det['BKNAME'] != '') {
		  $this->data['bankname'] = $rec_det['BKNAME'];
	  } else {
		  $this->data['bankname'] = '';
	  }

	  if (isset($this->request->post['branchname'])) {
		  $this->data['branchname'] = $this->request->post['branchname'];
	  } elseif(isset($rec_det['BKBRANCH']) && $rec_det['BKBRANCH'] != '') {
		  $this->data['branchname'] = $rec_det['BKBRANCH'];
	  } else {
		  $this->data['branchname'] = '';
	  }

	  if (isset($this->request->post['adminbankname'])) {
		  $this->data['adminbankname'] = $this->request->post['adminbankname'];
	  } elseif(isset($rec_det['DEBIT_BANK_LEDGER']) && $rec_det['DEBIT_BANK_LEDGER'] != '') {
		  $this->data['adminbankname'] = $rec_det['DEBIT_BANK_LEDGER'];
	  } else {
		  $this->data['adminbankname'] = '';
	  }

	  if (isset($this->request->post['cheqno'])) {
		  $this->data['cheqno'] = $this->request->post['cheqno'];
	  } elseif(isset($rec_det['CHQNO']) && $rec_det['CHQNO'] != '') {
		  $this->data['cheqno'] = $rec_det['CHQNO'];
	  } else {
		  $this->data['cheqno'] = '';
	  }

	  if (isset($this->request->post['cheqdate'])) {
		  $this->data['cheqdate'] = $this->request->post['cheqdate'];
	  } elseif(isset($rec_det['CHQDATE']) && $rec_det['CHQDATE'] != '') {
		  $this->data['cheqdate'] = $rec_det['CHQDATE'];
	  } else {
		  $this->data['cheqdate'] = '';
	  }

	  if (isset($this->request->post['narration1'])) {
		  $this->data['narration1'] = $this->request->post['narration1'];
	  } elseif(isset($rec_det['NARR1']) && $rec_det['NARR1'] != '') {
		  $this->data['narration1'] = $rec_det['NARR1'];
	  } else {
		  $this->data['narration1'] = '';
	  }

	  if (isset($this->request->post['narration2'])) {
		  $this->data['narration2'] = $this->request->post['narration2'];
	  } elseif(isset($rec_det['NARR2']) && $rec_det['NARR2'] != '') {
		  $this->data['narration2'] = $rec_det['NARR2'];
	  } else {
		  $this->data['narration2'] = '';
	  }

	  if (isset($this->request->post['datefrom'])) {
		  $this->data['datefrom'] = $this->request->post['datefrom'];
	  } elseif(isset($rec_det['DATEFROM']) && $rec_det['DATEFROM'] != '') {
		  $this->data['datefrom'] = $rec_det['DATEFROM'];
	  } else {
		  $this->data['datefrom'] = '';
	  }

	  if (isset($this->request->post['dateto'])) {
		  $this->data['dateto'] = $this->request->post['dateto'];
	  } elseif(isset($rec_det['DATETO']) && $rec_det['DATETO'] != '') {
		  $this->data['dateto'] = $rec_det['DATETO'];
	  } else {
		  $this->data['dateto'] = '';
	  }

	  if (isset($this->request->post['amount'])) {
		  $this->data['amount'] = $this->request->post['amount'];
	  } elseif(isset($rec_det['AMOUNT']) && $rec_det['AMOUNT'] != '') {
		  $this->data['amount'] = $rec_det['AMOUNT'];
	  } else {
		  $this->data['amount'] = '';
	  }

	  if (isset($this->request->post['pay'])) {
		  $this->data['pay'] = $this->request->post['pay'];
	  } elseif(isset($rec_det['PAY']) && $rec_det['PAY'] != '') {
		  $this->data['pay'] = $rec_det['PAY'];
	  } else {
		  $this->data['pay'] = '';
	  }


	  if (isset($this->request->post['tax'])) {
		  $this->data['tax'] = $this->request->post['tax'];
	  } elseif(isset($rec_det['TAX']) && $rec_det['TAX'] != '') {
		  $this->data['tax'] = $rec_det['TAX'];
	  } else {
		  $this->data['tax'] = '';
	  }

	  if (isset($this->request->post['tax1'])) {
		  $this->data['tax1'] = $this->request->post['tax1'];
	  } elseif(isset($rec_det['TAX1']) && $rec_det['TAX1'] != '') {
		  $this->data['tax1'] = $rec_det['TAX1'];
	  } else {
		  $this->data['tax1'] = '';
	  }
	  //echo $this->data['tax'];exit;

	  if (isset($this->request->post['upto_year'])) {
		  $this->data['upto_year'] = $this->request->post['upto_year'];
	  } elseif(isset($rec_det['UPTO_YEAR']) && $rec_det['UPTO_YEAR'] != '') {
		  $this->data['upto_year'] = $rec_det['UPTO_YEAR'];
	  } else {
		  $this->data['upto_year'] = '';
	  }

	  $years = array();
	  $years[''] = 'Please Select'; 
	  for($i = 2018; $i <= 2050; $i++){
	  	$years[$i] = $i;
	  }
	  $this->data['years'] = $years;

	  if($this->data['GST_REC_ID'] == 0){
		if(date('n') <= 3){
		  $prev_year = date('y',strtotime("-1 year"));
		  $current_year = date('y');
		  $year_val = $prev_year.'-'.$current_year;
		} else {
		  $current_year = date('y');
		  $next_year = date('y',strtotime("+1 year"));
		  $year_val = $current_year.'-'.$next_year;
		}
		$this->data['rec_id_next'] = $year_val.'/MRM/'.$this->model_transaction_receipt->getrec_id_next();  
		//$this->data['rec_id_next'] = 'RWITC/MM/'.$this->model_transaction_receipt->getrec_id_next();  
		$this->data['rec_id_next_hidden'] = $this->model_transaction_receipt->getrec_id_next();  
	  } else {
		if($this->data['MONTH'] <= 3){
		  $prev_year = date('y', strtotime($this->data['YEAR'])) - 1;
		  $current_year = date('y', strtotime($this->data['YEAR']));
		  $year_val = $prev_year.'-'.$current_year;
		} else {
		  $current_year = date('y', strtotime($this->data['YEAR']));
		  $next_year = date('y', strtotime($this->data['YEAR'])) + 1;
		  $year_val = $current_year.'-'.$next_year;
		}
		$this->data['rec_id_next'] = $year_val.'/MRM/'.$this->data['GST_REC_ID'];
		//$this->data['rec_id_next'] = 'RWITC/MM/'.$this->data['GST_REC_ID'];
		$this->data['rec_id_next_hidden'] = $this->data['GST_REC_ID'];
	  }
	  
	$this->data['heading_title'] = $this->language->get('heading_title');

	$this->data['tab_general'] = $this->language->get('tab_general');     
	  
	$this->data['token'] = $this->session->data['token'];
	
	if (isset($this->error['warning'])) {
	  $this->data['error_warning'] = $this->error['warning'];
	} elseif(isset($this->data['warning'])) {
	  $this->data['error_warning'] = $this->data['warning'];
	} elseif(isset($this->session->data['warning'])){
	  $this->data['error_warning'] = $this->session->data['warning'];
	  unset($this->session->data['warning']);
	} else {
	  $this->data['error_warning'] = '';
	}

	if (isset($this->session->data['success'])) {
	  $this->data['success'] = $this->session->data['success'];
	  unset($this->session->data['success']);
	} else {
	  $this->data['success'] = '';
	}

	if (isset($this->session->data['printbtn']) && isset($this->request->get['rec_id']) ) {
	  $printstatus = $this->session->data['printbtn'];
	  if($printstatus == 1){
		$this->data['printbtn'] = 1;  
	  } else {
		$this->data['printbtn'] = 0;
	  }
	  //unset($this->session->data['printbtn']);
	} else {
	  $this->data['printbtn'] = 0;
	}

	$this->data['text_no_results'] = "No records found";    
  
	$this->data['action'] = $this->url->link('transaction/receipt/insert', 'token=' . $this->session->data['token'], 'SSL');
	//$this->data['push'] = $this->url->link('transaction/daily/push', 'token=' . $this->session->data['token'], 'SSL');
	$this->data['cancel'] = $this->url->link('transaction/receipt', 'token=' . $this->session->data['token'], 'SSL');
	//$this->data['check_list'] = $this->url->link('transaction/checklist', 'token=' . $this->session->data['token'], 'SSL');
	if(isset($this->request->get['rec_id'])){
	  $rec_id = $this->request->get['rec_id'];
	} elseif(isset($this->request->get['filter_id'])){
	  $rec_id = $this->request->get['filter_id'];
	} else {
	  $rec_id = 0;
	}

	$this->data['cancelrec'] = $this->url->link('transaction/receipt/cancelrec', 'token=' . $this->session->data['token'].'&REC_ID='.$rec_id, 'SSL');
	

	$this->data['filter_date'] = $filter_date;
	$this->data['filter_id'] = $filter_id;
	$this->data['filter_gym_id'] = $filter_gym_id;

	$this->template = 'catalog/add_receipt.tpl';
	$this->children = array(
	  'common/header',
	  'common/footer'
	);
		
	$this->response->setOutput($this->render());
	}

	public function insert() {

	  $this->language->load('transaction/receipt');

	  $this->document->setTitle($this->language->get('heading_title')); 
	  $this->load->model('transaction/receipt');
	
	  $this->session->data['printbtn'] = 0;   
	
	  if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
	  	
		$rec_id = $this->model_transaction_receipt->add_receipt($this->request->post);
		$this->session->data['success'] = 'Receipt added Successful';
		$this->session->data['printbtn'] = 1;
		  $this->redirect($this->url->link('transaction/receipt', 'token=' . $this->session->data['token'].'&rec_id='.$rec_id, 'SSL'));
	  } else {
		$this->session->data['warning'] = "Please enter the Required Data"; 
	  }

	  $this->getList();
	//$this->response->setOutput(json_encode($json));
	}

	public function autocomplete() {
		//$this->log->write('aaaaa');
		$json = array();
		
		if (isset($this->request->get['filter_name'])) {
		  	$this->load->model('transaction/receipt');
		  
		  	if (isset($this->request->get['filter_name'])) {
				$filter_name = $this->request->get['filter_name'];
		  	} else {
				$filter_name = '';
		  	}
		  
		  	if (isset($this->request->get['limit'])) {
				$limit = $this->request->get['limit'];  
		  	} else {
				$limit = 20;  
		  	}     
				
		  	$data = array(
				'filter_name'  => $filter_name,
				'start'        => 0,
				'limit'        => $limit
		  	);
		  
		  	$results = $this->model_transaction_receipt->getemployees_search($data);
		  	if($results && $results != ''){
				foreach ($results as $result) {
				  	// echo '<pre>';
				 	// print_r($result);
				  	// exit;
				  	$membership_number = $result['membership_prefix'];
				  	if($result['Category'] == 'G' || $result['Category'] == 'H'){
						if( ($membership_number[0] == 'T' && !isset($membership_number[1])) ){
					  		$membershipnumber = $result['membership_prefix'].''.$result['membership_number'];
						} else {
					  		$membershipnumber = $result['membership_prefix'].'-'.$result['membership_number'];
						}
				  	} else {
					  	$membershipnumber = $result['membership_prefix'].'-'.$result['membership_number'];
					}

				  	if($result['loc'] == 'M' || $result['loc'] == 'P' || $result['loc'] == '' || $result['loc'] == '0'){
				  		$in_state = 1;
				  	} else {
				  		$in_state = 2;
				  	}
				  	$address = $result['Address1'].' '.$result['Address2'].' '.$result['Address3'].' '.$result['Address4'].' '.$result['Address5'];


				  	if($result['Category'] == 'A'){
				  		$category_name = 'Club';
				  	} elseif($result['Category'] == 'B'){
				  		$category_name = 'Life';
				  	} elseif($result['Category'] == 'C'){
				  		$category_name = 'Stand';
				  	} elseif($result['Category'] == 'D'){
				  		$category_name = 'Lady Stand';
				  	} elseif($result['Category'] == 'E'){
				  		$category_name = 'Local';
				  	} elseif($result['Category'] == 'F'){
				  		$category_name = 'Local Corporate';
				  	} elseif($result['Category'] == 'G'){
				  		$category_name = 'Temp(Art.36)';
				  	} elseif($result['Category'] == 'H'){
				  		$category_name = 'Temp(Art.37)';
				  	} elseif($result['Category'] == 'I'){
				  		$category_name = 'Short Term';
				  	} elseif($result['Category'] == 'J'){
				  		$category_name = 'Invitee';
				  	}

				  	$pin = substr($result['pincode'], 0, 2);

				  	$state = $this->model_transaction_receipt->get_state_from_pin($pin);
				  	
				  	$json[] = array(
						'employee_id' => $membershipnumber.' ('.$result['Category'].' : '.$category_name.')',
						'category' => $result['Category'],
						'search_name' => $result['Title'].' '.$result['Membername'].' / '.$membershipnumber,
						'name'        => $result['Title'].' '.$result['Membername'],
						'in_state'    => $in_state,
						'address'     => $address,
						'city'     	  => $result['city'],
						'pincode'     => $result['pincode'],
						'loc'         => $result['loc'],
						'dtxtid'      => $result['dtxtid'],
						'state'       => $state,
						'membershipnumber' => $membershipnumber
				  	); 
				}
				$json['errors'] = ''; 
		  	} else {
				$json['errors'] = 'Member Does not Exist';
		  	}
		}
		$this->response->setOutput(json_encode($json));
	}

	public function getPincode() {
		$json = array();
		
		if (isset($this->request->get['filter_code'])) {
		  	$this->load->model('transaction/receipt');
		  
		  	if (isset($this->request->get['filter_code'])) {
				$filter_code = $this->request->get['filter_code'];
		  	} else {
				$filter_code = '';
		  	}

		  	$pin = substr($filter_code, 0, 2);
		  	$results = $this->model_transaction_receipt->get_state_from_pin($pin);
		  	
		  	$json[] = array(
						'state' => $results,
						
				  	); 
		}
		$this->response->setOutput(json_encode($json));
	}

 	public function getparticular() {
		$json = array();
	  	$this->load->model('transaction/receipt');
	  
	  	if (isset($this->request->get['filter_name'])) {
			$filter_name = $this->request->get['filter_name'];
	  	} else {
			$filter_name = '';
	  	}

	  	if (isset($this->request->get['gym_id'])) {
			$gym_id = $this->request->get['gym_id'];
	  	} else {
			$gym_id = '';
	  	}
	  
	  	if (isset($this->request->get['limit'])) {
			$limit = $this->request->get['limit'];  
	  	} else {
			$limit = 20;  
	  	}     
			
	  	$data = array(
			'filter_name'  => $filter_name,
			'start'        => 0,
			'limit'        => $limit
	  	);

	  	if(!isset($this->session->data['partcnt'])){
			$this->session->data['partcnt'] = 0;
			$partcnt = $this->session->data['partcnt'];
	  	} else {
			$this->session->data['partcnt'] = $this->session->data['partcnt'] + 1;
			$partcnt = $this->session->data['partcnt'];
	  	}

	  	$error_msg = '';
	  	$active_status = 0;
	  	$empdet = $this->model_transaction_receipt->getempdet($gym_id); 
	  	/*
	  	if($cat_id == ''){
			$active_status = 1;
			$error_msg = 'Category is not Assigned to Employee';
	  	} else  {
			if(isset($empdet['dateto']) && $empdet['dateto'] != '' && $empdet['dateto'] != '0000-00-00'){
		  		$today = date('Y-m-d');
		  		$dateto = $empdet['dateto'];
		  
		  		$date11 = new DateTime($today);
		  		$date12 = new DateTime($dateto);
		  		$interval1 = $date11->diff($date12);
		  		if($interval1->invert == 1){
					$active_status = 1;
					$error_msg = 'Employee is Inactive';   
		  		}
			} else {
		*/ 
			//$active_status = 1;
		  	//$error_msg = 'Employee is Inactive';  
		//}
	  //}
	  	$results = $this->model_transaction_receipt->getparticular_search($data);
	 	if($results && $results != ''){
			foreach ($results as $result) {
			  	//if($empdet['loc'] == 'M' || $empdet['loc'] == 'P' || $empdet['loc'] == '' || $empdet['loc'] == '0'){
					$state_tax_rate = $result['state_tax_rate'];
					$state_tax_value = $result['state_tax_value'];
					$central_tax_rate = $result['central_tax_rate'];
					$central_tax_value = $result['central_tax_value'];
					
					$state_tax_value = ($result['rate'] * $state_tax_rate) / 100;
      				$state_tax_value = round($state_tax_value);

      				$central_tax_value = ($result['rate'] * $central_tax_rate) / 100;
      				$central_tax_value = round($central_tax_value);

					$integrated_tax_rate = 0.00;//$result['integrated_tax_rate'];
					$integrated_tax_value = 0.00;//$result['integrated_tax_value'];
			  // 	} else {
					// $state_tax_rate = 0.00;//$result['state_tax_rate'];
					// $state_tax_value = 0.00;//$result['state_tax_value'];
					// $central_tax_rate = 0.00;//$result['central_tax_rate'];
					// $central_tax_value = 0.00;//$result['central_tax_value'];
					// $integrated_tax_rate = $result['integrated_tax_rate'];
					// $integrated_tax_value = $result['integrated_tax_value'];

					// $integrated_tax_value = ($result['rate'] * $integrated_tax_rate) / 100;
     //  				$integrated_tax_value = round($integrated_tax_value);
			  // 	}
			  	$final_amount = round($result['rate'] + $state_tax_value + $central_tax_value + $integrated_tax_value);
			  	$amt = round($result['rate']);
				$dateto = '';
			  	if($result['days'] != 0){
					$datefrom = date('d-m-Y');
					$dateto = date('d-m-Y', strtotime('+ '.intval($result['days']).' day', strtotime($datefrom)) );  
			  	} else {
					$datefrom = date('d-m-Y');
					$dateto = date('d-m-Y', strtotime($datefrom . "+1 day"));
			  	}

			  	$years = array();
				$years[''] = 'Please Select'; 
				for($i = 2018; $i <= 2050; $i++){
					$years[$i] = $i;
				}

				$sel_year = date('Y');
				
				$html = "<tr class='par' id='par".$partcnt."' style='border-bottom:1px solid black;'>";
					$html .= "<td style='padding-bottom: 3px;'>";
				  		$html .= $result['name'];
				  	$html .= "</td>";

				  	$html .= "<td style='padding-bottom: 3px;'>";
				  		$html .= $result['gl_code']."
				  		<input style='display:none' type='text' name='particularss[".$partcnt."][datefrom]' id='datefrom_".$partcnt."' value='".$datefrom."' size='10' class = 'date' /> 
				  		<input type='hidden' name='particularss[".$partcnt."][part_name]' value='".$result['name']."' /> 
				  		<input type='hidden' name='particularss[".$partcnt."][part_id]' value='".$result['particular_id']."' /> 
				  		<input type='hidden' name='particularss[".$partcnt."][mode]' value='".$result['mode']."' /> 
				  		<input type='hidden' name='particularss[".$partcnt."][updateinmaster]' value='".$result['updateinmaster']."' /> 
				  		<input type='hidden' name='particularss[".$partcnt."][hsn_sac_code]' value='".$result['hsn_sac_code']."' /> 
				  		<input type='hidden' name='particularss[".$partcnt."][gl_code]' value='".$result['gl_code']."' /> 
				  		<input type='hidden' name='particularss[".$partcnt."][state_tax_rate]' id='state_tax_rate-".$partcnt."' value='".$state_tax_rate."' /> 
				  		<input type='hidden' name='particularss[".$partcnt."][central_tax_rate]' id='central_tax_rate-".$partcnt."' value='".$central_tax_rate."' /> 
				  		<input type='hidden' name='particularss[".$partcnt."][integrated_tax_rate]' id='integrated_tax_rate-".$partcnt."' value='".$integrated_tax_rate."' />";
					$html .= "</td>";

					$html .= "<td style='display:none;'>";  
				  		$html .= "<input style='display:none' type='text' name='particularss[".$partcnt."][dateto]' id='dateto_".$partcnt."' value='".$dateto."' size='10' class = 'date' />";
				  	$html .= "</td>";
				  	
				  	$html .= "<td style='padding-bottom: 3px;'>";
				  		if($amt > '0'){
				  			$html .= "<input readonly='readonly' style='' type='text' name='particularss[".$partcnt."][amount]' id='amount-".$partcnt."' value='".$amt."' size='8' />";
				  		} else {
				  			$html .= "<input style='' type='text' name='particularss[".$partcnt."][amount]' class='amt' id='amount-".$partcnt."' value='".$amt."' size='8' />";
				  		}
				  	$html .= "</td>";

				  	$html .= "<td style='display: none;'>";	
				  		$html .= "<input style='' type='text' name='particularss[".$partcnt."][qty]' id='qty-".$partcnt."' class='qty' value='1' size='3' />";
				  	$html .= "</td>";

				  	$html .= "<td style='padding-bottom: 3px;'>";
				  		$html .= "<input readonly='readonly' style='' type='text' name='particularss[".$partcnt."][total]' id='total-".$partcnt."' value='".$amt."' size='8' />";
				  	$html .= "</td>";

				  	$html .= "<td style='padding-bottom: 3px;'>";
				  		$html .= "<input readonly='readonly' style='' type='text' name='particularss[".$partcnt."][state_tax_value]' id='state_tax_value-".$partcnt."' value='".$state_tax_value."' size='5' />";
				  	$html .= "</td>";

				  	$html .= "<td style='padding-bottom: 3px;'>";
				  		$html .= "<input readonly='readonly' style='' type='text' name='particularss[".$partcnt."][central_tax_value]' id='central_tax_value-".$partcnt."' value='".$central_tax_value."' size='5' />";
				  	$html .= "</td>";

				  	$html .= "<td style='padding-bottom: 3px;'>";
				  		$html .= "<input readonly='readonly' style='' type='text' name='particularss[".$partcnt."][integrated_tax_value]' id='integrated_tax_value-".$partcnt."' value='".$integrated_tax_value."' size='5' />";
				  	$html .= "</td>";

				  	$html .= "<td style='padding-bottom: 3px;'>";
				  		$html .= "<input readonly='readonly' style='' type='text' name='particularss[".$partcnt."][pay]' id='pay-".$partcnt."' value='".$final_amount."' class='grand' size='8' />";
				  	$html .= "</td>";
				  	$html .= "<td style='padding-bottom: 3px;'>";
				  		$html .= "<select name='particularss[".$partcnt."][year]' id='year_".$partcnt."'>";
				  			foreach($years as $ykey => $yvalue){
				  				if($sel_year == $ykey){
				  					$html .= "<option value='".$ykey."' selected='selected'>".$yvalue."</option>";
				  				} else {
				  					$html .= "<option value='".$ykey."'>".$yvalue."</option>";
				  				}
				  			}
				  		$html .= "</select>";
				  
			  	$html .= "</tr>";      
			  
			  	if($result['updateinmaster'] == 1){
					$error_msg = '';
					$active_status = 0;
			  	}
			  
			  	$json[] = array(
					'part_name' => $result['name'],
					'part_id' => $result['particular_id'],
					'part_html' => $html,
					'error_msg' => $error_msg,
					'active_status' => $active_status,
					'partcnt' => $partcnt
			  	);
			}
	  	} else {
			$json['errors'] = 'Particular Does not Exist';
	  	}
		$this->response->setOutput(json_encode($json));
  	}

  	public function calculate() {

		$this->load->model('transaction/receipt');
		$json = array();
		$amount = $this->request->post['amount'];
		$tax = $this->request->post['tax'];
		$amount_tax = $this->request->post['pay'];
		
		//$results[$i] = $this->gettotalpay($txtcat1,$txtcat2,$txtcat3,$txtcat4,$txtcat5,$txtcat6,$txtcat7,$txtcat8,$txtcat9,$txtcat10,$txtcat11,$txtcat12,$txtcat13);
		//$results[$i] = $this->gettotalpay($txtcat1,$txtcat2,$txtcat13);
		
		$html = "<table style='border:1px solid #000;width:30%' >";
		  $html .= "<tr>";
			$html .= "<td width='1%'>";
			  $html .= "<b>Amount</b>";
			$html .= "</td>";
			$html .= "<td width='1%'>";
			  $html .= "<b>Tax</b>";
			$html .= "</td>";
			$html .= "<td width='1%'>";
			  $html .= "<b>Total amount</b>";
			$html .= "</td>";
		  $html .= "</tr>";

		  
		  $html .= "<tr style='border-bottom:0px solid;'>";
			$html .= "<td>";
			  $html .= $amount;
			$html .= "</td>";
			$html .= "<td>";
			  $html .= $tax."/-";
			$html .= "</td>";
			$html .= "<td>";
			  $html .= $amount_tax."/-";
			$html .= "</td>";
		  $html .= "</tr>";
		  
		$html .= "</table>";

		// echo '<pre>';
		// print_r($result['totalamt']);
		// exit;

		$json['htmlbox'] = $html;
		//$json['total_amt'] = $final_amount;
		$this->response->setOutput(json_encode($json));
	}

	public function print_receipt(){
	  	if(isset($this->request->get['rec_id'])){
	  		$this->load->model('transaction/receipt');
	  		require_once(DIR_SYSTEM."library/dompdf/dompdf_config.inc.php");
	  
	  		$results = $this->model_transaction_receipt->get_rec($this->request->get['rec_id']);  

	  		$filter_data['filter_particular'] = '';
	  		$part_details = $this->model_transaction_receipt->getpartdetails($this->request->get['rec_id'], $filter_data);
	  		//unset($part_details[3]);
	  		foreach ($part_details as $pkeys => $pvalues) {
				// $pvalues['DATEFROM'] = '2013-10-01';
				// $pvalues['DATETO'] = '2014-10-01';
				// echo $pvalues['DATEFROM'];
				// echo '<br />';
				// echo $pvalues['DATETO'];
				// echo '<br />';
				$date1 = new DateTime($pvalues['DATEFROM']);
				$date2 = new DateTime($pvalues['DATETO']);
				$interval = $date1->diff($date2);
				// echo '<pre>';
				// print_r($interval);
				$year = $interval->y;
				$month = $interval->m;
				$days = $interval->days;
				$day = $interval->d;
				$duration = '';

				if($year > 0){
		  			$duration = 'YEARLY';
				} elseif ($month > 0) {
					if($month == 1 && $day == 0){
			  			$duration = 'MONTHLY';
					} elseif($month >= 1 && $month <= 3){
			  			if($month == 3){
							if($day >= 1){
					  			$duration = 'HALF YEARLY';
							} else {
					  			$duration = 'QUATERLY';
							}
				  		} else {
							$duration = 'QUATERLY';  
				  		}
					} elseif($month > 3 && $month <= 6){
				  		if($month == 6){
							if($day >= 1){
					  			$duration = 'YEARLY';
							} else {
					  			$duration = 'HALF YEARLY';
							}
				  		} else {
							$duration = 'HALF YEARLY';  
				  		}
					} elseif($month > 6){
			  			$duration = 'YEARLY';
					}  
				} elseif($day < 28){
		  			$duration = 'ONCE';
				}
				//echo $duration;
				//exit;
				$part_details[$pkeys]['duration'] = $duration;
				$part_details[$pkeys]['HSN_SAC_CODE'] = $pvalues['HSN_SAC_CODE'];
				//$tax_percent = $this->model_transaction_receipt->gettaxpercent($pvalue['PARTICULAR']); 
	  		}

		  	//echo $duration;exit;
		  	$duplicate = '';
		  	if($this->request->get['duplicate'] == 1){
				//$duplicate = ' - DUPLICATE';
			}
		
		  	if($results){
		  		$code_exp = explode('-', $results['GYM_ID']);
		  		$code = $results['GYM_ID'];
				if(isset($code_exp[1])){
					$membership_prefix = $code_exp[0];
					$membership_number = $code_exp[1];
				} else {
					$membership_prefix = $code[0];
					$membership_number = substr($code, 1, 4);
				}
				$category = $results['CATEGORY'];
				$membername = $results['MEMBERNAME'];
				if($category == ''){
					$mem_addresses = $this->db1->query("SELECT `Address1`, `Address2`, `Address3`, `Address4`, `Address5`, `Category` FROM tbl_member WHERE LOWER(membership_prefix) = '".strtolower($membership_prefix)."' AND LOWER(membership_number) = '".strtolower((int)$membership_number)."' AND `Membername` = '".$membername."' ORDER BY `dtxtid` DESC ");
				} else {
					$mem_addresses = $this->db1->query("SELECT `Address1`, `Address2`, `Address3`, `Address4`, `Address5`, `Category` FROM tbl_member WHERE LOWER(membership_prefix) = '".strtolower($membership_prefix)."' AND LOWER(membership_number) = '".strtolower((int)$membership_number)."' AND `Category` = '".$category."' ");
				}
			  	$mem_address = '';
			  	if($mem_addresses->num_rows > 0){
					$mem_address = '';
					if($mem_addresses->row['Address1'] != ''){
						$mem_address .= $mem_addresses->row['Address1'].'<br />';
			  		}
			  		if($mem_addresses->row['Address2'] != ''){
						$mem_address .= $mem_addresses->row['Address2'].'<br />';
			  		}
			  		if($mem_addresses->row['Address3'] != ''){
						$mem_address .= $mem_addresses->row['Address3'].'<br />';
			  		}
			  		if($mem_addresses->row['Address4'] != ''){
						$mem_address .= $mem_addresses->row['Address4'].'<br />';
			  		}
			  		if($mem_addresses->row['Address5'] != ''){
						$mem_address .= $mem_addresses->row['Address5'].'<br />';
			  		}

			  		$category = $mem_addresses->row['Category'];
			  		if($category == 'A'){
			  			$category = 'Club';
			  		} elseif($category == 'B'){
			  			$category = 'Life';
			  		} elseif($category == 'C'){
			  			$category = 'Stand';
			  		} elseif($category == 'D'){
			  			$category = 'Lady Stand';
			  		} elseif($category == 'E'){
			  			$category = 'Local';
			  		} elseif($category == 'F'){
			  			$category = 'Local Corporate';
			  		} elseif($category == 'G'){
			  			$category = 'Temp(Art.36)';
			  		} elseif($category == 'H'){
			  			$category = 'Temp(Art.37)';
			  		} elseif($category == 'I'){
			  			$category = 'Short Term';
			  		} elseif($category == 'J'){
			  			$category = 'Invitee';
			  		}
			  	}

			  	if($results['MONTH'] <= 3){
					$prev_year = date('y', strtotime($results['YEAR'])) - 1;
					$current_year = date('y', strtotime($results['YEAR']));
					$year_val = $prev_year.'-'.$current_year;
			  	} else {
					$current_year = date('y', strtotime($results['YEAR']));
					$next_year = date('y', strtotime($results['YEAR'])) + 1;
					$year_val = $current_year.'-'.$next_year;
			  	}
			  	//echo $mem_address;exit;

			  	$text = "<!DOCTYPE>";
			  	$text .= "<html>";
					$text .= "<head>";
					$text .= "</head>";
					$text .= "<body>";
				  		$text .= "<br />";
				  		$text .= "<table border= '1' style='width:100%; text-align: center; padding: 1px; border-collapse:collapse;margin-top:5px;margin-left:10px;margin-right:30px;margin-bottom:5px;'>";
							$text .= "<thead>";
					  			$text .= "<tr>";
									$text .= "<td style='font-size: 13px;' colspan = '9'>";
						  				//$text .= "<b>HORSEPOWER GYM - TAX INVOICE".$duplicate."</b>";
						  				$text .= "<b>TAX INVOICE / RECEIPT ".$duplicate."</b>";
									$text .= "</td>";
					  			$text .= "</tr>";
								$text .= "<tr>";
									$text .= "<td style='width:25%;' colspan = '1'>";
										$text .= "<img src='view/image/royal_western_india_logo.gif' style='width:50px;height:50px;padding:0px;'>";
									$text .= "</td>";
									$text .= "<td style='width:75%;float: left;' colspan = '8'>";
										$text .= "<strong style='font-weight: bold;font-size:12px;'>Royal Western India Turf Club Ltd</strong>";
										$text .= "<p style='font-size:9px;margin-bottom: 3px;margin-top: 3px;'> Race Course, Mahalaxmi</p>";
										$text .= "<p style='font-size:9px;margin-bottom: 3px;margin-top: 3px;'> Mumbai 400034</p>";
										$text .= "<p style='font-size:9px;margin-bottom: 3px;margin-top: 3px;'> Maharashtra. Code-27</p>";
										$text .= "<p style='font-size:10px;'> CIN: U91990MH1925PLC001182</p>";    
									$text .= "</td>";
								$text .= "</tr>";
					  			$text .= "<tr>";
						  			$text .= "<td style='font-size: 8px; padding:3px;text-align:left;' colspan = '5'>";
										$text .= "<b>NAME : ".$results['MEMBERNAME']."</b>";
						  			$text .= "</td>";
						  			$text .= "<td style='font-size: 8px; padding:3px;text-align:right;' colspan = '4'>";
										// $text .= "<b>INV. NOS : ".$year_val.'/MRM/'.$results['GST_REC_ID']."</b>";
										$text .= "<b>INV. NOS : 24-25/MRM/".$results['GST_REC_ID']."</b>";
						  			$text .= "</td>";
					  			$text .= "</tr>";
					  			$text .= "<tr>";
						  			$text .= "<td style='font-size: 8px; padding:3px;text-align:left;' colspan = '5'>";
										$text .= "<b>".($mem_address);
						  			$text .= "</td>";
						  			$text .= "<td style='font-size: 8px; padding:3px;text-align:right;' colspan = '4'>";
										$text .= "<b>DATE : ".date('d-m-Y', strtotime($results['DATEOFPAYMENT']))." / Time : ".$results['TIME']."</b>";
						  			$text .= "</td>";
					  			$text .= "</tr>";
					  			$text .= "<tr>";
						 			$text .= "<td style='font-size: 8px; padding:3px;text-align:left;' colspan = '5'>";
						  				$text .= "<b>MEM NOS : ".$results['GYM_ID']." | CATEGORY : ". $category ."</b>";
						 			$text .= "</td>";
						 			$text .= "<td style='font-size: 8px; padding:3px;text-align:right;' colspan = '4'>";
						  				$text .= "<b>GSTIN : 27AABCR8519H1Z6</b>";
						 			$text .= "</td>";
					  			$text .= "</tr>";
					  			$text .= "<tr>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align:right;' colspan = '9'>";
						  				$text .= "<b>All Value & Tax Figures in Rupees</b>";
									$text .= "</td>";
					  			$text .= "</tr>";
							$text .= "</thead>";
							$text .= "<tbody>";
					  			$text .= "<tr>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align:left;'>";
						  				$text .= "<b>Nature Of Service</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: left;display: none;'>";
						  				$text .= "<b>YEAR/PERIOD</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>HSN <br /> SAC</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>TAXABLE <br /> VALUE</b>";
									$text .= "</td>";
									$text .= "<td colspan='2' style='font-size: 8px; padding:3px;text-align: center;'>";
						  				$text .= "<b>CENTRAL TAX</b>";
									$text .= "</td>";
									$text .= "<td colspan='2' style='font-size: 8px; padding:3px;text-align: center;'>";
						  				$text .= "<b>STATE TAX</b>";
									$text .= "</td>";
									$text .= "<td colspan='2' style='font-size: 8px; padding:3px;text-align: center;'>";
						  				$text .= "<b>INTEGRATED TAX</b>";
									$text .= "</td>";
					  			$text .= "</tr>";
					  			$text .= "<tr>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align:left;'>";
						  				$text .= "";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: left;display: none;'>";
						  				$text .= "";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>%</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>Amt</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>%</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>Amt</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>%</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>Amt</b>";
									$text .= "</td>";
					  			$text .= "</tr>";
					  			$total_central_tax = 0;
					  			$total_state_tax = 0;
					  			$total_integrated_tax = 0;
					  			foreach($part_details as $pkey => $pvalue){
									$text .= "<tr>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align:left;'>";
											$text .= "".$pvalue['PARTICULAR'];
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: left;display: none;'>";
											$text .= "".$pvalue['year']."";
											//$text .= "<br>".$pvalue['DATEFROM']."<br>".$pvalue['DATETO'];
											//$text .= "<br>".$pvalue['DATEFROM']." - ".$pvalue['DATETO']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['HSN_SAC_CODE']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['TOTAL']."";
						  				$text .= "</td>";
						  					$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['CENTRAL_TAX_RATE']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['CENTRAL_TAX_VALUE']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['STATE_TAX_RATE']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['STATE_TAX_VALUE']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['INTEGRATED_TAX_RATE']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['INTEGRATED_TAX_VALUE']."";
						  				$text .= "</td>";
									$text .= "</tr>";
									$total_central_tax = $total_central_tax + $pvalue['CENTRAL_TAX_VALUE'];
									$total_state_tax = $total_state_tax + $pvalue['STATE_TAX_VALUE'];
									$total_integrated_tax = $total_integrated_tax + $pvalue['INTEGRATED_TAX_VALUE'];
					  			}
					  			$text .= "<tr>";
									$text .= "<td colspan='2' style='font-size: 7px; padding:3px;text-align:left;font-weight: bold;'>";
						  				$text .= "Total Taxable Value:";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "".$results['TOTAL_AMOUNT']."";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "&nbsp;";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "".number_format($total_central_tax, 2,".",".")."";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "&nbsp;";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "".number_format($total_state_tax, 2,".",".")."";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "&nbsp;";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "".number_format($total_integrated_tax, 2,".",".")."";
									$text .= "</td>";
					  			$text .= "</tr>";
								$text .= "<tr>";
									$text .= "<td colspan='2' style='font-size: 7px; padding:3px;text-align:left;font-weight: bold;'>";
						  				$text .= "Total GST:";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "".$results['TOTAL_TAX']."";
									$text .= "</td>";
									$text .= "<td colspan = '6' style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "&nbsp;";
									$text .= "</td>";
					  			$text .= "</tr>";
					  			$text .= "<tr>";
									$text .= "<td colspan='2' style='font-size: 7px; padding:3px;text-align:left;font-weight: bold;'>";
						  				$text .= "Total Invoice Value:";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "".$results['TOTAL_PAY']."";
									$text .= "</td>";
									$text .= "<td colspan = '6' style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "&nbsp;";
									$text .= "</td>";
					  			$text .= "</tr>";

					  			if($results['NARR1'] != ''){
						  			$text .= "<tr>";
										$text .= "<td colspan='9' style='text-align:left; padding:3px;font-size:7px;'>";
							  				$text .= "Narraton : " . $results['NARR1'];
											$text .= "</td>";
						  			$text .= "</tr>";
						  		}

					  			$text .= "<tr>";
									$text .= "<td colspan = '9' style='font-size: 7px; padding:3px;text-align:left;'>";
						  				if($results['PAYMENTMETHOD'] == 'Cheque'){
											$text .= "Payment By : ".$results['PAYMENTMETHOD']."-".$results['CHQNO']."";
						  				} else {
											$text .= "Payment By : ".$results['PAYMENTMETHOD']."";  
						  				}
									$text .= "</td>";
					  			$text .= "</tr>";
					  
					  			$text .= "<tr>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:left;' colspan = '9'>";
							  			if($results['PAYMENTMETHOD'] == 'Cheque'){
											$text .= "Bank : ".$results['BKNAME']." (".$results['BKBRANCH'].")";
							  			} else {
											$text .= "&nbsp;";
							  			}
									$text .= "</td>";
					  			$text .= "</tr>";

					  			$text .= "<tr>";
									$text .= "<td colspan='9' style='text-align:left; padding:3px;font-size:7px;'>";
						  				$text .= "Rs. " . $this->decimal_to_words($results['TOTAL_PAY']);
										$text .= "</td>";
					  			$text .= "</tr>";

					  			$text .= "<tr>";
									$text .= "<td colspan='9' style='text-align:right;font-size:7px;padding-top: 30px;'>";
						  				$text .= "Authorised Signature";
									$text .= "</td>";
					  			$text .= "</tr>";

					  			$text .= "<tr>";
									$text .= "<td colspan='9' style='text-align:center;font-size:7px;'>";
						  				$text .= "By ".$this->user->getUserName()."";
									$text .= "</td>";
					  			$text .= "</tr>";
							$text .= "</tbody>";
				  		$text .= "</table>";
					
						$text .= "<hr style='margin-left:30px;'>";
					  	if(count($part_details) > 0){
							$text .= "<div style='page-break-before:always;'></div>";
							$text .= "<table border= '1' style='width:100%; text-align: center; padding: 1px; border-collapse:collapse;margin-top:5px;margin-left:10px;margin-right:30px;margin-bottom:15px;'>";
					  	} else {
							$text .= "<table border= '1' style='width:100%; text-align: center; padding: 1px; border-collapse:collapse;margin-top:5px;margin-left:10px;margin-right:30px;'>"; 
					  	}
							$text .= "<thead>";
							  	$text .= "<tr>";
									$text .= "<td style='font-size: 13px;' colspan = '9'>";
								  		//$text .= "<b>HORSEPOWER GYM - TAX INVOICE".$duplicate."</b>";
								  		$text .= "<b>TAX INVOICE / RECEIPT ".$duplicate."</b>";
									$text .= "</td>";
							  	$text .= "</tr>";
								$text .= "<tr>";
									$text .= "<td style='width:25%;' colspan = '1'>";
										// $text .= "<img src='view/image/royal_western_india_logo.gif' style='width:50px;height:50px;padding:0px;'>";
									$text .= "</td>";
									$text .= "<td style='width:75%;' colspan = '8'>";
										$text .= "<strong style='font-weight: bold;font-size:12px;'>Royal Western India Turf Club Ltd</strong>";
										$text .= "<p style='font-size:9px;margin-bottom: 3px;margin-top: 3px;'> Race Course, Mahalaxmi</p>";
										$text .= "<p style='font-size:9px;margin-bottom: 3px;margin-top: 3px;'> Mumbai 400034</p>";
										$text .= "<p style='font-size:9px;margin-bottom: 3px;margin-top: 3px;'> Maharashtra. Code-27</p>";
										$text .= "<p style='font-size:10px;'> CIN: U91990MH1925PLC001182</p>";    
									$text .= "</td>";
								$text .= "</tr>";
							  	$text .= "<tr>";
						  			$text .= "<td style='font-size: 8px; padding:3px;text-align:left;' colspan = '5'>";
										$text .= "<b>NAME : ".$results['MEMBERNAME']."</b>";
						  			$text .= "</td>";
						  			$text .= "<td style='font-size: 8px; padding:3px;text-align:right;' colspan = '4'>";
										//$text .= "<b>INV. NOS : ".$year_val.'-MEM-'.$results['GST_REC_ID']."</b>";
										$text .= "<b>INV. NOS : RWITC/MM/".$results['GST_REC_ID']."</b>";
						  			$text .= "</td>";
					  			$text .= "</tr>";
					  			$text .= "<tr>";
						  			$text .= "<td style='font-size: 8px; padding:3px;text-align:left;' colspan = '5'>";
										$text .= "<b>".($mem_address)."GST No :- 27ADZPR4666H1ZL</b>";
						  			$text .= "</td>";
						  			$text .= "<td style='font-size: 8px; padding:3px;text-align:right;' colspan = '4'>";
										$text .= "<b>DATE : ".date('d-m-Y', strtotime($results['DATEOFPAYMENT']))." / Time : ".$results['TIME']."</b>";
						  			$text .= "</td>";
					  			$text .= "</tr>";
					  			$text .= "<tr>";
						 			$text .= "<td style='font-size: 8px; padding:3px;text-align:left;' colspan = '5'>";
						  				$text .= "<b>MEM NOS : ".$results['GYM_ID']." | CATEGORY : ". $category ."</b>";
						 			$text .= "</td>";
						 			$text .= "<td style='font-size: 8px; padding:3px;text-align:right;' colspan = '4'>";
						  				$text .= "<b>GSTIN : 27AABCR8519H1Z6</b>";
						 			$text .= "</td>";
					  			$text .= "</tr>";
					  			$text .= "<tr>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align:right;' colspan = '9'>";
						  				$text .= "<b>All Value & Tax Figures in Rupees</b>";
									$text .= "</td>";
					  			$text .= "</tr>";
							$text .= "</thead>";
							$text .= "<tbody>";
					  			$text .= "<tr>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align:left;'>";
						  				$text .= "<b>Nature Of Service</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: left;display: none;'>";
						  				$text .= "<b>YEAR/PERIOD</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>HSN <br /> SAC</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>TAXABLE <br /> VALUE</b>";
									$text .= "</td>";
									$text .= "<td colspan='2' style='font-size: 8px; padding:3px;text-align: center;'>";
						  				$text .= "<b>CENTRAL TAX</b>";
									$text .= "</td>";
									$text .= "<td colspan='2' style='font-size: 8px; padding:3px;text-align: center;'>";
						  				$text .= "<b>STATE TAX</b>";
									$text .= "</td>";
									$text .= "<td colspan='2' style='font-size: 8px; padding:3px;text-align: center;'>";
						  				$text .= "<b>INTEGRATED TAX</b>";
									$text .= "</td>";
					  			$text .= "</tr>";
					  			$text .= "<tr>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align:left;'>";
						  				$text .= "";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: left;display: none;'>";
						  				$text .= "";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>%</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>Amt</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>%</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>Amt</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>%</b>";
									$text .= "</td>";
									$text .= "<td style='font-size: 8px; padding:3px;text-align: right;'>";
						  				$text .= "<b>Amt</b>";
									$text .= "</td>";
					  			$text .= "</tr>";
					  			$total_central_tax = 0;
					  			$total_state_tax = 0;
					  			$total_integrated_tax = 0;
					  			foreach($part_details as $pkey => $pvalue){
									$text .= "<tr>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align:left;'>";
											$text .= "".$pvalue['PARTICULAR'];
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: left;display: none;'>";
											$text .= "".$pvalue['year']."";
											//$text .= "<br>".$pvalue['DATEFROM']."<br>".$pvalue['DATETO'];
											//$text .= "<br>".$pvalue['DATEFROM']." - ".$pvalue['DATETO']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['HSN_SAC_CODE']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['TOTAL']."";
						  				$text .= "</td>";
						  					$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['CENTRAL_TAX_RATE']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['CENTRAL_TAX_VALUE']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['STATE_TAX_RATE']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['STATE_TAX_VALUE']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['INTEGRATED_TAX_RATE']."";
						  				$text .= "</td>";
						  				$text .= "<td style='font-size: 7px; padding:3px;text-align: right;'>";
											$text .= "".$pvalue['INTEGRATED_TAX_VALUE']."";
						  				$text .= "</td>";
									$text .= "</tr>";
									$total_central_tax = $total_central_tax + $pvalue['CENTRAL_TAX_VALUE'];
									$total_state_tax = $total_state_tax + $pvalue['STATE_TAX_VALUE'];
									$total_integrated_tax = $total_integrated_tax + $pvalue['INTEGRATED_TAX_VALUE'];
					  			}
							  	$text .= "<tr>";
									$text .= "<td colspan='2' style='font-size: 7px; padding:3px;text-align:left;font-weight: bold;'>";
						  				$text .= "Total Taxable Value:";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "".$results['TOTAL_AMOUNT']."";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "&nbsp;";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "".number_format($total_central_tax, 2,".",".")."";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "&nbsp;";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "".number_format($total_state_tax, 2,".",".")."";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "&nbsp;";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "".number_format($total_integrated_tax, 2,".",".")."";
									$text .= "</td>";
					  			$text .= "</tr>";
								$text .= "<tr>";
									$text .= "<td colspan='2' style='font-size: 7px; padding:3px;text-align:left;font-weight: bold;'>";
						  				$text .= "Total GST:";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "".$results['TOTAL_TAX']."";
									$text .= "</td>";
									$text .= "<td colspan = '6' style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "&nbsp;";
									$text .= "</td>";
					  			$text .= "</tr>";
					  			$text .= "<tr>";
									$text .= "<td colspan='2' style='font-size: 7px; padding:3px;text-align:left;font-weight: bold;'>";
						  				$text .= "Total Invoice Value:";
									$text .= "</td>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "".$results['TOTAL_PAY']."";
									$text .= "</td>";
									$text .= "<td colspan = '6' style='font-size: 7px; padding:3px;text-align:right;'>";
						  				$text .= "&nbsp;";
									$text .= "</td>";
					  			$text .= "</tr>";

					  			if($results['NARR1'] != ''){
						  			$text .= "<tr>";
										$text .= "<td colspan='9' style='text-align:left; padding:3px;font-size:7px;'>";
							  				$text .= "Narraton : " . $results['NARR1'];
											$text .= "</td>";
						  			$text .= "</tr>";
						  		}

					  			$text .= "<tr>";
									$text .= "<td colspan = '9' style='font-size: 7px; padding:3px;text-align:left;'>";
						  				if($results['PAYMENTMETHOD'] == 'Cheque'){
											$text .= "Payment By : ".$results['PAYMENTMETHOD']."-".$results['CHQNO']."";
						  				} else {
											$text .= "Payment By : ".$results['PAYMENTMETHOD']."";  
						  				}
									$text .= "</td>";
					  			$text .= "</tr>";
					  
					  			$text .= "<tr>";
									$text .= "<td style='font-size: 7px; padding:3px;text-align:left;' colspan = '9'>";
							  			if($results['PAYMENTMETHOD'] == 'Cheque'){
											$text .= "Bank : ".$results['BKNAME']."";
							  			} else {
											$text .= "&nbsp;";
							  			}
									$text .= "</td>";
					  			$text .= "</tr>";

					  			$text .= "<tr>";
									$text .= "<td colspan='9' style='text-align:left; padding:3px;font-size:7px;'>";
						  				$text .= "Rs. " . $this->decimal_to_words($results['TOTAL_PAY']);
										$text .= "</td>";
					  			$text .= "</tr>";

					  			$text .= "<tr>";
									$text .= "<td colspan='9' style='text-align:right;font-size:7px;padding-top: 30px;'>";
						  				$text .= "Authorised Signature";
									$text .= "</td>";
					  			$text .= "</tr>";

					  			$text .= "<tr>";
									$text .= "<td colspan='9' style='text-align:center;font-size:7px;'>";
						  				$text .= "By ".$this->user->getUserName()."";
									$text .= "</td>";
					  			$text .= "</tr>";
							$text .= "</tbody>";
						$text .= "</table>";
						$text .= "<h3 style='text-align:center;font-size:7px;'>OFFICE USE</h3>";
					$text .= "</body>";
				$text .= "</html>";
				// echo "<pre>";print_r($text);exit;
			  	$dompdf = new DOMPDF();
			  	$dompdf->load_html($text);
			  	$dompdf->set_paper('letter', 'portrait');
			  	//$dompdf->set_paper("legal", "landscape" );
			  	$dompdf->render();
			  	$dompdf->stream("RWITC/MM/".$results['GST_REC_ID'].".pdf");
		  	}
	  	}
	}

  	public function decimal_to_words($x) {
		$x = str_replace(',','',$x);
		$pos = strpos((string)$x, ".");
		if ($pos !== false) { 
		  $decimalpart= substr($x, $pos+1, 2); 
		  $x = substr($x,0,$pos); 
		}
		$tmp_str_rtn = $this->number_to_words($x);
		if(!empty($decimalpart) && $decimalpart != '00' && $decimalpart != '0') {
		  $tmp_str_rtn .= ' and '  . $this->number_to_words ($decimalpart) . ' paise only';
		} else {
		  $tmp_str_rtn .= ' only';  
		}
		return   strtoupper($tmp_str_rtn);
  	}	 

  	public function number_to_words ($x) {
		$nwords = array(  "", "one", "two", "three", "four", "five", "six", "seven", "eight", "nine", "ten", "eleven", "twelve", "thirteen", "fourteen", "fifteen", "sixteen", "seventeen", "eightteen", "nineteen", "twenty", 30 => "thirty", 40 => "fourty", 50 => "fifty", 60 => "sixty", 70 => "seventy", 80 => "eigthy", 90 => "ninety" );
		//global $nwords; 
		if(!is_numeric($x)){
		  $w = '#';
		} else if(fmod($x, 1) != 0) {
		  $w = '#';
		} else {
		  if($x < 0) {
			$w = 'minus ';
			$x = -$x;
		  } else {
			$w = '';
		  }
		  if($x < 21) {
			if(!isset($nwords[$x])){
			  $x = ltrim($x, '0');
			}
			if($x != ''){ 
			  $w .= $nwords[$x];
			}
		  } else if($x < 100) {
			$w .= $nwords[10 * floor($x/10)];
			$r = fmod($x, 10);
			if($r > 0) {
			  $w .= ' '. $nwords[$r];
			}
		  } else if($x < 1000) {
			$w .= $nwords[floor($x/100)] .' hundred';
			$r = fmod($x, 100);
			if($r > 0) {
			  $w .= ' '. $this->number_to_words($r);
			}
		  } else if($x < 100000) {
			$w .= $this->number_to_words(floor($x/1000)) .' thousand';
			$r = fmod($x, 1000);
			if($r > 0) {
			  $w .= ' ';
			  if($r < 100) {
				$w .= ' ';
			  }
			  $w .= $this->number_to_words($r);
			}
		  } else {
			$w .= $this->number_to_words(floor($x/100000)) .' lakh';
			$r = fmod($x, 100000);
			if($r > 0) {
			  $w .= ' ';
			  if($r < 100) {
				$word .= ' ';
			  }
			  $w .= $this->number_to_words($r);
			}
		  }
		}
		return $w;
  	}

  	protected function validateForm() { 
	  	if (!$this->user->hasPermission('modify', 'transaction/receipt')) {
			$this->error['warning'] = $this->language->get('error_permission');
	  	}
	  	// echo "<pre>";
	  	// print_r($this->request->post);
	  	// exit;

	  	if ((utf8_strlen($this->request->post['membername']) < 1) || (utf8_strlen($this->request->post['membername']) > 255)) {
			$this->error['membername'] = 'Please enter the Member Name';
	  	}

	  	$ismemeberexist = $this->model_transaction_receipt->ismemeberexist_by_id($this->request->post['dtxtid']);
	  	// echo '<pre>';
	  	// print_r($ismemeberexist);
	  	// exit;
	  	if($ismemeberexist == 0){
			$this->error['membername'] = 'Member Does not exist';
	  	}

	  	if ($this->request->post['gym_id'] == '') {
			$this->error['gym_id'] = 'Please enter Membership Number';
	  	}

	  	$typeofpayment = $this->request->post['typeofpayment'];
	  	
	  	if($typeofpayment != '0') {
			if($typeofpayment == 'Cheque' ){
		  		if ($this->request->post['dateofpayment'] == '') {
			  		$this->error['membername'] = 'Please enter Date Of Payment';
		  		}

		  		if ((utf8_strlen($this->request->post['bankname']) < 1) || (utf8_strlen($this->request->post['bankname']) > 255)) {
			  		$this->error['bankname'] = 'Please enter Bank Of Name';
		  		}

		  		if ((utf8_strlen($this->request->post['branchname']) < 1) || (utf8_strlen($this->request->post['branchname']) > 255)) {
			  		$this->error['branchname'] = 'Please enter Branch Name';
		  		}

		  		if ((utf8_strlen($this->request->post['cheqno']) < 1) || (utf8_strlen($this->request->post['cheqno']) > 255)) {
			  		$this->error['cheqno'] = 'Please enter Cheque Number';
		  		}

		  		if ($this->request->post['cheqdate'] == '') {
			  		$this->error['cheqdate'] = 'Please enter Cheque Date';
		  		}

		  		if ($this->request->post['cheque_amount'] == '' || $this->request->post['cheque_amount'] == '0') {
			  		$this->error['cheque_amount'] = 'Please enter Cheque/Cash Amount';
		  		}      	 
			} else {
		  		if ($this->request->post['dateofpayment'] == '') {
			  		$this->error['membername'] = 'Please enter Date Of Payment';
		  		}

		  		if ($this->request->post['cheque_amount'] == '' || $this->request->post['cheque_amount'] == '0') {
			  		$this->error['cheque_amount'] = 'Please enter Cheque/Cash Amount';
		  		}
			}
	  	} else {
			$this->error['typeofpayment'] = 'Please Select Type Of Payment';
	  	}

	  	$checking_val = $this->request->post['grand_total'] + ($this->request->post['sundry_amount']);
	  	$cheque_amount = $this->request->post['cheque_amount'];
	  	if($typeofpayment == 'Cheque' || $typeofpayment  == 'Cash'){
	  		if($checking_val =='0' || $checking_val <'30' ){
	  			$this->error['typeofpayment'] = 'Cheque/cash amount wrong OR less then 30';
	  		} else {
		  		if($checking_val != $cheque_amount) {
		  			$this->error['typeofpayment'] = 'Sundry amount wrong';
			  	}
			}
		}

		if (!$this->error) {
	  		return true;
	  	} else {
			return false;
	  	}
  	}

  	public function cancelrec(){
		$this->load->model('transaction/receipt');
		$rec_id = 0;
		if(isset($this->request->get['REC_ID'])){
	  		$rec_id = $this->request->get['REC_ID'];
	  		$this->model_transaction_receipt->cancelrec($this->request->get['REC_ID']);
	  		$this->session->data['warning'] = 'Receipt Canceled';
		}	
		$this->redirect($this->url->link('transaction/receipt/modify_receipt', 'token=' . $this->session->data['token'], 'SSL'));
  	}

  	public function modify_receipt() {  
	  	$this->language->load('transaction/receipt');
	  
		$this->document->setTitle($this->language->get('heading_title')); 
		// echo '<pre>';
		// print_r($this->request->get);
		// exit;
		if (isset($this->request->get['filter_date'])) {
		  $filter_date = $this->request->get['filter_date'];
		} else {
		  $filter_date = null;
		}

		if (isset($this->request->get['filter_gym_id'])) {
		  $filter_gym_id = $this->request->get['filter_gym_id'];
		} else {
		  $filter_gym_id = null;
		}

		if (isset($this->request->get['filter_id'])) {
		  $filter_id = $this->request->get['filter_id'];
		} else {
		  $filter_id = null;
		}

		if (isset($this->request->get['filter_name'])) {
		  $filter_name = $this->request->get['filter_name'];
		} else {
		  $filter_name = null;
		}

		$url = '';
		
		if (isset($filter_name) && $filter_name != null) {
		  $url .= '&filter_name=' . $filter_name;
		}

		if (isset($filter_date) && $filter_date != null) {
		  $url .= '&filter_date=' . $filter_date;
		}

		if (isset($filter_id) && $filter_id != null) {
		  $url .= '&filter_id=' . $filter_id;
		}

		if (isset($filter_gym_id) && $filter_gym_id != null) {
		  $url .= '&filter_gym_id=' . $filter_gym_id;
		}

		

		$this->data['breadcrumbs'] = array();

		$this->data['breadcrumbs'][] = array(
			'text'      => $this->language->get('text_home'),
			 'href'     => $this->url->link('common/home', 'token=' . $this->session->data['token'], 'SSL'),
			'separator' => false
		);

		$this->data['breadcrumbs'][] = array(
			'text'      => $this->language->get('heading_title'),
			'href'      => $this->url->link('transactionn/receipt', 'token=' . $this->session->data['token'], 'SSL'),           
			'separator' => ' :: '
		);

		$this->load->model('transaction/receipt');
		

		$data1 = array(
		  'filter_date' => $filter_date,
		  'filter_id'   => $filter_id,
		  'filter_gym_id' => $filter_gym_id, 
		  'filter_name' => $filter_name, 
		);

		$recdatas = array();
		if(isset($this->request->get['once'])){
			//if ( (isset($this->request->get['filter_date']) && $this->request->get['filter_date'] != null || isset($this->request->get['filter_id']) && $this->request->get['filter_id'] != null || isset($this->request->get['filter_gym_id']) && $this->request->get['filter_gym_id'] != null) && !isset($this->request->get['rec_id']) ) {
				$recdatas = $this->model_transaction_receipt->getrecdata($data1);
			  	foreach ($recdatas as $rkey => $rvalue) {
					$recdatas[$rkey]['print_href'] = $this->url->link('transaction/receipt/print_receipt', 'token=' . $this->session->data['token'].'&rec_id='.$rvalue['REC_ID'].'&duplicate=1'.$url, 'SSL');
					$recdatas[$rkey]['cancel_href'] = $this->url->link('transaction/receipt/cancelrec', 'token=' . $this->session->data['token'].'&REC_ID='.$rvalue['REC_ID'].$url, 'SSL');
					$recdatas[$rkey]['href1'] = $this->url->link('transaction/receipt/modify_receipt', 'token=' . $this->session->data['token'], 'SSL');
			  	}
			//}
		}

		$this->data['recdatas'] = $recdatas;
		$this->data['hidden_field'] = 0;
		$this->data['editable'] = 0;
		$rec_id = 0;
		if(isset($this->request->get['rec_id']) && $this->request->get['rec_id'] != 0){
		  $rec_id = $this->request->get['rec_id'];
		  $rec_det = $this->model_transaction_receipt->get_rec($rec_id);
		  
		  if ( (isset($this->request->get['filter_date']) && $this->request->get['filter_date'] != null) || (isset($this->request->get['filter_id']) && $this->request->get['filter_id'] != null) || (isset($this->request->get['filter_gym_id']) && $this->request->get['filter_gym_id'] != null) ){
			$this->data['hidden_field'] = 1;
		  }
		  $this->data['editable'] = 1; 
		}

		$this->data['heading_title'] = $this->language->get('heading_title');

		$this->data['tab_general'] = $this->language->get('tab_general');     
		  
		$this->data['token'] = $this->session->data['token'];
		
		if (isset($this->error['warning'])) {
		  $this->data['error_warning'] = $this->error['warning'];
		} elseif(isset($this->data['warning'])) {
		  $this->data['error_warning'] = $this->data['warning'];
		} elseif(isset($this->session->data['warning'])){
		  $this->data['error_warning'] = $this->session->data['warning'];
		  unset($this->session->data['warning']);
		} else {
		  $this->data['error_warning'] = '';
		}

		if (isset($this->session->data['success'])) {
		  $this->data['success'] = $this->session->data['success'];
		  unset($this->session->data['success']);
		} else {
		  $this->data['success'] = '';
		}

		if (isset($this->session->data['printbtn']) && isset($this->request->get['rec_id']) ) {
		  	$printstatus = $this->session->data['printbtn'];
		  	if($printstatus == 1){
				$this->data['printbtn'] = 1;  
		  	} else {
				$this->data['printbtn'] = 0;
		  	}
		  	//unset($this->session->data['printbtn']);
		} else {
		  	$this->data['printbtn'] = 0;
		}

		if (isset($this->request->post['REC_ID'])) {
			$this->data['REC_ID'] = $this->request->post['REC_ID'];
		} elseif(isset($rec_det['REC_ID']) && $rec_det['REC_ID'] != '') {
			$this->data['REC_ID'] = $rec_det['REC_ID'];
	 	} else {
			$this->data['REC_ID'] = 0;
		}

		if (isset($this->request->post['ACCTSNO'])) {
			$this->data['ACCTSNO'] = $this->request->post['ACCTSNO'];
		} elseif(isset($rec_det['ACCTSNO']) && $rec_det['ACCTSNO'] != '') {
			$this->data['ACCTSNO'] = $rec_det['ACCTSNO'];
	 	} else {
			$this->data['ACCTSNO'] = 0;
		}

		if (isset($this->request->post['GST_REC_ID'])) {
			$this->data['GST_REC_ID'] = $this->request->post['GST_REC_ID'];
		} elseif(isset($rec_det['GST_REC_ID']) && $rec_det['GST_REC_ID'] != '') {
			$this->data['GST_REC_ID'] = $rec_det['GST_REC_ID'];
		} elseif(isset($this->request->get['filter_id']) && $this->request->get['filter_id'] != 0) {
			$this->data['GST_REC_ID'] = $this->request->get['filter_id'];
		} else {
			$this->data['GST_REC_ID'] = '';
		}

		$this->data['text_no_results'] = "No records found";    
	  
		$this->data['cancel'] = $this->url->link('transaction/receipt/modify_receipt', 'token=' . $this->session->data['token'], 'SSL');
		
		if(isset($this->request->get['rec_id'])){
		  $rec_id = $this->request->get['rec_id'];
		} elseif(isset($this->request->get['filter_id'])){
		  $rec_id = $this->request->get['filter_id'];
		} else {
		  $rec_id = 0;
		}

		$this->data['cancelrec'] = $this->url->link('transaction/receipt/cancelrec', 'token=' . $this->session->data['token'].'&REC_ID='.$rec_id, 'SSL');

		$this->data['filter_date'] = $filter_date;
		$this->data['filter_id'] = $filter_id;
		$this->data['filter_gym_id'] = $filter_gym_id;
		$this->data['filter_name'] = $filter_name;

		$this->template = 'catalog/modify_receipt.tpl';
		$this->children = array(
		  'common/header',
		  'common/footer'
		);
			
		$this->response->setOutput($this->render());
	}
}
