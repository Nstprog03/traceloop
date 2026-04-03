@extends('fronts.layouts.survey')
@section('front-content')
    <section>
        <form action="{{url('form_submit')}}" class="container" method="post">
            @csrf
            <div class="row align-items-center">
                <input type="hidden" name="form_name" value="{{Request::segment(1)}}">
                <input type="hidden" name="next_form" value="last_form">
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
                                <style type="text/css">@import url(https://themes.googleusercontent.com/fonts/css?kit=JpwRW-6JgAz2BLtpzHgK_VThsKCZ2hb3HG0eq-MRgk4);ul.lst-kix_7zszp9b0sh3-4{list-style-type:none}.lst-kix_2c7zd1e36zvl-6>li:before{content:"\0025cf   "}.lst-kix_2c7zd1e36zvl-7>li:before{content:"\0025cb   "}.lst-kix_7zszp9b0sh3-2>li:before{content:"  "}.lst-kix_7zszp9b0sh3-3>li:before{content:"\0025cf   "}ul.lst-kix_7zszp9b0sh3-5{list-style-type:none}ul.lst-kix_7zszp9b0sh3-6{list-style-type:none}ul.lst-kix_7zszp9b0sh3-7{list-style-type:none}.lst-kix_2c7zd1e36zvl-5>li:before{content:"\0025a0   "}ul.lst-kix_7zszp9b0sh3-8{list-style-type:none}.lst-kix_2c7zd1e36zvl-8>li:before{content:"\0025a0   "}.lst-kix_7zszp9b0sh3-0>li:before{content:"  "}.lst-kix_7zszp9b0sh3-4>li:before{content:"\0025cb   "}ul.lst-kix_2c7zd1e36zvl-8{list-style-type:none}.lst-kix_2c7zd1e36zvl-3>li:before{content:"\0025cf   "}.lst-kix_2c7zd1e36zvl-2>li:before{content:"\0025a0   "}.lst-kix_2c7zd1e36zvl-4>li:before{content:"\0025cb   "}ul.lst-kix_7zszp9b0sh3-0{list-style-type:none}.lst-kix_7zszp9b0sh3-1>li:before{content:"  "}ul.lst-kix_7zszp9b0sh3-1{list-style-type:none}ul.lst-kix_7zszp9b0sh3-2{list-style-type:none}ul.lst-kix_7zszp9b0sh3-3{list-style-type:none}.lst-kix_2c7zd1e36zvl-0>li:before{content:"  "}.lst-kix_2c7zd1e36zvl-1>li:before{content:"  "}.lst-kix_7zszp9b0sh3-8>li:before{content:"\0025a0   "}ul.lst-kix_2c7zd1e36zvl-7{list-style-type:none}ul.lst-kix_2c7zd1e36zvl-6{list-style-type:none}.lst-kix_7zszp9b0sh3-6>li:before{content:"\0025cf   "}.lst-kix_7zszp9b0sh3-7>li:before{content:"\0025cb   "}ul.lst-kix_2c7zd1e36zvl-5{list-style-type:none}ul.lst-kix_2c7zd1e36zvl-4{list-style-type:none}ul.lst-kix_2c7zd1e36zvl-3{list-style-type:none}ul.lst-kix_2c7zd1e36zvl-2{list-style-type:none}.lst-kix_7zszp9b0sh3-5>li:before{content:"\0025a0   "}ul.lst-kix_2c7zd1e36zvl-1{list-style-type:none}ul.lst-kix_2c7zd1e36zvl-0{list-style-type:none}ol{margin:0;padding:0}table td,table th{padding:0}.c2{border-right-style:solid;padding-top:5pt;border-top-width:0pt;border-right-width:0pt;padding-left:11pt;padding-bottom:0pt;line-height:1.15;border-left-width:0pt;border-top-style:solid;border-left-style:solid;border-bottom-width:0pt;border-bottom-style:solid;orphans:2;widows:2;text-align:left;padding-right:0pt}.c3{border-right-style:solid;padding-top:5pt;border-top-width:0pt;border-right-width:0pt;padding-left:11pt;padding-bottom:0pt;line-height:1.2;border-left-width:0pt;border-top-style:solid;border-left-style:solid;border-bottom-width:0pt;border-bottom-style:solid;orphans:2;widows:2;text-align:center;padding-right:0pt}.c8{border-right-style:solid;padding-top:3pt;border-top-width:0pt;border-right-width:0pt;padding-left:10pt;padding-bottom:0pt;line-height:1.15;border-left-width:0pt;border-top-style:solid;border-left-style:solid;border-bottom-width:0pt;border-bottom-style:solid;orphans:2;widows:2;text-align:left;padding-right:0pt}.c1{border-right-style:solid;padding-top:0pt;border-top-width:0pt;border-right-width:0pt;padding-bottom:0pt;line-height:1.0;border-top-style:solid;border-bottom-width:0pt;border-bottom-style:solid;orphans:2;widows:2;text-align:left;padding-right:0pt}.c16{border-right-style:solid;padding-top:0pt;border-top-width:0pt;border-right-width:0pt;padding-bottom:0pt;line-height:1.0;border-top-style:solid;border-bottom-width:0pt;border-bottom-style:solid;orphans:2;widows:2;text-align:center;padding-right:0pt}.c6{padding-top:1pt;border-top-width:3pt;border-top-color:#622423;padding-bottom:0pt;line-height:1.0;orphans:2;border-top-style:solid;widows:2;text-align:left}.c7{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left;height:11pt}.c0{color:#000000;font-weight:400;text-decoration:none;vertical-align:baseline;font-size:11pt;font-family:"Arial";font-style:normal}.c20{-webkit-text-decoration-skip:none;color:#ff0000;text-decoration:underline;vertical-align:baseline;text-decoration-skip-ink:none;font-family:"Arial";font-style:normal}.c5{color:#000000;text-decoration:none;vertical-align:baseline;font-size:11pt;font-family:"Arial";font-style:normal}.c19{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left}.c10{padding-top:0pt;padding-bottom:0pt;line-height:1.1500000000000001;orphans:2;widows:2;text-align:left}.c9{color:#000000;text-decoration:none;vertical-align:baseline;font-size:11pt;font-family:"Calibri";font-style:normal}.c13{color:#000000;text-decoration:none;vertical-align:baseline;font-size:16pt;font-family:"Arial";font-style:italic}.c11{padding-top:12pt;padding-bottom:0pt;line-height:0.06;text-align:left}.c15{background-color:#ffffff;max-width:540pt;padding:36pt 36pt 36pt 36pt}.c14{background-color:#ffffff;font-size:16pt;font-style:italic}.c18{height:11pt}.c17{font-size:11pt}.c12{font-family:"Calibri"}.c4{font-weight:700}.c21{font-family:"Cambria"}.title{padding-top:0pt;color:#000000;font-size:26pt;padding-bottom:3pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}.subtitle{padding-top:0pt;color:#666666;font-size:15pt;padding-bottom:16pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}li{color:#000000;font-size:11pt;font-family:"Arial"}p{margin:0;color:#000000;font-size:11pt;font-family:"Arial"}h1{padding-top:20pt;color:#000000;font-size:20pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h2{padding-top:18pt;color:#000000;font-size:16pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h3{padding-top:16pt;color:#434343;font-size:14pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h4{padding-top:14pt;color:#666666;font-size:12pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h5{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h6{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;font-style:italic;orphans:2;widows:2;text-align:left}</style>
                                <div>
                                    <p class="c11">
                                        <span class="c4 c14">HIV &amp; Aids Disclosure &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;FORM-DM</span>
                                    </p>
                                    <p class="c11 c18">
                                        <span class="c0"></span>
                                    </p>
                                </div>
                                <p class="c7">
                                    <span class="c0"></span>
                                </p>
                                <p class="c19">
                                    <span class="c4">Instructions</span>
                                    <span class="c0">: The purpose of this form is to give an understanding of the requirements by donors to disclose any information regarding the risks of HIV and Aids. This form is to be administered during every donation.</span>
                                </p>
                                <p class="c7">
                                    <span class="c0"></span>
                                </p>
                                <p class="c8">
                                    <span class="c0">HIV is the Human Immunodeficiency Virus that causes AIDS (Acquired Immunodeficiency Syndrome). HIV/AIDS is an illness that damages the immune system. The immune system protects the body from infection and disease.</span>
                                </p>
                                <p class="c2">
                                    <span class="c0">SuperHero Biologics, Inc. (SHB) is committed to collecting safe plasma which is free of infection. SHB also needs your help to keep the plasma safe.</span>
                                </p>
                                <h2 class="c3" id="h.k8hxpiefx844">
                                    <span class="c4 c5">Listed below are items associated with HIV/AIDS. </span>
                                </h2>
                                <h2 class="c3" id="h.sofijlm6sqsi">
                                    <span class="c4 c17">If any of the items listed below apply to you then please do not donate plasma.</span>
                                </h2>
                                <p class="c1">
                                    <span class="c0">Had a positive test for HIV or AIDS.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Have HIV/AIDS signs or symptoms:</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Had a positive test for HIV or AIDS.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Have HIV/AIDS signs or symptoms:</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Unexplained weight loss.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Night sweats.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Blue or purple spots in your mouth or skin.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Swollen lymph nodes for more than 1 month.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">White spots or unusual sores in your mouth.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Temperature more than 100.5 F for more than 10 days.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Cough that won’t go away.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Shortness of breath.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Diarrhea that won’t go away.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Sore throat.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Used needles to take drugs, steroids or anything not prescribed by your doctor.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Had a positive test for hepatitis.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Had a transplant such as organ, bone marrow, cornea or dura mater graft.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Received bone, tissue, skin or live cells, from an animal during surgery.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">(Male donors) Had sexual contact with another male even once.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Received money, drugs or other payment for sex.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Had sex with anyone described above, during the past 12 months.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Had a history of or been treated for syphilis or gonorrhea during the past 12 months.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Had a blood transfusion or received other blood products during the past 12 months.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Receipt of a FDA-licensed plasma derivative other than a clotting factor concentrate (e.g., ALBUMIN (HUMAN)) is not a basis for exclusion.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">In jail, prison, lock-up, or juvenile detention for more than 3 consecutive days during the past 12 months.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Rape or sexual assault during the past 12 months.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Had an accidental needle-stick involving contact with blood during the past 12 months.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">It is important that you do not donate if any of the above items apply to you. </span>
                                </p>
                                <p class="c1">
                                    <span class="c4">Do not donate</span>
                                    <span class="c0">&nbsp;for the purpose being tested for HIV/AIDS. Contact the local health department if you want HIV/AIDS testing.</span>
                                </p>
                                <p class="c16">
                                    <span class="c5 c4">FACTS ABOUT HIV/AIDS TESTS</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Every unit of blood or plasma you donate will be tested for HIV/AIDS virus and antibodies to HIV/AIDS.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Antibodies may develop in response to exposure to the HIV/AIDS virus. Tests for antibodies do not detect the actual HIV/AIDS virus.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">The tests done on your blood are screening tests required by the Food and Drug Administration (FDA) to qualify you as a donor.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">These screening tests are NOT diagnostic tests.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">You will not be allowed to donate blood or plasma with a positive test for HIV/AIDS virus or antibodies.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">If additional testing does not prove you have an infection, you still cannot donate.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Any test can have a false positive result. False positive means the test result is positive but you do not have the infection.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">If a test for HIV/AIDS is positive, SHB will mail a notice to you at the address you have provided, requesting you to return to the donor center to discuss test results.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">Your name will be entered on a national list of permanently deferred donors.</span>
                                </p>
                                <p class="c1">
                                    <span class="c0">There is a time between exposure to the virus and when the infection can be identified by a test. This is called the window period. During the window period, HIV/AIDS can be passed to others even though the HIV testing is negative.</span>
                                </p>
                                <div>
                                    <p class="c6">
                                        <span class="c4 c12">FORM-DM Page </span>
                                        <span class="c4 c21">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Effective 31Jan24</span>
                                    </p>
                                    <p class="c10" data-name="text" data-id="id-1715718877341">
                                    <div data-v-app="">
                                        <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                            <!---->
                                            <input type="text" required name="text-input-17157188773413" class="form-control rounded-0 mb-3 border-end-0 border-start-0" id="id-1715718877341" style="background-color: rgb(244, 250, 255);">
                                        </div>
                                        <div class="modal fade" tabindex="-1" id="modal-id-1715718877341">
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
                                                                    <label for="textFieldColor-id-1715718877341" class="form-label"> Input background color </label>
                                                                    <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715718877341" title="Choose your color">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldPlaceholder-id-1715718877341" class="form-label">Placeholder</label>
                                                                    <input type="text" class="form-control" id="textFieldPlaceholder-id-1715718877341">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldName-id-1715718877341" class="form-label"> Name </label>
                                                                    <input type="text" class="form-control" id="textFieldName-id-1715718877341">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldValue-id-1715718877341" class="form-label">Value</label>
                                                                    <input type="text" class="form-control" id="textFieldValue-id-1715718877341">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldMaxLength-id-1715718877341" class="form-label">Max Length</label>
                                                                    <input type="number" class="form-control" id="textFieldMaxLength-id-1715718877341">
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-check text-start">
                                                                    <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715718877341">
                                                                    <label class="form-check-label" for="textFieldRequired-id-1715718877341"> Required </label>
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
                                            <input type="text" required name="text-input-1715718877341" placeholder="" class="form-control rounded-0 mb-3 border-end-0 border-start-0" id="id-1715718877341" style="background-color: rgb(244, 250, 255);">
                                        </div>
                                        <div class="modal fade" tabindex="-1" id="modal-id-1715718877341">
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
                                                                    <label for="textFieldColor-id-1715718877341" class="form-label"> Input background color </label>
                                                                    <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715718877341" title="Choose your color">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldPlaceholder-id-1715718877341" class="form-label">Placeholder</label>
                                                                    <input type="text" class="form-control" id="textFieldPlaceholder-id-1715718877341">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldName-id-1715718877341" class="form-label"> Name </label>
                                                                    <input type="text" class="form-control" id="textFieldName-id-1715718877341">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldValue-id-1715718877341" class="form-label">Value</label>
                                                                    <input type="text" class="form-control" id="textFieldValue-id-1715718877341">
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="textFieldMaxLength-id-1715718877341" class="form-label">Max Length</label>
                                                                    <input type="number" class="form-control" id="textFieldMaxLength-id-1715718877341">
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-check text-start">
                                                                    <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715718877341">
                                                                    <label class="form-check-label" for="textFieldRequired-id-1715718877341"> Required </label>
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