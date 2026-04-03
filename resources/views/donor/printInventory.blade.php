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
<table class="table">
  <tr class="">
    <td style="height:0.2in;width:1.6in;padding-left: 10px; text-align:center !important">
      <h2>Loose Units</h2>
      <?php 
          echo DNS1D::getBarcodeSVG(random_int(1000000000, 9999999999), 'C128',1.43,100);  
      ?>
    </td>
  </tr>

  <tr class="">
    <td style="height:0.2in;width:1.6in;padding-left: 10px;">
      <h2>Coring Units</h2>
      <?php 
          echo DNS1D::getBarcodeSVG(random_int(1000000000, 9999999999), 'C128',1.43,100);  
      ?>
    </td>
  </tr>
</table>
</body>
</html>

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Create Case</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('donor.inventory') }}">Donor Inventory
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('donor.inventory.storecase') }}">
                    
                    <br />
                    <button type="submit" class="btn btn-primary">Submit</button>
                    
                </form>
            </div>
        </div>
    </div>