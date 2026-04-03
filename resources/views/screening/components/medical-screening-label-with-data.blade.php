<!DOCTYPE html>
<!-- saved from url=(0056)http://127.0.0.1:8000/admin/printLabel?ucn=001U0lkVg5aP9 -->
<html>
    <head>
        <link type="text/css" rel="stylesheet" id="dark-mode-custom-link"><link type="text/css" rel="stylesheet" id="dark-mode-general-link">
        <style lang="en" type="text/css" id="dark-mode-custom-style"></style>
        <style lang="en" type="text/css" id="dark-mode-native-style"></style>
        <style lang="en" type="text/css" id="dark-mode-native-sheet"></style>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>Reciept</title>
        <!-- Styles -->
        <link rel="preconnect" href="https://fonts.googleapis.com/">
        <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="">
        <link href="./Reciept_files/css2" rel="stylesheet">
        <link href="./Reciept_files/averia-serif-libre" rel="stylesheet">
        <style type="text/css">
            /** CLIENT-SPECIFIC STYLES **/
            #outlook a {
                padding: 0;
            }

            /** Force Outlook to provide a "view in browser" message **/
            .ReadMsgBody {
                width: 100%;
            }

            .ExternalClass {
                width: 100%;
            }

            /** Force Hotmail to display emails at full width **/
            .ExternalClass,
            .ExternalClass p,
            .ExternalClass span,
            .ExternalClass font,
            .ExternalClass td,
            .ExternalClass div {
                line-height: 100%;
            }

            /** Force Hotmail to display normal line spacing **/
            body,
            table,
            td,
            a {
                -webkit-text-size-adjust: 100%;
                -ms-text-size-adjust: 100%;
            }

            /** Prevent WebKit and Windows mobile changing default text sizes **/
            table,
            td {
                mso-table-lspace: 0pt;
                mso-table-rspace: 0pt;
            }

            /** Remove spacing between tables in Outlook 2007 and up **/
            img {
                -ms-interpolation-mode: bicubic;
            }

            /** Allow smoother rendering of resized image in Internet Explorer / / RESET STYLES **/
            body {
                margin: 0;
                padding: 0;
            }

            img {
                border: 0;
                height: auto;
                line-height: 100%;
                outline: none;
                text-decoration: none;
            }

            table {
                border-collapse: collapse !important;
            }

            body {
                height: 100% !important;
                margin: 0;
                padding: 0;
                width: 100% !important;
                background: white !important;
            }

            td span {
                color: #000;
            }

            /** iOS BLUE LINKS **/
            .appleBody a {
                color: #68440a;
                text-decoration: none;
            }

            .appleFooter a {
                color: #999999;
                text-decoration: none;
            }

            /** MOBILE STYLES **/
            hr {
                border-color: #e5e5e5 !important
            }

            .page-break {
                page-break-after: avoid;
            }

            @media screen and (max-width: 525px) {

            /** ALLOWS FOR FLUID TABLES **/
            table[class="wrapper"] {
                width: 100% !important;
            }

            /** ADJUSTS LAYOUT OF LOGO IMAGE **/
            td[class="logo"] {
                text-align: left;
                padding: 20px 0 20px 0 !important;
            }

            td[class="logo"] img {
                margin: 0 auto !important;
            }

            /** USE THESE CLASSES TO HIDE CONTENT ON MOBILE **/
            td[class="mobile-hide"] {
                display: none;
            }

            img[class="mobile-hide"] {
                display: none !important;
            }

            img[class="img-max"] {
                max-width: 100% !important;
                height: auto !important;
            }

            /** FULL-WIDTH TABLES **/
            table[class="responsive-table"] {
                width: 100% !important;
            }

            /** UTILITY CLASSES FOR ADJUSTING PADDING ON MOBILE **/
            td[class="padding"] {
                padding: 10px 5% 15px 5% !important;
            }

            td[class="padding-copy"] {
                padding: 10px 5% 10px 5% !important;
                text-align: center;
            }

            td[class="padding-meta"] {
                padding: 30px 5% 0px 5% !important;
                text-align: center;
            }

            td[class="no-pad"] {
                padding: 0 0 20px 0 !important;
            }

            td[class="no-padding"] {
                padding: 0 !important;
            }

            td[class="section-padding"] {
                padding: 50px 15px 50px 15px !important;
            }

            td[class="section-padding-bottom-image"] {
                padding: 50px 15px 0 15px !important;
            }

            /** ADJUST BUTTONS ON MOBILE **/
            td[class="mobile-wrapper"] {
                padding: 10px 5% 15px 5% !important;
            }

            table[class="mobile-button-container"] {
                margin: 0 auto;
                width: 100% !important;
            }

            a[class="mobile-button"] {
                width: 80% !important;
                padding: 15px !important;
                border: 0 !important;
                font-size: 16px !important;
            }
            }
            @page {
                size: 4.5in 6in;
                margin: 10px;
            }

            .button:hover {
                color: #FFFFFF;
                background-color: #6571FF;
                border-color: #6571FF;
            }

            .button {
                width: 2%;
                margin: 0px 500px;
                display: inline-block;
                font-weight: 400;
                line-height: 1.5;
                color: #212529;
                text-align: end;
                text-decoration: none;
                vertical-align: middle;
                cursor: pointer;
                -webkit-user-select: none;
                -moz-user-select: none;
                user-select: none;
                background-color: #d3d3dd;
                border: 1px solid transparent;
                padding: 10px 60px 10px 28px;
                font-size: 0.875rem;
                border-radius: 0.313rem;
                transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            }
			.rotate-table {
/*			  transform: rotate(180deg); /* Rotate the table 90 degrees clockwise */*/
			}
        </style>
		
    </head>

    <body style="font-family:Lato, sans-serif; font-size:16px; padding:0; margin:0;" data-new-gr-c-s-check-loaded="14.1108.0" data-gr-ext-installed="">
        <a class="button" href="{{ route('queue.index') }}">{{ __('messages.common.back') }}</a>
        <table  class="rotate-table" cellpadding="0" border="0" align="center" cellspacing="0" style="width:4.5in; border-collapse: collapse;">
            <tbody>
                <tr>
                    <td style="width: 100%;" id="printLabel">
                    <table  border="0" cellpadding="0" cellspacing="0" style="padding:0px; width: 100%; border-collapse: collapse;">
                        <tbody>
                        <tr style="vertical-align: middle;">
                            <td style="padding-left:15px;width: 3.5in; background: #fff; border: 1px solid #000;">
                            <table style="width: 100%; vertical-align: top; text-align: center;">
                                <tbody>
                                <tr>
                                    <td style="font-size:25px; font-weight: 700;font-family: Averia;">
                                    SOURCE PLASMA CJ
                                    </td> 
                                </tr>
                                <tr>
                                    <td style="font-size:12px; font-weight: 700;">
                                    CAUTION: FOR MANUFACTURING USE ONLY
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:11px; font-weight: 700;">
                                    STORE AT -20ºC OR COLDER
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table cellpadding="1" style="border: 1px solid #000; border-right: 0px; border-left: 0; width: 100%;">
                                <tbody>
                                <tr>
                                    <td>
                                    <table cellpadding="1" style=" width: 100%;">
                                        <tbody>
                                        <tr>
                                            <td style="padding:0px 3px 0px; font-size:12px;">
                                            Collected by SuperHero Biologics 
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:0px 3px 0px; font-size:12px;">
                                            3020 Wilshire Blvd, Suite H
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:0px 3px 0px; font-size:12px;">
                                            Santa Monica, CA 90210
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:0px 3px 2px; font-size:12px;">
                                            US License No. 99887
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    </td>
                                    <td style="text-align: center;">
                                    <!--<img style="height: 58px;" src="{{ asset('web/media/made-in-usa.jpg') }}" alt="Made In USA">-->
                                    <img style="height: 58px;" src="https://cdn.freebiesupply.com/logos/large/2x/made-in-usa-1-logo-png-transparent.png" alt="Made In USA">
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table style="width: 100%; border-bottom: 1px solid #000; ">
                                <tbody>
                                <tr style="vertical-align: middle;">
                                    <td style="border:1px solid #000; border-left: 0; border-top: 0px;">
                                    <img style="display: block;object-fit: none; height:35px" src="data:image/png;base64,{{DNS1D::getBarcodePNG($code, 'C128',1,33,array(0,0,0), true)}}" alt="">
                                    </td>
                                    <td style="font-size: 10px; padding-left: 3px;">
                                    Product: 17-10023
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table style="width: 100%;">
                                <tbody>
                                <tr style="vertical-align: bottom;">
                                    <td style="font-size: 9px;  padding-top: 3px;">
                                    PREPARED BY AUTOMATED METHOD
                                    </td>
                                    <td style="text-align: center; font-size: 10px; padding-top: 3px;">
                                    Check Appropriate Box
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px;">
                                    Plasma Collection Form:
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-left: 10px; font-size: 11px; font-weight: 700;">
                                    NORMAL DONOR
                                    </td>
                                    <td style="text-align: center;">
                                    <span style="width: 10px; height: 10px; border: 1px solid #000; display: inline-block;"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-left: 10px; font-size: 11px; font-weight: 700;">
                                    IMMUNIZED DONOR
                                    </td>
                                    <td style="text-align: center;">
                                    <span style="width: 10px; height: 10px; border: 1px solid #000; display: inline-block;"></span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table style="width: 100%; border-bottom: 1px solid #000;">
                                <tbody>
                                <tr>
                                    <td style="font-size: 12px;">
                                    Immunizing Agent Used:
                                    </td>
                                    <td style="width: 50%;">
                                    <span style="border-bottom: 1px solid #000; width: 100%; display: inline-block;"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px; padding-bottom: 3px;">
                                    Pre Existing Antibody:
                                    </td>
                                    <td style="width: 50%; padding-bottom: 3px;">
                                    <span style="border-bottom: 1px solid #000; width: 100%; display: inline-block;"></span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table style="width: 100%;">
                                <tbody>
                                <tr>
                                    <td style="font-size: 11px; padding-top: 3px;">
                                    Collection Date: <span style="font-size: 11px; font-weight: 700;">01/12/2023</span>
                                    </td>
                                    <td style="font-size: 11px; padding-top: 3px;">
                                    Expiration Date: <span style="font-size: 11px; font-weight: 700;">10/01/2024</span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table style="width: 100%;">
                                <tbody>
                                <tr>
                                    <td style="font-size: 12px;">
                                    PLASMA VOLUME:
                                    </td>
                                    <td style="width: 50%;">
                                    <span style="border-bottom: 1px solid #000; width: 100%; display: inline-block;"></span>
                                    </td>
                                    <td>
                                    <span style="font-size: 10px;">ml</span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table style="width: 100%; border-bottom: 1px solid #000;">
                                <tbody>
                                <tr>
                                    <td style="font-size: 12px;">
                                    TOTAL QUANTITY ANTICOAGULANT : <span style="font-size:10px;">15 - 147 ml</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px; padding-bottom:3px;">
                                    (4% Sodium Citrate Solution)
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table style="width: 100%;">
                                <tbody>
                                <tr>
                                    <td style="font-size: 11px; padding: 10px 4px;">
                                    Negative by tests for antibodies to HIV and HCV and nonreactive for HBsAg. Nonreactive for HIV
                                    - 1 RNA,HCV RNA, and HBV DNA.
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table style="width: 100%;">
                                <tbody>
                                <tr>
                                    <td style="font-size: 11px; padding: 3px; border-top: 1px solid #000;">
                                    <span style="font-weight: 700;">ACCEPTABLE: </span> Label is legiable, properly aligned and
                                    all pertinent information is present on the label. At a minimum, pertinent information (<span style="font-style: italic;">within the red box</span>) must be present and complete for
                                    acceptability.
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            </td>
                            <td style="width: 1in; border: 1px solid #000;">
                            <table cellpadding="0" cellspacing="0" style="padding:0px; width: 100%; border-collapse: collapse;">
                                <tbody>
                                <tr>
                                    <td style="width: 100%; border-bottom: 1px solid #000; padding: 1px 0px 7px;">
                                    <span style="position: relative; display: block; height: 1.6in;"><span style="translate: -2% 222%; width: 1.5in; height:0.5in; transform: rotate(90deg); position: absolute;">VMT</span><img style="translate: -20% 191%; width: 1.5in; height:32px; object-fit: contain;display: block;transform: rotate(90deg); position: absolute;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($code.'V', 'C128',1,33,array(0,0,0), true)}}" alt=""></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 100%; border-bottom: 1px solid #000; padding: 1px 0px 7px;">
                                    <span style="position: relative; display: block; height: 1.6in;"><span style="translate: -2% 222%; width: 1.5in; height:0.5in; transform: rotate(90deg); position: absolute;">NAT</span><img style="translate: -20% 204%; width: 1.5in; height:32px; object-fit: contain;display: block;transform: rotate(90deg); position: absolute;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($code.'N', 'C128',1,33,array(0,0,0), true)}}" alt=""></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 100%; padding: 1px 0px 7px;">
                                    <span style="position: relative; display: block; height: 1.6in;">
                                        <span style="translate: -2% 195%; width: 1.5in; height:0.5in; transform: rotate(90deg); position: absolute;">BACKUP</span>
                                        <img style="translate: -20% 204%; width: 1.5in; height:32px; object-fit: contain;display: block;transform: rotate(90deg); position: absolute;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($code, 'C128',1,33,array(0,0,0), true)}}" alt="">
                                    </span>
                                    </td>
                                </tr>
                                </tbody>

                            </table>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    </td>
                </tr>
                <tr>
                    <td style="width: 100%;">
                    <table cellpadding="0" cellspacing="0" style="padding:0px; width: 100%; border-collapse: collapse;">
                        <tbody>
                        <tr>
                            <td style="width: 1.5in; height:1in; border: 1px solid #000; padding: 0px 10px;">
                            <span style="translate: 37% -42%; width: 1.5in; height:0.5in; position: absolute;">SPE</span>
                            <img style="display: block;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($code.'S', 'C128',1,33,array(0,0,0), true)}}" alt="">
                            </td>
                            <td style="width: 1.5in;height:1in; border: 1px solid #000; padding: 0px 10px;">
							<span style="translate: 37% -42%; width: 1.5in; height:0.5in; position: absolute;">SPE</span>
                            <img style="display: block;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($code.'S', 'C128',1,33,array(0,0,0), true)}}" alt="">
                            </td>
                            <td style="width: 1.5in;height:1in; border: 1px solid #000; padding: 0px 10px;">
							<span style="translate: 37% -42%; width: 1.5in; height:0.5in; position: absolute;">VMT</span>
                            <img style="display: block;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($code.'V', 'C128',1,33,array(0,0,0), true)}}" alt="">
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 1.5in;height:1in; border: 1px solid #000; padding: 0px 10px;">
                            <span style="translate: 37% -42%; width: 1.5in; height:0.5in; position: absolute;">ATYA</span>
                            <img style="display: block;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($code.'A', 'C128',1,33,array(0,0,0), true)}}" alt="">
                            </td>
                            <td style="width: 1.5in;height:1in; border: 1px solid #000; padding: 0px 10px;">
							<span style="translate: 37% -42%; width: 1.5in; height:0.5in; position: absolute;">ATYA</span>
                            <img style="display: block;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($code.'A', 'C128',1,33,array(0,0,0), true)}}" alt="">
                            </td>
                            <td style="width: 1.5in;height:1in; border: 1px solid #000; padding: 0px 10px;">
							<span style="translate: 37% -42%; width: 1.5in; height:0.5in; position: absolute;">NAT</span>
                            <img style="display: block;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($code.'N', 'C128',1,33,array(0,0,0), true)}}" alt="">
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    </td>
                </tr>
                <tr>
                    <td style="width: 100%; border: 1px solid #000;">
                    <table border="0" cellpadding="0" cellspacing="0" style="padding:0px; width: 100%; border-collapse: collapse;">
                        <tbody>
                        <tr>
                            <td style="width: 100%; padding: 10px 0; font-size: 12px; padding-left:15px">
                            Samples to be collected: ATYA, SPE
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
