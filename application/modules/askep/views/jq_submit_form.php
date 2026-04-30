<script>
	var globalCallBackSimpan = "<?php echo!empty($arrFuncCallBack['simpan']) ? $arrFuncCallBack['simpan'] : ''; ?>";
	var globalCallBackUbah = "<?php echo!empty($arrFuncCallBack['ubah']) ? $arrFuncCallBack['ubah'] : ''; ?>";
	var globalCallBackBatal = "<?php echo!empty($arrFuncCallBack['batal']) ? $arrFuncCallBack['batal'] : ''; ?>";
	var globalCallBackBeforeSimpan = "<?php echo!empty($arrFuncCallBack['beforeSimpan']) ? $arrFuncCallBack['beforeSimpan'] : ''; ?>";
	var gExtParamsSimpan = {};

	let mDrawForm = function() {
		let self = this;
		this.status = true;
	};

	function showLoadingNotification(msg) {
		if (msg == '' || msg == undefined) {
			msg = 'Loading...';
		}

		$('#loading-notif').text(msg);
		$('#loading').modal('show');
	}

	function hideLoadingNotification() {
		$('#loading').modal('hide');
	}

	function enableForm(container, notSelectors) {
		if(typeof notSelectors === 'undefined') {
			notSelectors = '';
		}
		//$('#' + container).find('input, select, textarea, button').not('[data-always-disabled="1"]').each(function(i, val) {
		// $('#' + container).find('input, select, textarea, button').each(function (i, val) {
		$('#' + container).find('input, select, textarea, button').not(notSelectors).each(function (i, val) {
			$(this).prop('disabled', false);
		});
	}

	function disableForm(container, notSelector) {
		var strNotSelector = '';
		if (typeof notSelector != 'undefined') {
			strNotSelector = notSelector;
		}
		$('#' + container).find('input, select, textarea, button').not(strNotSelector).each(function (i, val) {
			$(this).prop('disabled', true);
		});
		enableForm('formHdDataPasien');
	}

	function clearForm(container, notSelector) {
		$('#' + container).find('input, select, textarea').not(notSelector).each(function (i, val) {
			var $this = $(this);
			if ($this.prop('tagName').toLowerCase() == 'select') {
				$this.val($(this).find('option').eq(0).val());
			} else if (($this.prop('tagName').toLowerCase() == 'input' && ($this.attr('type') == 'text' || $this.attr('type') == 'hidden')) || $this.prop('tagName').toLowerCase() == 'textarea') {
				$this.val('');
			} else if (($this.prop('tagName').toLowerCase() == 'input' && ($this.attr('type') == 'checkbox') || $this.attr('type') == 'radio')) {
				$this.prop('checked', false);
			}
		});
	}

	function resetValidationForm(containerId, notId) {
		$("div[class*=popover]", '#' + containerId).not('.popover-inner, .popover-content').each(function () {
			$(this).hide();
		});
		var strNotId = '';
		if (notId != undefined) {
			strNotId = strNotId + notId;
		}
		$('input,select,textarea', '#' + containerId).not('.select2-input, [id^=s2id_]' + strNotId).each(function () {
			$(this).removeClass('error');
			var divError = $(this).parents("div[class*=error]").eq(0);
			divError.removeClass('error');
		});
	}

	function generateOptions(objData, selectedVal) {
		var opt = '';

		$.each(objData, function (key, val) {
			var selected = '';
			if (selectedVal != undefined) {
				if (key == selectedVal) {
					selected = 'selected';
				}
			}
			opt += '<option value="' + key + '" ' + selected + '>' + val + '</option>';
		});
		return opt;
	}

	function generateOptionsWithAttrData(arrData, selectedVal) {
		var opt = '';

		$.each(arrData, function (i, arrVal) {
			var data = '';
			if (typeof arrVal.data != 'undefined') {
				$.each(arrVal.data, function (j, objVal) {
					data += j + '="' + objVal + '" ';
				});
			}

			opt += '<option value="' + arrVal.kode + '" ' + data + '>' + arrVal.text + '</option>';
		});
		return opt;
	}

	function calcAge(birthdate, outputParam) {
		if (birthdate != '') {
			var senddate = getServerDate(); // in   "dd-mm-yyyy" format
			var x = birthdate.split("-");
			var y = senddate.split("-");
			var bdays = x[0];
			var bmonths = x[1];
			var byear = x[2];

			var sdays = y[0];
			var smonths = y[1];
			var syear = y[2];

			if (sdays < bdays)
			{
				sdays = parseInt(sdays) + 30;
				smonths = parseInt(smonths) - 1;
				var fdays = sdays - bdays;
			} else {
				var fdays = sdays - bdays;
			}

			if (smonths < bmonths)
			{
				smonths = parseInt(smonths) + 12;
				syear = syear - 1;
				var fmonths = smonths - bmonths;
			} else
			{
				var fmonths = smonths - bmonths;
			}

			var fyear = syear - byear;

			var output = '';
			if (outputParam != undefined && outputParam == 'd') {
				output = fdays;
			} else if (outputParam != undefined && outputParam == 'm') {
				output = fmonths;
			} else if (outputParam != undefined && outputParam == 'y') {
				output = fyear;
			} else {
				output = fyear + ' th ' + fmonths + ' bl ' + fdays + ' hari';
			}

			return output;
		}
	}

	function addMinutes(hourMinutes, addedMinutes) {
		var currentDate = getServerDate(),
				splitDate = currentDate.split('-'),
				year = splitDate[2],
				month = parseInt(splitDate[1]) - 1,
				day = splitDate[0],
				splitTime = hourMinutes.split(':'),
				hour = splitTime[0],
				minute = splitTime[1],
				second = 0,
				misec = 0,
				currentTime = new Date(year, month, day, hour, minute, second, misec).getTime(),
				resultTime = currentTime + (parseInt(addedMinutes) * 60 * 1000), // in miliseconds

				finalTime = new Date(resultTime),
				getHour = finalTime.getHours(),
				getMinutes = finalTime.getMinutes();

		if (getHour < 10) {
			getHour = '0' + getHour;
		}

		if (getMinutes < 10) {
			getMinutes = '0' + getMinutes;
		}

		return getHour + ':' + getMinutes;
	}

	function addDays(dateMonthYear, days) {
		var splitDate = dateMonthYear.split('-'),
				year = splitDate[2],
				month = parseInt(splitDate[1]) - 1,
				day = splitDate[0],
				hour = 0,
				minute = 0,
				second = 0,
				misec = 0,
				currentTime = new Date(year, month, day, hour, minute, second, misec).getTime(),
				resultTime = currentTime + (parseInt(days) * 24 * 60 * 60 * 1000), // in miliseconds

				finalTime = new Date(resultTime),
				getDate = finalTime.getDate(),
				getMonth = finalTime.getMonth(),
				getFullYear = finalTime.getFullYear();

		var realMonth = parseInt(getMonth) + 1;
		if (getDate < 10) {
			getDate = '0' + getDate;
		}

		if (realMonth < 10) {
			realMonth = '0' + realMonth;
		}

		return getDate + '-' + realMonth + '-' + getFullYear;
	}

	$(document).ready(function () {
		disableForm('generatedFormContainer');
		$('[id^="btnSimpan_"]').click(function (event) {
			var validBefore = true;
			var $this = $(this);
			var btnId = $this.prop('id');
			var arrBtnId = btnId.split('_');
			var kodeTabUtama = arrBtnId[1];
			
			if (globalCallBackBeforeSimpan.length) {
				var fnb = window[globalCallBackBeforeSimpan];
				if (typeof fnb === 'function') {
					validBefore = fnb(kodeTabUtama);
				}
			}

			if (validBefore === true) {
				var $frm = $('#frm_' + kodeTabUtama);

				// remove all disabled properties
				//            $disabled = $frm.find(':disabled').prop('disabled', false);
				// $disabled = $frm.find('[data-always-disabled="1"]').prop('disabled', false);

				// get all the input fields
				var $formData = $frm.serializeObject();

				// re-disabled the form that enabled before
				// $disabled.prop('disabled', true);

				$frm.validate({ignore: ""});
				// enable data pasien
				enableForm('formHdDataPasien');
				
				var params = {
				    hdTkpasId: $('#hdTkpasId').val(),
				    hdNoReg: $('#hdNoReg').val(),
				    hdNoMr: $('#hdNoMr').val(),
				    hdKodeInstalasi: $('#hdKodeInstalasi').val(),
				    hdKodeRuangRawat: $('#hdKodeRuangRawat').val(),
				    hdKodeKamarRawat: $('#hdKodeKamarRawat').val(),
				    formData: $formData
				};
				params = $.extend(params, gExtParamsSimpan);
				
				if ($frm.valid()) {
					$.ajax({
						url: '<?php echo site_url('askep/askep_rawat_inap/save') ?>',
						type: 'post',
						dataType: 'json',
						data: params,
						beforeSend: function (jqXHR) {
							$this.prop('disabled', true);
							showLoadingNotification('Sedang Menyimpan..Mohon tunggu.');
						},
						success: function (response) {
							if (response.showMsg) {
								let msg = "";
								if (response.success) {

									$('#btnUbah_' + kodeTabUtama).prop('disabled', false);

									if(typeof response.msg !== 'undefined' && response.msg) {
										msg = response.msg;
									} else {
										msg = 'Data berhasil disimpan.';
									}
								} else {

									if(typeof response.msg !== 'undefined' && response.msg) {
										msg = response.msg;
									} else {
										msg = 'Data <b>belum berhasil</b> disimpan. Mohon ulangi kembali.';
									}
								}
								
								bootbox.alert('Data berhasil disimpan.');
							}

						},
						error: function (jqXHR) {
							bootbox.alert('Terjadi kesalahan, data belum disimpan.');
						},
						complete: function (jqXHR) {
							$this.prop('disabled', false);

							if (globalCallBackSimpan.length) {
								var fn = window[globalCallBackSimpan];
								if (typeof fn === 'function') {
									$.when(fn(kodeTabUtama)).then(function() {

										if(_mDrawForm.status) {
											disableForm('frm_' + kodeTabUtama);
											gExtParamsSimpan = {}; // reset global extend params simpan

											// important to reset status to default
											_mDrawForm.status = true;
										}
									});
								}
							}
							hideLoadingNotification();
						}
					});
					return false;
				} else {
					$('#frm_' + kodeTabUtama).find('input.error, select.error, texarea.error').each(function (i, val) {
						var $thisElm = $(this);

						var kodeTabKategori = $thisElm.parents('div[id^="tab_kategori"]').prop('id');
						$('a#lnk_' + kodeTabKategori).tab('show');
						return false;
					});

				}
			} else {
				return false;
			}

			event.preventDefault();
		});

		$('[id^="btnUbah_"]').click(function (event) {
			var $this = $(this);
			var btnId = $this.prop('id');
			var arrBtnId = btnId.split('_');
			var kodeTabUtama = arrBtnId[1];

			enableForm('frm_' + kodeTabUtama);
			$this.prop('disabled', true);

			if (globalCallBackUbah.length) {
				var fn = window[globalCallBackUbah];
				if (typeof fn === 'function') {
					fn(kodeTabUtama);
				}
			}
			return false;
		});

		$('[id^="btnBatal_"]').click(function (event) {
			var $this = $(this);
			var btnId = $this.prop('id');
			var arrBtnId = btnId.split('_');
			var kodeTabUtama = arrBtnId[1];

			disableForm('frm_' + kodeTabUtama);
			resetValidationForm('generatedFormContainer');

			if (globalCallBackBatal.length) {
				var fn = window[globalCallBackBatal];
				if (typeof fn === 'function') {
					fn(kodeTabUtama);
				}
			}

			return false;
		});

		$('.date-masked', '#generatedFormContainer').inputmask('d-m-y');
		$('.date-masked', '#generatedFormContainer').val(getServerDate());

		var svTime = getServerTime().split(':');
		var HMServer = svTime[0] + ':' + svTime[1];
		$('.time-masked', '#generatedFormContainer').inputmask('hh:mm');
		$('.time-masked', '#generatedFormContainer').val(HMServer);
		$('.at-input-number', '#generatedFormContainer').inputmask('decimal');

		$('#generatedFormContainer .date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});

		$('#generatedFormContainer .time').datetimepicker({
			format: 'hh:mm',
			pickDate: false,
			pickSeconds: false,
			autoclose: true
		});

		$('#generatedFormContainer').on('keyup change', 'input,select,textarea', function (e) {
			var $this = $(this),
					$parentKategori = $this.closest('div.tab-pane'),
					disabledField = $this.data('disabled-field'),
					enabledField = $this.data('enabled-field'),
					resetField = $this.data('reset-field'),
					paramSourceType = $this.data('params-type'),
					formulaType = $this.data('formula-type'),
					formulaSource = $this.data('formula-source'), // kodeIsian || kodeIsian_kodeJawaban
					formulaTarget = $this.data('formula-target'), // kodeIsian || kodeIsian_kodeJawaban
					formulaOutputType = $this.data('formula-output-type'), // 1: array 2: string
					optionTargetLink = $this.data('option-target-link'), // find the target then generate option from parent dropdown val
					prefixElmId = '',
					elmId = $this.prop('id'),
					splitElmId = elmId.split('_');

			if (typeof disabledField != 'undefined' && disabledField != '') {
				var tmpDisabledField = disabledField.split('|');
				for (var i = 0; i < tmpDisabledField.length; i++) {
					$('input[id*="_' + tmpDisabledField[i] + '"], select[id*="_' + tmpDisabledField[i] + '"], textarea[id*="_' + tmpDisabledField[i] + '"]', '#' + $parentKategori.prop('id')).not('[type="hidden"]').prop('disabled', true);
				}
				;
			}

			if (typeof enabledField != 'undefined' && enabledField != '') {
				var tmpEnabledField = enabledField.split('|');
				for (var i = 0; i < tmpEnabledField.length; i++) {
					$('input[id*="_' + tmpEnabledField[i] + '"], select[id*="_' + tmpEnabledField[i] + '"], textarea[id*="_' + tmpEnabledField[i] + '"]', '#' + $parentKategori.prop('id')).not('[type="hidden"]').prop('disabled', false);
				}
				;
			}

			if (typeof resetField != 'undefined' && resetField != '') {
				var tmpResetField = resetField.split('|');
				for (var i = 0; i < tmpResetField.length; i++) {
					$('input[id*="_' + tmpResetField[i] + '"], select[id*="_' + tmpResetField[i] + '"], textarea[id*="_' + tmpResetField[i] + '"]', '#' + $parentKategori.prop('id')).not('[type="hidden"]').each(function (i, val) {
						var $thisResetElm = $(this),
								resetElmId = $thisResetElm.prop('id'),
								tagName = $thisResetElm.prop('tagName').toLowerCase();


						if (tagName == 'input') {
							var inputType = $thisResetElm.attr('type').toLowerCase();
							if (inputType == 'radio' || inputType == 'checkbox') {
								$thisResetElm.prop('checked', false);
							} else {
								$thisResetElm.val('');
							}
						} else if (tagName == 'select') {
							$('#' + resetElmId + ' option').eq(0).prop('selected', true);
						} else {
							$thisResetElm.val('');
						}
					});
				}
				;
			}

			if ((typeof formulaType != 'undefined' && formulaType != '') && (typeof optionTargetLink == 'undefined' || optionTargetLink == '')) {
				var arrFormulaParams = [];
				// formula source and target are required to call the fnCommand
				if (formulaSource && formulaTarget) {
					var tmpFormulaSource = formulaSource.split('|');
					var formulaParams = '';
					for (var i = 0; i < tmpFormulaSource.length; i++) {
						$('input[id*="_' + tmpFormulaSource[i] + '"], select[id*="_' + tmpFormulaSource[i] + '"], textarea[id*="_' + tmpFormulaSource[i] + '"]', '#' + $parentKategori.prop('id')).not('[type="hidden"]').each(function (c, row) {
							var $thisElm = $(this),
									elmId = $thisElm.prop('id'),
									tagName = $thisElm.prop('tagName').toLowerCase();

							let formulaParams = '';
							if (tagName == 'input') {
								var inputType = $thisElm.attr('type').toLowerCase();
								if (inputType == 'radio' || inputType == 'checkbox') {
									if (typeof $('#' + elmId + ':checked').val() != 'undefined') {
										
										if(typeof $('#' + elmId + ':checked').data('skor') !== 'undefined') {
											formulaParams = $('#' + elmId + ':checked').data('skor');
										} else {
											formulaParams = $('#' + elmId + ':checked').val();
										}
										arrFormulaParams.push(formulaParams);
									}
								} else {
									if (typeof $thisElm.val() != 'undefined') {

										if(typeof $thisElm.data('skor') !== 'undefined') {
											formulaParams = $thisElm.data('skor');
										} else {
											formulaParams = $thisElm.val();
										}
										arrFormulaParams.push(formulaParams);
									}
								}
							} else if (tagName == 'select') {
								if (typeof $('#' + elmId + ' option:selected').val() != 'undefined') {

									if(typeof $('#' + elmId + ' option:selected').data('skor') !== 'undefined') {
										formulaParams = $('#' + elmId + ' option:selected').data('skor');
									} else {
										formulaParams = $('#' + elmId + ' option:selected').val();
									}
									arrFormulaParams.push(formulaParams);
								}
							} else {
								if (typeof $thisElm.val() != 'undefined') {
									if(typeof $thisElm.data('skor') !== 'undefined') {
										formulaParams = $thisElm.data('skor');
									} else {
										formulaParams = $thisElm.val();
									}
									arrFormulaParams.push(formulaParams);
								}
							}
						});
					}
				}
				if (arrFormulaParams.length > 0) {
					$.ajax({
						url: '<?php echo site_url('askep/askep_rawat_inap/fnCommand'); ?>',
						type: 'post',
						dataType: 'json',
						data: {
							paramSourceType: paramSourceType,
							formulaType: formulaType,
							formulaParams: arrFormulaParams,
							formulaTarget: formulaTarget,
							formulaOutputType: formulaOutputType
						},
						beforeSend: function (jqXHR) {

						},
						success: function (response) {
							var tmpFormulaTarget = formulaTarget.split('|');
							if (formulaType == 3) {
								if (response) {
									for (var i = 0; i < tmpFormulaTarget.length; i++) {
										$('input[id*="_' + tmpFormulaTarget[i] + '"], select[id*="_' + tmpFormulaTarget[i] + '"], textarea[id*="_' + tmpFormulaTarget[i] + '"]', '#' + $parentKategori.prop('id')).not('[type="hidden"]').prop('disabled', true);
									}
								}
							} else {
								// if output type is array
								if (formulaOutputType == '1') {
									for (var i = 0; i < tmpFormulaTarget.length; i++) {
										var optionElm = generateOptions(response);
										$('select[id*="_' + tmpFormulaTarget[i] + '"]', '#' + $parentKategori.prop('id')).not('[type="hidden"]').html(optionElm).trigger('change');
									}
								} else {
									for (var i = 0; i < tmpFormulaTarget.length; i++) {
										$('input[id*="_' + tmpFormulaTarget[i] + '"], select[id*="_' + tmpFormulaTarget[i] + '"], textarea[id*="_' + tmpFormulaTarget[i] + '"]', '#' + $parentKategori.prop('id')).not('[type="hidden"]').val(response).trigger('change');
									}
								}
							}
						},
						error: function (jqXHR) {

						},
						complete: function (jqXHR) {

						}
					});
				}
			}

			if (typeof optionTargetLink != 'undefined' && optionTargetLink != '') {
				var currentValue = $this.val();

				$.ajax({
					url: '<?php echo site_url('askep/askep_rawat_inap/ajaxLoadChildOptByParams'); ?>',
					type: 'post',
					dataType: 'json',
					data: {
						optionTargetLink: optionTargetLink,
						valueParent: currentValue
					},
					beforeSend: function (jqXHR) {

					},
					success: function (response) {
						if (response.data) {
							var optionElm = generateOptions(response.data);
							$('select[id*="_' + optionTargetLink + '"]', '#' + $parentKategori.prop('id')).not('[type="hidden"]').html(optionElm).trigger('change');
						}
					},
					error: function (jqXHR) {

					},
					complete: function (jqXHR) {

					}
				});
			}
		});

		$('#generatedFormContainer').on('change', 'input:text, input:checkbox, input:radio, select, textarea', function (e) {
			var $this = $(this);
			var elmId = $this.prop('id'),
					hiddenElmId = elmId.replace('input', 'hidden');
			if (hiddenElmId) {
				$this.next($('#' + hiddenElmId)).val('<?php echo $this->session->userdata('userid'); ?>');
				// window.console.log($this.next($('#'+hiddenElmId)));
			}
		});
	}); // end of document ready

	let _mDrawForm = new mDrawForm;
</script>