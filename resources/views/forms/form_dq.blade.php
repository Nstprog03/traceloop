@extends('fronts.layouts.survey')
@section('front-content')
    <section>
        <form action="{{url('form_submit')}}" class="container" method="post">
            @csrf
            <div class="row align-items-center">
                <input type="hidden" name="form_name" value="{{Request::segment(1)}}">
                <input type="hidden" name="next_form" value="form-dm">
                <div class="col-12">
                    <div class="row no-gutters justify-content-center">
                        <div class="row">
                            <div class="col-md-12 mb-5">
                                <div class="d-flex float-end">
                                    <div>
                                        <button class="btn btn-success me-2" type="submit"> Submit Data </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12" style="display: none;">
                                <h2 class="h3 mb-4 text-center"> of  form submission</h2>
                                <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                    <textarea name="notes_by_nurse" class="form-control" placeholder="Notes" id="notes_by_nurse" rows="3"></textarea>
                                </div>
                                <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                    <textarea name="notes_by_qa" class="form-control" placeholder="Notes" id="notes_by_qa" rows="3"></textarea>
                                </div>
                                <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                    <textarea name="notes_by_cmo" class="form-control" placeholder="Notes" id="notes_by_cmo" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="drop-target">
                                <meta content="text/html; charset=UTF-8" http-equiv="content-type">
                                <style type="text/css">@import url(https://themes.googleusercontent.com/fonts/css?kit=JpwRW-6JgAz2BLtpzHgK_VThsKCZ2hb3HG0eq-MRgk4);.lst-kix_89kf9j5u1xt4-0>li:before{content:"  "}.lst-kix_89kf9j5u1xt4-3>li:before{content:"\0025cf   "}.lst-kix_89kf9j5u1xt4-1>li:before{content:"\0025cb   "}.lst-kix_89kf9j5u1xt4-2>li:before{content:"\0025a0   "}ul.lst-kix_89kf9j5u1xt4-2{list-style-type:none}ul.lst-kix_89kf9j5u1xt4-1{list-style-type:none}.lst-kix_89kf9j5u1xt4-7>li:before{content:"\0025cb   "}.lst-kix_89kf9j5u1xt4-8>li:before{content:"\0025a0   "}ul.lst-kix_89kf9j5u1xt4-4{list-style-type:none}ul.lst-kix_89kf9j5u1xt4-3{list-style-type:none}ul.lst-kix_89kf9j5u1xt4-0{list-style-type:none}.lst-kix_89kf9j5u1xt4-4>li:before{content:"\0025cb   "}ul.lst-kix_89kf9j5u1xt4-6{list-style-type:none}.lst-kix_89kf9j5u1xt4-5>li:before{content:"\0025a0   "}ul.lst-kix_89kf9j5u1xt4-5{list-style-type:none}.lst-kix_89kf9j5u1xt4-6>li:before{content:"\0025cf   "}ul.lst-kix_89kf9j5u1xt4-8{list-style-type:none}ul.lst-kix_89kf9j5u1xt4-7{list-style-type:none}ol{margin:0;padding:0}table td,table th{padding:0}.c2{border-right-style:solid;padding:5pt 5pt 5pt 5pt;border-bottom-color:#000000;border-top-width:1pt;border-right-width:1pt;border-left-color:#000000;vertical-align:top;border-right-color:#000000;border-left-width:1pt;border-top-style:solid;border-left-style:solid;border-bottom-width:1pt;width:414pt;border-top-color:#000000;border-bottom-style:solid}.c7{border-right-style:solid;padding:5pt 5pt 5pt 5pt;border-bottom-color:#000000;border-top-width:1pt;border-right-width:1pt;border-left-color:#000000;vertical-align:top;border-right-color:#000000;border-left-width:1pt;border-top-style:solid;border-left-style:solid;border-bottom-width:1pt;width:102.8pt;border-top-color:#000000;border-bottom-style:solid}.c8{padding-top:1pt;border-top-width:3pt;border-top-color:#622423;padding-bottom:0pt;line-height:1.0;orphans:2;border-top-style:solid;widows:2;text-align:left}.c18{color:#000000;font-weight:700;text-decoration:none;vertical-align:baseline;font-size:11pt;font-family:"Calibri";font-style:normal}.c1{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left;height:11pt}.c0{color:#000000;font-weight:400;text-decoration:none;vertical-align:baseline;font-size:10pt;font-family:"Arial";font-style:normal}.c5{color:#000000;font-weight:700;text-decoration:none;vertical-align:baseline;font-size:16pt;font-family:"Arial";font-style:normal}.c25{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left}.c9{padding-top:0pt;padding-bottom:0pt;line-height:1.1500000000000001;orphans:2;widows:2;text-align:left}.c6{color:#000000;text-decoration:none;vertical-align:baseline;font-family:"Arial";font-style:normal}.c4{padding-top:0pt;padding-bottom:0pt;line-height:1.0;text-align:left}.c21{border-spacing:0;border-collapse:collapse;margin-right:auto}.c11{background-color:#ffffff;max-width:525.6pt;padding:43.2pt 43.2pt 43.2pt 43.2pt}.c12{font-weight:400;font-size:11pt}.c22{font-weight:700;font-family:"Calibri"}.c3{font-size:10pt;font-weight:700}.c16{font-weight:700;font-family:"Cambria"}.c23{height:101.7pt}.c13{height:36pt}.c19{font-size:10pt}.c15{height:24pt}.c24{height:86.5pt}.c14{height:67.2pt}.c17{height:93.5pt}.c10{height:81pt}.c20{height:0pt}.title{padding-top:0pt;color:#000000;font-size:26pt;padding-bottom:3pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}.subtitle{padding-top:0pt;color:#666666;font-size:15pt;padding-bottom:16pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}li{color:#000000;font-size:11pt;font-family:"Arial"}p{margin:0;color:#000000;font-size:11pt;font-family:"Arial"}h1{padding-top:20pt;color:#000000;font-size:20pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h2{padding-top:18pt;color:#000000;font-size:16pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h3{padding-top:16pt;color:#434343;font-size:14pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h4{padding-top:14pt;color:#666666;font-size:12pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h5{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h6{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;font-style:italic;orphans:2;widows:2;text-align:left}</style>
                                <div>
                                    <p class="c25">
                                        <span class="c5">Plasmapheresis: Informed Consent &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;FORM-DQ</span>
                                    </p>
                                </div>
                                <p class="c1">
                                    <span class="c0"></span>
                                </p>
                                <a id="t.5511b24ee64e251ce62fc4109d7a4edb11585c46"></a>
                                <a id="t.0"></a>
                                <table class="c21">
                                    <tbody>
                                    <tr class="c13">
                                        <td class="c7" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c6 c3">What is Blood Plasma?</span>
                                            </p>
                                        </td>
                                        <td class="c2" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c0">Blood is made of: Red blood cells, White blood cells, platelets and plasma. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Plasma contains proteins that are used to make life-saving medicines.</span>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr class="c14">
                                        <td class="c7" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c6 c3">Plasmapheresis</span>
                                            </p>
                                        </td>
                                        <td class="c2" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c3">I understand</span>
                                                <span class="c0">&nbsp;that during plasmapheresis (plasma donation): • Blood is taken out of my body by a machine. • The blood is separated into plasma and red blood cells by the machine. • Plasma is collected and • All blood components except the plasma are returned to me by the machine. The amount of plasma that I will be allowed to donate is based on my weight, as regulated by law. I will be compensated for my donation.</span>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr class="c23">
                                        <td class="c7" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c3 c6">Donation Frequency</span>
                                            </p>
                                        </td>
                                        <td class="c2" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c0">There must be 2 days between each plasma donation. Only 2 plasma donations are allowed in any 7-day period. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">If you donate more than 2 times in any 7-day period you will be deferred. A deferral is a time when I cannot donate plasma, in order to protect my health. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">A minimum of 2 donations is required for my plasma to be used to make medicines. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c3">I understand</span>
                                                <span class="c0">&nbsp;that I should not participate in any other plasma or blood donation programs while donating. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">If I participate in multiple programs, this could result in a permanent deferral.</span>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr class="c24">
                                        <td class="c7" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c6 c3">Donor Evaluation </span>
                                            </p>
                                        </td>
                                        <td class="c2" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c0">I understand that I must meet all donor criteria each time I want to donate. Donor criteria is set by regulatory agencies. If I do not meet all donor criteria, I may be temporarily or permanently deferred. I will be asked questions before each donation to determine if: &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">I meet donor criteria. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">There is a potential risk to the plasma I donate. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">I have a condition that might not make it safe for me to donate plasma. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c3">I understand </span>
                                                <span class="c0">that I must answer all screening questions truthfully. This is to make sure the donation process is safe for me and the plasma is also safe. </span>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr class="c13">
                                        <td class="c7" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c6 c3">Assessment Before Donation </span>
                                            </p>
                                        </td>
                                        <td class="c2" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c0">Before donation, screening assessment includes: &nbsp;Answering health and medical questions. &nbsp;Vital signs (temperature, pulse, blood pressure, and weight). &nbsp;Blood tests for protein and hematocrit (red blood cell level). &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Donor suitability examination as required by law. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">I will be deferred if any screening assessment is out of range. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c3">I understand</span>
                                                <span class="c0">&nbsp;that I can only donate plasma when all screening assessments are within established ranges.</span>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr class="c17">
                                        <td class="c7" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c6 c3">Possible Side Effects And Adverse Reactions </span>
                                            </p>
                                        </td>
                                        <td class="c2" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c0">I realize that plasma donation could result in: &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Scarring related to venipuncture. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">A hematoma or bruising at the venipuncture site. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Changes to my hematocrit and/or protein levels. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Infection at the venipuncture site. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Nerve irritation. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Nausea, vomiting, light-headedness/dizziness, fainting, low blood pressure, confusion or seizures (convulsions). &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">An 8-week deferral when there is blood loss or failure to return red blood cells. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Air embolism (air entering vein). &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">A tingling feeling in the lips or fingers, hand/feet spasms or muscle cramping due to the citrate anticoagulant used in the plasmapheresis procedure. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Allergic reactions such as flushing, itching, hives, stomach cramps, chest pain, and wheezing, shortness of breath, which may vary in severity from mild to life threatening.</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Red urine due to break up of red cells in the machine. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c3">I will notify donor center staff</span>
                                                <span class="c0">&nbsp;immediately if any of the above occurs. </span>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr class="c20">
                                        <td class="c7" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c6 c3">Post-Donation Donor Self Exclusion </span>
                                            </p>
                                        </td>
                                        <td class="c2" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c0">If I am concerned about my suitability as a plasma donor after this (or any) donation I will: &nbsp;Call the Donor Center. &nbsp;Talk with Center Management to have my plasma destroyed.</span>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr class="c10">
                                        <td class="c7" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c6 c3">Donor Confidentiality</span>
                                            </p>
                                        </td>
                                        <td class="c2" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c0">I understand that my information will be kept private, to the extent allowed by law: &nbsp;Information is kept in a secure electronic or hard copy format. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Only authorized staff has access to this information. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Regulatory agencies (such as the Food and Drug Administration [FDA]) or companies that use collected plasma may look at my information. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Donor test result information may be provided to a healthcare professional treating an employee after a blood exposure incident. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c19">Therefore,</span>
                                                <span class="c3">&nbsp;I understand</span>
                                                <span class="c0">&nbsp;that absolute confidentiality cannot be guaranteed.</span>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr class="c10">
                                        <td class="c7" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c6 c3">Donor Screening Evaluation Protocol</span>
                                            </p>
                                        </td>
                                        <td class="c2" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c0">As a part of the plasma donation, my blood/plasma will be tested for: &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Hepatitis (types A, B and C). &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Human Immunodeficiency Virus (HIV)/Acquired Immunodeficiency Syndrome (AIDS). &nbsp;Parvovirus. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Syphilis. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Protein profile (serum protein electrophoresis (SPE) (at least every 4 months). &nbsp;Blood type, if needed. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Atypical red blood cell antibodies (ATYA). &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Other blood/plasma or viral disease tests as needed. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">My blood may be tested by both licensed and research (investigational) tests. A licensed test is approved by the Food and Drug Administration (FDA). </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">A research test is still in development and has not been approved by the FDA. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">If I have a positive or unsuitable result for any of the tests listed above: &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">Donor Center Licensed Physician or Physician Substitute will talk to me about the results and what it means to me. &nbsp;I may be referred to my Health Care Provider for further evaluation and testing. &nbsp;I may be deferred (temporary or permanent). &nbsp;The company may add my name to a national list of deferred donors. &nbsp;The company will report my name to the health department and other plasma companies, if required. </span>
                                            </p>
                                            <p class="c4">
                                                <span class="c3">I understand</span>
                                                <span class="c0">&nbsp;that I will not donate plasma just to be tested for HIV/AIDS, hepatitis or syphilis. The testing completed on my blood/plasma is not used to diagnose disease. </span>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr class="c10">
                                        <td class="c7" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c6 c3">Donor Understanding </span>
                                            </p>
                                        </td>
                                        <td class="c2" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c3">I understand</span>
                                                <span class="c0">: &nbsp;The plasmapheresis (plasma donation) process. &nbsp;The possible side effects and adverse reactions associated with plasma donation. &nbsp;Testing done on my blood/plasma. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c3">I will not</span>
                                                <span class="c0">&nbsp;donate plasma just to be tested for HIV/AIDS, hepatitis or syphilis. &nbsp;I may be deferred due to blood/plasma screening test results or a screening assessment prior to donation. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">I will be compensated for my donated plasma. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">I have been given an opportunity to ask questions and all of my questions have been answered to my satisfaction. &nbsp;</span>
                                            </p>
                                            <p class="c4">
                                                <span class="c0">I may withdraw my consent at any time and stop donating plasma.</span>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr class="c15">
                                        <td class="c7" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c6 c3">Donor Consent </span>
                                            </p>
                                        </td>
                                        <td class="c2" colspan="1" rowspan="1">
                                            <p class="c4">
                                                <span class="c3">By signing</span>
                                                <span class="c0">: &nbsp;I confirm all my questions have been answered. &nbsp;I agree to donate plasma targeted to make medicines. &nbsp;I consent to donate plasma at SuperHero Biologics, Inc</span>
                                            </p>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <p class="c1">
                                    <span class="c0"></span>
                                </p>
                                <div>
                                    <p class="c8">
                                        <span class="c22">FORM-DQ Page </span>
                                        <span class="c16">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Effective 31Jan24</span>
                                    </p>
                                    <p class="c9" data-name="text" data-id="id-1715320094522">
                                    <div data-v-app="">
                                        <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                            <!---->
                                            <input type="text" required name="text-input-1715320094522" class="form-control rounded-0 mb-3 border-end-0 border-start-0" id="id-1715320094522" style="background-color: rgb(244, 250, 255);">
                                        </div>
                                        <div class="modal fade" tabindex="-1" id="modal-id-1715320094522">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="tdBgColor" class="form-label"> Table Data Cell Color </label>
                                                                    <input type="color" class="form-control form-control-color" id="tdBgColor" title="Choose your color">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldColor-id-1715320094522" class="form-label"> Input background color </label>
                                                                    <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715320094522" title="Choose your color">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldPlaceholder-id-1715320094522" class="form-label">Placeholder</label>
                                                                    <input type="text" class="form-control" id="textFieldPlaceholder-id-1715320094522">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldName-id-1715320094522" class="form-label"> Name </label>
                                                                    <input type="text" class="form-control" id="textFieldName-id-1715320094522">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldValue-id-1715320094522" class="form-label">Value</label>
                                                                    <input type="text" class="form-control" id="textFieldValue-id-1715320094522">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldMaxLength-id-1715320094522" class="form-label">Max Length</label>
                                                                    <input type="number" class="form-control" id="textFieldMaxLength-id-1715320094522">
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-check text-start">
                                                                    <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715320094522">
                                                                    <label class="form-check-label" for="textFieldRequired-id-1715320094522"> Required </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </p>
                                    <div data-v-app="">
                                        <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                            <input type="text" required name="text-input-1715320094522" placeholder="" class="form-control rounded-0 mb-3 border-end-0 border-start-0" id="id-1715320094522" style="background-color: rgb(244, 250, 255);">
                                        </div>
                                        <div class="modal fade" tabindex="-1" id="modal-id-1715320094522">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="tdBgColor" class="form-label"> Table Data Cell Color </label>
                                                                    <input type="color" class="form-control form-control-color" id="tdBgColor" title="Choose your color">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldColor-id-1715320094522" class="form-label"> Input background color </label>
                                                                    <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715320094522" title="Choose your color">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldPlaceholder-id-1715320094522" class="form-label">Placeholder</label>
                                                                    <input type="text" class="form-control" id="textFieldPlaceholder-id-1715320094522">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldName-id-1715320094522" class="form-label"> Name </label>
                                                                    <input type="text" class="form-control" id="textFieldName-id-1715320094522">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldValue-id-1715320094522" class="form-label">Value</label>
                                                                    <input type="text" class="form-control" id="textFieldValue-id-1715320094522">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldMaxLength-id-1715320094522" class="form-label">Max Length</label>
                                                                    <input type="number" class="form-control" id="textFieldMaxLength-id-1715320094522">
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-check text-start">
                                                                    <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715320094522">
                                                                    <label class="form-check-label" for="textFieldRequired-id-1715320094522"> Required </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <p></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection