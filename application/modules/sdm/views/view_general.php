<style>
        @-webkit-keyframes toggleColor {
                0%{opacity:0.25;}
                50%{opacity:1;}
                100%{opacity:0.25;}
        }
        @-moz-keyframes toggleColor {
                0%{opacity:0.25;}
                50%{opacity:1;}
                100%{opacity:0.25;}
        }
        @-o-keyframes toggleColor {
                0%{opacity:0.25;}
                50%{opacity:1;}
                100%{opacity:0.25;}
        }
        @keyframes toggleColor {
                0%{opacity:0.25;}
                50%{opacity:1;}
                100%{opacity:0.25;}
        }

        .blinkHeader {
                -webkit-animation: toggleColor 1.25s infinite;
                -moz-animation: toggleColor 1.25s infinite;
                -o-animation: toggleColor 1.25s infinite;
                animation: toggleColor 1.25s infinite;
        }
        
        /*manual select2 style */
        .select2-container .select2-choice {
                height: 20px;
                line-height: 20px;
        }
        /*manual select2 style */
        [class^="input-"] .select2-container {
                font-size: 12px;
        }
        /*manual select2 style */
        [class^="input-"] .select2-offscreen {
                position: absolute;
        }
        
</style>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
        <div class="spinner"></div>
        <div class="div-notif">
                <span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
        </div>
</div>

<script>
        if (typeof window.showLoadingNotification !== 'function') {
                function showLoadingNotification(msg) {
                        if (msg == '' || msg == undefined) {
                                msg = 'Loading...';
                        }

                        $('#loading-notif').text(msg);
                        $('#loading').modal('show');
                }
        }

        if (typeof window.hideLoadingNotification !== 'function') {
                function hideLoadingNotification() {
                        $('#loading').modal('hide');
                }
        }

        if (typeof window.dateStrToTime !== 'function') {

                String.prototype.dateStrToTime = function () {
                        var $this = this
                                        , splitDmy = $this.split('-');

                        var getTime = new Date().getTime();
                        if (splitDmy.length > 1) {
                                getTime = new Date(splitDmy[2], splitDmy[1], splitDmy[0]).getTime();
                        }

                        return getTime;
                };
        }
        if (typeof window.enableForm !== 'function') {
                function enableForm(container) {
                        $('#' + container).find('button, input, select, textarea').each(function (i, val) {
                                $(this).prop('disabled', false);
                        });
                }
        }
        
        if (typeof window.disableForm !== 'function') {
                function disableForm(container) {
                        $('#' + container).find('button, input, select, textarea').each(function (i, val) {
                                $(this).prop('disabled', true);
                        });
                }
        }

        if (typeof window.readOnlyFormFalse !== 'function') {
                function readOnlyFormFalse(container) {
                        $('#' + container).find('button, input, select, textarea').each(function (i, val) {
                                $(this).prop('readonly', false);
                        });
                }
        }
        
        if (typeof window.readOnlyFormTrue !== 'function') {
                function readOnlyFormTrue(container) {
                        $('#' + container).find('button, input, select, textarea').each(function (i, val) {
                                $(this).prop('readonly', true);
                        });
                }
        }
        
        if (typeof window.clearForm !== 'function') {
                function clearForm(container, notSelector) {
                        $('#' + container).find('input, select, textarea').not(notSelector).each(function (i, val) {
                                var $this = $(this);
                                if ($this.prop('tagName').toLowerCase() == 'select') {
                                        $this.val($(this).find('option').eq(0).val());
                                } else {
                                    if ($this.attr('type') === 'checkbox') {
                                        $this.prop('checked', false);
                                    } else if ($this.attr('type') === 'radio') {
                                        var elmName = $this.prop('name');

                                        $('[name="' + elmName + '"]:first').prop('checked', true);
                                    }
                                    if ($this.attr('type') !== 'radio' && $this.attr('type') !== 'checkbox', $this.attr('type') !== 'button') {
                                        $this.val('');
                                    }
                                }
                        });
                }
        }
        
        if (typeof window.resetValidationForm !== 'function') {
                function resetValidationForm(containerId, notId) {
                        $("div[class*=popover]", '#' + containerId).not('.popover-inner, .popover-content').each(function () {
                                $(this).hide();
                        });
                        strNotId = '';
                        if (notId != undefined) {
                                strNotId = strNotId + notId;
                        }
                        $('input,select,textarea', '#' + containerId).not('.select2-input, [id^=s2id_]' + strNotId).each(function () {
                                $(this).removeClass('error');
                                //                divError = $(this).parents("div[class*=error]:eq(0)");
                                divError = $(this).parents("div[class*=error]").eq(0);
                                divError.removeClass('error');
                        });
                }
        }

        $(document).ready(function () {
                if ($('[id="loading"]').length > 1) {
                        $('div[data-default-loading-modal]').remove();
                }
                ;

                $('button.multiselect').on('click', function () {

                        var $this = $(this),
                                        ev = $._data(this, 'events');
                        if (ev && ev.click && ev.click.length > 1) {

                        } else {
                                // clear text in the filter box
                                $this.next('ul.multiselect-container').find('input.multiselect-search').val('');

                                setTimeout(function () {
                                        // set focus to the filter field
                                        $this.next('ul.multiselect-container').find('input.multiselect-search').focus();
                                }, 300);
                        }
                });
        }); // end of document ready
        
        $(document).on("keydown", "input,select,textarea", function (event) {
                if (event.keyCode == 13) {
                        var formInput = $(document).find('input,select,textarea');
                        var idx = formInput.index(this);
                        if (idx > -1 && (idx + 1 < formInput.length)) {
                                var nextInput = formInput[idx + 1];
                                while ((nextInput.disabled || nextInput.type == "hidden") && (idx + 1 < formInput.length)) {
                                        idx++;
                                        nextInput = formInput[idx + 1];
                                }
                                nextInput.focus();
                        }
                        return false;
                }
        });
        
        if (typeof window.generateOptions !== 'function') {
                function generateOptions(objData, selectedVal) {
                        var opt = '';
                        $.each(objData, function (key, val) {
                                selected = '';
                                if (selectedVal != undefined) {
                                        if (val.KODE == selectedVal) {
                                                selected = 'selected';
                                        }
                                }
                                opt += '<option value="' + val.KODE + '" ' + selected + '>' + val.NAMA + '</option>';
                        });
                        return opt;
                }
        }        
</script>