{{--Needs to be removed later--}}


<!--Zoho Campaigns Web-Optin Form's Header Code Starts Here-->

<script type="text/javascript" src="https://zijl-zcmp.maillist-manage.eu/js/optin.min.js" onload="setupSF('sf3z771ae5a9bf6c135e817bc069af1b0f0fa43a3afaf0fb65b189ff5a04a6500611','ZCFORMVIEW',false,'light',false,'0')"></script>
<script type="text/javascript">
    function runOnFormSubmit_sf3z771ae5a9bf6c135e817bc069af1b0f0fa43a3afaf0fb65b189ff5a04a6500611(th){
        /*Before submit, if you want to trigger your event, "include your code here"*/
    };
</script>

<style>.quick_form_8_css * { -webkit-box-sizing: border-box !important; -moz-box-sizing: border-box !important; box-sizing: border-box !important; overflow-wrap: break-word }input[type="text"]::placeholder { color: rgb(165, 165, 165) }@media only screen and (max-width: 600px) {.quick_form_8_css[name="SIGNUP_BODY"] { width: 100% !important; min-width: 100% !important; margin: 0px auto !important; padding: 0px !important } .SIGNUP_FLD { width: 90% !important; margin: 10px 5% !important; padding: 0px !important } .SIGNUP_FLD input { margin: 0 !important; border-radius: 25px !important } }</style>

<!--Zoho Campaigns Web-Optin Form's Header Code Ends Here--><!--Zoho Campaigns Web-Optin Form Starts Here-->

<div id="sf3z771ae5a9bf6c135e817bc069af1b0f0fa43a3afaf0fb65b189ff5a04a6500611" data-type="signupform">
    <div id="customForm">
        <div class="quick_form_8_css" name="SIGNUP_BODY">
            <div>
                <div style="position:relative;">
                    <div id="Zc_SignupSuccess" style="display:none;position:absolute;margin-left:4%;width:90%;background-color: white; padding: 3px; border: 3px solid rgb(194, 225, 154);  margin-top: 10px;margin-bottom:10px;word-break:break-all">
                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tbody>
                            <tr>
                                <td width="10%">
                                    <img class="successicon" src="https://zijl-zcmp.maillist-manage.eu/images/challangeiconenable.jpg" align="absmiddle">
                                </td>
                                <td>
                                    <span id="signupSuccessMsg" style="color: rgb(73, 140, 132); font-family: sans-serif; font-size: 14px;word-break:break-word">&nbsp;&nbsp;Thank you for Signing Up</span>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <form method="POST" id="zcampaignOptinForm" style="margin: 0px; width: 100%" action="https://zijl-zcmp.maillist-manage.eu/weboptin.zc" target="_zcSignup">
                    <div class="hidden" id="errorMsgDiv">Zorg dat je een juist e-mailadres invult</div>

                    <div class="flex">
                        <div class="SIGNUP_FLD">
                            <input type="text" class="text-black required email bg-white rounded-l-lg" placeholder="{{ __('E-mailadres', 'themosis') }}" changeitem="SIGNUP_FORM_FIELD" name="CONTACT_EMAIL" id="EMBED_FORM_EMAIL_LABEL">
                        </div>
                        <div class="SIGNUP_FLD">
                            <input style="height: 48px;" class="zoho-submit h-full w-10 bg-cta-color btn-white text-white hover:text-white text-center text-sm rounded-r-lg w-full px-4 border-0 font-bold" type="button" name="SIGNUP_SUBMIT_BUTTON" id="zcWebOptin" value="Verstuur">
                        </div>

                    </div>

                    <input type="hidden" id="fieldBorder" value="">
                    <input type="hidden" id="submitType" name="submitType" value="optinCustomView">
                    <input type="hidden" id="emailReportId" name="emailReportId" value="">
                    <input type="hidden" id="formType" name="formType" value="QuickForm">
                    <input type="hidden" name="zx" id="cmpZuid" value="14ad2a1b54">
                    <input type="hidden" name="zcvers" value="2.0">
                    <input type="hidden" name="oldListIds" id="allCheckedListIds" value="">
                    <input type="hidden" id="mode" name="mode" value="OptinCreateView">
                    <input type="hidden" id="zcld" name="zcld" value="11bef4ccc94f6169">
                    <input type="hidden" id="zctd" name="zctd" value="11bef4ccc9425591">
                    <input type="hidden" id="document_domain" value="">
                    <input type="hidden" id="zc_Url" value="zijl-zcmp.maillist-manage.eu">
                    <input type="hidden" id="new_optin_response_in" value="0">
                    <input type="hidden" id="duplicate_optin_response_in" value="0">
                    <input type="hidden" name="zc_trackCode" id="zc_trackCode" value="ZCFORMVIEW">
                    <input type="hidden" id="zc_formIx" name="zc_formIx" value="3z771ae5a9bf6c135e817bc069af1b0f0fa43a3afaf0fb65b189ff5a04a6500611">
                    <input type="hidden" id="viewFrom" value="URL_ACTION">
                    <span style="display: none" id="dt_CONTACT_EMAIL">1,true,6,E-mail van contactpersoon,2</span>
                </form>
            </div>
        </div>
    </div>
    <img src="https://zijl-zcmp.maillist-manage.eu/images/spacer.gif" id="refImage" onload="referenceSetter(this)" style="display:none;">
</div>
<input type="hidden" id="signupFormType" value="QuickForm_Horizontal">
<div id="zcOptinOverLay" oncontextmenu="return false" style="display:none;text-align: center; background-color: rgb(0, 0, 0); opacity: 0.5; z-index: 100; position: fixed; width: 100%; top: 0px; left: 0px; height: 988px;"></div>
<div id="zcOptinSuccessPopup" style="display:none;z-index: 9999;width: 800px; height: 40%;top: 84px;position: fixed; left: 26%;background-color: #FFFFFF;border-color: #E6E6E6; border-style: solid; border-width: 1px;  box-shadow: 0 1px 10px #424242;padding: 35px;">
	<span style="position: absolute;top: -16px;right:-14px;z-index:99999;cursor: pointer;" id="closeSuccess">
		<img src="https://zijl-zcmp.maillist-manage.eu/images/videoclose.png">
	</span>
    <div id="zcOptinSuccessPanel"></div>
</div>

<div>
    <div class="agreement-text text-xs mt-2 italic text-{{ $text_color }}">
        @if ($text)
            {!! $text !!}
        @else
            Door je aan te melden ga je ermee akkoord dat we je maximaal 1x per maand marketingmails sturen. Alles in overeenstemming met onze
            @include('components.link.simple', [
                'href' => get_privacy_policy_url(),
                'text' => 'privacyverklaring',
            ])
            . Je kunt je ook altijd weer afmelden voor deze e-mails.
        @endif
    </div>
</div>

<!--Zoho Campaigns Web-Optin Form Ends Here-->