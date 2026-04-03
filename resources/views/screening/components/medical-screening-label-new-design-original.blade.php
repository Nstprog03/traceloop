<!DOCTYPE html>
<html>
<head>
    <title>Printable Layout with No Margins</title>
    <style>
        /* Set page size to letter and remove default margins */
        @page {
            size: 4.5in 7in;
            margin: 0in; /* Attempt to remove margins */
        }

        /* Ensure the content expands to the full width and height for printing */
        body, html {
            margin: 0;
            padding: 0;
            width: 4.5in;
            height: 8.5in;
            overflow: hidden;
            box-sizing: border-box;
/*			border:1px solid purple;*/
        }

        /* Remove margins and paddings for print */
        @media print {
            body, html {
                margin: 0;
                padding: 0;
            }
        }

        table {
            width: 100%;
            height: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        td {
/*            border: 1px solid black; */
            vertical-align: top;
            box-sizing: border-box;
        }
		.usd{
			transform: rotate(180deg);
		}
		
        
    </style>
</head>
<body>

<table cellspacing="0" cellpadding="0">
	<tr>
		<!--<td class="" style="height:7in;witdh:0.41in;display:none">
			W: 0.41 inch
		</td>-->
		<td style="height:8.5in;width:4.09in;">
			<table cellspacing="0" cellpadding="0">
				<tr>
					<td class="" style="height:0.5in;padding-right: 7%;">
						<div class="usd" style="margin-top: 3%;">Samples to be collected: ATYA, SPE</div>
					</td>
				</tr>
				<tr>
					<td class="" style="height:2in;">
						<table style="width:100%" cellspacing="0" cellpadding="0">
							<tr class="">
								<td style="height:1in;width:1.6in;padding-left: 10px;">
									<!-- <h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;">ATYA</h5> -->
									<!-- <img style="display: block; width:70%;margin-left: 15px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'A', 'C128',1,70,array(0,0,0), true)}}" alt=""> -->
									<!-- <td style="width: 1.6in; text-align: center;"> -->
								        <h5 style="transform: rotate(90deg);position: absolute;padding-right: -23px;left: 202px;">ATY</h5>
								        <?php 
								        	// echo DNS1D::getBarcodeSVG($modifiedCode.'R', 'C128');
									        echo DNS1D::getBarcodeSVG($modifiedCode++.'A', 'C128',1.43,92);
								        ?>
								    <!-- </td> -->

								</td>

								<!-- <td style="height:1in;width:1.53in;padding-left: 50px;padding-top:80px;font-size:x-small;"> -->
									<!-- <h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;">ATYA</h5> -->
									<!-- <img style="display: block; width:70%;margin-left: 08px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'A', 'C128',1,70,array(0,0,0), true)}}" alt=""> -->
									<!-- ATY
								</td> -->
								<td style="height:1in;width:1.5in;padding-left: 57px;">
									<!-- <h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;padding-right: 15%;">NAT</h5> -->
									<!-- <img style="display: block; width:65%;margin-left: 10px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'N', 'C128',1,70,array(0,0,0), true)}}" alt=""> -->
									<h5 style="transform: rotate(270deg);position: absolute;padding-right: -23px;left: 250px;">NAT</h5>
									<?php 
							        	echo DNS1D::getBarcodeSVG($modifiedCode.'N', 'C128',1,60);
							        ?>
							        <br>
							        <br>
							        <h5 style="transform: rotate(270deg);position: absolute;padding-right: -23px;left: 250px;">VMT</h5>
							        <?php 
							        	echo DNS1D::getBarcodeSVG($modifiedCode.'V', 'C128',1,60);
							        ?>
								</td>
							</tr>
							<tr class="">
								<td style="height:1in;width:1.6in;padding-left: 10px;">
									<!-- <h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;">ATYA</h5> -->
									<!-- <img style="display: block; width:70%;margin-left: 15px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'A', 'C128',1,70,array(0,0,0), true)}}" alt=""> -->
									<!-- <td style="width: 1.6in; text-align: center;"> -->
										<h5 style="transform: rotate(90deg);position: absolute;padding-right: -23px;left: 202px;">ATY</h5>
								        <?php 
								        	// echo DNS1D::getBarcodeSVG($modifiedCode.'R', 'C128');
									        echo DNS1D::getBarcodeSVG($modifiedCode++.'A', 'C128',1.43,92);
								        ?>
								    <!-- </td> -->

								</td>

								<!-- <td style="height:1in;width:1.53in;padding-left: 50px;padding-top:80px;font-size:x-small;"> -->
									<!-- <h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;">ATYA</h5> -->
									<!-- <img style="display: block; width:70%;margin-left: 08px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'A', 'C128',1,70,array(0,0,0), true)}}" alt=""> -->
									<!-- ATY
								</td> -->
								<td style="height:1in;width:1.5in;padding-left: 57px;">
									<!-- <h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;padding-right: 15%;">NAT</h5> -->
									<!-- <img style="display: block; width:65%;margin-left: 10px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'N', 'C128',1,70,array(0,0,0), true)}}" alt=""> -->
									<br>
							        <h5 style="transform: rotate(270deg);position: absolute;padding-right: -23px;left: 250px;">SPE</h5>
									<?php 
							        	echo DNS1D::getBarcodeSVG($modifiedCode.'S', 'C128',1,60);
							        ?>
								</td>
								
							</tr>
							<tr class="">
								<td style="height:1in;width:2.3in;padding-left: 30px;padding-top: 20px;">
									
									<!-- <img style="display: block; width:70%;margin-left: 8px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'S', 'C128',1,70,array(0,0,0), true)}}" alt=""> -->
									<?php 
							        	echo DNS1D::getBarcodeSVG($modifiedCode++.'S', 'C128',1,60);
							        ?>
							        <h5 style="text-align: center;margin-bottom: 5%;margin-top: -10%;padding-right: 50px;transform: rotate(90deg);margin-left:100px;">SPE</h5>
								</td>
								<td style="height:1in;width:2.3in;padding-left: 55px;padding-top: 20px;">
									<h5 style="transform: rotate(270deg);position: absolute;padding-right: -23px;left: 250px;">VMT</h5>
									<?php 
							        	echo DNS1D::getBarcodeSVG($modifiedCode++.'V', 'C128',1,60);
							        ?>
									<!-- <img style="display: block; width:65%;margin-left: 10px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'V', 'C128',1,70,array(0,0,0), true)}}" alt=""> -->
								</td>
							</tr>				
						</table>
					</td>
				</tr>
				<tr>
					<td style="height:4.5in;">
						<table style="width:100%" cellspacing="0" cellpadding="0">
							<tr>
								<td style="width:1in;">
									<table cellspacing="0" cellpadding="0">
										<tr>
											<td style="height:4.5in;">
												<h5 style="margin-top: 15%; display: block;margin-left: 30%;">NAT</h5>
												<!-- <img style="transform: rotate(-90deg); transform-origin: bottom left;display: block; width:100%;margin-left: 80%;margin-top: 40px;height:48%;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'V', 'C128',1,70,array(0,0,0), true)}}" alt=""> -->
												<?php 
										        	// echo DNS1D::getBarcodeSVG($modifiedCode++.'A', 'C128',0.8,60);
													$barcodeSVG = DNS1D::getBarcodeSVG($modifiedCode++.'N', 'C128', 1, 70);
            										echo '<div style="transform: rotate(-90deg); transform-origin: bottom left;display: block; width:100%;margin-left: 80%;margin-top: 70px;">' . $barcodeSVG . '</div>';
										        ?>
										        <br>
										        <?php 
										        	// echo DNS1D::getBarcodeSVG($modifiedCode++.'A', 'C128',0.8,60);
													$barcodeSVG = DNS1D::getBarcodeSVG($modifiedCode++.'', 'C128', 1, 70);
            										echo '<div style="transform: rotate(-90deg); transform-origin: bottom left;display: block; width:100%;margin-left: 80%;margin-top: 70px;">' . $barcodeSVG . '</div>';
										        ?>
											</td>
										</tr>
																	
									</table>
								</td>
								
								<td style="width:3.09in; text-align: center;padding-right: 5%;padding-left:2%;">
								    <div class="usd">
								        <h3 style="margin: 0;">SOURCE PLASMA</h3>
								        <h5 style="margin: 0;">CAUTION: FOR MANUFACTURING USE ONLY</h5>
								        <h5 style="margin: 0;">STORE AT -20ºC OR COLDER</h5>
								        <hr style="margin-top:0px">
								        <div style="display: flex; justify-content: space-between;">
								            <div style="width: 70%; text-align: left;">
								                <p style="margin: 0; font-size: small;">Collected by SuperHero Biologics</p>
								                <p style="margin: 0; font-size: small;">3020 Wilshire Blvd, Suite H</p>
								                <p style="margin: 0; font-size: small;">Santa Monica, CA 90210</p>
								                <p style="margin: 0; font-size: small;">US License No. 99887</p>
								            </div>
								            <div style="width: 30%; text-align: center;">
								                <img style="height: 58px;" src="https://cdn.freebiesupply.com/logos/large/2x/made-in-usa-1-logo-png-transparent.png" alt="Made In USA">
								            </div>
								        </div>
								        <hr style="margin-top:0px">
								        <div style="display: flex; justify-content: space-between; margin-top: 10px;">
									        <div style="width: 60%; text-align: center;">
									            <img style="display: block; object-fit: none; height: 50px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode, 'C128',1,45,array(0,0,0), true)}}" alt="">
									        </div>
									        <div style="width: 40%; text-align: left;font-size:small;">
									            <p style="margin: 0;">Product: 17-10023</p>
									            <!-- Add any additional content as needed -->
									        </div>
									    </div>
									    <hr style="margin-top:0px">
									    <div style="display: flex; justify-content: space-between; margin-top: 10px;">
									        <div style="width: 60%; text-align: left;">
									            <p style="margin: 0;font-size: xx-small;">PREPARED BY AUTOMATED METHOD</p>
									            <h6 style="margin: 0;">Plasma Collection Form</h6>
									            <p style="margin: 0;padding-left: 10px;font-size: x-small;">NORMAL DONOR</p>
        										<p style="margin: 0;padding-left: 10px;font-size: x-small;">IMMUNIZED DONOR</p>
        										<p style="margin: 0;padding-left: 10px;font-size: x-small;">Immunizing Agent Used:</p>
        										<p style="margin: 0;padding-left: 10px;font-size: x-small;">Pre Existing Antibody:</p>
									        </div>
									        <div style="width: 40%;">
									            <!-- Add your checkbox here -->
									            <p style="margin: 0;font-size: x-small;text-align: center;"> Check Appropriate Box </p>
									            <p style="margin: 0;font-size: xx-small;"></p>
									            <input type="checkbox" name="checkboxName" value="checkboxValue"><br>
									            <input type="checkbox" name="checkboxName" value="checkboxValue">
									            <hr style="margin-top: 8px; border: none; border-top: 1px solid #ccc;"> <!-- Horizontal line -->
        										<hr style="margin-top: 8px; border: none; border-top: 1px solid #ccc;"> <!-- Horizontal line -->
									        </div>
									    </div>
									    <hr style="margin-top:0px">
									    <div style="display: flex; justify-content: space-between; margin-top: 10px;">
										    <div style="width: 50%; text-align: left;">
										        <p style="margin: 0; font-size: xx-small;">Collection Date: 01/12/2023</p>
										        <p style="margin: 0; font-size: xx-small;">PLASMA VOLUME:</p>
										        <!-- Add other lines if needed -->
										    </div>
										    <div style="width: 50%;">
										        <p style="margin: 0; font-size: xx-small;">Collection Date: 01/12/2023</p>
										        <hr style="margin-top: 8px; border: none; border-top: 1px solid #ccc; margin-bottom: 0;">
										        <p style="margin: 0; font-size: xx-small; margin-top: -8px; text-align:right;padding-right: 3px; ">ml</p>
										    </div>
										</div>

										<!-- Lines outside the 50-50 section -->
										<p style="margin: 0;text-align: left; font-size: x-small;">TOTAL QUANTITY ANTICOAGULANT : 15 - 147 ml</p>
										<p style="margin: 0;text-align: left; font-size: x-small;">(4% Sodium Citrate Solution)</p>
										<hr style="margin-top:0px">
										<p style="margin: 0;text-align: left; font-size: x-small;">Negative by tests for antibodies to HIV and HCV and nonreactive for HBsAg.</p>
										<p style="margin: 0;text-align: left; font-size: x-small;">Nonreactive for HIV - 1 RNA,HCV RNA, and HBV DNA.</p>
										<hr style="margin-top:3px">
										<p style="margin: 0;text-align: left; font-size: x-small;padding-bottom:10px;">ACCEPTABLE: Label is legiable, properly aligned and all pertinent information is present on the label. At a minimum, pertinent information (within the red box) must be present and complete for acceptability.</p>
									</div>
								</td>


							</tr>
							
						</table>
					</td>
				</tr>
			</table>
		</td>
		
	</tr>
</table>

</body>
</html>