<style>
    body {
        font-family: Arial, sans-serif;
    }

    .table-container {
        width: 100%;
        border-collapse: collapse;
    }

    .message-container {
        padding: 20px;
        background-color: #f8f8f8;
    }

    .message-title {
        margin: 0 0 10px;
        font-size: 16px;
        color: #333;
    }

    .message-content {
        margin: 0;
        font-size: 14px;
        color: #666;
    }

    .order-info {
        padding: 20px;
        border: 1px solid #ddd;
        text-align: center;
    }

    .order-title {
        margin-top: 10px;
        font-size: 16px;
        color: #333;
    }

    .order-details {
        margin: 5px 0;
        font-size: 14px;
        color: #666;
    }

    .divider {
        padding: 0;
    }

    .divider-line {
        border: 0;
        border-top: 1px solid #ddd;
        margin: 20px 0;
    }

    .items-container {
        padding: 20px;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
    }

    .items-header {
        background-color: #f8f8f8;
    }

    .header-cell {
        padding: 10px;
        border: 1px solid #ddd;
        text-align: left;
        font-size: 14px;
        color: #333;
    }

    .item-cell {
        padding: 10px;
        border: 1px solid #ddd;
        font-size: 14px;
        color: #666;
    }

    .policy-container {
        padding: 20px;
    }

    .card {
        border: 1px solid #ddd;
        border-radius: 4px;
        background-color: #f8f8f8;
    }

    .card-header {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        font-size: 16px;
        color: #333;
    }

    .card-body {
        padding: 10px;
    }

    .policy-text {
        font-size: 14px;
        color: #666;
    }
</style>
<table class="table-container">
    <tr>
        <td style="width:3.09in; text-align: center;padding-right: 5%;padding-left:2%;">
            <div class="usd">
                <h3 style="margin: 0;">SOURCE PLASMA</h3>
                <h5 style="margin: 0;">STRICLY AUTHORIZED FOR MANUFACTURNING</h5>
                <!-- <h5 style="margin: 0;">STORE AT -20ºC OR COLDER</h5> -->
                <hr style="margin-top:0px">
                <div style="display: flex; justify-content: space-between;">
                    <div style="width: 70%; text-align: left;">
                        <p style="margin: 0; font-size: small;">Collected by SuperHero Biologics</p>
                        <p style="margin: 0; font-size: small;">3020 Wilshire Blvd, Suite H</p>
                        <p style="margin: 0; font-size: small;">Santa Monica, CA 90210</p>
                        <p style="margin: 0; font-size: small;">FDA FEI #3030561969</p>
                    </div>
                    <div style="width: 30%; text-align: center;">
                        <img style="height: 58px;" src="https://cdn.freebiesupply.com/logos/large/2x/made-in-usa-1-logo-png-transparent.png" alt="Made In USA">
                    </div>
                </div>
                <hr style="margin-top:0px">
                <div style="display: flex; justify-content: space-between; margin-top: 10px;">
                    <div style="width: 60%; text-align: center;">
                        <img style="display: block; object-fit: none; height: 70px;" src="data:image/png;base64,{{DNS1D::getBarcodePNG($getLog->ucn, 'C128',1,60,array(0,0,0), true)}}" alt="">
                    </div>
                    <div style="width: 40%; text-align: left;font-size:x-small;font-weight: bold;">
                        <p style="margin: 0; margin-top: 20px !important;">WARNING! CONTAINS</p>
                        <p style="margin: 0;">HUMAN BIOHAZARD</p>
                        <!-- Add any additional content as needed -->
                    </div>
                </div>
                <hr style="margin-top:0px">
            </div>
        </td>
    </tr>
    <tr>
        <td colspan="3" class="items-container">
            <table class="items-table">
                <thead>
                    <tr class="items-header">
                        <th class="header-cell">UCN</th>
                        <th class="header-cell">Barcode</th>
                    </tr>
                </thead>
                <tbody>
                <?php $packed_case_ids = !empty($getLog->packed_case_ids) ? explode(',', $getLog->packed_case_ids) : []; ?>
                    @foreach($fetchPackedCases as $cases)
                        @if(in_array($cases->id, $packed_case_ids) && isset($shipmentCheckLog[$cases->id]))
                            <tr>
                                <td class="item-cell">{{$cases->ucn}}</td>
                                <td class="item-cell"><img src="data:image/png;base64,{{DNS1D::getBarcodePNG($cases->ucn, 'C128',1,60,array(0,0,0))}}"</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </td>
    </tr>
</table>