@extends('fronts.layouts.survey')
@section('front-content')
<form action="{{url('form_submit')}}" class="container" method="post">
    @csrf
    <div class="row align-items-center">
        <!---->
        <!---->
        <!---->
        <div class="col-12">
            <div class="row no-gutters justify-content-center">
                <input type="hidden" name="form_name" value="{{Request::segment(1)}}">
                <input type="hidden" name="next_form" value="form-y">
                <!---->
                <div class="row">
                    <div class="col-md-12 mb-5">
                        <div class="d-flex float-end">
                            <div>
                                <button class="btn btn-success me-2" type="submit"> Submit Data </button>
                            </div>
                            <!---->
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
                        <style type="text/css">@import url(https://themes.googleusercontent.com/fonts/css?kit=JpwRW-6JgAz2BLtpzHgK_VThsKCZ2hb3HG0eq-MRgk4);ol{margin:0;padding:0}table td,table th{padding:0}.c3{padding-top:1pt;border-top-width:3pt;border-top-color:#622423;padding-bottom:0pt;line-height:1.0;orphans:2;border-top-style:solid;widows:2;text-align:left}.c1{color:#000000;font-weight:400;text-decoration:none;vertical-align:baseline;font-size:10.5pt;font-family:"Arial";font-style:normal}.c9{padding-top:0pt;padding-bottom:0pt;line-height:1.1500000000000001;orphans:2;widows:2;text-align:left}.c0{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left}.c11{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:center}.c14{color:#000000;text-decoration:none;vertical-align:baseline;font-size:11pt;font-style:normal}.c4{color:#000000;text-decoration:none;vertical-align:baseline;font-family:"Arial";font-style:normal}.c8{background-color:#ffffff;max-width:540pt;padding:36pt 36pt 36pt 36pt}.c13{font-weight:700;font-family:"Calibri"}.c15{font-weight:400;font-family:"Arial"}.c10{font-weight:400;font-size:11pt}.c12{font-weight:700;font-size:16pt}.c5{font-weight:700;font-family:"Cambria"}.c2{font-size:10.5pt;font-weight:700}.c6{font-size:10.5pt}.c7{height:11pt}.title{padding-top:0pt;color:#000000;font-size:26pt;padding-bottom:3pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}.subtitle{padding-top:0pt;color:#666666;font-size:15pt;padding-bottom:16pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}li{color:#000000;font-size:11pt;font-family:"Arial"}p{margin:0;color:#000000;font-size:11pt;font-family:"Arial"}h1{padding-top:20pt;color:#000000;font-size:20pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h2{padding-top:18pt;color:#000000;font-size:16pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h3{padding-top:16pt;color:#434343;font-size:14pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h4{padding-top:14pt;color:#666666;font-size:12pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h5{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h6{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;font-style:italic;orphans:2;widows:2;text-align:left}</style>
                        <div>
                            <p class="c0">
                                <span class="c4 c12">Informed Consent Educational Primer &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;FORM-DS</span>
                            </p>
                            <p class="c0 c7">
                                <span class="c4 c10"></span>
                            </p>
                        </div>
                        <p class="c11">
                            <span class="c1">Venipuncture is the placement of the needle in your vein. </span>
                        </p>
                        <p class="c11">
                            <span class="c1">Venipuncture is necessary for plasma donation or to collect a blood sample. </span>
                        </p>
                        <p class="c0">
                            <span class="c2 c4">Possible Side effects or Adverse Reactions Related to Plasmapheresis (Plasma Donation) </span>
                        </p>
                        <p class="c0">
                            <span class="c1">1. The protein and/or red blood cell levels in your blood may be reduced. This may require a temporary deferral from the donation program until acceptable levels are restored. </span>
                        </p>
                        <p class="c0">
                            <span class="c1">2. There is a chance that all of your red blood cells may not be returned to you for various reasons. If this blood loss happens, you should drink plenty of water and eat healthy foods. In addition, you may not be able to donate blood/plasma for two (2) months. </span>
                        </p>
                        <p class="c0">
									<span class="c1">3. Some people experience nausea, vomiting, lightheadedness/dizziness, fainting, low blood pressure, confusion and/or seizures (convulsions), due to a change in blood volume during or immediately after the donation.
										<br>4. Potential complications related to venipuncture: &nbsp;Hematomas or bruises - this happens when blood leaks from the vein where the needle went into the arm. &nbsp;Scarring &nbsp;Infection &nbsp;Nerve irritation
										</span>
                        </p>
                        <p class="c0">
                            <span class="c1">5. Citrate is used to keep the blood from clotting before it is returned to you. Some people may have a Citrate Reaction. This consists of tingling feeling in the lips or fingers, hand/feet spasms or muscle cramping. A more severe Citrate Reaction would be muscle cramps, chest pain, shortness of breath, low blood pressure, or confusion. </span>
                        </p>
                        <p class="c0">
                            <span class="c1">6. Allergic reactions are extremely rare. Allergic reactions could show up as flushing, itching, or a rash (such as hives). A severe allergic reaction might include wheezing, shortness of breath, stomach cramps or chest pain. Severe allergic reactions could be life-threatening. </span>
                        </p>
                        <p class="c0">
                            <span class="c1">7. Rare side effects from donation may include chills, air embolism (air entering the vein), or red urine, due to break up of red blood cells in the machine. </span>
                        </p>
                        <p class="c0">
                            <span class="c1">It is very important that you notify a Donor Center employee immediately if you begin to experience any of these symptoms. </span>
                        </p>
                        <p class="c0 c7">
                            <span class="c1"></span>
                        </p>
                        <p class="c0">
                            <span class="c2">What questions do you have about: </span>
                            <span class="c1">&nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">The plasmapheresis procedure? &nbsp;Possible side effects or adverse reactions? &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">How often you can donate? &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Donating at only one plasma center? &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Testing performed on your plasma? &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">The Informed Consent document? &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">The HIV/AIDS Information document? </span>
                        </p>
                        <p class="c0">
                            <span class="c1">Do you have any other questions?</span>
                        </p>
                        <p class="c0">
                            <span class="c1">&nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c2">Risks to Plasma</span>
                            <span class="c1">&nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">The following are risks to plasma, due to possible infections: </span>
                        </p>
                        <p class="c0">
                            <span class="c1">If you EVER: &nbsp;Had HIV/AIDS or hepatitis &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Had a positive test for HIV (AIDS virus) &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Had a positive test for hepatitis &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Used needles to take drugs, steroids or anything not prescribed by your doctor &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Had a transplant, such as organ, bone marrow, cornea or dura matter graft &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Received bone, tissue, skin or live cells, from an animal, during surgery &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Taken Human Growth Hormone &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Had Ebola or Ebola-like (Sudan, Bundibugyo, and Taï Forest) virus infection or disease &nbsp;Received money, drugs or other payment for sex </span>
                        </p>
                        <p class="c0">
                            <span class="c2">(Male Donors</span>
                            <span class="c6">)</span>
                            <span class="c1">&nbsp;Had sexual contact (sex) with another male, even once </span>
                        </p>
                        <p class="c0">
                            <span class="c1">If you, in the last 12 months: &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Have you given money, drugs or other payment for sex &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Had a history of or been treated for syphilis &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Had a history of or been treated for gonorrhea</span>
                        </p>
                        <p class="c0">
                            <span class="c1">“Lived with” a person who has hepatitis (lived at same residence and shared kitchen and bathroom)</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Had a blood transfusion or received other blood products</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Had an accidental needle-stick involving exposure to blood</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Had contact with someone else’s blood</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Got a tattoo or a touch-up</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Got an ear or body piercing</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Been raped or sexually assaulted</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Have been in lock-up or jail or juvenile detention or prison for more than 3 consecutive days &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Received bone or tissue from another person, during surgery </span>
                        </p>
                        <p class="c0">
                            <span class="c1">Had sex with anyone who: </span>
                        </p>
                        <p class="c0">
                            <span class="c1">Has HIV/AIDS</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Has a positive test for HIV (AIDS virus) </span>
                        </p>
                        <p class="c0">
                            <span class="c1">Has hepatitis or syphilis</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Used needles to take drugs, steroids or anything not prescribed by his/her doctor </span>
                        </p>
                        <p class="c0">
                            <span class="c6">(</span>
                            <span class="c2">Female donors</span>
                            <span class="c1">) Had sex with male who had sex with another male, even once Plasma </span>
                        </p>
                        <p class="c0">
                            <span class="c1">To ensure your understanding of Risks to Plasma, please name 3 examples discussed today. </span>
                        </p>
                        <p class="c0">
                            <span class="c4 c2">Allergies</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Please tell me now if you have any allergies to latex, rubber, tapes (adhesives) or iodine.</span>
                        </p>
                        <p class="c0 c7">
                            <span class="c1"></span>
                        </p>
                        <p class="c0">
                            <span class="c4 c2">Post-Donation Donor Self-Exclusion</span>
                        </p>
                        <p class="c0">
                            <span class="c1">If you are concerned about your suitability as a plasma donor after this or any donation:</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Contact the Donor Center</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Talk with the Donor Center Management to have your plasma destroyed</span>
                        </p>
                        <p class="c0">
                            <span class="c1">You may be deferred based on the information provided.</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Providing post-donation information will ensure that only the highest quality plasma is made into life saving medicine.</span>
                        </p>
                        <p class="c0 c7">
                            <span class="c1"></span>
                        </p>
                        <p class="c0">
                            <span class="c4 c2">CONFIDENTIALITY &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Information provided to SuperHero Biologics, Inc. will be kept private, to the extent allowed by law. &nbsp;Regulatory agencies (such as the Food and Drug Administration [FDA] or companies that use collected plasma) may look at your information. &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Therefore, understand that absolute confidentiality cannot be guaranteed. </span>
                        </p>
                        <p class="c0 c7">
                            <span class="c1"></span>
                        </p>
                        <p class="c0">
                            <span class="c4 c2">Summary</span>
                        </p>
                        <p class="c0">
                            <span class="c1">We have reviewed the information regarding: </span>
                        </p>
                        <p class="c0">
                            <span class="c1">Donation Process, as described in the Donor Binder Possible Side Effects or Adverse Reactions Related to Plasmapheresis </span>
                        </p>
                        <p class="c0">
                            <span class="c1">Risks to Plasma </span>
                        </p>
                        <p class="c0">
                            <span class="c1">Post-donation Information </span>
                        </p>
                        <p class="c0">
                            <span class="c1">Confidentiality </span>
                        </p>
                        <p class="c0">
                            <span class="c1">Do not donate if any of the items in the Risk to Plasma section are relevant to you. </span>
                        </p>
                        <p class="c0">
                            <span class="c1">Remember – you can stop donating at any time without explanation &nbsp;</span>
                        </p>
                        <p class="c0">
                            <span class="c1">Do you have any questions? Do you still want to donate?</span>
                        </p>
                        <div>
                            <p class="c3">
                                <span class="c13">FORM-DS Page </span>
                                <span class="c5">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Effective 31Jan24</span>
                            </p>
                            <p class="c9" data-name="text" data-id="id-1715328976386">
                            <div data-v-app="">
                                <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                    <!---->
                                    <input type="text" name="text-input-1715328976386" required class="form-control rounded-0 mb-3 border-end-0 border-start-0" id="id-1715328976386" style="background-color: rgb(244, 250, 255);">
                                </div>
                                <div class="modal fade" tabindex="-1" id="modal-id-1715328976386">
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
                                                            <label for="textFieldColor-id-1715328976386" class="form-label"> Input background color </label>
                                                            <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715328976386" title="Choose your color">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="mb-3">
                                                            <label for="textFieldPlaceholder-id-1715328976386" class="form-label">Placeholder</label>
                                                            <input type="text" class="form-control" id="textFieldPlaceholder-id-1715328976386">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="mb-3">
                                                            <label for="textFieldName-id-1715328976386" class="form-label"> Name </label>
                                                            <input type="text" class="form-control" id="textFieldName-id-1715328976386">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="mb-3">
                                                            <label for="textFieldValue-id-1715328976386" class="form-label">Value</label>
                                                            <input type="text" class="form-control" id="textFieldValue-id-1715328976386">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="mb-3">
                                                            <label for="textFieldMaxLength-id-1715328976386" class="form-label">Max Length</label>
                                                            <input type="number" class="form-control" id="textFieldMaxLength-id-1715328976386">
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-check text-start">
                                                            <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715328976386">
                                                            <label class="form-check-label" for="textFieldRequired-id-1715328976386"> Required </label>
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
                                    {{--<div data-v-2f8f7cc0="" class="btn-wrapper">
                                        <button data-v-2f8f7cc0="" class="control-btn me-2">
                                            <img data-v-2f8f7cc0="" src="/images/edit_icon.svg?eb7bc5aaeacf365ab9b099dc872f227e" alt="edit">
                                        </button>
                                        <button data-v-2f8f7cc0="" class="control-btn me-1">
                                            <img data-v-2f8f7cc0="" src="/images/remove_icon.svg?6af010327c10a01672900f26b9d06c67" alt="edit">
                                        </button>
                                    </div>--}}
                                    <input type="text" name="text-input-1715328976386" required placeholder="" class="form-control rounded-0 mb-3 border-end-0 border-start-0" id="id-1715328976386" style="background-color: rgb(244, 250, 255);">
                                </div>
                                <div class="modal fade" tabindex="-1" id="modal-id-1715328976386">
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
                                                            <label for="textFieldColor-id-1715328976386" class="form-label"> Input background color </label>
                                                            <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715328976386" title="Choose your color">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="mb-3">
                                                            <label for="textFieldPlaceholder-id-1715328976386" class="form-label">Placeholder</label>
                                                            <input type="text" class="form-control" id="textFieldPlaceholder-id-1715328976386">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="mb-3">
                                                            <label for="textFieldName-id-1715328976386" class="form-label"> Name </label>
                                                            <input type="text" class="form-control" id="textFieldName-id-1715328976386">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="mb-3">
                                                            <label for="textFieldValue-id-1715328976386" class="form-label">Value</label>
                                                            <input type="text" class="form-control" id="textFieldValue-id-1715328976386">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="mb-3">
                                                            <label for="textFieldMaxLength-id-1715328976386" class="form-label">Max Length</label>
                                                            <input type="number" class="form-control" id="textFieldMaxLength-id-1715328976386">
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-check text-start">
                                                            <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715328976386">
                                                            <label class="form-check-label" for="textFieldRequired-id-1715328976386"> Required </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p></p>
                            <p class="c0 c7">
                                <span class="c4 c10"></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection