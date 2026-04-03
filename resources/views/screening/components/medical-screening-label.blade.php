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
			border:1px solid purple;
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
            border: 1px solid black; /* Visible border for print */
            vertical-align: top;
            box-sizing: border-box;
        }

        
    </style>
</head>
<body>

<table cellspacing="0" cellpadding="0">
	<tr>
		<!--<td class="" style="height:7in;witdh:0.41in;background-color:#93d7f5;display:none">
			W: 0.41 inch
		</td>-->
		<td style="height:7in;width:4.09in;">
			<table cellspacing="0" cellpadding="0">
				<tr>
					<td class="" style="height:0.5in;background-color:#D3A5A5">H: 0.5 inch</td>
				</tr>
				<tr>
					<td class="" style="height:2in;background-color:#D3A5A5">
						<table style="width:100%" cellspacing="0" cellpadding="0">
							<tr>
								<td style="height:1in;width:1.6in;background-color:#B0BEC5">W: 1.5 inch | H: 1 inch</td>
								<td style="height:1in;width:1.53in;background-color:#B0BEC5">W: 1.5 inch | H: 1 inch</td>
								<td style="height:1in;width:1.5in;background-color:#B0BEC5">W: 1.09 inch | H: 1 inch</td>
							</tr>
							<tr>
								<td style="height:1in;width:1.6in;background-color:#B0BEC5">W: 1.5 inch | H: 1 inch</td>
								<td style="height:1in;width:1.53in;background-color:#B0BEC5">W: 1.5 inch | H: 1 inch</td>
								<td style="height:1in;width:1.5in;background-color:#B0BEC5">W: 1.09 inch | H: 1 inch</td>
							</tr>				
						</table>
					</td>
				</tr>
				<tr>
					<td style="height:4.5in">
						<table style="width:100%" cellspacing="0" cellpadding="0">
							<tr>
								<td style="width:1in;background-color:#FFEE58">
									<table cellspacing="0" cellpadding="0">
										<tr>
											<td style="height:1.5in;background-color:#FFB74D">W: 1 inch | H: 1.5 inch</td>
										</tr>
										<tr>
											<td style="height:1.5in;background-color:#FFB74D">W: 1 inch | H: 1.5 inch</td>
										</tr>
										<tr>
											<td style="height:1.5in;background-color:#FFB74D">W: 1 inch | H: 1.5 inch</td>
										</tr>							
									</table>
								</td>
								<td style="width:3.09in;background-color:#80DEEA">w: 3.09 inch | H:4.5 inch</td>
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
