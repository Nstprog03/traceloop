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
            height: 7in;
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
		<td style="height:7in;width:4.09in;">
			<table cellspacing="0" cellpadding="0">
				<tr>
					<td class="" style="height:0.5in;padding-right: 7%;">
						<div class="usd" style="margin-top: 5%;">Samples to be collected: ATYA, SPE</div>
					</td>
				</tr>
				<tr>
					<td class="" style="height:2in;">
						<table style="width:100%" cellspacing="0" cellpadding="0">
							<tr class="">
								<td style="height:1in;width:1.6in;">
									<h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;">ATYA</h5>
									<img style="display: block; width:70%;margin-left: 15px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'A', 'C128',1,70,array(0,0,0), true)}}" alt="">
								</td>
								<td style="height:1in;width:1.53in;">
									<h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;">ATYA</h5>
									<img style="display: block; width:70%;margin-left: 08px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'A', 'C128',1,70,array(0,0,0), true)}}" alt="">
								</td>
								<td style="height:1in;width:1.5in;">
									<h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;padding-right: 15%;">NAT</h5>
									<img style="display: block; width:65%;margin-left: 10px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'N', 'C128',1,70,array(0,0,0), true)}}" alt="">
								</td>
							</tr>
							<tr class="">
								<td style="height:1in;width:1.53in;">
									<h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;">SPE</h5>
									<img style="display: block; width:70%;margin-left: 15px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'S', 'C128',1,70,array(0,0,0), true)}}" alt="">
								</td>
								<td style="height:1in;width:1.5in;;">
									<h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;">SPE</h5>
									<img style="display: block; width:70%;margin-left: 8px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'S', 'C128',1,70,array(0,0,0), true)}}" alt="">
								</td>
								<td style="height:1in;width:1.6in;">
									<h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;padding-right: 15%;">VMT</h5>
									<img style="display: block; width:65%;margin-left: 10px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'V', 'C128',1,70,array(0,0,0), true)}}" alt="">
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
											<td style="height:1.5in;">
												<h5 style="margin-top: 15%; display: block;margin-left: 30%;">VMT</h5>
												<img style="transform: rotate(-90deg); transform-origin: bottom left;display: block; width:100%;margin-left: 80%;margin-top: 40px;height:48%;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'V', 'C128',1,70,array(0,0,0), true)}}" alt="">
											</td>
										</tr>
										<tr>
											<td style="height:1.6in;">
												<h5 style="margin-top: 10%; display: block;margin-left: 30%;">NAT</h5>
												<img style="transform: rotate(-90deg); transform-origin: bottom left;display: block; width:100%;margin-left: 78%;margin-top: 45px;height:43%;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode.'N', 'C128',1,70,array(0,0,0), true)}}" alt="">
											</td>
										</tr>
										<tr>
											<td style="height:1.4in;">
												<h5 style="margin-top: 5%; display: block;margin-left: 25%;margin-bottom: 10%;"></h5>
												<img style="transform: rotate(-90deg); transform-origin: bottom left;display: block; width:100%;margin-left: 76%;margin-top: 55px;height:47%;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($modifiedCode, 'C128',1,70,array(0,0,0), true)}}" alt="">
											</td>
										</tr>							
									</table>
								</td>
								
								<td style="width:2.09in; text-align: center;padding-right: 5%;padding-left:5.5%;padding-top: 5%;">
									<table cellspacing="0" cellpadding="0">
										<tr>
										    <td style="width: 1.6in; text-align: center;">
										        <?php 
										        	// echo DNS1D::getBarcodeSVG($modifiedCode.'R', 'C128');
											        echo DNS1D::getBarcodeSVG($modifiedCode.'R', 'C128',1,60);
										        ?>
										    </td>
										    <td>
										        <h5 style="transform: rotate(-90deg);margin-top: 27px;">ABO</h5>
										    </td>
										</tr>
										<tr>
										    <td style="width: 1.6in; text-align: center;">
										        <!-- <img style="transform-origin: bottom left; display: block; width: 100%; height: 0.7in; " src="data:image/png;base64,{{ DNS1D::getBarcodePNG($modifiedCode.'S', 'C128', 1, 70, array(0, 0, 0), true) }}" alt=""> -->
										        <?php 
										        	echo DNS1D::getBarcodeSVG($modifiedCode.'S', 'C128',1,60);
										        ?>
										    </td>
										    <td>
										        <h5 style="transform: rotate(-90deg);">SPE</h5>
										    </td>
										</tr>
										<tr>
										    <td style="width: 1.6in; text-align: center;">
										        <!-- <img style="transform-origin: bottom left; display: block; width: 100%; height: 0.7in; " src="data:image/png;base64,{{ DNS1D::getBarcodePNG($modifiedCode.'V', 'C128', 1, 70, array(0, 0, 0), true) }}" alt=""> -->
										        <?php 
										        	echo DNS1D::getBarcodeSVG($modifiedCode.'V', 'C128',1,60);
										        ?>
										    </td>
										    <td>
										        <h5 style="transform: rotate(-90deg);margin-top: 30px;">VMT</h5>
										    </td>
										</tr>
										<tr>
										    <td style="width: 1.6in; text-align: center;">
										        <!-- <img style="transform-origin: bottom left; display: block; width: 100%; height: 0.7in; " src="data:image/png;base64,{{ DNS1D::getBarcodePNG($modifiedCode.'A', 'C128', 1, 70, array(0, 0, 0), true) }}" alt=""> -->
										        <?php 
										        	echo DNS1D::getBarcodeSVG($modifiedCode.'A', 'C128',1,60);
										        ?>
										    </td>
										    <td>
										        <h5 style="transform: rotate(-90deg);margin-top: 30px;">ATYA</h5>
										    </td>
										</tr>
										<tr>
										    <td style="width: 1.6in; text-align: center;">
										        <!-- <img style="transform-origin: bottom left; display: block; width: 100%; height: 0.7in; " src="data:image/png;base64,{{ DNS1D::getBarcodePNG($modifiedCode.'N', 'C128', 1, 70, array(0, 0, 0), true) }}" alt=""> -->
										        <?php 
										        	echo DNS1D::getBarcodeSVG($modifiedCode.'N', 'C128',1,60);
										        ?>
										    </td>
										    <td>
										        <h5 style="transform: rotate(-90deg);margin-top: 30px;">NAT</h5>
										    </td>
										</tr>
									</table>
								    <!-- <img style="transform-origin: bottom left; display: block; width: 1.6in; height: 0.7in; " src="data:image/png;base64,{{ DNS1D::getBarcodePNG($modifiedCode.'R', 'C128', 1, 70, array(0, 0, 0), true) }}" alt="">
								    <h5 style="text-align: center; margin-bottom: 5%; margin-top: 5%; padding-right: 15%; transform: rotate(-90deg);">NAT</h5>
								    <hr style="margin-top: 0px">
								    <img style="transform-origin: bottom left; display: block; width: 1.6in; height: 0.7in; " src="data:image/png;base64,{{ DNS1D::getBarcodePNG($modifiedCode.'R', 'C128', 1, 70, array(0, 0, 0), true) }}" alt="">
								    <h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;padding-right: 15%;">NAT</h5>
								    <hr style="margin-top:0px">
								    <img style="transform-origin: bottom left; display: block; width: 1.6in; height: 0.7in; " src="data:image/png;base64,{{ DNS1D::getBarcodePNG($modifiedCode.'R', 'C128', 1, 70, array(0, 0, 0), true) }}" alt="">
								    <h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;padding-right: 15%;">NAT</h5>
								    <hr style="margin-top:0px">
								    <img style="transform-origin: bottom left; display: block; width: 1.6in; height: 0.7in; " src="data:image/png;base64,{{ DNS1D::getBarcodePNG($modifiedCode.'R', 'C128', 1, 70, array(0, 0, 0), true) }}" alt="">
								    <h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;padding-right: 15%;">NAT</h5>
								    <hr style="margin-top:0px">
								    <img style="transform-origin: bottom left; display: block; width: 1.6in; height: 0.7in; " src="data:image/png;base64,{{ DNS1D::getBarcodePNG($modifiedCode.'R', 'C128', 1, 70, array(0, 0, 0), true) }}" alt="">
								    <h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;padding-right: 15%;">NAT</h5>
								    <hr style="margin-top:0px">
								    <img style="transform-origin: bottom left; display: block; width: 1.6in; height: 0.7in; " src="data:image/png;base64,{{ DNS1D::getBarcodePNG($modifiedCode.'R', 'C128', 1, 70, array(0, 0, 0), true) }}" alt="">
								    <h5 style="text-align: center;margin-bottom: 5%;margin-top: 5%;padding-right: 15%;">NAT</h5>
								    <hr style="margin-top:0px"> -->
								</td>
								<td style="width:1.in; text-align: center;padding-right: 5%;padding-left:5.5%;padding-top: 5%;">
									<table cellspacing="0" cellpadding="0">
										<tr>
										    <td style="width: 1.6in; text-align: center;transform: rotate(-90deg);vertical-align:middle;padding-bottom: 50%;">
										        <?php 
										        	echo DNS1D::getBarcodeSVG($modifiedCode.'N', 'C128',1,60);
										        ?>
										    </td>
										    <td>
										        <h5 style="margin-top: 16%;transform: rotate(-90deg);margin-right: 70%;">NAT</h5>
										    </td>
										</tr>
									</table>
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